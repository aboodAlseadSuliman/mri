<?php

namespace App\Filament\Resources\MriRequests\Schemas;

use App\Models\Holiday;
use App\Models\MriRequest;
use Closure;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Carbon;

class MriRequestForm
{
    /**
     * أيقونة معلومات صغيرة بجانب العنوان، يظهر نصّها عند مرور الفأرة فقط.
     */
    private const INFO_ICON = 'heroicon-m-information-circle';

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('request_number')
                    ->label('رقم الطلب')
                    ->disabled()
                    ->dehydrated(false)
                    ->placeholder('يُولّد تلقائياً عند الحفظ')
                    ->hintIcon(self::INFO_ICON, tooltip: 'يُولّد تلقائياً بصيغة MRI-YYYY-MM-DD-NNN ويُصفّر العدّاد يومياً.'),
                Select::make('patient_id')
                    ->label('المريض')
                    ->relationship('patient', 'full_name')
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
                        TextInput::make('first_name')
                            ->label('الاسم')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('father_name')
                            ->label('اسم الأب')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('last_name')
                            ->label('الكنية')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('national_id')
                            ->label('الرقم الوطني')
                            ->maxLength(50)
                            ->unique(ignoreRecord: true),
                        TextInput::make('mobile')
                            ->label('رقم الجوال')
                            ->tel()
                            ->maxLength(50),
                        Select::make('gender')
                            ->label('الجنس')
                            ->options([
                                'male' => 'ذكر',
                                'female' => 'أنثى',
                            ])
                            ->native(false),
                        DatePicker::make('birth_date')
                            ->label('تاريخ الميلاد'),
                        Textarea::make('address')
                            ->label('العنوان')
                            ->columnSpanFull(),
                        Textarea::make('notes')
                            ->label('ملاحظات')
                            ->columnSpanFull(),
                    ])
                    ->required(),
                Select::make('mri_type_id')
                    ->label('نوع الصورة')
                    ->relationship('mriType', 'name')
                    ->searchable()
                    ->preload(),
                TextInput::make('referring_doctor_name')
                    ->label('الطبيب المحول')
                    ->required()
                    ->maxLength(255),
                // المستلِم يُسجَّل تلقائياً من حساب المستخدم — يظهر للأدمن فقط للاطلاع.
                TextInput::make('received_by_display')
                    ->label('الممرض المستلم')
                    ->disabled()
                    ->dehydrated(false)
                    ->formatStateUsing(fn (?MriRequest $record): ?string => $record?->receivedByUser?->name
                        ?? auth()->user()?->name)
                    ->visible(fn (): bool => (bool) auth()->user()?->isAdmin()),
                // وقت تسجيل الطلب في النظام — يُسجَّل تلقائياً ولا يمكن تعديله (مرجع التحقق من أوقات الدوام).
                DateTimePicker::make('requested_at')
                    ->label('وقت استلام الطلب')
                    ->default(now())
                    ->disabled()
                    ->dehydrated(false)
                    ->visible(fn (): bool => (bool) auth()->user()?->isAdmin())
                    ->hintIcon(self::INFO_ICON, tooltip: 'وقت تسجيل الطلب في النظام — يُسجَّل تلقائياً ولا يمكن تعديله.'),
                Select::make('priority_level')
                    ->label('الأولوية')
                    ->options([
                        'normal' => 'عادي',
                        'urgent' => 'عاجل',
                    ])
                    ->native(false)
                    ->required()
                    ->default('normal'),
                // الحالة لا تظهر عند الإنشاء (تبدأ "قيد الانتظار")، وعند التعديل
                // تُعرض الحالة الحالية والانتقالات المسموحة للأمام فقط.
                Select::make('request_status')
                    ->label('حالة الطلب')
                    ->options(function (?MriRequest $record): array {
                        $current = $record?->request_status ?? MriRequest::STATUS_PENDING;
                        $allowed = array_merge([$current], MriRequest::allowedNextStatuses($current));

                        return collect(MriRequest::getStatusOptions())
                            ->only($allowed)
                            ->all();
                    })
                    ->native(false)
                    ->live()
                    ->required()
                    ->default(MriRequest::STATUS_PENDING)
                    // معاينة فورية قبل الحفظ: عند اختيار "مقبول" يُملأ يوم الموعد (أول يوم متاح)
                    // ورقم الدور تلقائياً بنفس القيم التي ستُحفظ.
                    ->afterStateUpdated(function (?string $state, Set $set, Get $get, ?MriRequest $record): void {
                        if ($state !== MriRequest::STATUS_ACCEPTED) {
                            return;
                        }

                        $date = filled($get('scheduled_at'))
                            ? $get('scheduled_at')
                            : MriRequest::firstAvailableDate()->toDateString();

                        $set('scheduled_at', $date);
                        $set('expected_turn_number', MriRequest::assignTurnNumberForDate($date, $record?->getKey()));
                    })
                    ->hintIcon(self::INFO_ICON, tooltip: 'لا يمكن إرجاع الطلب إلى حالة سابقة.')
                    ->hiddenOn('create'),
                Textarea::make('rejection_reason')
                    ->label('سبب الرفض')
                    ->visible(fn (Get $get): bool => $get('request_status') === MriRequest::STATUS_REJECTED)
                    ->columnSpanFull(),
                DatePicker::make('scheduled_at')
                    ->label('يوم الموعد')
                    ->visible(fn (Get $get): bool => in_array($get('request_status'), [MriRequest::STATUS_ACCEPTED, MriRequest::STATUS_DONE], true))
                    ->disabled(fn (): bool => ! (bool) auth()->user()?->isAdmin())
                    ->dehydrated()
                    ->live()
                    ->afterStateUpdated(function ($state, Set $set, Get $get, ?MriRequest $record): void {
                        if (blank($state) || $get('request_status') !== MriRequest::STATUS_ACCEPTED) {
                            return;
                        }

                        $set('expected_turn_number', MriRequest::assignTurnNumberForDate($state, $record?->getKey()));
                    })
                    ->minDate(fn (?MriRequest $record): string => ($record?->scheduled_at && $record->scheduled_at->isPast()
                        ? $record->scheduled_at
                        : today())->toDateString())
                    ->hintIcon(self::INFO_ICON, tooltip: 'يُسند تلقائياً أول يوم متاح عند القبول. يمكن للأدمن فقط تغييره إلى يوم آخر متاح، ولا يجوز اختيار يوم ماضٍ.')
                    ->rule(fn (?MriRequest $record): Closure => function (string $attribute, $value, Closure $fail) use ($record): void {
                        if (blank($value)) {
                            return;
                        }

                        // لا يجوز تعيين موعد في تاريخ سابق — إلا إذا كان هو الموعد المحفوظ مسبقاً للطلب.
                        $date = Carbon::parse($value)->startOfDay();
                        $alreadyScheduled = $record?->scheduled_at?->isSameDay($date) ?? false;

                        if ($date->isBefore(today()) && ! $alreadyScheduled) {
                            $fail('لا يمكن تعيين موعد في تاريخ ماضٍ. اختر اليوم أو يوماً قادماً.');

                            return;
                        }

                        if (Holiday::isHoliday($date)) {
                            $fail('هذا اليوم عطلة (لا يعمل فيه الرنين). اختر يوماً آخر.');

                            return;
                        }

                        if (! MriRequest::dateHasCapacity($value, $record?->getKey())) {
                            $fail('هذا اليوم مكتمل (بلغ الحد الأقصى للحالات). اختر يوماً آخر.');
                        }
                    }),
                // رقم الدور يلي حقل الموعد ويظهر فقط بعد قبول الطلب.
                TextInput::make('expected_turn_number')
                    ->label('رقم الدور في يوم الموعد')
                    ->numeric()
                    ->disabled()
                    ->dehydrated(false)
                    ->visible(fn (Get $get): bool => in_array($get('request_status'), [MriRequest::STATUS_ACCEPTED, MriRequest::STATUS_DONE], true))
                    ->hintIcon(self::INFO_ICON, tooltip: 'يُسند تلقائياً عند قبول الطلب وتحديد يوم الموعد.'),
                // وقت الإنجاز مرتبط بحالة "تم التنفيذ": يظهر ويُسجَّل تلقائياً عند تغيير الحالة.
                DateTimePicker::make('done_at')
                    ->label('وقت الإنجاز')
                    ->disabled()
                    ->dehydrated(false)
                    ->visible(fn (Get $get): bool => $get('request_status') === MriRequest::STATUS_DONE),
                // حقول "مَن قام بالعملية" — تظهر للأدمن فقط للاطلاع.
                TextInput::make('accepted_by_display')
                    ->label('قَبِل الطلب')
                    ->disabled()
                    ->dehydrated(false)
                    ->formatStateUsing(fn (?MriRequest $record): ?string => $record?->acceptedByUser
                        ? $record->acceptedByUser->name . ' — ' . ($record->accepted_at?->translatedFormat('Y-m-d — H:i') ?? '')
                        : null)
                    ->visible(fn (?MriRequest $record): bool => (bool) auth()->user()?->isAdmin() && (bool) $record?->accepted_by_user_id),
                TextInput::make('done_by_display')
                    ->label('نفّذ الطلب')
                    ->disabled()
                    ->dehydrated(false)
                    ->formatStateUsing(fn (?MriRequest $record): ?string => $record?->doneByUser
                        ? $record->doneByUser->name . ' — ' . ($record->done_at?->translatedFormat('Y-m-d — H:i') ?? '')
                        : null)
                    ->hintIcon(self::INFO_ICON, tooltip: 'اسم الطبيب المنفّذ ووقت تغيير الحالة إلى "تم التنفيذ".')
                    ->visible(fn (?MriRequest $record): bool => (bool) auth()->user()?->isAdmin() && (bool) $record?->done_by_user_id),
                Textarea::make('notes')
                    ->label('ملاحظات')
                    ->columnSpanFull(),
            ]);
    }
}

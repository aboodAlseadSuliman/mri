<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Password;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('الاسم')
                    ->required()
                    ->maxLength(255),
                TextInput::make('username')
                    ->label('اسم المستخدم')
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('البريد الإلكتروني')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('phone')
                    ->label('الجوال')
                    ->tel()
                    ->maxLength(255),
                TextInput::make('password')
                    ->label('كلمة المرور')
                    ->password()
                    ->revealable()
                    ->rule(Password::default())
                    ->dehydrated(fn ($state): bool => filled($state))
                    ->required(fn (string $operation): bool => $operation === 'create'),
                Select::make('role')
                    ->label('الدور')
                    ->options([
                        'admin' => 'مدير',
                        'nurse' => 'ممرض',
                        'archive' => 'أرشفة',
                        'radiologist' => 'الطبيب المنفّذ',
                    ])
                    ->native(false)
                    ->required()
                    ->default('nurse'),
                Toggle::make('is_active')
                    ->label('فعال')
                    ->default(true)
                    ->required(),
                DateTimePicker::make('last_login_at')
                    ->label('آخر تسجيل دخول')
                    ->seconds(false),
                DateTimePicker::make('email_verified_at')
                    ->label('توثيق البريد')
                    ->seconds(false),
            ]);
    }
}

<x-filament-panels::page>
    <x-filament::section>
        <x-slot name="heading">
            الحد الأقصى الافتراضي لعدد الحالات يومياً
        </x-slot>

        <x-slot name="description">
            يُطبَّق هذا الحد على جميع الأيام. عند بلوغ العدد المحجوز هذا الحد في يوم ما يُغلق اليوم
            ويُسند القبول تلقائياً إلى أول يوم متاح بعده. لتخصيص سعة مختلفة ليوم معيّن استخدم صفحة
            «سعة الأيام (استثناءات)».
        </x-slot>

        <div class="text-3xl font-bold text-primary-600">
            {{ $this->getDailyCapacity() }}
            <span class="text-base font-normal text-gray-500">حالة / يوم</span>
        </div>
    </x-filament::section>

    <x-filament::section>
        <x-slot name="heading">
            أيام العطل الأسبوعية
        </x-slot>

        <x-slot name="description">
            الأيام التي لا يعمل فيها جهاز الرنين بشكل متكرر كل أسبوع (مثل الجمعة). تُستثنى تلقائياً
            من جدولة المواعيد. لإضافة عطلة طارئة ليوم محدّد (مثل رأس السنة) استخدم صفحة
            «أيام العطل الطارئة».
        </x-slot>

        <div class="text-xl font-semibold text-primary-600">
            {{ $this->getWeeklyHolidayLabels() }}
        </div>
    </x-filament::section>
</x-filament-panels::page>

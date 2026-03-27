<?php

namespace Database\Factories;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Patient>
 */
class PatientFactory extends Factory
{
    protected array $firstNamesMale = [
        'أحمد', 'محمد', 'عمر', 'عبدالله', 'يوسف', 'خالد', 'حسن', 'محمود',
    ];

    protected array $firstNamesFemale = [
        'رنا', 'سارة', 'ريم', 'لينا', 'نور', 'هبة', 'ميس', 'بتول',
    ];

    protected array $fatherNames = [
        'علي', 'حسن', 'إبراهيم', 'مصطفى', 'عبدالقادر', 'نزار', 'سليم', 'فؤاد',
    ];

    protected array $lastNames = [
        'الحمصي', 'السالم', 'الرفاعي', 'الخطيب', 'العلي', 'المحمود',
        'اليوسف', 'الشيخ', 'الناصر', 'الحسين',
    ];

    public function definition(): array
    {
        $arabicFaker = \Faker\Factory::create('ar_SA');

        $gender = $this->faker->randomElement(['male', 'female']);
        $firstName = $gender === 'male'
            ? $arabicFaker->randomElement($this->firstNamesMale)
            : $arabicFaker->randomElement($this->firstNamesFemale);
        $fatherName = $arabicFaker->randomElement($this->fatherNames);
        $lastName = $arabicFaker->randomElement($this->lastNames);

        return [
            'first_name' => $firstName,
            'father_name' => $fatherName,
            'last_name' => $lastName,
            'full_name' => "{$firstName} {$fatherName} {$lastName}",
            'national_id' => $this->faker->unique()->numerify('###########'),
            'mobile' => '09' . $this->faker->numerify('########'),
            'gender' => $gender,
            'birth_date' => $this->faker->dateTimeBetween('-80 years', '-18 years'),
            'address' => $arabicFaker->randomElement([
                'حمص - الوعر',
                'حمص - عكرمة',
                'حمص - الزهراء',
                'حمص - الخالدية',
                'حمص - كرم الشامي',
            ]),
            'notes' => $this->faker->optional(0.4)->randomElement([
                'مراجع للمرة الأولى',
                'يوجد تقرير سابق',
                'يلزم متابعة خلال أسبوع',
                'تم التواصل مع ذويه',
            ]),
        ];
    }
}

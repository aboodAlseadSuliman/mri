<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    protected array $firstNames = [
        'أحمد', 'محمد', 'عمر', 'خالد', 'حسام', 'محمود', 'سامر', 'أنس',
        'نور', 'هبة', 'رنا', 'سارة', 'لينا', 'ريم', 'ميس', 'بتول',
    ];

    protected array $lastNames = [
        'المصري', 'الحمصي', 'السالم', 'اليوسف', 'الشيخ', 'الرفاعي',
        'البدوي', 'الخطيب', 'الحسن', 'الناصر', 'العلي', 'الحمود',
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake('ar_SA')->randomElement($this->firstNames) . ' ' . fake('ar_SA')->randomElement($this->lastNames);

        return [
            'name' => $name,
            'username' => fake()->unique()->userName(),
            'email' => fake()->unique()->userName() . '@mri.local',
            'phone' => '09' . fake()->numerify('########'),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => fake()->randomElement(['nurse', 'nurse', 'nurse', 'archive']),
            'is_active' => fake()->boolean(90),
            'last_login_at' => fake()->optional(0.8)->dateTimeBetween('-10 days', 'now'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}

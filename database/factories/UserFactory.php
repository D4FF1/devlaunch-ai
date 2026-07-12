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

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $firstName = fake()->firstName();
        $lastName = fake()->lastName();
        $occupations = ['Full Stack Developer', 'Frontend Engineer', 'Backend Developer', 'DevOps Engineer', 'AI Engineer', 'Mobile Developer'];
        $statuses = ['available', 'open_to_opportunities', 'unavailable', 'freelance'];

        return [
            'name' => "{$firstName} {$lastName}",
            'username' => strtolower("{$firstName}{$lastName}" . fake()->numberBetween(100, 999)),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'bio' => fake()->sentence(10),
            'avatar' => null,
            'banner' => null,
            'github_url' => "https://github.com/" . strtolower(fake()->userName()),
            'linkedin_url' => "https://linkedin.com/in/" . strtolower(fake()->userName()),
            'twitter_url' => "https://twitter.com/" . strtolower(fake()->userName()),
            'website_url' => fake()->url(),
            'location' => fake()->city() . ", " . fake()->country(),
            'company' => fake()->company(),
            'occupation' => fake()->randomElement($occupations),
            'availability_status' => fake()->randomElement($statuses),
            'skills' => ['Laravel', 'React', 'Vue.js', 'TypeScript', 'Python', 'Node.js'],
            'tech_stack' => ['Laravel', 'React', 'Tailwind CSS', 'PostgreSQL', 'Docker'],
            'theme_preference' => 'dark',
            'accent_color' => 'primary',
            'language' => 'en',
            'timezone' => 'UTC',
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

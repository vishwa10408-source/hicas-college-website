<?php

namespace Database\Factories;

use App\Models\Enquiry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Test enquiries (used by the automated tests only, never seeded into the real database).
 *
 * @extends Factory<Enquiry>
 */
class EnquiryFactory extends Factory
{
    public function definition(): array
    {
        $email = fake()->unique()->safeEmail();
        $subject = fake()->sentence(4);
        $message = fake()->paragraph();

        return [
            'name' => fake()->name(),
            'email' => $email,
            'phone' => fake()->optional()->numerify('+91 98### #####'),
            'subject' => $subject,
            'message' => $message,
            'fingerprint' => Enquiry::fingerprintOf($email, $subject, $message),
            'ip_address' => fake()->ipv4(),
        ];
    }

    public function read(): static
    {
        return $this->state(fn () => ['read_at' => now()]);
    }
}

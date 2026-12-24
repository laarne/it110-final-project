<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class OwnerSeeder extends Seeder
{
    public function run(): void
    {
        $owner = config('portfolio.owner');

        if (blank($owner['email']) || blank($owner['password'])) {
            throw new RuntimeException('Set OWNER_EMAIL and OWNER_PASSWORD in .env before seeding.');
        }

        // forceFill is needed because is_owner is not in the User model's
        // Fillable list, so a registration form can never set it.
        User::firstOrNew(['email' => $owner['email']])
            ->forceFill([
                'name' => $owner['name'],
                'password' => $owner['password'],
                'is_owner' => true,
            ])
            ->save();
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoUserSeeder extends Seeder
{
    /**
     * One demo account per role. Safe to run many times: an existing account
     * gets its role, password and verification reset instead of causing an error.
     *
     * Password for all three accounts: "password"
     */
    public function run(): void
    {
        $accounts = [
            ['Test User', 'test@example.com', 'admin'],
            ['Lina Librarian', 'librarian@example.com', 'librarian'],
            ['Sam Student', 'student@example.com', 'student'],
        ];

        foreach ($accounts as [$name, $email, $role]) {
            $user = User::where('email', $email)->first();

            if (! $user) {
                // The UserFactory automatically creates a team
                $user = User::factory()->create([
                    'name' => $name,
                    'email' => $email,
                    'role' => $role,
                ]);

                // Force the team to have a static, predictable URL
                $team = $user->currentTeam;
                $slug = Str::slug($email . '-team'); // e.g., test@example.com -> test-example-com-team
                
                $team->update([
                    'name' => $name . "'s Team",
                    'slug' => $slug,
                ]);
            } else {
                $user->forceFill([
                    'role' => $role,
                    'password' => 'password',
                    'email_verified_at' => now(),
                ])->save();
            }
        }
    }
}
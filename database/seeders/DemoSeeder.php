<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\ClientProfile;
use App\Models\ProviderProfile;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // ── Clients de démo ───────────────────────────────
        $clients = [
            ['name' => 'Sarah Martin',   'email' => 'sarah@demo.ma'],
            ['name' => 'Ahmed Benali',   'email' => 'ahmed@demo.ma'],
            ['name' => 'Fatima Zahra',   'email' => 'fatima@demo.ma'],
        ];

        foreach ($clients as $c) {
            $user = User::updateOrCreate(['email' => $c['email']], [
                'name'              => $c['name'],
                'password'          => bcrypt('Demo@1234'),
                'role'              => 'client',
                'email_verified_at' => now(),
                'is_active'         => true,
            ]);
            ClientProfile::updateOrCreate(['user_id' => $user->id], [
                'city' => 'Casablanca',
            ]);
        }

        // ── Providers de démo ─────────────────────────────
        $providers = [
            [
                'name'     => 'Studio Photo Elite',
                'email'    => 'photo@demo.ma',
                'business' => 'Studio Photo Elite',
                'city'     => 'Casablanca',
                'bio'      => 'Professional wedding and event photography with 10 years experience.',
                'category' => 'Photography',
                'service'  => 'Wedding Photography Package',
                'price'    => 3500,
            ],
            [
                'name'     => 'DJ Karim Mix',
                'email'    => 'dj@demo.ma',
                'business' => 'DJ Karim Mix',
                'city'     => 'Rabat',
                'bio'      => 'Professional DJ for weddings, birthdays and corporate events.',
                'category' => 'DJ',
                'service'  => 'DJ Set 6 Hours',
                'price'    => 2000,
            ],
            [
                'name'     => 'Traiteur Al Baraka',
                'email'    => 'traiteur@demo.ma',
                'business' => 'Traiteur Al Baraka',
                'city'     => 'Marrakech',
                'bio'      => 'Authentic Moroccan and international catering services.',
                'category' => 'Catering',
                'service'  => 'Full Event Catering (per person)',
                'price'    => 150,
            ],
            [
                'name'     => 'Déco Events Pro',
                'email'    => 'deco@demo.ma',
                'business' => 'Déco Events Pro',
                'city'     => 'Casablanca',
                'bio'      => 'Creative event decoration for all occasions.',
                'category' => 'Decoration',
                'service'  => 'Full Event Decoration',
                'price'    => 4000,
            ],
        ];

        foreach ($providers as $p) {
            $user = User::updateOrCreate(['email' => $p['email']], [
                'name'              => $p['name'],
                'password'          => bcrypt('Demo@1234'),
                'role'              => 'provider',
                'email_verified_at' => now(),
                'is_active'         => true,
            ]);

            $profile = ProviderProfile::updateOrCreate(['user_id' => $user->id], [
                'business_name' => $p['business'],
                'city'          => $p['city'],
                'bio'           => $p['bio'],
                'status'        => 'verified',
                'rating_avg'    => rand(40, 50) / 10,
                'review_count'  => rand(5, 50),
            ]);

            // Trouver la catégorie
            $category = Category::where('name', 'LIKE', '%' . $p['category'] . '%')
                ->first();

            if ($category && $profile) {
                Service::updateOrCreate(
                    ['provider_profile_id' => $profile->id, 'title' => $p['service']],
                    [
                        'category_id'         => $category->id,
                        'description'         => $p['bio'],
                        'price'               => $p['price'],
                        'pricing_type'        => 'fixed',
                        'cancellation_policy' => 'Free cancellation up to 7 days before the event.',
                        'is_active'           => true,
                    ]
                );
            }
        }

        $this->command->info('✅ Demo data seeded successfully!');
        $this->command->info('Clients: sarah@demo.ma, ahmed@demo.ma, fatima@demo.ma');
        $this->command->info('Providers: photo@demo.ma, dj@demo.ma, traiteur@demo.ma, deco@demo.ma');
        $this->command->info('Password for all: Demo@1234');
    }
}
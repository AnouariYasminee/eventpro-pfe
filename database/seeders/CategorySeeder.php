<?php
namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Wedding',        'icon' => '💍', 'description' => 'Wedding planning and services'],
            ['name' => 'Birthday',        'icon' => '🎂', 'description' => 'Birthday party services'],
            ['name' => 'Graduation',      'icon' => '🎓', 'description' => 'Graduation celebration services'],
            ['name' => 'Business Event',  'icon' => '💼', 'description' => 'Corporate and business events'],
            ['name' => 'Engagement',      'icon' => '💒', 'description' => 'Engagement ceremony services'],
            ['name' => 'Music Party',     'icon' => '🎵', 'description' => 'Music and DJ services'],
            ['name' => 'Private Event',   'icon' => '🎉', 'description' => 'Private celebrations'],
            ['name' => 'Conference',      'icon' => '🎤', 'description' => 'Conference and seminar services'],
        ];

        foreach ($categories as $index => $cat) {
            Category::updateOrCreate(
                ['slug' => Str::slug($cat['name'])],
                [
                    'name'        => $cat['name'],
                    'description' => $cat['description'],
                    'icon'        => $cat['icon'],
                    'sort_order'  => $index + 1,
                    'is_active'   => true,
                ]
            );
        }
    }
}
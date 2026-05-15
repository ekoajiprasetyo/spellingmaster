<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use App\Models\Word;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * SampleDataSeeder
 * ─────────────────────────────────────────────────────────────────────────
 * Seeds the database with:
 *  • 1 admin user (for Filament login)
 *  • 4 categories  (Animals, Science, Sports, Nature)
 *  • ~40 sample words across categories (marked pending — generate audio from admin)
 *
 * Run: php artisan db:seed --class=SampleDataSeeder
 */
class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin user ────────────────────────────────────────────────
        if (! User::where('email', 'admin@spellmaster.test')->exists()) {
            User::create([
                'name'     => 'SpellMaster Admin',
                'email'    => 'admin@spellmaster.test',
                'password' => Hash::make('password'),
            ]);
            $this->command->info('Admin user created: admin@spellmaster.test / password');
        }

        // ── Categories ────────────────────────────────────────────────
        $categories = [
            ['name' => 'Animals',  'color' => '#00F5D4', 'description' => 'Common and exotic animals'],
            ['name' => 'Science',  'color' => '#A78BFA', 'description' => 'Scientific terms and concepts'],
            ['name' => 'Sports',   'color' => '#FFB830', 'description' => 'Sports and athletic terminology'],
            ['name' => 'Nature',   'color' => '#34D399', 'description' => 'Plants, weather, and environment'],
        ];

        $categoryMap = [];
        foreach ($categories as $data) {
            $cat = Category::firstOrCreate(['name' => $data['name']], [
                'color'       => $data['color'],
                'description' => $data['description'],
                'is_active'   => true,
            ]);
            $categoryMap[$data['name']] = $cat->id;
        }

        // ── Words ─────────────────────────────────────────────────────
        $words = [
            // Animals — easy
            ['word' => 'elephant', 'category' => 'Animals', 'difficulty' => 'easy',
             'definition' => 'A large mammal with a trunk, large ears, and tusks.'],
            ['word' => 'penguin', 'category' => 'Animals', 'difficulty' => 'easy',
             'definition' => 'A flightless bird that lives in the Southern Hemisphere.'],
            ['word' => 'dolphin', 'category' => 'Animals', 'difficulty' => 'easy',
             'definition' => 'A highly intelligent marine mammal.'],
            ['word' => 'giraffe', 'category' => 'Animals', 'difficulty' => 'easy',
             'definition' => 'The tallest living terrestrial animal, known for its long neck.'],
            ['word' => 'kangaroo', 'category' => 'Animals', 'difficulty' => 'medium',
             'definition' => 'A marsupial native to Australia known for its powerful hind legs.'],

            // Animals — medium
            ['word' => 'chameleon', 'category' => 'Animals', 'difficulty' => 'medium',
             'definition' => 'A lizard known for its ability to change skin color.'],
            ['word' => 'chimpanzee', 'category' => 'Animals', 'difficulty' => 'medium',
             'definition' => 'A great ape native to sub-Saharan Africa.'],
            ['word' => 'crocodile', 'category' => 'Animals', 'difficulty' => 'medium',
             'definition' => 'A large reptile that lives in tropical rivers and lakes.'],

            // Animals — hard
            ['word' => 'rhinoceros', 'category' => 'Animals', 'difficulty' => 'hard',
             'definition' => 'A large, thick-skinned mammal with one or two horns.'],
            ['word' => 'hippopotamus', 'category' => 'Animals', 'difficulty' => 'hard',
             'definition' => 'A large semi-aquatic mammal native to Africa.'],

            // Science — easy
            ['word' => 'gravity', 'category' => 'Science', 'difficulty' => 'easy',
             'definition' => 'The force that attracts objects toward each other.'],
            ['word' => 'energy', 'category' => 'Science', 'difficulty' => 'easy',
             'definition' => 'The capacity to do work or cause change.'],
            ['word' => 'oxygen', 'category' => 'Science', 'difficulty' => 'easy',
             'definition' => 'A colorless gas essential for breathing and combustion.'],
            ['word' => 'molecule', 'category' => 'Science', 'difficulty' => 'medium',
             'definition' => 'The smallest unit of a substance that retains its chemical properties.'],
            ['word' => 'velocity', 'category' => 'Science', 'difficulty' => 'medium',
             'definition' => 'The speed of something in a given direction.'],

            // Science — medium/hard
            ['word' => 'photosynthesis', 'category' => 'Science', 'difficulty' => 'hard',
             'definition' => 'The process by which plants use sunlight to produce food.'],
            ['word' => 'chromosome', 'category' => 'Science', 'difficulty' => 'hard',
             'definition' => 'A threadlike structure carrying genetic information.'],
            ['word' => 'equilibrium', 'category' => 'Science', 'difficulty' => 'hard',
             'definition' => 'A state of balance between opposing forces.'],

            // Sports — easy/medium
            ['word' => 'athlete', 'category' => 'Sports', 'difficulty' => 'easy',
             'definition' => 'A person who is trained in sports or physical activities.'],
            ['word' => 'tournament', 'category' => 'Sports', 'difficulty' => 'medium',
             'definition' => 'A series of contests between competitors.'],
            ['word' => 'champion', 'category' => 'Sports', 'difficulty' => 'easy',
             'definition' => 'A person who has won a competition.'],
            ['word' => 'gymnasium', 'category' => 'Sports', 'difficulty' => 'medium',
             'definition' => 'A room or building equipped for gymnastics and sports.'],
            ['word' => 'marathon', 'category' => 'Sports', 'difficulty' => 'medium',
             'definition' => 'A long-distance running race of approximately 42 km.'],
            ['word' => 'consecutive', 'category' => 'Sports', 'difficulty' => 'hard',
             'definition' => 'Following each other without interruption.'],

            // Nature — easy/medium
            ['word' => 'hurricane', 'category' => 'Nature', 'difficulty' => 'medium',
             'definition' => 'A severe tropical storm with strong winds.'],
            ['word' => 'volcano', 'category' => 'Nature', 'difficulty' => 'easy',
             'definition' => 'A mountain with an opening through which lava erupts.'],
            ['word' => 'glacier', 'category' => 'Nature', 'difficulty' => 'medium',
             'definition' => 'A large body of ice that moves slowly.'],
            ['word' => 'ecosystem', 'category' => 'Nature', 'difficulty' => 'medium',
             'definition' => 'A community of living organisms in their environment.'],
            ['word' => 'atmosphere', 'category' => 'Nature', 'difficulty' => 'medium',
             'definition' => 'The layer of gases surrounding the Earth.'],
            ['word' => 'biodiversity', 'category' => 'Nature', 'difficulty' => 'hard',
             'definition' => 'The variety of plant and animal life in a particular habitat.'],
        ];

        $created = 0;
        foreach ($words as $data) {
            $catId = $categoryMap[$data['category']] ?? null;
            if (! $catId) continue;

            if (Word::where('word', $data['word'])->exists()) continue;

            Word::create([
                'category_id' => $catId,
                'word'        => $data['word'],
                'difficulty'  => $data['difficulty'],
                'definition'  => $data['definition'],
                'audio_path'  => null,
                'audio_status'=> 'pending',
                'is_published'=> false,
            ]);
            $created++;
        }

        $this->command->info("Created {$created} sample words.");
        $this->command->warn('Remember to generate audio in Admin → Words → Generate Audio, then the words will be playable.');
    }
}

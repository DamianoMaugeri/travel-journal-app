<?php

namespace Database\Seeders;

use App\Models\Mood;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $moods = ['positive', 'neutral', 'negative'];

        foreach ($moods as $mood) {
            Mood::firstOrCreate(['name' => $mood]);
        }
    }
}

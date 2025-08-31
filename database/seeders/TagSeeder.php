<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
            $tags = [
            'spiaggia',
            'montagna',
            'città',
            'culturale',
            'avventura',
            'relax',
            'food',
            'natura',
            'shopping',
            'discoteca',
            'hiking',
            'museum',
            'roadtrip',
            'famiglia',
            'romantico',
            'trekking',
            'fiume',
            'lago',
            'diving',
            'vela',
            'bici',
        ];

        foreach ($tags as $tag) {
            Tag::firstOrCreate(['name' => $tag]);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            'urgent',
            'en-cours',
            'bug',
            'feature',
            'révision',
            'lab',
            'script',
            'pentest',
            'réseau',
            'web',
        ];

        foreach ($tags as $name) {
            Tag::create(['name' => $name]);
        }
    }
}

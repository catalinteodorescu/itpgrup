<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        Announcement::updateOrCreate(
            ['title' => 'Program normal de funcționare'],
            [
                'body' => 'Toate stațiile funcționează după programul afișat.',
                'type' => Announcement::TYPE_INFO,
                'link_url' => null,
                'link_text' => null,
                'starts_at' => now()->subDay(),
                'ends_at' => null, // rămâne activ până e dezactivat manual din admin
            ]
        );
    }
}

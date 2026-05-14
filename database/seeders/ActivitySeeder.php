<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Activity;

class ActivitySeeder extends Seeder
{
    public function run()
    {
        Activity::create([
            'name' => 'Youth Worship Night',
            'description' => 'A night of praise, worship, and fellowship.',
            'location' => 'Church Hall',
            'date' => '2026-05-10'
        ]);

        Activity::create([
            'name' => 'Bible Study Session',
            'description' => 'Weekly Bible sharing and reflection.',
            'location' => 'Room 2',
            'date' => '2026-05-12'
        ]);

        Activity::create([
            'name' => 'Outreach Program',
            'description' => 'Community outreach and feeding program.',
            'location' => 'Barangay Center',
            'date' => '2026-05-15'
        ]);

        Activity::create([
            'name' => 'Youth Sports Fest',
            'description' => 'Basketball and volleyball games for youth.',
            'location' => 'Covered Court',
            'date' => '2026-05-20'
        ]);

        Activity::create([
            'name' => 'Leadership Training',
            'description' => 'Training for youth leaders and volunteers.',
            'location' => 'Conference Room',
            'date' => '2026-05-25'
        ]);
    }
}

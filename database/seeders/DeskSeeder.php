<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\StudyCircle::query()->updateOrCreate(
            ['circle_name' => 'Circle 1'],
            [
                'circle_name' => 'Circle 1',
                'chapter_ref' => 'Chapter 1',
                'meets_on' => '2026-12-02',
                'host_name' => 'Host 1',
                'next_bringer' => 'Brings next passage 1',
                'level' => 'new',
                'question' => 'Notes for opening question on record 1.'
            ]
        );
        \App\Models\StudyCircle::query()->updateOrCreate(
            ['circle_name' => 'Circle 2'],
            [
                'circle_name' => 'Circle 2',
                'chapter_ref' => 'Chapter 2',
                'meets_on' => '2026-12-03',
                'host_name' => 'Host 2',
                'next_bringer' => 'Brings next passage 2',
                'level' => 'steady',
                'question' => 'Notes for opening question on record 2.'
            ]
        );
        \App\Models\StudyCircle::query()->updateOrCreate(
            ['circle_name' => 'Circle 3'],
            [
                'circle_name' => 'Circle 3',
                'chapter_ref' => 'Chapter 3',
                'meets_on' => '2026-12-04',
                'host_name' => 'Host 3',
                'next_bringer' => 'Brings next passage 3',
                'level' => 'teachers',
                'question' => 'Notes for opening question on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Circleword Ministry',
                'reach' => 'desk1@bible-study-group.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'deacon',
                'place_name' => 'Circleword Ministry',
                'reach' => 'desk2@bible-study-group.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'elder',
                'place_name' => 'Circleword Ministry',
                'reach' => 'desk3@bible-study-group.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
    }
}

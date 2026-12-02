<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\HourSheet::query()->updateOrCreate(
            ['sheet_label' => 'Sheet 1'],
            [
                'sheet_label' => 'Sheet 1',
                'for_date' => '2026-12-02',
                'tradition' => 'Tradition 1',
                'method_name' => 'Method or city 1',
                'hours_text' => 'Hours 1',
                'verified' => true,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\HourSheet::query()->updateOrCreate(
            ['sheet_label' => 'Sheet 2'],
            [
                'sheet_label' => 'Sheet 2',
                'for_date' => '2026-12-03',
                'tradition' => 'Tradition 2',
                'method_name' => 'Method or city 2',
                'hours_text' => 'Hours 2',
                'verified' => false,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\HourSheet::query()->updateOrCreate(
            ['sheet_label' => 'Sheet 3'],
            [
                'sheet_label' => 'Sheet 3',
                'for_date' => '2026-12-04',
                'tradition' => 'Tradition 3',
                'method_name' => 'Method or city 3',
                'hours_text' => 'Hours 3',
                'verified' => true,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Manyhours Community',
                'reach' => 'desk1@prayer-times-multi-faith.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Multi-faith desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'guide',
                'place_name' => 'Manyhours Community',
                'reach' => 'desk2@prayer-times-multi-faith.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Multi-faith desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'host',
                'place_name' => 'Manyhours Community',
                'reach' => 'desk3@prayer-times-multi-faith.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Multi-faith desk.',
            ]
        );
    }
}

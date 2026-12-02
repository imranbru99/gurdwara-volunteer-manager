<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\GuruShift::query()->updateOrCreate(
            ['volunteer' => 'Sevadar 1'],
            [
                'volunteer' => 'Sevadar 1',
                'shift_on' => '2026-12-02',
                'duty' => 'langar',
                'gurdwara_name' => 'Gurdwara 1',
                'confirmed' => true,
                'hours' => 3,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\GuruShift::query()->updateOrCreate(
            ['volunteer' => 'Sevadar 2'],
            [
                'volunteer' => 'Sevadar 2',
                'shift_on' => '2026-12-03',
                'duty' => 'shoes',
                'gurdwara_name' => 'Gurdwara 2',
                'confirmed' => false,
                'hours' => 7,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\GuruShift::query()->updateOrCreate(
            ['volunteer' => 'Sevadar 3'],
            [
                'volunteer' => 'Sevadar 3',
                'shift_on' => '2026-12-04',
                'duty' => 'divan',
                'gurdwara_name' => 'Gurdwara 3',
                'confirmed' => true,
                'hours' => 11,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Guruseva Gurdwara',
                'reach' => 'desk1@gurdwara-volunteer-manager.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'granthi',
                'place_name' => 'Guruseva Gurdwara',
                'reach' => 'desk2@gurdwara-volunteer-manager.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'sevadar',
                'place_name' => 'Guruseva Gurdwara',
                'reach' => 'desk3@gurdwara-volunteer-manager.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
    }
}

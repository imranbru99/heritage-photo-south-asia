<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Boishakh greeting'],
            [
                'title' => 'Boishakh greeting',
                'happened_on' => 'শুভ নববর্ষ',
                'place' => 'Bengali',
                'summary' => 'Shubho noboborsho. Said at Pohela Boishakh.',
                'practice' => 'Script and sound both belong on the card.',
                'source' => 'Everyday Bengali',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Shoes and the shrine'],
            [
                'title' => 'Shoes and the shrine',
                'happened_on' => 'A visit',
                'place' => 'Temples, gurdwaras, mosques',
                'summary' => 'Shoes come off. Heads are covered in a gurdwara and a mosque. A Hindu temple\'s rule is on the door.',
                'practice' => 'Read the door of the building you are actually entering.',
                'source' => 'Place rules',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Saat phere and a nikah'],
            [
                'title' => 'Saat phere and a nikah',
                'happened_on' => 'Not the same wedding',
                'place' => 'South Asia',
                'summary' => 'Seven steps around a fire are a Hindu rite. A nikah is a Muslim contract. Anand Karaj is Sikh. They do not combine because the guest list does.',
                'practice' => 'Store the rite the couple named.',
                'source' => 'Wedding custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Shraddha'],
            [
                'title' => 'Shraddha',
                'happened_on' => 'For the dead',
                'place' => 'Hindu families',
                'summary' => 'Offerings for ancestors on a tithi. The priest and the rice are the family\'s.',
                'practice' => 'The date comes from a panchang, not from this app\'s default city.',
                'source' => 'drikpanchang.com panchang for New Delhi, 2026; a local panchang can differ by a day',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Alpana and kolam'],
            [
                'title' => 'Alpana and kolam',
                'happened_on' => 'Drawn at dawn',
                'place' => 'Bengal and Tamil homes',
                'summary' => 'Rice-flour drawings at the door. The motif is regional.',
                'practice' => 'Use powder on the ground, not paint on a neighbour\'s step.',
                'source' => 'House craft',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Bharatanatyam and Kathak'],
            [
                'title' => 'Bharatanatyam and Kathak',
                'happened_on' => 'Two stages',
                'place' => 'Tamil Nadu and the north',
                'summary' => 'Bharatanatyam is a temple-descended solo form. Kathak is a storytelling form with a different spine.',
                'practice' => 'Name the form and the teacher. Do not call both belly dance.',
                'source' => 'Dance lineages',
            ]
        );
    }
}

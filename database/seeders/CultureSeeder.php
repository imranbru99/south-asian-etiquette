<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Ugadi and Gudi Padwa'],
            [
                'title' => 'Ugadi and Gudi Padwa',
                'happened_on' => '19 March 2026',
                'place' => 'Deccan and Maharashtra',
                'summary' => 'The new year for several lunar calendars, listed together on 19 March and not identical in rite.',
                'practice' => 'Say which calendar the family reads.',
                'source' => 'drikpanchang.com panchang for New Delhi, 2026; a local panchang can differ by a day',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Pohela Boishakh'],
            [
                'title' => 'Pohela Boishakh',
                'happened_on' => '15 April 2026',
                'place' => 'Bengal and Bangladesh',
                'summary' => 'Bengali new year 1433. The sankranti moment falls on the 14th. Assam keeps the same sun as Bohag Bihu under another name.',
                'practice' => 'Wear the red-and-white a family actually wears. Do not call it Diwali.',
                'source' => 'drikpanchang.com panchang for New Delhi, 2026; a local panchang can differ by a day',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Puthandu and Vishu'],
            [
                'title' => 'Puthandu and Vishu',
                'happened_on' => '14 April 2026',
                'place' => 'Tamil Nadu and Kerala',
                'summary' => 'Tamil and Malayalam new years on the same solar day, with different tables: the kani viewing in Kerala, the mango-leaf toranam in Tamil homes.',
                'practice' => 'Do not merge the menus.',
                'source' => 'drikpanchang.com panchang for New Delhi, 2026; a local panchang can differ by a day',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Durga Puja'],
            [
                'title' => 'Durga Puja',
                'happened_on' => '16–21 October 2026',
                'place' => 'Bengal',
                'summary' => 'Shashthi on the 16th through the Bengal visarjan on the 21st, in the New Delhi listing of the Bengal calendar.',
                'practice' => 'The pandal is a neighbourhood. Vijaya is the greeting after the immersion.',
                'source' => 'drikpanchang.com panchang for New Delhi, 2026; a local panchang can differ by a day',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Diwali'],
            [
                'title' => 'Diwali',
                'happened_on' => '8 November 2026',
                'place' => 'India and the diaspora',
                'summary' => 'Lakshmi puja on Sunday 8 November in the New Delhi panchang. Dhanteras is the 6th. Chhoti Diwali is the 7th. Kali Puja is the same night in Bengal.',
                'practice' => 'Oil lamps, not a single national firework law. Check the city\'s ban.',
                'source' => 'drikpanchang.com panchang for New Delhi, 2026; a local panchang can differ by a day',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Rosogolla and sandesh'],
            [
                'title' => 'Rosogolla and sandesh',
                'happened_on' => 'A Bengali table',
                'place' => 'West Bengal and Bangladesh',
                'summary' => 'Chhana sweets. The syrup and the mould differ by shop.',
                'practice' => 'Name the city of the sweet. A Kolkata rosogolla is not a Bangladeshi one by default.',
                'source' => 'Food custom',
            ]
        );
    }
}

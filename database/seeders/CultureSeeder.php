<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'St Lucia'],
            [
                'title' => 'St Lucia',
                'happened_on' => '13 December',
                'place' => 'Sweden',
                'summary' => 'A procession of white gowns and candles, often a school event, saffron buns after.',
                'practice' => 'Candles and children\'s hair need an adult. Battery candles are what many schools now use.',
                'source' => 'Swedish custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Befana'],
            [
                'title' => 'Befana',
                'happened_on' => '6 January',
                'place' => 'Italy',
                'summary' => 'An old woman brings sweets to children on Epiphany.',
                'practice' => 'This is Italian. It is not Santa Claus with a new name.',
                'source' => 'Italian custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Día de Reyes'],
            [
                'title' => 'Día de Reyes',
                'happened_on' => '6 January',
                'place' => 'Spain and parts of Latin America',
                'summary' => 'The Three Kings bring the gifts. A rosca cake is shared.',
                'practice' => 'In Spain the parade is on the 5th in many cities.',
                'source' => 'Spanish custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'You are a guest'],
            [
                'title' => 'You are a guest',
                'happened_on' => 'A village feast',
                'place' => 'Europe',
                'summary' => 'A feast has a table plan. Moving a chair can insult a grandparent.',
                'practice' => 'Sit where you are put.',
                'source' => 'Table custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'All Saints and All Souls'],
            [
                'title' => 'All Saints and All Souls',
                'happened_on' => '1 and 2 November',
                'place' => 'Catholic Europe',
                'summary' => 'Graves are visited and candles lit. Poland\'s roads to the cemetery fill on the 1st.',
                'practice' => 'Name the country. The theology is the church\'s, not this desk\'s.',
                'source' => 'Church calendar',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Christmas is not one day'],
            [
                'title' => 'Christmas is not one day',
                'happened_on' => '24, 25, or 7 January',
                'place' => 'Europe',
                'summary' => 'Many Orthodox churches keep Christmas on 7 January. Western churches keep 25 December. Some families do both.',
                'practice' => 'Ask which morning the gifts are for.',
                'source' => 'Church calendars',
            ]
        );
    }
}

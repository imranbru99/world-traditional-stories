<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Ask which calendar'],
            [
                'title' => 'Ask which calendar',
                'happened_on' => 'Before you send a greeting',
                'place' => 'A mixed city',
                'summary' => 'A colleague may keep Diwali, Eid, Christmas, or none. The office party is not their feast.',
                'practice' => 'Ask. Then write the date they gave you.',
                'source' => 'Workplace custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Food you do not push'],
            [
                'title' => 'Food you do not push',
                'happened_on' => 'A shared table',
                'place' => 'Anywhere',
                'summary' => 'Pork, beef, alcohol, onion, and fasting days remove foods for reasons you may not see.',
                'practice' => 'Label the dish. Do not insist.',
                'source' => 'Table custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Photographs of prayer'],
            [
                'title' => 'Photographs of prayer',
                'happened_on' => 'A guest\'s camera',
                'place' => 'Anywhere',
                'summary' => 'A bowed head is not content.',
                'practice' => 'Put the camera down unless someone asked you to record.',
                'source' => 'Visitor ethics',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Hello is local'],
            [
                'title' => 'Hello is local',
                'happened_on' => 'One word, one language',
                'place' => 'A language exchange',
                'summary' => 'Ni hao, kia ora, salam, and hola do not make a person multilingual.',
                'practice' => 'Learn the reply as well as the greeting.',
                'source' => 'Everyday speech',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A feast has a fast beside it'],
            [
                'title' => 'A feast has a fast beside it',
                'happened_on' => 'The same week',
                'place' => 'A global kitchen',
                'summary' => 'Eid follows a fast. Carnival precedes a fast. Diwali is not a fast. The calendar has to say which.',
                'practice' => 'Do not print one \'world feast\' menu.',
                'source' => 'Festival food',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'What the law requires'],
            [
                'title' => 'What the law requires',
                'happened_on' => 'The country of the wedding',
                'place' => 'Global',
                'summary' => 'A religious rite may not be the legal marriage. The civil paper is the state\'s.',
                'practice' => 'This app does not give legal advice. It stores what the couple says the day is.',
                'source' => 'Civil custom',
            ]
        );
    }
}

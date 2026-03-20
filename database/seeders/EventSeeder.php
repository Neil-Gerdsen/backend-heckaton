<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Event;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Event::create([
            'title' => 'Laravel Conference 2026',
            'description' => 'De grootste Laravel conferentie met sprekers uit de hele wereld. Leer van experts, network met collega\'s, en ontdek de nieuwste trends in Laravel development.',
            'location' => 'Amsterdam, Convention Center',
            'event_date' => now()->addDays(30),
            'max_attendees' => 500,
        ]);

        Event::create([
            'title' => 'Web Development Masterclass',
            'description' => 'Een interactief seminar over moderne web development technieken. Behandelt Frontend, Backend, en Performance optimization met praktische exercises.',
            'location' => 'Rotterdam, Tech Hub',
            'event_date' => now()->addDays(15),
            'max_attendees' => 100,
        ]);

        Event::create([
            'title' => 'PHP Meetup',
            'description' => 'Wekelijkse meetup voor PHP developers in de regio. Deel je kennis, bespreken interessante topics, en network met andere programmeurs.',
            'location' => 'Utrecht, Coworking Space',
            'event_date' => now()->addDays(7),
            'max_attendees' => 50,
        ]);

        Event::create([
            'title' => 'JavaScript Workshop',
            'description' => 'Hands-on workshop voor JavaScript enthusiasts. We gaan diep in op ES6+, async/await, en modern JavaScript patterns.',
            'location' => 'Eindhoven, Innovation Lab',
            'event_date' => now()->subDays(5),
            'max_attendees' => 75,
        ]);

        Event::create([
            'title' => 'Database Optimization Seminar',
            'description' => 'Leer hoe je je databases optimaal kunt configureren. Topics: indexering, query optimization, en replication strategies.',
            'location' => 'Den Haag, Business Center',
            'event_date' => now()->addDays(45),
            'max_attendees' => 120,
        ]);

        Event::create([
            'title' => 'DevOps & Docker Training',
            'description' => 'Complete training voor containerization met Docker en orchestration met Kubernetes. Inclusief hands-on labs en best practices.',
            'location' => 'Groningen, Tech Academy',
            'event_date' => now()->addDays(60),
            'max_attendees' => 80,
        ]);
    }
}

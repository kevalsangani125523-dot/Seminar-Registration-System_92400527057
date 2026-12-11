<?php

namespace Database\Seeders;

use App\Models\Registration;
use App\Models\Seminar;
use Illuminate\Database\Seeder;

class SeminarSeeder extends Seeder
{
    public function run(): void
    {
        $seminars = [
            [
                'title' => 'Introduction to Laravel 13',
                'speaker' => 'Dr. Asha Mehta',
                'venue' => 'Auditorium A',
                'description' => 'Routing, Eloquent, Blade and the request lifecycle in a hands-on session.',
                'seminar_date' => now()->addDays(7)->setTime(10, 0),
                'capacity' => 100,
            ],
            [
                'title' => 'Cloud Computing Essentials',
                'speaker' => 'Prof. Rohan Shah',
                'venue' => 'Seminar Hall 2',
                'description' => 'An overview of IaaS, PaaS and SaaS with real deployment examples.',
                'seminar_date' => now()->addDays(14)->setTime(14, 30),
                'capacity' => 3,
            ],
            [
                'title' => 'Career Paths in Data Science',
                'speaker' => 'Ms. Kavya Nair',
                'venue' => 'Conference Room 1',
                'description' => null,
                'seminar_date' => now()->addDays(21)->setTime(11, 0),
                'capacity' => 50,
            ],
        ];

        foreach ($seminars as $data) {
            Seminar::create($data);
        }

        $people = [
            ['Riya Patel', 'riya@example.com', 'confirmed'],
            ['Arjun Verma', 'arjun@example.com', 'pending'],
            ['Neha Joshi', 'neha@example.com', 'confirmed'],
        ];

        $cloud = Seminar::where('title', 'Cloud Computing Essentials')->first();

        foreach ($people as [$name, $email, $status]) {
            Registration::create([
                'seminar_id' => $cloud->id,
                'name' => $name,
                'email' => $email,
                'phone' => '+91 98765 43210',
                'organization' => 'Marwadi University',
                'status' => $status,
            ]);
        }
    }
}

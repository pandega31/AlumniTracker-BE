<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\AlumniProfile;
use App\Models\CareerPath;
use App\Models\CareerStep;
use App\Models\ForumThread;
use App\Models\Job;
use App\Models\User;
use App\Models\Webinar;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class FrontendFeatureSeeder extends Seeder
{
    public function run(): void
    {
        $mentors = [
            ['name' => 'Sarah Chen', 'email' => 'sarah.chen@alumni-connect.test', 'company' => 'Google', 'position' => 'Senior Software Engineer', 'expertise' => 'Technology, React, Python, System Design', 'batch_year' => '2015'],
            ['name' => 'Michael Torres', 'email' => 'michael.torres@alumni-connect.test', 'company' => 'Meta', 'position' => 'Product Manager', 'expertise' => 'Technology, Product Strategy, Analytics, Leadership', 'batch_year' => '2013'],
            ['name' => 'Emily Park', 'email' => 'emily.park@alumni-connect.test', 'company' => 'Netflix', 'position' => 'Data Scientist', 'expertise' => 'Entertainment, Machine Learning, Statistics, Python', 'batch_year' => '2016'],
            ['name' => 'David Kim', 'email' => 'david.kim@alumni-connect.test', 'company' => 'Goldman Sachs', 'position' => 'Investment Analyst', 'expertise' => 'Finance, Financial Modeling, Valuation', 'batch_year' => '2014'],
            ['name' => 'Rachel Adams', 'email' => 'rachel.adams@alumni-connect.test', 'company' => 'Apple', 'position' => 'UX Design Lead', 'expertise' => 'Technology, UI/UX Design, Figma, User Research', 'batch_year' => '2012'],
            ['name' => 'James Wright', 'email' => 'james.wright@alumni-connect.test', 'company' => 'Nike', 'position' => 'Marketing Director', 'expertise' => 'Consumer Goods, Brand Strategy, Digital Marketing', 'batch_year' => '2011'],
        ];

        $alumniUsers = collect($mentors)->map(function (array $mentor): User {
            $user = User::query()->firstOrCreate(
                ['email' => $mentor['email']],
                [
                    'name' => $mentor['name'],
                    'password' => Hash::make('password'),
                    'role' => UserRole::Alumni->value,
                    'email_verified_at' => now(),
                ]
            );

            AlumniProfile::query()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'company' => $mentor['company'],
                    'position' => $mentor['position'],
                    'expertise' => $mentor['expertise'],
                    'batch_year' => $mentor['batch_year'],
                    'bio' => 'Open for mentoring and career guidance.',
                    'linkedin_url' => 'https://linkedin.com/in/' . Str::slug($mentor['name']),
                ]
            );

            return $user;
        });

        $jobRows = [
            ['title' => 'Software Engineer Intern', 'company' => 'Google', 'location' => 'Mountain View, CA', 'employment_type' => 'Internship', 'description' => 'Join our engineering team for a summer internship.'],
            ['title' => 'Junior Product Manager', 'company' => 'Meta', 'location' => 'Menlo Park, CA', 'employment_type' => 'Full-time', 'description' => 'Entry-level PM role for recent graduates.'],
            ['title' => 'Data Analyst', 'company' => 'Netflix', 'location' => 'Los Angeles, CA', 'employment_type' => 'Full-time', 'description' => 'Analyze viewing patterns and user behavior.'],
        ];

        foreach ($jobRows as $index => $row) {
            Job::query()->firstOrCreate(
                [
                    'alumni_id' => $alumniUsers[$index % $alumniUsers->count()]->id,
                    'title' => $row['title'],
                    'company' => $row['company'],
                ],
                [
                    'location' => $row['location'],
                    'employment_type' => $row['employment_type'],
                    'description' => $row['description'],
                    'is_active' => true,
                ]
            );
        }

        $webinarRows = [
            ['title' => 'Breaking Into Tech: A Panel Discussion', 'description' => 'Learn from industry professionals about starting your tech career.', 'starts_at' => now()->addDays(7), 'capacity' => 200],
            ['title' => 'From Campus to Corporate: Finance Edition', 'description' => 'Navigate the transition from university to Wall Street.', 'starts_at' => now()->addDays(10), 'capacity' => 150],
            ['title' => 'Design Thinking Workshop', 'description' => 'Hands-on workshop on design thinking methodology.', 'starts_at' => now()->addDays(12), 'capacity' => 100],
        ];

        foreach ($webinarRows as $index => $row) {
            Webinar::query()->firstOrCreate(
                ['slug' => Str::slug($row['title']) . '-seed'],
                [
                    'created_by' => $alumniUsers[$index % $alumniUsers->count()]->id,
                    'title' => $row['title'],
                    'description' => $row['description'],
                    'webinar_url' => 'https://meet.example.com/' . Str::lower(Str::random(8)),
                    'starts_at' => $row['starts_at'],
                    'ends_at' => (clone $row['starts_at'])->addHour(),
                    'location' => 'Online',
                    'capacity' => $row['capacity'],
                    'status' => 'published',
                ]
            );
        }

        foreach ($alumniUsers->take(3) as $alumni) {
            $path = CareerPath::query()->firstOrCreate(
                [
                    'user_id' => $alumni->id,
                    'title' => 'Career Journey ' . $alumni->name,
                ],
                ['description' => 'Step-by-step journey from campus to industry.']
            );

            CareerStep::query()->updateOrCreate(
                ['career_path_id' => $path->id, 'step_order' => 1],
                ['title' => 'Build Fundamentals', 'description' => 'Master core concepts first.']
            );
            CareerStep::query()->updateOrCreate(
                ['career_path_id' => $path->id, 'step_order' => 2],
                ['title' => 'Create Portfolio', 'description' => 'Showcase practical projects.']
            );
            CareerStep::query()->updateOrCreate(
                ['career_path_id' => $path->id, 'step_order' => 3],
                ['title' => 'Land Your First Role', 'description' => 'Interview prep and networking.']
            );
        }

        $author = User::query()->firstWhere('role', UserRole::Mahasiswa->value) ?? $alumniUsers->first();

        if ($author !== null) {
            ForumThread::query()->firstOrCreate(
                ['slug' => 'how-to-prepare-google-interview-seed'],
                [
                    'user_id' => $author->id,
                    'title' => 'How to prepare for a Google interview?',
                    'body' => 'I have an upcoming interview and would love tips from alumni who have been through the process.',
                    'category' => 'interview',
                    'is_pinned' => false,
                    'reply_count' => 0,
                ]
            );
        }
    }
}

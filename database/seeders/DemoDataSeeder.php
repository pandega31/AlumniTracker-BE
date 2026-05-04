<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\AlumniProfile;
use App\Models\Booking;
use App\Models\CareerPath;
use App\Models\CareerStep;
use App\Models\Chat;
use App\Models\ForumComment;
use App\Models\ForumThread;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\MahasiswaProfile;
use App\Models\MentoringSession;
use App\Models\Notification;
use App\Models\Rating;
use App\Models\User;
use App\Models\Webinar;
use App\Models\WebinarRegistration;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        Notification::query()->delete();
        WebinarRegistration::query()->delete();
        Webinar::query()->delete();
        JobApplication::query()->delete();
        Job::query()->delete();
        Rating::query()->delete();
        Booking::query()->delete();
        MentoringSession::query()->delete();
        CareerStep::query()->delete();
        CareerPath::query()->delete();
        Chat::query()->delete();
        ForumComment::query()->delete();
        ForumThread::query()->delete();
        AlumniProfile::query()->delete();
        MahasiswaProfile::query()->delete();
        User::query()->delete();

        Schema::enableForeignKeyConstraints();

        $admin = User::query()->create([
            'name' => 'Admin MentorLink',
            'email' => 'admin@mentorlink.test',
            'password' => Hash::make('password'),
            'role' => UserRole::Admin->value,
            'email_verified_at' => now(),
        ]);

        $alumniUsers = collect([
            ['name' => 'Budi Wicaksono', 'email' => 'budi@mentorlink.test', 'company' => 'Gojek', 'position' => 'Senior Backend Engineer', 'expertise' => 'Backend, System Design'],
            ['name' => 'Sarah Kusumawati', 'email' => 'sarah@mentorlink.test', 'company' => 'Tokopedia', 'position' => 'Product Manager', 'expertise' => 'Product, Growth, Strategy'],
            ['name' => 'Andi Pratama', 'email' => 'andi@mentorlink.test', 'company' => 'Traveloka', 'position' => 'Data Scientist', 'expertise' => 'Data Science, AI, Analytics'],
        ])->map(function (array $item): User {
            $user = User::query()->create([
                'name' => $item['name'],
                'email' => $item['email'],
                'password' => Hash::make('password'),
                'role' => UserRole::Alumni->value,
                'email_verified_at' => now(),
            ]);

            AlumniProfile::query()->create([
                'user_id' => $user->id,
                'company' => $item['company'],
                'position' => $item['position'],
                'expertise' => $item['expertise'],
                'batch_year' => '2019',
                'bio' => 'Alumni aktif berbagi insight karier.',
                'phone' => '08123456789',
                'linkedin_url' => 'https://linkedin.com/in/' . Str::slug($item['name']),
            ]);

            return $user;
        });

        $mahasiswaUsers = collect([
            ['name' => 'Raka Darmawan', 'email' => 'raka@mentorlink.test', 'nim' => '2111001'],
            ['name' => 'Aisyah Rahyanti', 'email' => 'aisyah@mentorlink.test', 'nim' => '2111002'],
            ['name' => 'Bagas Saputra', 'email' => 'bagas@mentorlink.test', 'nim' => '2111003'],
            ['name' => 'Nina Fadilah', 'email' => 'nina@mentorlink.test', 'nim' => '2111004'],
            ['name' => 'Ricky Setiawan', 'email' => 'ricky@mentorlink.test', 'nim' => '2111005'],
            ['name' => 'Dinda Ayu', 'email' => 'dinda@mentorlink.test', 'nim' => '2111006'],
        ])->map(function (array $item): User {
            $user = User::query()->create([
                'name' => $item['name'],
                'email' => $item['email'],
                'password' => Hash::make('password'),
                'role' => UserRole::Mahasiswa->value,
                'email_verified_at' => now(),
            ]);

            MahasiswaProfile::query()->create([
                'user_id' => $user->id,
                'nim' => $item['nim'],
                'study_program' => 'Informatika',
                'semester' => '6',
                'bio' => 'Mahasiswa aktif ikut mentoring dan forum.',
                'career_goal' => 'Menjadi software engineer berpengaruh.',
            ]);

            return $user;
        });

        $sessions = collect();
        foreach ($alumniUsers as $index => $alumni) {
            $sessions->push(MentoringSession::query()->create([
                'mentor_id' => $alumni->id,
                'tanggal' => now()->addDays(2 + $index)->toDateString(),
                'jam' => '19:00:00',
                'duration_minutes' => 60,
                'location' => 'Google Meet',
                'status' => 'available',
                'notes' => 'Sesi mentoring reguler.',
            ]));

            $sessions->push(MentoringSession::query()->create([
                'mentor_id' => $alumni->id,
                'tanggal' => now()->subDays(3 + $index)->toDateString(),
                'jam' => '20:00:00',
                'duration_minutes' => 60,
                'location' => 'Zoom',
                'status' => 'booked',
                'notes' => 'Sesi mentoring selesai.',
            ]));
        }

        $completedBookings = collect();
        foreach ($mahasiswaUsers->take(3) as $idx => $mahasiswa) {
            $completedBookings->push(Booking::query()->create([
                'mahasiswa_id' => $mahasiswa->id,
                'session_id' => $sessions[$idx + 3]->id,
                'status' => 'completed',
                'student_note' => 'Review CV dan persiapan interview',
                'booked_at' => now()->subDays(7 - $idx),
            ]));
        }

        foreach ($mahasiswaUsers->slice(3, 3) as $idx => $mahasiswa) {
            Booking::query()->create([
                'mahasiswa_id' => $mahasiswa->id,
                'session_id' => $sessions[$idx]->id,
                'status' => 'pending',
                'student_note' => 'Diskusi roadmap karier.',
                'booked_at' => now()->subDays(1),
            ]);
        }

        foreach ($completedBookings as $booking) {
            Rating::query()->create([
                'booking_id' => $booking->id,
                'mahasiswa_id' => $booking->mahasiswa_id,
                'mentor_id' => $booking->session->mentor_id,
                'score' => 5,
                'review' => 'Sangat membantu dan actionable.',
            ]);
        }

        $jobs = collect();
        foreach ($alumniUsers as $alumni) {
            $jobs->push(Job::query()->create([
                'alumni_id' => $alumni->id,
                'title' => 'Software Engineer Intern',
                'company' => $alumni->alumniProfile->company ?? 'Tech Company',
                'location' => 'Jakarta',
                'employment_type' => 'internship',
                'salary_range' => '5-7 juta',
                'application_url' => 'https://jobs.example.com',
                'description' => 'Kesempatan internship untuk mahasiswa semester akhir.',
                'is_active' => true,
            ]));
        }

        foreach ($mahasiswaUsers->take(4) as $idx => $mahasiswa) {
            JobApplication::query()->create([
                'job_id' => $jobs[$idx % $jobs->count()]->id,
                'user_id' => $mahasiswa->id,
                'cover_letter' => 'Saya antusias untuk bergabung.',
                'status' => $idx === 0 ? 'accepted' : 'submitted',
            ]);
        }

        $webinarLive = Webinar::query()->create([
            'created_by' => $alumniUsers[0]->id,
            'title' => 'Karier di Era AI',
            'slug' => 'karier-di-era-ai-' . Str::random(5),
            'description' => 'Bahas tren AI dan skill yang dibutuhkan industri.',
            'webinar_url' => 'https://meet.google.com/example',
            'starts_at' => now()->subMinutes(20),
            'ends_at' => now()->addMinutes(70),
            'location' => 'Online',
            'capacity' => 150,
            'status' => 'published',
        ]);

        $webinarUpcoming = Webinar::query()->create([
            'created_by' => $alumniUsers[1]->id,
            'title' => 'Membangun Portofolio Data Science',
            'slug' => 'portofolio-data-science-' . Str::random(5),
            'description' => 'Langkah praktis membangun portofolio siap kerja.',
            'webinar_url' => 'https://zoom.us/example',
            'starts_at' => now()->addDays(3),
            'ends_at' => now()->addDays(3)->addHours(2),
            'location' => 'Online',
            'capacity' => 200,
            'status' => 'published',
        ]);

        $webinarRecorded = Webinar::query()->create([
            'created_by' => $alumniUsers[2]->id,
            'title' => 'Interview Simulation 101',
            'slug' => 'interview-simulation-101-' . Str::random(5),
            'description' => 'Simulasi interview teknis dan behavior.',
            'webinar_url' => 'https://youtube.com/example',
            'starts_at' => now()->subDays(10),
            'ends_at' => now()->subDays(10)->addHours(2),
            'location' => 'Online',
            'capacity' => 300,
            'status' => 'archived',
        ]);

        foreach ($mahasiswaUsers as $idx => $mahasiswa) {
            WebinarRegistration::query()->create([
                'webinar_id' => $idx % 2 === 0 ? $webinarLive->id : $webinarUpcoming->id,
                'user_id' => $mahasiswa->id,
                'status' => 'registered',
                'registered_at' => now()->subHours(2),
            ]);
        }

        foreach ($alumniUsers as $alumni) {
            $path = CareerPath::query()->create([
                'user_id' => $alumni->id,
                'title' => 'Roadmap ' . ($alumni->alumniProfile->position ?? 'Career'),
                'description' => 'Tahapan belajar dan pengembangan skill.',
            ]);

            CareerStep::query()->create([
                'career_path_id' => $path->id,
                'title' => 'Kuasai Fundamental',
                'description' => 'Bangun fondasi yang kuat.',
                'step_order' => 1,
            ]);
            CareerStep::query()->create([
                'career_path_id' => $path->id,
                'title' => 'Bangun Portofolio',
                'description' => 'Kerjakan proyek nyata dan dokumentasikan.',
                'step_order' => 2,
            ]);
        }

        ForumThread::query()->create([
            'user_id' => $mahasiswaUsers[0]->id,
            'title' => 'Tips persiapan interview backend?',
            'slug' => 'tips-persiapan-interview-backend-' . Str::random(5),
            'body' => 'Saya mau interview minggu depan, ada saran fokus belajar?',
            'category' => 'interview',
            'is_pinned' => true,
            'reply_count' => 2,
        ]);

        $thread2 = ForumThread::query()->create([
            'user_id' => $mahasiswaUsers[1]->id,
            'title' => 'Bagaimana memulai karier data science?',
            'slug' => 'memulai-karier-data-science-' . Str::random(5),
            'body' => 'Tools dan langkah awal apa yang harus diprioritaskan?',
            'category' => 'career',
            'is_pinned' => false,
            'reply_count' => 1,
        ]);

        $comment1 = ForumComment::query()->create([
            'thread_id' => $thread2->id,
            'user_id' => $alumniUsers[2]->id,
            'body' => 'Mulai dari statistik dasar, SQL, lalu project end-to-end.',
            'upvotes_count' => 3,
        ]);

        $thread2->update(['best_answer_comment_id' => $comment1->id]);

        Chat::query()->create([
            'sender_id' => $mahasiswaUsers[0]->id,
            'receiver_id' => $alumniUsers[0]->id,
            'message' => 'Kak, bisa review CV saya minggu ini?',
            'is_read' => false,
        ]);

        Notification::query()->insert([
            [
                'id' => (string) Str::uuid(),
                'type' => 'App\\Notifications\\MentoringBookingStatusUpdated',
                'notifiable_type' => User::class,
                'notifiable_id' => $mahasiswaUsers[0]->id,
                'data' => json_encode([
                    'type' => 'mentoring_booking_status_updated',
                    'message' => 'Status booking mentoring Anda diperbarui menjadi approved.',
                ]),
                'read_at' => null,
                'created_at' => now()->subHours(2),
                'updated_at' => now()->subHours(2),
            ],
            [
                'id' => (string) Str::uuid(),
                'type' => 'App\\Notifications\\WebinarPublished',
                'notifiable_type' => User::class,
                'notifiable_id' => $mahasiswaUsers[1]->id,
                'data' => json_encode([
                    'type' => 'webinar_published',
                    'message' => 'Webinar baru tersedia: Membangun Portofolio Data Science',
                ]),
                'read_at' => now()->subHour(),
                'created_at' => now()->subDay(),
                'updated_at' => now()->subHour(),
            ],
            [
                'id' => (string) Str::uuid(),
                'type' => 'App\\Notifications\\MentoringBookingCreated',
                'notifiable_type' => User::class,
                'notifiable_id' => $alumniUsers[0]->id,
                'data' => json_encode([
                    'type' => 'mentoring_booking_created',
                    'message' => 'Ada booking mentoring baru.',
                ]),
                'read_at' => null,
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(3),
            ],
        ]);

        User::query()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
            'role' => UserRole::Mahasiswa->value,
            'email_verified_at' => now(),
        ]);

        // Keep variable used for static analysis cleanliness.
        $admin->refresh();
    }
}

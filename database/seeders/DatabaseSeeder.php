<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\CourseManagerRecord;
use App\Models\CourseManagerParty;
use App\Models\CourseManagerCash;
use App\Models\CourseManagerCrew;
use App\Models\CourseManagerSupply;
use App\Models\CourseManagerDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Pebbleandco Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3100000342',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@course-manager.test'],
            [
                'name' => 'Elena Novak Pebbleandco',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+31000003421',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@course-manager.test'],
            [
                'name' => 'Jonas Vogel Pebbleandco',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+31000003422',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pebbleandco',
            'legal_name' => 'Pebbleandco Course Manager',
            'tagline' => 'Course Manager in Amsterdam',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Netherlands',
            'city' => 'Amsterdam',
            'currency' => 'EUR',
            'address' => '442 Damrak, Amsterdam, Netherlands',
            'timezone' => 'Europe/Amsterdam',
            'locale' => 'nl_NL',
            'company_phone' => '+3100000342',
            'company_email' => 'hello@course-manager.test',
            'whatsapp' => '3100000342',
            'service_area' => 'Amsterdam, Netherlands',
            'tax_name' => 'BTW',
            'tax_rate' => '21',
            'invoice_prefix' => 'PEBB-0342',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                CourseManagerRecord::query()->updateOrCreate(
            ['course_name' => 'Course Manager record 1 · Elena Novak Pebbleandco · Pebbleandco'],
            [
                'course_name' => 'Course Manager record 1 · Elena Novak Pebbleandco · Pebbleandco',
                'cohort_code' => 'Amsterdam Cohort 1',
                'seat_count' => 74,
                'fee_balance' => 1738.00,
                'opened_on' => '2026-12-19',
                'window_start' => '2026-12-19 08:15:00'
            ]
        );
        CourseManagerRecord::query()->updateOrCreate(
            ['course_name' => 'Course Manager record 2 · Jonas Vogel Pebbleandco · Pebbleandco'],
            [
                'course_name' => 'Course Manager record 2 · Jonas Vogel Pebbleandco · Pebbleandco',
                'cohort_code' => 'Amsterdam Cohort 2',
                'seat_count' => 79,
                'fee_balance' => 1762.00,
                'opened_on' => '2026-12-20',
                'window_start' => '2026-12-20 09:15:00'
            ]
        );
        CourseManagerRecord::query()->updateOrCreate(
            ['course_name' => 'Course Manager record 3 · Ines Novak Pebbleandco · Pebbleandco'],
            [
                'course_name' => 'Course Manager record 3 · Ines Novak Pebbleandco · Pebbleandco',
                'cohort_code' => 'Amsterdam Cohort 3',
                'seat_count' => 84,
                'fee_balance' => 1786.00,
                'opened_on' => '2026-12-21',
                'window_start' => '2026-12-21 10:15:00'
            ]
        );
        CourseManagerRecord::query()->updateOrCreate(
            ['course_name' => 'Course Manager record 4 · Hugo Vogel Pebbleandco · Pebbleandco'],
            [
                'course_name' => 'Course Manager record 4 · Hugo Vogel Pebbleandco · Pebbleandco',
                'cohort_code' => 'Amsterdam Cohort 4',
                'seat_count' => 89,
                'fee_balance' => 1810.00,
                'opened_on' => '2026-12-22',
                'window_start' => '2026-12-22 11:15:00'
            ]
        );
        CourseManagerParty::query()->updateOrCreate(
            ['learner_name' => 'Course Manager party 1 · Greta Novak Pebbleandco · Pebbleandco'],
            [
                'learner_name' => 'Course Manager party 1 · Greta Novak Pebbleandco · Pebbleandco',
                'guardian_name' => 'Greta Novak Pebbleandco',
                'attendance_pct' => 74,
                'enrolled_on' => '2026-12-19',
                'active_student' => true,
                'credit_ok' => true
            ]
        );
        CourseManagerParty::query()->updateOrCreate(
            ['learner_name' => 'Course Manager party 2 · Luca Vogel Pebbleandco · Pebbleandco'],
            [
                'learner_name' => 'Course Manager party 2 · Luca Vogel Pebbleandco · Pebbleandco',
                'guardian_name' => 'Luca Vogel Pebbleandco',
                'attendance_pct' => 79,
                'enrolled_on' => '2026-12-20',
                'active_student' => false,
                'credit_ok' => false
            ]
        );
        CourseManagerParty::query()->updateOrCreate(
            ['learner_name' => 'Course Manager party 3 · Freya Novak Pebbleandco · Pebbleandco'],
            [
                'learner_name' => 'Course Manager party 3 · Freya Novak Pebbleandco · Pebbleandco',
                'guardian_name' => 'Freya Novak Pebbleandco',
                'attendance_pct' => 84,
                'enrolled_on' => '2026-12-21',
                'active_student' => true,
                'credit_ok' => true
            ]
        );
        CourseManagerParty::query()->updateOrCreate(
            ['learner_name' => 'Course Manager party 4 · Mateo Vogel Pebbleandco · Pebbleandco'],
            [
                'learner_name' => 'Course Manager party 4 · Mateo Vogel Pebbleandco · Pebbleandco',
                'guardian_name' => 'Mateo Vogel Pebbleandco',
                'attendance_pct' => 89,
                'enrolled_on' => '2026-12-22',
                'active_student' => false,
                'credit_ok' => false
            ]
        );
        CourseManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Course Manager cash 1 · Clara Novak Pebbleandco · Pebbleandco'],
            [
                'reference_code' => 'Course Manager cash 1 · Clara Novak Pebbleandco · Pebbleandco',
                'receipt_sent' => true,
                'currency_code' => 'Amsterdam Currency 1',
                'issued_on' => '2026-12-19',
                'paid_amount' => 1760.00,
                'method_name' => 'cash'
            ]
        );
        CourseManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Course Manager cash 2 · Soren Vogel Pebbleandco · Pebbleandco'],
            [
                'reference_code' => 'Course Manager cash 2 · Soren Vogel Pebbleandco · Pebbleandco',
                'receipt_sent' => false,
                'currency_code' => 'Amsterdam Currency 2',
                'issued_on' => '2026-12-20',
                'paid_amount' => 1784.00,
                'method_name' => 'card'
            ]
        );
        CourseManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Course Manager cash 3 · Petra Novak Pebbleandco · Pebbleandco'],
            [
                'reference_code' => 'Course Manager cash 3 · Petra Novak Pebbleandco · Pebbleandco',
                'receipt_sent' => true,
                'currency_code' => 'Amsterdam Currency 3',
                'issued_on' => '2026-12-21',
                'paid_amount' => 1808.00,
                'method_name' => 'transfer'
            ]
        );
        CourseManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Course Manager cash 4 · Nolan Vogel Pebbleandco · Pebbleandco'],
            [
                'reference_code' => 'Course Manager cash 4 · Nolan Vogel Pebbleandco · Pebbleandco',
                'receipt_sent' => false,
                'currency_code' => 'Amsterdam Currency 4',
                'issued_on' => '2026-12-22',
                'paid_amount' => 1832.00,
                'method_name' => 'credit'
            ]
        );
        CourseManagerCrew::query()->updateOrCreate(
            ['station_name' => 'Course Manager crew 1 · Elena Novak Pebbleandco · Pebbleandco'],
            [
                'station_name' => 'Course Manager crew 1 · Elena Novak Pebbleandco · Pebbleandco',
                'review_on' => '2026-12-19',
                'emergency_name' => 'Elena Novak Pebbleandco',
                'language_name' => 'Elena Novak Pebbleandco',
                'shift_name' => 'open',
                'active_crew' => true
            ]
        );
        CourseManagerCrew::query()->updateOrCreate(
            ['station_name' => 'Course Manager crew 2 · Jonas Vogel Pebbleandco · Pebbleandco'],
            [
                'station_name' => 'Course Manager crew 2 · Jonas Vogel Pebbleandco · Pebbleandco',
                'review_on' => '2026-12-20',
                'emergency_name' => 'Jonas Vogel Pebbleandco',
                'language_name' => 'Jonas Vogel Pebbleandco',
                'shift_name' => 'mid',
                'active_crew' => false
            ]
        );
        CourseManagerCrew::query()->updateOrCreate(
            ['station_name' => 'Course Manager crew 3 · Ines Novak Pebbleandco · Pebbleandco'],
            [
                'station_name' => 'Course Manager crew 3 · Ines Novak Pebbleandco · Pebbleandco',
                'review_on' => '2026-12-21',
                'emergency_name' => 'Ines Novak Pebbleandco',
                'language_name' => 'Ines Novak Pebbleandco',
                'shift_name' => 'close',
                'active_crew' => true
            ]
        );
        CourseManagerCrew::query()->updateOrCreate(
            ['station_name' => 'Course Manager crew 4 · Hugo Vogel Pebbleandco · Pebbleandco'],
            [
                'station_name' => 'Course Manager crew 4 · Hugo Vogel Pebbleandco · Pebbleandco',
                'review_on' => '2026-12-22',
                'emergency_name' => 'Hugo Vogel Pebbleandco',
                'language_name' => 'Hugo Vogel Pebbleandco',
                'shift_name' => 'night',
                'active_crew' => false
            ]
        );
        CourseManagerSupply::query()->updateOrCreate(
            ['currency_code' => 'Course Manager supply 1 · Greta Novak Pebbleandco · Pebbleandco'],
            [
                'currency_code' => 'Course Manager supply 1 · Greta Novak Pebbleandco · Pebbleandco',
                'pack_qty' => 74,
                'last_cost' => 1782.00,
                'lead_days' => 74,
                'next_delivery' => '2026-12-19',
                'quality_ok' => true
            ]
        );
        CourseManagerSupply::query()->updateOrCreate(
            ['currency_code' => 'Course Manager supply 2 · Luca Vogel Pebbleandco · Pebbleandco'],
            [
                'currency_code' => 'Course Manager supply 2 · Luca Vogel Pebbleandco · Pebbleandco',
                'pack_qty' => 79,
                'last_cost' => 1806.00,
                'lead_days' => 79,
                'next_delivery' => '2026-12-20',
                'quality_ok' => false
            ]
        );
        CourseManagerSupply::query()->updateOrCreate(
            ['currency_code' => 'Course Manager supply 3 · Freya Novak Pebbleandco · Pebbleandco'],
            [
                'currency_code' => 'Course Manager supply 3 · Freya Novak Pebbleandco · Pebbleandco',
                'pack_qty' => 84,
                'last_cost' => 1830.00,
                'lead_days' => 84,
                'next_delivery' => '2026-12-21',
                'quality_ok' => true
            ]
        );
        CourseManagerSupply::query()->updateOrCreate(
            ['currency_code' => 'Course Manager supply 4 · Mateo Vogel Pebbleandco · Pebbleandco'],
            [
                'currency_code' => 'Course Manager supply 4 · Mateo Vogel Pebbleandco · Pebbleandco',
                'pack_qty' => 89,
                'last_cost' => 1854.00,
                'lead_days' => 89,
                'next_delivery' => '2026-12-22',
                'quality_ok' => false
            ]
        );
        CourseManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'Course Manager diary 1 · Clara Novak Pebbleandco · Pebbleandco'],
            [
                'owner_name' => 'Course Manager diary 1 · Clara Novak Pebbleandco · Pebbleandco',
                'location_name' => 'Clara Novak Pebbleandco',
                'closed_flag' => true,
                'severity' => 'info',
                'minutes_spent' => 74,
                'public_flag' => true
            ]
        );
        CourseManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'Course Manager diary 2 · Soren Vogel Pebbleandco · Pebbleandco'],
            [
                'owner_name' => 'Course Manager diary 2 · Soren Vogel Pebbleandco · Pebbleandco',
                'location_name' => 'Soren Vogel Pebbleandco',
                'closed_flag' => false,
                'severity' => 'watch',
                'minutes_spent' => 79,
                'public_flag' => false
            ]
        );
        CourseManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'Course Manager diary 3 · Petra Novak Pebbleandco · Pebbleandco'],
            [
                'owner_name' => 'Course Manager diary 3 · Petra Novak Pebbleandco · Pebbleandco',
                'location_name' => 'Petra Novak Pebbleandco',
                'closed_flag' => true,
                'severity' => 'act',
                'minutes_spent' => 84,
                'public_flag' => true
            ]
        );
        CourseManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'Course Manager diary 4 · Nolan Vogel Pebbleandco · Pebbleandco'],
            [
                'owner_name' => 'Course Manager diary 4 · Nolan Vogel Pebbleandco · Pebbleandco',
                'location_name' => 'Nolan Vogel Pebbleandco',
                'closed_flag' => false,
                'severity' => 'stop',
                'minutes_spent' => 89,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'course-manager-open'],
            [
                'title' => 'How Pebbleandco opens Course Manager',
                'excerpt' => 'Amsterdam is where Pebbleandco put Course Manager. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Pebbleandco in Amsterdam runs Course Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'course-manager-monday'],
            [
                'title' => 'Course Manager Monday checklist',
                'category' => 'education',
                'body' => 'Open Course Manager, then Money · Pebbleandco, then Diary · Pebbleandco. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ClinicBackupRecord;
use App\Models\ClinicBackupParty;
use App\Models\ClinicBackupCash;
use App\Models\ClinicBackupCrew;
use App\Models\ClinicBackupSupply;
use App\Models\ClinicBackupDiary;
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
                'name' => 'Clearandco Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9100000324',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clinic-backup.test'],
            [
                'name' => 'Amina Islam Clearandco',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+91000003241',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@clinic-backup.test'],
            [
                'name' => 'Yusuf Begum Clearandco',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+91000003242',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Clearandco',
            'legal_name' => 'Clearandco Clinic Backup',
            'tagline' => 'Clinic Backup in Mumbai',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'India',
            'city' => 'Mumbai',
            'currency' => 'INR',
            'address' => '424 Linking Road, Mumbai, India',
            'timezone' => 'Asia/Kolkata',
            'locale' => 'en_IN',
            'company_phone' => '+9100000324',
            'company_email' => 'hello@clinic-backup.test',
            'whatsapp' => '9100000324',
            'service_area' => 'Mumbai, India',
            'tax_name' => 'GST',
            'tax_rate' => '18',
            'invoice_prefix' => 'CLEA-0324',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ClinicBackupRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Backup record 1 · Amina Islam Clearandco · Clearandco'],
            [
                'chart_no' => 'Clinic Backup record 1 · Amina Islam Clearandco · Clearandco',
                'clinician_name' => 'Amina Islam Clearandco',
                'fee_amount' => 1396.00,
                'due_on' => '2026-12-01',
                'window_start' => '2026-12-01 08:15:00',
                'tax_amount' => 1396.00
            ]
        );
        ClinicBackupRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Backup record 2 · Yusuf Begum Clearandco · Clearandco'],
            [
                'chart_no' => 'Clinic Backup record 2 · Yusuf Begum Clearandco · Clearandco',
                'clinician_name' => 'Yusuf Begum Clearandco',
                'fee_amount' => 1420.00,
                'due_on' => '2026-12-02',
                'window_start' => '2026-12-02 09:15:00',
                'tax_amount' => 1420.00
            ]
        );
        ClinicBackupRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Backup record 3 · Noor Islam Clearandco · Clearandco'],
            [
                'chart_no' => 'Clinic Backup record 3 · Noor Islam Clearandco · Clearandco',
                'clinician_name' => 'Noor Islam Clearandco',
                'fee_amount' => 1444.00,
                'due_on' => '2026-12-03',
                'window_start' => '2026-12-03 10:15:00',
                'tax_amount' => 1444.00
            ]
        );
        ClinicBackupRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Backup record 4 · Farid Begum Clearandco · Clearandco'],
            [
                'chart_no' => 'Clinic Backup record 4 · Farid Begum Clearandco · Clearandco',
                'clinician_name' => 'Farid Begum Clearandco',
                'fee_amount' => 1468.00,
                'due_on' => '2026-12-04',
                'window_start' => '2026-12-04 11:15:00',
                'tax_amount' => 1468.00
            ]
        );
        ClinicBackupParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Backup party 1 · Hana Islam Clearandco · Clearandco'],
            [
                'patient_name' => 'Clinic Backup party 1 · Hana Islam Clearandco · Clearandco',
                'chart_no' => 'Mumbai Chart 1',
                'visit_count' => 56,
                'next_visit' => '2026-12-01',
                'account_note' => 'Clinic Backup party 1 · Hana Islam Clearandco · Clearandco is a healthcare row for Clearandco in Mumbai, India. The amount on this row is 1407.00 INR. It belongs on the Accounts · Clinic Backup book and is not reused by another application.',
                'window_end' => '2026-12-01 08:15:00'
            ]
        );
        ClinicBackupParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Backup party 2 · Imran Begum Clearandco · Clearandco'],
            [
                'patient_name' => 'Clinic Backup party 2 · Imran Begum Clearandco · Clearandco',
                'chart_no' => 'Mumbai Chart 2',
                'visit_count' => 61,
                'next_visit' => '2026-12-02',
                'account_note' => 'Clinic Backup party 2 · Imran Begum Clearandco · Clearandco is a healthcare row for Clearandco in Mumbai, India. The amount on this row is 1431.00 INR. It belongs on the Accounts · Clinic Backup book and is not reused by another application.',
                'window_end' => '2026-12-02 09:15:00'
            ]
        );
        ClinicBackupParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Backup party 3 · Sadia Islam Clearandco · Clearandco'],
            [
                'patient_name' => 'Clinic Backup party 3 · Sadia Islam Clearandco · Clearandco',
                'chart_no' => 'Mumbai Chart 3',
                'visit_count' => 66,
                'next_visit' => '2026-12-03',
                'account_note' => 'Clinic Backup party 3 · Sadia Islam Clearandco · Clearandco is a healthcare row for Clearandco in Mumbai, India. The amount on this row is 1455.00 INR. It belongs on the Accounts · Clinic Backup book and is not reused by another application.',
                'window_end' => '2026-12-03 10:15:00'
            ]
        );
        ClinicBackupParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Backup party 4 · Rahim Begum Clearandco · Clearandco'],
            [
                'patient_name' => 'Clinic Backup party 4 · Rahim Begum Clearandco · Clearandco',
                'chart_no' => 'Mumbai Chart 4',
                'visit_count' => 71,
                'next_visit' => '2026-12-04',
                'account_note' => 'Clinic Backup party 4 · Rahim Begum Clearandco · Clearandco is a healthcare row for Clearandco in Mumbai, India. The amount on this row is 1479.00 INR. It belongs on the Accounts · Clinic Backup book and is not reused by another application.',
                'window_end' => '2026-12-04 11:15:00'
            ]
        );
        ClinicBackupCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Backup cash 1 · Lamia Islam Clearandco · Clearandco'],
            [
                'reference_code' => 'Clinic Backup cash 1 · Lamia Islam Clearandco · Clearandco',
                'chase_on' => '2026-12-01',
                'receipt_sent' => true,
                'issued_on' => '2026-12-01',
                'net_amount' => 1418.00,
                'money_state' => 'draft'
            ]
        );
        ClinicBackupCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Backup cash 2 · Kabir Begum Clearandco · Clearandco'],
            [
                'reference_code' => 'Clinic Backup cash 2 · Kabir Begum Clearandco · Clearandco',
                'chase_on' => '2026-12-02',
                'receipt_sent' => false,
                'issued_on' => '2026-12-02',
                'net_amount' => 1442.00,
                'money_state' => 'sent'
            ]
        );
        ClinicBackupCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Backup cash 3 · Nusrat Islam Clearandco · Clearandco'],
            [
                'reference_code' => 'Clinic Backup cash 3 · Nusrat Islam Clearandco · Clearandco',
                'chase_on' => '2026-12-03',
                'receipt_sent' => true,
                'issued_on' => '2026-12-03',
                'net_amount' => 1466.00,
                'money_state' => 'partial'
            ]
        );
        ClinicBackupCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Backup cash 4 · Tariq Begum Clearandco · Clearandco'],
            [
                'reference_code' => 'Clinic Backup cash 4 · Tariq Begum Clearandco · Clearandco',
                'chase_on' => '2026-12-04',
                'receipt_sent' => false,
                'issued_on' => '2026-12-04',
                'net_amount' => 1490.00,
                'money_state' => 'paid'
            ]
        );
        ClinicBackupCrew::query()->updateOrCreate(
            ['skill_name' => 'Clinic Backup crew 1 · Amina Islam Clearandco · Clearandco'],
            [
                'skill_name' => 'Clinic Backup crew 1 · Amina Islam Clearandco · Clearandco',
                'overtime_ok' => true,
                'badge_code' => 'Mumbai Badge 1',
                'shift_name' => 'open',
                'hired_on' => '2026-12-01',
                'hours_week' => 56
            ]
        );
        ClinicBackupCrew::query()->updateOrCreate(
            ['skill_name' => 'Clinic Backup crew 2 · Yusuf Begum Clearandco · Clearandco'],
            [
                'skill_name' => 'Clinic Backup crew 2 · Yusuf Begum Clearandco · Clearandco',
                'overtime_ok' => false,
                'badge_code' => 'Mumbai Badge 2',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-02',
                'hours_week' => 61
            ]
        );
        ClinicBackupCrew::query()->updateOrCreate(
            ['skill_name' => 'Clinic Backup crew 3 · Noor Islam Clearandco · Clearandco'],
            [
                'skill_name' => 'Clinic Backup crew 3 · Noor Islam Clearandco · Clearandco',
                'overtime_ok' => true,
                'badge_code' => 'Mumbai Badge 3',
                'shift_name' => 'close',
                'hired_on' => '2026-12-03',
                'hours_week' => 66
            ]
        );
        ClinicBackupCrew::query()->updateOrCreate(
            ['skill_name' => 'Clinic Backup crew 4 · Farid Begum Clearandco · Clearandco'],
            [
                'skill_name' => 'Clinic Backup crew 4 · Farid Begum Clearandco · Clearandco',
                'overtime_ok' => false,
                'badge_code' => 'Mumbai Badge 4',
                'shift_name' => 'night',
                'hired_on' => '2026-12-04',
                'hours_week' => 71
            ]
        );
        ClinicBackupSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Backup supply 1 · Hana Islam Clearandco · Clearandco'],
            [
                'sku_code' => 'Clinic Backup supply 1 · Hana Islam Clearandco · Clearandco',
                'lead_days' => 56,
                'min_order' => 56,
                'quality_ok' => true,
                'warehouse_name' => 'Hana Islam Clearandco',
                'supply_note' => 'Clinic Backup supply 1 · Hana Islam Clearandco · Clearandco is a healthcare row for Clearandco in Mumbai, India. The amount on this row is 1440.00 INR. It belongs on the Suppliers · Clinic Backup book and is not reused by another application.'
            ]
        );
        ClinicBackupSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Backup supply 2 · Imran Begum Clearandco · Clearandco'],
            [
                'sku_code' => 'Clinic Backup supply 2 · Imran Begum Clearandco · Clearandco',
                'lead_days' => 61,
                'min_order' => 61,
                'quality_ok' => false,
                'warehouse_name' => 'Imran Begum Clearandco',
                'supply_note' => 'Clinic Backup supply 2 · Imran Begum Clearandco · Clearandco is a healthcare row for Clearandco in Mumbai, India. The amount on this row is 1464.00 INR. It belongs on the Suppliers · Clinic Backup book and is not reused by another application.'
            ]
        );
        ClinicBackupSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Backup supply 3 · Sadia Islam Clearandco · Clearandco'],
            [
                'sku_code' => 'Clinic Backup supply 3 · Sadia Islam Clearandco · Clearandco',
                'lead_days' => 66,
                'min_order' => 66,
                'quality_ok' => true,
                'warehouse_name' => 'Sadia Islam Clearandco',
                'supply_note' => 'Clinic Backup supply 3 · Sadia Islam Clearandco · Clearandco is a healthcare row for Clearandco in Mumbai, India. The amount on this row is 1488.00 INR. It belongs on the Suppliers · Clinic Backup book and is not reused by another application.'
            ]
        );
        ClinicBackupSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Backup supply 4 · Rahim Begum Clearandco · Clearandco'],
            [
                'sku_code' => 'Clinic Backup supply 4 · Rahim Begum Clearandco · Clearandco',
                'lead_days' => 71,
                'min_order' => 71,
                'quality_ok' => false,
                'warehouse_name' => 'Rahim Begum Clearandco',
                'supply_note' => 'Clinic Backup supply 4 · Rahim Begum Clearandco · Clearandco is a healthcare row for Clearandco in Mumbai, India. The amount on this row is 1512.00 INR. It belongs on the Suppliers · Clinic Backup book and is not reused by another application.'
            ]
        );
        ClinicBackupDiary::query()->updateOrCreate(
            ['witness_name' => 'Clinic Backup diary 1 · Lamia Islam Clearandco · Clearandco'],
            [
                'witness_name' => 'Clinic Backup diary 1 · Lamia Islam Clearandco · Clearandco',
                'minutes_spent' => 56,
                'next_step' => 'Mumbai Next step 1',
                'diary_note' => 'Clinic Backup diary 1 · Lamia Islam Clearandco · Clearandco is a healthcare row for Clearandco in Mumbai, India. The amount on this row is 1451.00 INR. It belongs on the Diary · Clearandco book and is not reused by another application.',
                'happened_at' => '2026-12-01 08:15:00',
                'closed_flag' => true
            ]
        );
        ClinicBackupDiary::query()->updateOrCreate(
            ['witness_name' => 'Clinic Backup diary 2 · Kabir Begum Clearandco · Clearandco'],
            [
                'witness_name' => 'Clinic Backup diary 2 · Kabir Begum Clearandco · Clearandco',
                'minutes_spent' => 61,
                'next_step' => 'Mumbai Next step 2',
                'diary_note' => 'Clinic Backup diary 2 · Kabir Begum Clearandco · Clearandco is a healthcare row for Clearandco in Mumbai, India. The amount on this row is 1475.00 INR. It belongs on the Diary · Clearandco book and is not reused by another application.',
                'happened_at' => '2026-12-02 09:15:00',
                'closed_flag' => false
            ]
        );
        ClinicBackupDiary::query()->updateOrCreate(
            ['witness_name' => 'Clinic Backup diary 3 · Nusrat Islam Clearandco · Clearandco'],
            [
                'witness_name' => 'Clinic Backup diary 3 · Nusrat Islam Clearandco · Clearandco',
                'minutes_spent' => 66,
                'next_step' => 'Mumbai Next step 3',
                'diary_note' => 'Clinic Backup diary 3 · Nusrat Islam Clearandco · Clearandco is a healthcare row for Clearandco in Mumbai, India. The amount on this row is 1499.00 INR. It belongs on the Diary · Clearandco book and is not reused by another application.',
                'happened_at' => '2026-12-03 10:15:00',
                'closed_flag' => true
            ]
        );
        ClinicBackupDiary::query()->updateOrCreate(
            ['witness_name' => 'Clinic Backup diary 4 · Tariq Begum Clearandco · Clearandco'],
            [
                'witness_name' => 'Clinic Backup diary 4 · Tariq Begum Clearandco · Clearandco',
                'minutes_spent' => 71,
                'next_step' => 'Mumbai Next step 4',
                'diary_note' => 'Clinic Backup diary 4 · Tariq Begum Clearandco · Clearandco is a healthcare row for Clearandco in Mumbai, India. The amount on this row is 1523.00 INR. It belongs on the Diary · Clearandco book and is not reused by another application.',
                'happened_at' => '2026-12-04 11:15:00',
                'closed_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'clinic-backup-open'],
            [
                'title' => 'How Clearandco opens Clinic Backup',
                'excerpt' => 'Clinic Backup at Clearandco is how a Mumbai clinic opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Clearandco in Mumbai runs Clinic Backup from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'clinic-backup-monday'],
            [
                'title' => 'Clinic Backup Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Clinic Backup, then Money · Clearandco, then Diary · Clearandco. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}

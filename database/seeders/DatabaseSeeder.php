<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WholesaleDashboardRecord;
use App\Models\WholesaleDashboardParty;
use App\Models\WholesaleDashboardCash;
use App\Models\WholesaleDashboardCrew;
use App\Models\WholesaleDashboardSupply;
use App\Models\WholesaleDashboardDiary;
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
                'name' => 'Hearthbarn Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9100000784',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@wholesale-dashboard.test'],
            [
                'name' => 'Amina Islam Hearthbarn',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+91000007841',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@wholesale-dashboard.test'],
            [
                'name' => 'Yusuf Begum Hearthbarn',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+91000007842',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Hearthbarn',
            'legal_name' => 'Hearthbarn Wholesale Dashboard',
            'tagline' => 'Wholesale Dashboard in Mumbai',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'India',
            'city' => 'Mumbai',
            'currency' => 'INR',
            'address' => '884 Linking Road, Mumbai, India',
            'timezone' => 'Asia/Kolkata',
            'locale' => 'en_IN',
            'company_phone' => '+9100000784',
            'company_email' => 'hello@wholesale-dashboard.test',
            'whatsapp' => '9100000784',
            'service_area' => 'Mumbai, India',
            'tax_name' => 'GST',
            'tax_rate' => '18',
            'invoice_prefix' => 'HEAR-0784',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                WholesaleDashboardRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Dashboard record 1 · Amina Islam Hearthbarn · Hearthbarn'],
            [
                'order_no' => 'Wholesale Dashboard record 1 · Amina Islam Hearthbarn · Hearthbarn',
                'account_name' => 'Amina Islam Hearthbarn',
                'priority_band' => 'low',
                'quantity_count' => 66,
                'handler_name' => 'Amina Islam Hearthbarn',
                'window_end' => '2026-12-02 08:15:00'
            ]
        );
        WholesaleDashboardRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Dashboard record 2 · Yusuf Begum Hearthbarn · Hearthbarn'],
            [
                'order_no' => 'Wholesale Dashboard record 2 · Yusuf Begum Hearthbarn · Hearthbarn',
                'account_name' => 'Yusuf Begum Hearthbarn',
                'priority_band' => 'normal',
                'quantity_count' => 71,
                'handler_name' => 'Yusuf Begum Hearthbarn',
                'window_end' => '2026-12-03 09:15:00'
            ]
        );
        WholesaleDashboardRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Dashboard record 3 · Noor Islam Hearthbarn · Hearthbarn'],
            [
                'order_no' => 'Wholesale Dashboard record 3 · Noor Islam Hearthbarn · Hearthbarn',
                'account_name' => 'Noor Islam Hearthbarn',
                'priority_band' => 'high',
                'quantity_count' => 76,
                'handler_name' => 'Noor Islam Hearthbarn',
                'window_end' => '2026-12-04 10:15:00'
            ]
        );
        WholesaleDashboardRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Dashboard record 4 · Farid Begum Hearthbarn · Hearthbarn'],
            [
                'order_no' => 'Wholesale Dashboard record 4 · Farid Begum Hearthbarn · Hearthbarn',
                'account_name' => 'Farid Begum Hearthbarn',
                'priority_band' => 'urgent',
                'quantity_count' => 81,
                'handler_name' => 'Farid Begum Hearthbarn',
                'window_end' => '2026-12-05 11:15:00'
            ]
        );
        WholesaleDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Dashboard party 1 · Hana Islam Hearthbarn · Hearthbarn'],
            [
                'account_name' => 'Wholesale Dashboard party 1 · Hana Islam Hearthbarn · Hearthbarn',
                'contact_name' => 'Hana Islam Hearthbarn',
                'priority_band' => 'low',
                'handler_name' => 'Hana Islam Hearthbarn',
                'tax_amount' => 547.00,
                'source_name' => 'Hana Islam Hearthbarn'
            ]
        );
        WholesaleDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Dashboard party 2 · Imran Begum Hearthbarn · Hearthbarn'],
            [
                'account_name' => 'Wholesale Dashboard party 2 · Imran Begum Hearthbarn · Hearthbarn',
                'contact_name' => 'Imran Begum Hearthbarn',
                'priority_band' => 'normal',
                'handler_name' => 'Imran Begum Hearthbarn',
                'tax_amount' => 571.00,
                'source_name' => 'Imran Begum Hearthbarn'
            ]
        );
        WholesaleDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Dashboard party 3 · Sadia Islam Hearthbarn · Hearthbarn'],
            [
                'account_name' => 'Wholesale Dashboard party 3 · Sadia Islam Hearthbarn · Hearthbarn',
                'contact_name' => 'Sadia Islam Hearthbarn',
                'priority_band' => 'high',
                'handler_name' => 'Sadia Islam Hearthbarn',
                'tax_amount' => 595.00,
                'source_name' => 'Sadia Islam Hearthbarn'
            ]
        );
        WholesaleDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Dashboard party 4 · Rahim Begum Hearthbarn · Hearthbarn'],
            [
                'account_name' => 'Wholesale Dashboard party 4 · Rahim Begum Hearthbarn · Hearthbarn',
                'contact_name' => 'Rahim Begum Hearthbarn',
                'priority_band' => 'urgent',
                'handler_name' => 'Rahim Begum Hearthbarn',
                'tax_amount' => 619.00,
                'source_name' => 'Rahim Begum Hearthbarn'
            ]
        );
        WholesaleDashboardCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Dashboard cash 1 · Lamia Islam Hearthbarn · Hearthbarn'],
            [
                'reference_code' => 'Wholesale Dashboard cash 1 · Lamia Islam Hearthbarn · Hearthbarn',
                'receipt_sent' => true,
                'issued_on' => '2026-12-02',
                'net_amount' => 558.00,
                'tax_amount' => 558.00,
                'money_state' => 'draft'
            ]
        );
        WholesaleDashboardCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Dashboard cash 2 · Kabir Begum Hearthbarn · Hearthbarn'],
            [
                'reference_code' => 'Wholesale Dashboard cash 2 · Kabir Begum Hearthbarn · Hearthbarn',
                'receipt_sent' => false,
                'issued_on' => '2026-12-03',
                'net_amount' => 582.00,
                'tax_amount' => 582.00,
                'money_state' => 'sent'
            ]
        );
        WholesaleDashboardCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Dashboard cash 3 · Nusrat Islam Hearthbarn · Hearthbarn'],
            [
                'reference_code' => 'Wholesale Dashboard cash 3 · Nusrat Islam Hearthbarn · Hearthbarn',
                'receipt_sent' => true,
                'issued_on' => '2026-12-04',
                'net_amount' => 606.00,
                'tax_amount' => 606.00,
                'money_state' => 'partial'
            ]
        );
        WholesaleDashboardCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Dashboard cash 4 · Tariq Begum Hearthbarn · Hearthbarn'],
            [
                'reference_code' => 'Wholesale Dashboard cash 4 · Tariq Begum Hearthbarn · Hearthbarn',
                'receipt_sent' => false,
                'issued_on' => '2026-12-05',
                'net_amount' => 630.00,
                'tax_amount' => 630.00,
                'money_state' => 'paid'
            ]
        );
        WholesaleDashboardCrew::query()->updateOrCreate(
            ['phone_no' => 'Wholesale Dashboard crew 1 · Amina Islam Hearthbarn · Hearthbarn'],
            [
                'phone_no' => 'Wholesale Dashboard crew 1 · Amina Islam Hearthbarn · Hearthbarn',
                'hours_week' => 66,
                'overtime_ok' => true,
                'badge_code' => 'Mumbai Badge 1',
                'language_name' => 'Amina Islam Hearthbarn',
                'shift_name' => 'open'
            ]
        );
        WholesaleDashboardCrew::query()->updateOrCreate(
            ['phone_no' => 'Wholesale Dashboard crew 2 · Yusuf Begum Hearthbarn · Hearthbarn'],
            [
                'phone_no' => 'Wholesale Dashboard crew 2 · Yusuf Begum Hearthbarn · Hearthbarn',
                'hours_week' => 71,
                'overtime_ok' => false,
                'badge_code' => 'Mumbai Badge 2',
                'language_name' => 'Yusuf Begum Hearthbarn',
                'shift_name' => 'mid'
            ]
        );
        WholesaleDashboardCrew::query()->updateOrCreate(
            ['phone_no' => 'Wholesale Dashboard crew 3 · Noor Islam Hearthbarn · Hearthbarn'],
            [
                'phone_no' => 'Wholesale Dashboard crew 3 · Noor Islam Hearthbarn · Hearthbarn',
                'hours_week' => 76,
                'overtime_ok' => true,
                'badge_code' => 'Mumbai Badge 3',
                'language_name' => 'Noor Islam Hearthbarn',
                'shift_name' => 'close'
            ]
        );
        WholesaleDashboardCrew::query()->updateOrCreate(
            ['phone_no' => 'Wholesale Dashboard crew 4 · Farid Begum Hearthbarn · Hearthbarn'],
            [
                'phone_no' => 'Wholesale Dashboard crew 4 · Farid Begum Hearthbarn · Hearthbarn',
                'hours_week' => 81,
                'overtime_ok' => false,
                'badge_code' => 'Mumbai Badge 4',
                'language_name' => 'Farid Begum Hearthbarn',
                'shift_name' => 'night'
            ]
        );
        WholesaleDashboardSupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale Dashboard supply 1 · Hana Islam Hearthbarn · Hearthbarn'],
            [
                'sku_code' => 'Wholesale Dashboard supply 1 · Hana Islam Hearthbarn · Hearthbarn',
                'last_cost' => 580.00,
                'quality_ok' => true,
                'warehouse_name' => 'Hana Islam Hearthbarn',
                'tax_number' => 'Mumbai Tax number 1',
                'currency_code' => 'Mumbai Currency 1'
            ]
        );
        WholesaleDashboardSupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale Dashboard supply 2 · Imran Begum Hearthbarn · Hearthbarn'],
            [
                'sku_code' => 'Wholesale Dashboard supply 2 · Imran Begum Hearthbarn · Hearthbarn',
                'last_cost' => 604.00,
                'quality_ok' => false,
                'warehouse_name' => 'Imran Begum Hearthbarn',
                'tax_number' => 'Mumbai Tax number 2',
                'currency_code' => 'Mumbai Currency 2'
            ]
        );
        WholesaleDashboardSupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale Dashboard supply 3 · Sadia Islam Hearthbarn · Hearthbarn'],
            [
                'sku_code' => 'Wholesale Dashboard supply 3 · Sadia Islam Hearthbarn · Hearthbarn',
                'last_cost' => 628.00,
                'quality_ok' => true,
                'warehouse_name' => 'Sadia Islam Hearthbarn',
                'tax_number' => 'Mumbai Tax number 3',
                'currency_code' => 'Mumbai Currency 3'
            ]
        );
        WholesaleDashboardSupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale Dashboard supply 4 · Rahim Begum Hearthbarn · Hearthbarn'],
            [
                'sku_code' => 'Wholesale Dashboard supply 4 · Rahim Begum Hearthbarn · Hearthbarn',
                'last_cost' => 652.00,
                'quality_ok' => false,
                'warehouse_name' => 'Rahim Begum Hearthbarn',
                'tax_number' => 'Mumbai Tax number 4',
                'currency_code' => 'Mumbai Currency 4'
            ]
        );
        WholesaleDashboardDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Wholesale Dashboard diary 1 · Lamia Islam Hearthbarn · Hearthbarn'],
            [
                'attachment_ref' => 'Wholesale Dashboard diary 1 · Lamia Islam Hearthbarn · Hearthbarn',
                'public_flag' => true,
                'diary_note' => 'Wholesale Dashboard diary 1 · Lamia Islam Hearthbarn · Hearthbarn is a wholesale row for Hearthbarn in Mumbai, India. The amount on this row is 591.00 INR. It belongs on the Diary · Hearthbarn book and is not reused by another application.',
                'happened_at' => '2026-12-02 08:15:00',
                'follow_up_on' => '2026-12-02',
                'entry_body' => 'Wholesale Dashboard diary 1 · Lamia Islam Hearthbarn · Hearthbarn is a wholesale row for Hearthbarn in Mumbai, India. The amount on this row is 591.00 INR. It belongs on the Diary · Hearthbarn book and is not reused by another application.'
            ]
        );
        WholesaleDashboardDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Wholesale Dashboard diary 2 · Kabir Begum Hearthbarn · Hearthbarn'],
            [
                'attachment_ref' => 'Wholesale Dashboard diary 2 · Kabir Begum Hearthbarn · Hearthbarn',
                'public_flag' => false,
                'diary_note' => 'Wholesale Dashboard diary 2 · Kabir Begum Hearthbarn · Hearthbarn is a wholesale row for Hearthbarn in Mumbai, India. The amount on this row is 615.00 INR. It belongs on the Diary · Hearthbarn book and is not reused by another application.',
                'happened_at' => '2026-12-03 09:15:00',
                'follow_up_on' => '2026-12-03',
                'entry_body' => 'Wholesale Dashboard diary 2 · Kabir Begum Hearthbarn · Hearthbarn is a wholesale row for Hearthbarn in Mumbai, India. The amount on this row is 615.00 INR. It belongs on the Diary · Hearthbarn book and is not reused by another application.'
            ]
        );
        WholesaleDashboardDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Wholesale Dashboard diary 3 · Nusrat Islam Hearthbarn · Hearthbarn'],
            [
                'attachment_ref' => 'Wholesale Dashboard diary 3 · Nusrat Islam Hearthbarn · Hearthbarn',
                'public_flag' => true,
                'diary_note' => 'Wholesale Dashboard diary 3 · Nusrat Islam Hearthbarn · Hearthbarn is a wholesale row for Hearthbarn in Mumbai, India. The amount on this row is 639.00 INR. It belongs on the Diary · Hearthbarn book and is not reused by another application.',
                'happened_at' => '2026-12-04 10:15:00',
                'follow_up_on' => '2026-12-04',
                'entry_body' => 'Wholesale Dashboard diary 3 · Nusrat Islam Hearthbarn · Hearthbarn is a wholesale row for Hearthbarn in Mumbai, India. The amount on this row is 639.00 INR. It belongs on the Diary · Hearthbarn book and is not reused by another application.'
            ]
        );
        WholesaleDashboardDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Wholesale Dashboard diary 4 · Tariq Begum Hearthbarn · Hearthbarn'],
            [
                'attachment_ref' => 'Wholesale Dashboard diary 4 · Tariq Begum Hearthbarn · Hearthbarn',
                'public_flag' => false,
                'diary_note' => 'Wholesale Dashboard diary 4 · Tariq Begum Hearthbarn · Hearthbarn is a wholesale row for Hearthbarn in Mumbai, India. The amount on this row is 663.00 INR. It belongs on the Diary · Hearthbarn book and is not reused by another application.',
                'happened_at' => '2026-12-05 11:15:00',
                'follow_up_on' => '2026-12-05',
                'entry_body' => 'Wholesale Dashboard diary 4 · Tariq Begum Hearthbarn · Hearthbarn is a wholesale row for Hearthbarn in Mumbai, India. The amount on this row is 663.00 INR. It belongs on the Diary · Hearthbarn book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'wholesale-dashboard-open'],
            [
                'title' => 'How Hearthbarn opens Wholesale Dashboard',
                'excerpt' => 'For wholesale in Mumbai, Hearthbarn uses Wholesale Dashboard instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Hearthbarn in Mumbai runs Wholesale Dashboard from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'wholesale-dashboard-monday'],
            [
                'title' => 'Wholesale Dashboard Monday checklist',
                'category' => 'wholesale',
                'body' => 'Open Wholesale Dashboard, then Money · Hearthbarn, then Diary · Hearthbarn. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}

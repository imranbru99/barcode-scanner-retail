<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BarcodeScannerRetailRecord;
use App\Models\BarcodeScannerRetailParty;
use App\Models\BarcodeScannerRetailCash;
use App\Models\BarcodeScannerRetailCrew;
use App\Models\BarcodeScannerRetailSupply;
use App\Models\BarcodeScannerRetailDiary;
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
                'name' => 'Lumenlane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+97700000004',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@barcode-scanner-retail.test'],
            [
                'name' => 'Amina Islam Lumenlane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+977000000041',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@barcode-scanner-retail.test'],
            [
                'name' => 'Yusuf Begum Lumenlane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+977000000042',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lumenlane',
            'legal_name' => 'Lumenlane Barcode Scanner Retail',
            'tagline' => 'Barcode Scanner Retail in Kathmandu',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Nepal',
            'city' => 'Kathmandu',
            'currency' => 'NPR',
            'address' => '104 Durbar Marg, Kathmandu, Nepal',
            'timezone' => 'Asia/Kathmandu',
            'locale' => 'ne_NP',
            'company_phone' => '+97700000004',
            'company_email' => 'hello@barcode-scanner-retail.test',
            'whatsapp' => '97700000004',
            'service_area' => 'Kathmandu, Nepal',
            'tax_name' => 'VAT',
            'tax_rate' => '13',
            'invoice_prefix' => 'LUME-0004',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                BarcodeScannerRetailRecord::query()->updateOrCreate(
            ['barcode_value' => 'Barcode Scanner Retail record 1 · Amina Islam · Lumenlane'],
            [
                'barcode_value' => 'Barcode Scanner Retail record 1 · Amina Islam · Lumenlane',
                'symbology' => 'ean13',
                'label_count' => 6,
                'scan_location' => 'Kathmandu Scan location 1',
                'matched_sku' => 'Kathmandu Matched SKU 1',
                'window_start' => '2026-12-05 08:15:00'
            ]
        );
        BarcodeScannerRetailRecord::query()->updateOrCreate(
            ['barcode_value' => 'Barcode Scanner Retail record 2 · Yusuf Begum · Lumenlane'],
            [
                'barcode_value' => 'Barcode Scanner Retail record 2 · Yusuf Begum · Lumenlane',
                'symbology' => 'code128',
                'label_count' => 11,
                'scan_location' => 'Kathmandu Scan location 2',
                'matched_sku' => 'Kathmandu Matched SKU 2',
                'window_start' => '2026-12-06 09:15:00'
            ]
        );
        BarcodeScannerRetailRecord::query()->updateOrCreate(
            ['barcode_value' => 'Barcode Scanner Retail record 3 · Noor Islam · Lumenlane'],
            [
                'barcode_value' => 'Barcode Scanner Retail record 3 · Noor Islam · Lumenlane',
                'symbology' => 'qr',
                'label_count' => 16,
                'scan_location' => 'Kathmandu Scan location 3',
                'matched_sku' => 'Kathmandu Matched SKU 3',
                'window_start' => '2026-12-07 10:15:00'
            ]
        );
        BarcodeScannerRetailRecord::query()->updateOrCreate(
            ['barcode_value' => 'Barcode Scanner Retail record 4 · Farid Begum · Lumenlane'],
            [
                'barcode_value' => 'Barcode Scanner Retail record 4 · Farid Begum · Lumenlane',
                'symbology' => 'upc',
                'label_count' => 21,
                'scan_location' => 'Kathmandu Scan location 4',
                'matched_sku' => 'Kathmandu Matched SKU 4',
                'window_start' => '2026-12-08 11:15:00'
            ]
        );
        BarcodeScannerRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Barcode Scanner Retail party 1 · Hana Islam · Lumenlane'],
            [
                'shopper_name' => 'Barcode Scanner Retail party 1 · Hana Islam · Lumenlane',
                'loyalty_code' => 'Kathmandu Loyalty code 1',
                'visit_count' => 6,
                'lifetime_spend' => 127.00,
                'phone_no' => 'Kathmandu Phone 1',
                'location_name' => 'Hana Islam'
            ]
        );
        BarcodeScannerRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Barcode Scanner Retail party 2 · Imran Begum · Lumenlane'],
            [
                'shopper_name' => 'Barcode Scanner Retail party 2 · Imran Begum · Lumenlane',
                'loyalty_code' => 'Kathmandu Loyalty code 2',
                'visit_count' => 11,
                'lifetime_spend' => 151.00,
                'phone_no' => 'Kathmandu Phone 2',
                'location_name' => 'Imran Begum'
            ]
        );
        BarcodeScannerRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Barcode Scanner Retail party 3 · Sadia Islam · Lumenlane'],
            [
                'shopper_name' => 'Barcode Scanner Retail party 3 · Sadia Islam · Lumenlane',
                'loyalty_code' => 'Kathmandu Loyalty code 3',
                'visit_count' => 16,
                'lifetime_spend' => 175.00,
                'phone_no' => 'Kathmandu Phone 3',
                'location_name' => 'Sadia Islam'
            ]
        );
        BarcodeScannerRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Barcode Scanner Retail party 4 · Rahim Begum · Lumenlane'],
            [
                'shopper_name' => 'Barcode Scanner Retail party 4 · Rahim Begum · Lumenlane',
                'loyalty_code' => 'Kathmandu Loyalty code 4',
                'visit_count' => 21,
                'lifetime_spend' => 199.00,
                'phone_no' => 'Kathmandu Phone 4',
                'location_name' => 'Rahim Begum'
            ]
        );
        BarcodeScannerRetailCash::query()->updateOrCreate(
            ['money_title' => 'Barcode Scanner Retail cash 1 · Lamia Islam · Lumenlane'],
            [
                'money_title' => 'Barcode Scanner Retail cash 1 · Lamia Islam · Lumenlane',
                'payer_name' => 'Lamia Islam',
                'due_on' => '2026-12-05',
                'net_amount' => 138.00,
                'money_state' => 'draft',
                'reference_code' => 'Kathmandu Reference 1'
            ]
        );
        BarcodeScannerRetailCash::query()->updateOrCreate(
            ['money_title' => 'Barcode Scanner Retail cash 2 · Kabir Begum · Lumenlane'],
            [
                'money_title' => 'Barcode Scanner Retail cash 2 · Kabir Begum · Lumenlane',
                'payer_name' => 'Kabir Begum',
                'due_on' => '2026-12-06',
                'net_amount' => 162.00,
                'money_state' => 'sent',
                'reference_code' => 'Kathmandu Reference 2'
            ]
        );
        BarcodeScannerRetailCash::query()->updateOrCreate(
            ['money_title' => 'Barcode Scanner Retail cash 3 · Nusrat Islam · Lumenlane'],
            [
                'money_title' => 'Barcode Scanner Retail cash 3 · Nusrat Islam · Lumenlane',
                'payer_name' => 'Nusrat Islam',
                'due_on' => '2026-12-07',
                'net_amount' => 186.00,
                'money_state' => 'partial',
                'reference_code' => 'Kathmandu Reference 3'
            ]
        );
        BarcodeScannerRetailCash::query()->updateOrCreate(
            ['money_title' => 'Barcode Scanner Retail cash 4 · Tariq Begum · Lumenlane'],
            [
                'money_title' => 'Barcode Scanner Retail cash 4 · Tariq Begum · Lumenlane',
                'payer_name' => 'Tariq Begum',
                'due_on' => '2026-12-08',
                'net_amount' => 210.00,
                'money_state' => 'paid',
                'reference_code' => 'Kathmandu Reference 4'
            ]
        );
        BarcodeScannerRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Barcode Scanner Retail crew 1 · Amina Islam Lumenlane · Lumenlane'],
            [
                'crew_name' => 'Barcode Scanner Retail crew 1 · Amina Islam Lumenlane · Lumenlane',
                'role_title' => 'Kathmandu Role title 1',
                'hourly_rate' => 149.00,
                'active_crew' => true,
                'badge_code' => 'Kathmandu Badge 1',
                'crew_note' => 'Barcode Scanner Retail crew 1 · Amina Islam Lumenlane · Lumenlane is a retail row for Lumenlane in Kathmandu, Nepal. The amount on this row is 149.00 NPR. It belongs on the Crew · Kathmandu book and is not reused by another application.'
            ]
        );
        BarcodeScannerRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Barcode Scanner Retail crew 2 · Yusuf Begum Lumenlane · Lumenlane'],
            [
                'crew_name' => 'Barcode Scanner Retail crew 2 · Yusuf Begum Lumenlane · Lumenlane',
                'role_title' => 'Kathmandu Role title 2',
                'hourly_rate' => 173.00,
                'active_crew' => false,
                'badge_code' => 'Kathmandu Badge 2',
                'crew_note' => 'Barcode Scanner Retail crew 2 · Yusuf Begum Lumenlane · Lumenlane is a retail row for Lumenlane in Kathmandu, Nepal. The amount on this row is 173.00 NPR. It belongs on the Crew · Kathmandu book and is not reused by another application.'
            ]
        );
        BarcodeScannerRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Barcode Scanner Retail crew 3 · Noor Islam Lumenlane · Lumenlane'],
            [
                'crew_name' => 'Barcode Scanner Retail crew 3 · Noor Islam Lumenlane · Lumenlane',
                'role_title' => 'Kathmandu Role title 3',
                'hourly_rate' => 197.00,
                'active_crew' => true,
                'badge_code' => 'Kathmandu Badge 3',
                'crew_note' => 'Barcode Scanner Retail crew 3 · Noor Islam Lumenlane · Lumenlane is a retail row for Lumenlane in Kathmandu, Nepal. The amount on this row is 197.00 NPR. It belongs on the Crew · Kathmandu book and is not reused by another application.'
            ]
        );
        BarcodeScannerRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Barcode Scanner Retail crew 4 · Farid Begum Lumenlane · Lumenlane'],
            [
                'crew_name' => 'Barcode Scanner Retail crew 4 · Farid Begum Lumenlane · Lumenlane',
                'role_title' => 'Kathmandu Role title 4',
                'hourly_rate' => 221.00,
                'active_crew' => false,
                'badge_code' => 'Kathmandu Badge 4',
                'crew_note' => 'Barcode Scanner Retail crew 4 · Farid Begum Lumenlane · Lumenlane is a retail row for Lumenlane in Kathmandu, Nepal. The amount on this row is 221.00 NPR. It belongs on the Crew · Kathmandu book and is not reused by another application.'
            ]
        );
        BarcodeScannerRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Barcode Scanner Retail supply 1 · Hana Islam Lumenlane · Lumenlane'],
            [
                'supplier_name' => 'Barcode Scanner Retail supply 1 · Hana Islam Lumenlane · Lumenlane',
                'item_name' => 'Hana Islam Lumenlane',
                'last_cost' => 160.00,
                'next_delivery' => '2026-12-05',
                'contract_until' => '2026-12-05',
                'tax_number' => 'Kathmandu Tax number 1'
            ]
        );
        BarcodeScannerRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Barcode Scanner Retail supply 2 · Imran Begum Lumenlane · Lumenlane'],
            [
                'supplier_name' => 'Barcode Scanner Retail supply 2 · Imran Begum Lumenlane · Lumenlane',
                'item_name' => 'Imran Begum Lumenlane',
                'last_cost' => 184.00,
                'next_delivery' => '2026-12-06',
                'contract_until' => '2026-12-06',
                'tax_number' => 'Kathmandu Tax number 2'
            ]
        );
        BarcodeScannerRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Barcode Scanner Retail supply 3 · Sadia Islam Lumenlane · Lumenlane'],
            [
                'supplier_name' => 'Barcode Scanner Retail supply 3 · Sadia Islam Lumenlane · Lumenlane',
                'item_name' => 'Sadia Islam Lumenlane',
                'last_cost' => 208.00,
                'next_delivery' => '2026-12-07',
                'contract_until' => '2026-12-07',
                'tax_number' => 'Kathmandu Tax number 3'
            ]
        );
        BarcodeScannerRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Barcode Scanner Retail supply 4 · Rahim Begum Lumenlane · Lumenlane'],
            [
                'supplier_name' => 'Barcode Scanner Retail supply 4 · Rahim Begum Lumenlane · Lumenlane',
                'item_name' => 'Rahim Begum Lumenlane',
                'last_cost' => 232.00,
                'next_delivery' => '2026-12-08',
                'contract_until' => '2026-12-08',
                'tax_number' => 'Kathmandu Tax number 4'
            ]
        );
        BarcodeScannerRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Barcode Scanner Retail diary 1 · Lamia Islam Lumenlane · Lumenlane'],
            [
                'entry_title' => 'Barcode Scanner Retail diary 1 · Lamia Islam Lumenlane · Lumenlane',
                'happened_on' => '2026-12-05',
                'follow_up_on' => '2026-12-05',
                'closed_flag' => true,
                'next_step' => 'Kathmandu Next step 1',
                'diary_note' => 'Barcode Scanner Retail diary 1 · Lamia Islam Lumenlane · Lumenlane is a retail row for Lumenlane in Kathmandu, Nepal. The amount on this row is 171.00 NPR. It belongs on the Diary · Lumenlane book and is not reused by another application.'
            ]
        );
        BarcodeScannerRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Barcode Scanner Retail diary 2 · Kabir Begum Lumenlane · Lumenlane'],
            [
                'entry_title' => 'Barcode Scanner Retail diary 2 · Kabir Begum Lumenlane · Lumenlane',
                'happened_on' => '2026-12-06',
                'follow_up_on' => '2026-12-06',
                'closed_flag' => false,
                'next_step' => 'Kathmandu Next step 2',
                'diary_note' => 'Barcode Scanner Retail diary 2 · Kabir Begum Lumenlane · Lumenlane is a retail row for Lumenlane in Kathmandu, Nepal. The amount on this row is 195.00 NPR. It belongs on the Diary · Lumenlane book and is not reused by another application.'
            ]
        );
        BarcodeScannerRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Barcode Scanner Retail diary 3 · Nusrat Islam Lumenlane · Lumenlane'],
            [
                'entry_title' => 'Barcode Scanner Retail diary 3 · Nusrat Islam Lumenlane · Lumenlane',
                'happened_on' => '2026-12-07',
                'follow_up_on' => '2026-12-07',
                'closed_flag' => true,
                'next_step' => 'Kathmandu Next step 3',
                'diary_note' => 'Barcode Scanner Retail diary 3 · Nusrat Islam Lumenlane · Lumenlane is a retail row for Lumenlane in Kathmandu, Nepal. The amount on this row is 219.00 NPR. It belongs on the Diary · Lumenlane book and is not reused by another application.'
            ]
        );
        BarcodeScannerRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Barcode Scanner Retail diary 4 · Tariq Begum Lumenlane · Lumenlane'],
            [
                'entry_title' => 'Barcode Scanner Retail diary 4 · Tariq Begum Lumenlane · Lumenlane',
                'happened_on' => '2026-12-08',
                'follow_up_on' => '2026-12-08',
                'closed_flag' => false,
                'next_step' => 'Kathmandu Next step 4',
                'diary_note' => 'Barcode Scanner Retail diary 4 · Tariq Begum Lumenlane · Lumenlane is a retail row for Lumenlane in Kathmandu, Nepal. The amount on this row is 243.00 NPR. It belongs on the Diary · Lumenlane book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'barcode-scanner-retail-open'],
            [
                'title' => 'How Lumenlane opens Barcode Scanner Retail',
                'excerpt' => 'Barcode Scanner Retail at Lumenlane is how a Kathmandu shop opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Lumenlane in Kathmandu runs Barcode Scanner Retail from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'barcode-scanner-retail-monday'],
            [
                'title' => 'Barcode Scanner Retail Monday checklist',
                'category' => 'retail',
                'body' => 'Open Barcode Scanner Retail, then Money · Lumenlane, then Diary · Lumenlane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}

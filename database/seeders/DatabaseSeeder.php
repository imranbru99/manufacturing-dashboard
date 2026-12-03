<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ManufacturingDashboardRecord;
use App\Models\ManufacturingDashboardParty;
use App\Models\ManufacturingDashboardCash;
use App\Models\ManufacturingDashboardCrew;
use App\Models\ManufacturingDashboardSupply;
use App\Models\ManufacturingDashboardDiary;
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
                'name' => 'Grovehouse Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6100000183',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@manufacturing-dashboard.test'],
            [
                'name' => 'Elena Keller Grovehouse',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+61000001831',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@manufacturing-dashboard.test'],
            [
                'name' => 'Jonas Lind Grovehouse',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+61000001832',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Grovehouse',
            'legal_name' => 'Grovehouse Manufacturing Dashboard',
            'tagline' => 'Manufacturing Dashboard in Sydney',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Australia',
            'city' => 'Sydney',
            'currency' => 'AUD',
            'address' => '283 George Street, Sydney, Australia',
            'timezone' => 'Australia/Sydney',
            'locale' => 'en_AU',
            'company_phone' => '+6100000183',
            'company_email' => 'hello@manufacturing-dashboard.test',
            'whatsapp' => '6100000183',
            'service_area' => 'Sydney, Australia',
            'tax_name' => 'GST',
            'tax_rate' => '10',
            'invoice_prefix' => 'GROV-0183',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ManufacturingDashboardRecord::query()->updateOrCreate(
            ['work_order_no' => 'Manufacturing Dashboard record 1 · Elena Keller Grovehouse · Grovehouse'],
            [
                'work_order_no' => 'Manufacturing Dashboard record 1 · Elena Keller Grovehouse · Grovehouse',
                'batch_code' => 'Sydney Batch 1',
                'qty_good' => 5,
                'plant_note' => 'Manufacturing Dashboard record 1 · Elena Keller Grovehouse · Grovehouse is a manufacturing row for Grovehouse in Sydney, Australia. The amount on this row is 3517.00 AUD. It belongs on the Manufacturing Dashboard book and is not reused by another application.',
                'location_name' => 'Elena Keller Grovehouse',
                'money_amount' => 3517.00
            ]
        );
        ManufacturingDashboardRecord::query()->updateOrCreate(
            ['work_order_no' => 'Manufacturing Dashboard record 2 · Jonas Lind Grovehouse · Grovehouse'],
            [
                'work_order_no' => 'Manufacturing Dashboard record 2 · Jonas Lind Grovehouse · Grovehouse',
                'batch_code' => 'Sydney Batch 2',
                'qty_good' => 10,
                'plant_note' => 'Manufacturing Dashboard record 2 · Jonas Lind Grovehouse · Grovehouse is a manufacturing row for Grovehouse in Sydney, Australia. The amount on this row is 3541.00 AUD. It belongs on the Manufacturing Dashboard book and is not reused by another application.',
                'location_name' => 'Jonas Lind Grovehouse',
                'money_amount' => 3541.00
            ]
        );
        ManufacturingDashboardRecord::query()->updateOrCreate(
            ['work_order_no' => 'Manufacturing Dashboard record 3 · Ines Keller Grovehouse · Grovehouse'],
            [
                'work_order_no' => 'Manufacturing Dashboard record 3 · Ines Keller Grovehouse · Grovehouse',
                'batch_code' => 'Sydney Batch 3',
                'qty_good' => 15,
                'plant_note' => 'Manufacturing Dashboard record 3 · Ines Keller Grovehouse · Grovehouse is a manufacturing row for Grovehouse in Sydney, Australia. The amount on this row is 3565.00 AUD. It belongs on the Manufacturing Dashboard book and is not reused by another application.',
                'location_name' => 'Ines Keller Grovehouse',
                'money_amount' => 3565.00
            ]
        );
        ManufacturingDashboardRecord::query()->updateOrCreate(
            ['work_order_no' => 'Manufacturing Dashboard record 4 · Hugo Lind Grovehouse · Grovehouse'],
            [
                'work_order_no' => 'Manufacturing Dashboard record 4 · Hugo Lind Grovehouse · Grovehouse',
                'batch_code' => 'Sydney Batch 4',
                'qty_good' => 20,
                'plant_note' => 'Manufacturing Dashboard record 4 · Hugo Lind Grovehouse · Grovehouse is a manufacturing row for Grovehouse in Sydney, Australia. The amount on this row is 3589.00 AUD. It belongs on the Manufacturing Dashboard book and is not reused by another application.',
                'location_name' => 'Hugo Lind Grovehouse',
                'money_amount' => 3589.00
            ]
        );
        ManufacturingDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Dashboard party 1 · Greta Keller Grovehouse · Grovehouse'],
            [
                'account_name' => 'Manufacturing Dashboard party 1 · Greta Keller Grovehouse · Grovehouse',
                'contact_name' => 'Greta Keller Grovehouse',
                'city_name' => 'Greta Keller Grovehouse',
                'reference_code' => 'Sydney Reference 1',
                'due_on' => '2026-12-22',
                'window_start' => '2026-12-22 08:15:00'
            ]
        );
        ManufacturingDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Dashboard party 2 · Luca Lind Grovehouse · Grovehouse'],
            [
                'account_name' => 'Manufacturing Dashboard party 2 · Luca Lind Grovehouse · Grovehouse',
                'contact_name' => 'Luca Lind Grovehouse',
                'city_name' => 'Luca Lind Grovehouse',
                'reference_code' => 'Sydney Reference 2',
                'due_on' => '2026-12-23',
                'window_start' => '2026-12-23 09:15:00'
            ]
        );
        ManufacturingDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Dashboard party 3 · Freya Keller Grovehouse · Grovehouse'],
            [
                'account_name' => 'Manufacturing Dashboard party 3 · Freya Keller Grovehouse · Grovehouse',
                'contact_name' => 'Freya Keller Grovehouse',
                'city_name' => 'Freya Keller Grovehouse',
                'reference_code' => 'Sydney Reference 3',
                'due_on' => '2026-12-24',
                'window_start' => '2026-12-24 10:15:00'
            ]
        );
        ManufacturingDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Dashboard party 4 · Mateo Lind Grovehouse · Grovehouse'],
            [
                'account_name' => 'Manufacturing Dashboard party 4 · Mateo Lind Grovehouse · Grovehouse',
                'contact_name' => 'Mateo Lind Grovehouse',
                'city_name' => 'Mateo Lind Grovehouse',
                'reference_code' => 'Sydney Reference 4',
                'due_on' => '2026-12-25',
                'window_start' => '2026-12-25 11:15:00'
            ]
        );
        ManufacturingDashboardCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Dashboard cash 1 · Clara Keller Grovehouse · Grovehouse'],
            [
                'payer_name' => 'Manufacturing Dashboard cash 1 · Clara Keller Grovehouse · Grovehouse',
                'issued_on' => '2026-12-22',
                'net_amount' => 3539.00,
                'reference_code' => 'Sydney Reference 1',
                'chase_on' => '2026-12-22',
                'approved_flag' => true
            ]
        );
        ManufacturingDashboardCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Dashboard cash 2 · Soren Lind Grovehouse · Grovehouse'],
            [
                'payer_name' => 'Manufacturing Dashboard cash 2 · Soren Lind Grovehouse · Grovehouse',
                'issued_on' => '2026-12-23',
                'net_amount' => 3563.00,
                'reference_code' => 'Sydney Reference 2',
                'chase_on' => '2026-12-23',
                'approved_flag' => false
            ]
        );
        ManufacturingDashboardCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Dashboard cash 3 · Petra Keller Grovehouse · Grovehouse'],
            [
                'payer_name' => 'Manufacturing Dashboard cash 3 · Petra Keller Grovehouse · Grovehouse',
                'issued_on' => '2026-12-24',
                'net_amount' => 3587.00,
                'reference_code' => 'Sydney Reference 3',
                'chase_on' => '2026-12-24',
                'approved_flag' => true
            ]
        );
        ManufacturingDashboardCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Dashboard cash 4 · Nolan Lind Grovehouse · Grovehouse'],
            [
                'payer_name' => 'Manufacturing Dashboard cash 4 · Nolan Lind Grovehouse · Grovehouse',
                'issued_on' => '2026-12-25',
                'net_amount' => 3611.00,
                'reference_code' => 'Sydney Reference 4',
                'chase_on' => '2026-12-25',
                'approved_flag' => false
            ]
        );
        ManufacturingDashboardCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Dashboard crew 1 · Elena Keller Grovehouse · Grovehouse'],
            [
                'role_title' => 'Manufacturing Dashboard crew 1 · Elena Keller Grovehouse · Grovehouse',
                'shift_name' => 'open',
                'hired_on' => '2026-12-22',
                'skill_name' => 'Elena Keller Grovehouse',
                'emergency_name' => 'Elena Keller Grovehouse',
                'language_name' => 'Elena Keller Grovehouse'
            ]
        );
        ManufacturingDashboardCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Dashboard crew 2 · Jonas Lind Grovehouse · Grovehouse'],
            [
                'role_title' => 'Manufacturing Dashboard crew 2 · Jonas Lind Grovehouse · Grovehouse',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-23',
                'skill_name' => 'Jonas Lind Grovehouse',
                'emergency_name' => 'Jonas Lind Grovehouse',
                'language_name' => 'Jonas Lind Grovehouse'
            ]
        );
        ManufacturingDashboardCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Dashboard crew 3 · Ines Keller Grovehouse · Grovehouse'],
            [
                'role_title' => 'Manufacturing Dashboard crew 3 · Ines Keller Grovehouse · Grovehouse',
                'shift_name' => 'close',
                'hired_on' => '2026-12-24',
                'skill_name' => 'Ines Keller Grovehouse',
                'emergency_name' => 'Ines Keller Grovehouse',
                'language_name' => 'Ines Keller Grovehouse'
            ]
        );
        ManufacturingDashboardCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Dashboard crew 4 · Hugo Lind Grovehouse · Grovehouse'],
            [
                'role_title' => 'Manufacturing Dashboard crew 4 · Hugo Lind Grovehouse · Grovehouse',
                'shift_name' => 'night',
                'hired_on' => '2026-12-25',
                'skill_name' => 'Hugo Lind Grovehouse',
                'emergency_name' => 'Hugo Lind Grovehouse',
                'language_name' => 'Hugo Lind Grovehouse'
            ]
        );
        ManufacturingDashboardSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Dashboard supply 1 · Greta Keller Grovehouse · Grovehouse'],
            [
                'item_name' => 'Manufacturing Dashboard supply 1 · Greta Keller Grovehouse · Grovehouse',
                'sku_code' => 'Sydney Supplier SKU 1',
                'preferred' => true,
                'min_order' => 5,
                'quality_ok' => true,
                'warehouse_name' => 'Greta Keller Grovehouse'
            ]
        );
        ManufacturingDashboardSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Dashboard supply 2 · Luca Lind Grovehouse · Grovehouse'],
            [
                'item_name' => 'Manufacturing Dashboard supply 2 · Luca Lind Grovehouse · Grovehouse',
                'sku_code' => 'Sydney Supplier SKU 2',
                'preferred' => false,
                'min_order' => 10,
                'quality_ok' => false,
                'warehouse_name' => 'Luca Lind Grovehouse'
            ]
        );
        ManufacturingDashboardSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Dashboard supply 3 · Freya Keller Grovehouse · Grovehouse'],
            [
                'item_name' => 'Manufacturing Dashboard supply 3 · Freya Keller Grovehouse · Grovehouse',
                'sku_code' => 'Sydney Supplier SKU 3',
                'preferred' => true,
                'min_order' => 15,
                'quality_ok' => true,
                'warehouse_name' => 'Freya Keller Grovehouse'
            ]
        );
        ManufacturingDashboardSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Dashboard supply 4 · Mateo Lind Grovehouse · Grovehouse'],
            [
                'item_name' => 'Manufacturing Dashboard supply 4 · Mateo Lind Grovehouse · Grovehouse',
                'sku_code' => 'Sydney Supplier SKU 4',
                'preferred' => false,
                'min_order' => 20,
                'quality_ok' => false,
                'warehouse_name' => 'Mateo Lind Grovehouse'
            ]
        );
        ManufacturingDashboardDiary::query()->updateOrCreate(
            ['owner_name' => 'Manufacturing Dashboard diary 1 · Clara Keller Grovehouse · Grovehouse'],
            [
                'owner_name' => 'Manufacturing Dashboard diary 1 · Clara Keller Grovehouse · Grovehouse',
                'location_name' => 'Clara Keller Grovehouse',
                'follow_up_on' => '2026-12-22',
                'attachment_ref' => 'Sydney File reference 1',
                'cost_impact' => 3572.00,
                'happened_on' => '2026-12-22'
            ]
        );
        ManufacturingDashboardDiary::query()->updateOrCreate(
            ['owner_name' => 'Manufacturing Dashboard diary 2 · Soren Lind Grovehouse · Grovehouse'],
            [
                'owner_name' => 'Manufacturing Dashboard diary 2 · Soren Lind Grovehouse · Grovehouse',
                'location_name' => 'Soren Lind Grovehouse',
                'follow_up_on' => '2026-12-23',
                'attachment_ref' => 'Sydney File reference 2',
                'cost_impact' => 3596.00,
                'happened_on' => '2026-12-23'
            ]
        );
        ManufacturingDashboardDiary::query()->updateOrCreate(
            ['owner_name' => 'Manufacturing Dashboard diary 3 · Petra Keller Grovehouse · Grovehouse'],
            [
                'owner_name' => 'Manufacturing Dashboard diary 3 · Petra Keller Grovehouse · Grovehouse',
                'location_name' => 'Petra Keller Grovehouse',
                'follow_up_on' => '2026-12-24',
                'attachment_ref' => 'Sydney File reference 3',
                'cost_impact' => 3620.00,
                'happened_on' => '2026-12-24'
            ]
        );
        ManufacturingDashboardDiary::query()->updateOrCreate(
            ['owner_name' => 'Manufacturing Dashboard diary 4 · Nolan Lind Grovehouse · Grovehouse'],
            [
                'owner_name' => 'Manufacturing Dashboard diary 4 · Nolan Lind Grovehouse · Grovehouse',
                'location_name' => 'Nolan Lind Grovehouse',
                'follow_up_on' => '2026-12-25',
                'attachment_ref' => 'Sydney File reference 4',
                'cost_impact' => 3644.00,
                'happened_on' => '2026-12-25'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'manufacturing-dashboard-open'],
            [
                'title' => 'How Grovehouse opens Manufacturing Dashboard',
                'excerpt' => 'Grovehouse\'s Manufacturing Dashboard is the manufacturing record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Grovehouse in Sydney runs Manufacturing Dashboard from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'manufacturing-dashboard-monday'],
            [
                'title' => 'Manufacturing Dashboard Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Manufacturing Dashboard, then Money · Grovehouse, then Diary · Grovehouse. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}

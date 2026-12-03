<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PurchaseOrderFarmRecord;
use App\Models\PurchaseOrderFarmParty;
use App\Models\PurchaseOrderFarmCash;
use App\Models\PurchaseOrderFarmCrew;
use App\Models\PurchaseOrderFarmSupply;
use App\Models\PurchaseOrderFarmDiary;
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
                'name' => 'Civicpost Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5600000518',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@purchase-order-farm.test'],
            [
                'name' => 'Mateo Fernandes Civicpost',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+56000005181',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@purchase-order-farm.test'],
            [
                'name' => 'Sofia Ibarra Civicpost',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+56000005182',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Civicpost',
            'legal_name' => 'Civicpost Purchase Order Farm',
            'tagline' => 'Purchase Order Farm in Santiago',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Chile',
            'city' => 'Santiago',
            'currency' => 'CLP',
            'address' => '618 Avenida Providencia, Santiago, Chile',
            'timezone' => 'America/Santiago',
            'locale' => 'es_CL',
            'company_phone' => '+5600000518',
            'company_email' => 'hello@purchase-order-farm.test',
            'whatsapp' => '5600000518',
            'service_area' => 'Santiago, Chile',
            'tax_name' => 'IVA',
            'tax_rate' => '19',
            'invoice_prefix' => 'CIVI-0518',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PurchaseOrderFarmRecord::query()->updateOrCreate(
            ['po_number' => 'Purchase Order Farm record 1 · Mateo Fernandes Civicpost · Civicpost'],
            [
                'po_number' => 'Purchase Order Farm record 1 · Mateo Fernandes Civicpost · Civicpost',
                'vendor_name' => 'Mateo Fernandes Civicpost',
                'line_count' => 70,
                'logged_on' => '2026-12-06',
                'location_name' => 'Mateo Fernandes Civicpost',
                'window_end' => '2026-12-06 08:15:00'
            ]
        );
        PurchaseOrderFarmRecord::query()->updateOrCreate(
            ['po_number' => 'Purchase Order Farm record 2 · Sofia Ibarra Civicpost · Civicpost'],
            [
                'po_number' => 'Purchase Order Farm record 2 · Sofia Ibarra Civicpost · Civicpost',
                'vendor_name' => 'Sofia Ibarra Civicpost',
                'line_count' => 75,
                'logged_on' => '2026-12-07',
                'location_name' => 'Sofia Ibarra Civicpost',
                'window_end' => '2026-12-07 09:15:00'
            ]
        );
        PurchaseOrderFarmRecord::query()->updateOrCreate(
            ['po_number' => 'Purchase Order Farm record 3 · Camila Fernandes Civicpost · Civicpost'],
            [
                'po_number' => 'Purchase Order Farm record 3 · Camila Fernandes Civicpost · Civicpost',
                'vendor_name' => 'Camila Fernandes Civicpost',
                'line_count' => 80,
                'logged_on' => '2026-12-08',
                'location_name' => 'Camila Fernandes Civicpost',
                'window_end' => '2026-12-08 10:15:00'
            ]
        );
        PurchaseOrderFarmRecord::query()->updateOrCreate(
            ['po_number' => 'Purchase Order Farm record 4 · Andre Ibarra Civicpost · Civicpost'],
            [
                'po_number' => 'Purchase Order Farm record 4 · Andre Ibarra Civicpost · Civicpost',
                'vendor_name' => 'Andre Ibarra Civicpost',
                'line_count' => 85,
                'logged_on' => '2026-12-09',
                'location_name' => 'Andre Ibarra Civicpost',
                'window_end' => '2026-12-09 11:15:00'
            ]
        );
        PurchaseOrderFarmParty::query()->updateOrCreate(
            ['account_name' => 'Purchase Order Farm party 1 · Lucia Fernandes Civicpost · Civicpost'],
            [
                'account_name' => 'Purchase Order Farm party 1 · Lucia Fernandes Civicpost · Civicpost',
                'contact_name' => 'Lucia Fernandes Civicpost',
                'credit_ok' => true,
                'tax_amount' => 293.00,
                'external_ref' => 'Santiago External reference 1',
                'condition_note' => 'Purchase Order Farm party 1 · Lucia Fernandes Civicpost · Civicpost is a agriculture row for Civicpost in Santiago, Chile. The amount on this row is 293.00 CLP. It belongs on the Accounts · Purchase Order Farm book and is not reused by another application.'
            ]
        );
        PurchaseOrderFarmParty::query()->updateOrCreate(
            ['account_name' => 'Purchase Order Farm party 2 · Diego Ibarra Civicpost · Civicpost'],
            [
                'account_name' => 'Purchase Order Farm party 2 · Diego Ibarra Civicpost · Civicpost',
                'contact_name' => 'Diego Ibarra Civicpost',
                'credit_ok' => false,
                'tax_amount' => 317.00,
                'external_ref' => 'Santiago External reference 2',
                'condition_note' => 'Purchase Order Farm party 2 · Diego Ibarra Civicpost · Civicpost is a agriculture row for Civicpost in Santiago, Chile. The amount on this row is 317.00 CLP. It belongs on the Accounts · Purchase Order Farm book and is not reused by another application.'
            ]
        );
        PurchaseOrderFarmParty::query()->updateOrCreate(
            ['account_name' => 'Purchase Order Farm party 3 · Valentina Fernandes Civicpost · Civicpost'],
            [
                'account_name' => 'Purchase Order Farm party 3 · Valentina Fernandes Civicpost · Civicpost',
                'contact_name' => 'Valentina Fernandes Civicpost',
                'credit_ok' => true,
                'tax_amount' => 341.00,
                'external_ref' => 'Santiago External reference 3',
                'condition_note' => 'Purchase Order Farm party 3 · Valentina Fernandes Civicpost · Civicpost is a agriculture row for Civicpost in Santiago, Chile. The amount on this row is 341.00 CLP. It belongs on the Accounts · Purchase Order Farm book and is not reused by another application.'
            ]
        );
        PurchaseOrderFarmParty::query()->updateOrCreate(
            ['account_name' => 'Purchase Order Farm party 4 · Noah Ibarra Civicpost · Civicpost'],
            [
                'account_name' => 'Purchase Order Farm party 4 · Noah Ibarra Civicpost · Civicpost',
                'contact_name' => 'Noah Ibarra Civicpost',
                'credit_ok' => false,
                'tax_amount' => 365.00,
                'external_ref' => 'Santiago External reference 4',
                'condition_note' => 'Purchase Order Farm party 4 · Noah Ibarra Civicpost · Civicpost is a agriculture row for Civicpost in Santiago, Chile. The amount on this row is 365.00 CLP. It belongs on the Accounts · Purchase Order Farm book and is not reused by another application.'
            ]
        );
        PurchaseOrderFarmCash::query()->updateOrCreate(
            ['money_title' => 'Purchase Order Farm cash 1 · Isabella Fernandes Civicpost · Civicpost'],
            [
                'money_title' => 'Purchase Order Farm cash 1 · Isabella Fernandes Civicpost · Civicpost',
                'issued_on' => '2026-12-06',
                'due_on' => '2026-12-06',
                'net_amount' => 304.00,
                'chase_on' => '2026-12-06',
                'late_fee' => 304.00
            ]
        );
        PurchaseOrderFarmCash::query()->updateOrCreate(
            ['money_title' => 'Purchase Order Farm cash 2 · Leo Ibarra Civicpost · Civicpost'],
            [
                'money_title' => 'Purchase Order Farm cash 2 · Leo Ibarra Civicpost · Civicpost',
                'issued_on' => '2026-12-07',
                'due_on' => '2026-12-07',
                'net_amount' => 328.00,
                'chase_on' => '2026-12-07',
                'late_fee' => 328.00
            ]
        );
        PurchaseOrderFarmCash::query()->updateOrCreate(
            ['money_title' => 'Purchase Order Farm cash 3 · Maya Fernandes Civicpost · Civicpost'],
            [
                'money_title' => 'Purchase Order Farm cash 3 · Maya Fernandes Civicpost · Civicpost',
                'issued_on' => '2026-12-08',
                'due_on' => '2026-12-08',
                'net_amount' => 352.00,
                'chase_on' => '2026-12-08',
                'late_fee' => 352.00
            ]
        );
        PurchaseOrderFarmCash::query()->updateOrCreate(
            ['money_title' => 'Purchase Order Farm cash 4 · Owen Ibarra Civicpost · Civicpost'],
            [
                'money_title' => 'Purchase Order Farm cash 4 · Owen Ibarra Civicpost · Civicpost',
                'issued_on' => '2026-12-09',
                'due_on' => '2026-12-09',
                'net_amount' => 376.00,
                'chase_on' => '2026-12-09',
                'late_fee' => 376.00
            ]
        );
        PurchaseOrderFarmCrew::query()->updateOrCreate(
            ['crew_name' => 'Purchase Order Farm crew 1 · Mateo Fernandes Civicpost · Civicpost'],
            [
                'crew_name' => 'Purchase Order Farm crew 1 · Mateo Fernandes Civicpost · Civicpost',
                'shift_name' => 'open',
                'hourly_rate' => 315.00,
                'station_name' => 'Mateo Fernandes Civicpost',
                'review_on' => '2026-12-06',
                'emergency_name' => 'Mateo Fernandes Civicpost'
            ]
        );
        PurchaseOrderFarmCrew::query()->updateOrCreate(
            ['crew_name' => 'Purchase Order Farm crew 2 · Sofia Ibarra Civicpost · Civicpost'],
            [
                'crew_name' => 'Purchase Order Farm crew 2 · Sofia Ibarra Civicpost · Civicpost',
                'shift_name' => 'mid',
                'hourly_rate' => 339.00,
                'station_name' => 'Sofia Ibarra Civicpost',
                'review_on' => '2026-12-07',
                'emergency_name' => 'Sofia Ibarra Civicpost'
            ]
        );
        PurchaseOrderFarmCrew::query()->updateOrCreate(
            ['crew_name' => 'Purchase Order Farm crew 3 · Camila Fernandes Civicpost · Civicpost'],
            [
                'crew_name' => 'Purchase Order Farm crew 3 · Camila Fernandes Civicpost · Civicpost',
                'shift_name' => 'close',
                'hourly_rate' => 363.00,
                'station_name' => 'Camila Fernandes Civicpost',
                'review_on' => '2026-12-08',
                'emergency_name' => 'Camila Fernandes Civicpost'
            ]
        );
        PurchaseOrderFarmCrew::query()->updateOrCreate(
            ['crew_name' => 'Purchase Order Farm crew 4 · Andre Ibarra Civicpost · Civicpost'],
            [
                'crew_name' => 'Purchase Order Farm crew 4 · Andre Ibarra Civicpost · Civicpost',
                'shift_name' => 'night',
                'hourly_rate' => 387.00,
                'station_name' => 'Andre Ibarra Civicpost',
                'review_on' => '2026-12-09',
                'emergency_name' => 'Andre Ibarra Civicpost'
            ]
        );
        PurchaseOrderFarmSupply::query()->updateOrCreate(
            ['supplier_name' => 'Purchase Order Farm supply 1 · Lucia Fernandes Civicpost · Civicpost'],
            [
                'supplier_name' => 'Purchase Order Farm supply 1 · Lucia Fernandes Civicpost · Civicpost',
                'sku_code' => 'Santiago Supplier SKU 1',
                'last_cost' => 326.00,
                'preferred' => true,
                'contact_name' => 'Lucia Fernandes Civicpost',
                'warehouse_name' => 'Lucia Fernandes Civicpost'
            ]
        );
        PurchaseOrderFarmSupply::query()->updateOrCreate(
            ['supplier_name' => 'Purchase Order Farm supply 2 · Diego Ibarra Civicpost · Civicpost'],
            [
                'supplier_name' => 'Purchase Order Farm supply 2 · Diego Ibarra Civicpost · Civicpost',
                'sku_code' => 'Santiago Supplier SKU 2',
                'last_cost' => 350.00,
                'preferred' => false,
                'contact_name' => 'Diego Ibarra Civicpost',
                'warehouse_name' => 'Diego Ibarra Civicpost'
            ]
        );
        PurchaseOrderFarmSupply::query()->updateOrCreate(
            ['supplier_name' => 'Purchase Order Farm supply 3 · Valentina Fernandes Civicpost · Civicpost'],
            [
                'supplier_name' => 'Purchase Order Farm supply 3 · Valentina Fernandes Civicpost · Civicpost',
                'sku_code' => 'Santiago Supplier SKU 3',
                'last_cost' => 374.00,
                'preferred' => true,
                'contact_name' => 'Valentina Fernandes Civicpost',
                'warehouse_name' => 'Valentina Fernandes Civicpost'
            ]
        );
        PurchaseOrderFarmSupply::query()->updateOrCreate(
            ['supplier_name' => 'Purchase Order Farm supply 4 · Noah Ibarra Civicpost · Civicpost'],
            [
                'supplier_name' => 'Purchase Order Farm supply 4 · Noah Ibarra Civicpost · Civicpost',
                'sku_code' => 'Santiago Supplier SKU 4',
                'last_cost' => 398.00,
                'preferred' => false,
                'contact_name' => 'Noah Ibarra Civicpost',
                'warehouse_name' => 'Noah Ibarra Civicpost'
            ]
        );
        PurchaseOrderFarmDiary::query()->updateOrCreate(
            ['entry_title' => 'Purchase Order Farm diary 1 · Isabella Fernandes Civicpost · Civicpost'],
            [
                'entry_title' => 'Purchase Order Farm diary 1 · Isabella Fernandes Civicpost · Civicpost',
                'happened_at' => '2026-12-06 08:15:00',
                'follow_up_on' => '2026-12-06',
                'entry_body' => 'Purchase Order Farm diary 1 · Isabella Fernandes Civicpost · Civicpost is a agriculture row for Civicpost in Santiago, Chile. The amount on this row is 337.00 CLP. It belongs on the Diary · Civicpost book and is not reused by another application.',
                'attachment_ref' => 'Santiago File reference 1',
                'cost_impact' => 337.00
            ]
        );
        PurchaseOrderFarmDiary::query()->updateOrCreate(
            ['entry_title' => 'Purchase Order Farm diary 2 · Leo Ibarra Civicpost · Civicpost'],
            [
                'entry_title' => 'Purchase Order Farm diary 2 · Leo Ibarra Civicpost · Civicpost',
                'happened_at' => '2026-12-07 09:15:00',
                'follow_up_on' => '2026-12-07',
                'entry_body' => 'Purchase Order Farm diary 2 · Leo Ibarra Civicpost · Civicpost is a agriculture row for Civicpost in Santiago, Chile. The amount on this row is 361.00 CLP. It belongs on the Diary · Civicpost book and is not reused by another application.',
                'attachment_ref' => 'Santiago File reference 2',
                'cost_impact' => 361.00
            ]
        );
        PurchaseOrderFarmDiary::query()->updateOrCreate(
            ['entry_title' => 'Purchase Order Farm diary 3 · Maya Fernandes Civicpost · Civicpost'],
            [
                'entry_title' => 'Purchase Order Farm diary 3 · Maya Fernandes Civicpost · Civicpost',
                'happened_at' => '2026-12-08 10:15:00',
                'follow_up_on' => '2026-12-08',
                'entry_body' => 'Purchase Order Farm diary 3 · Maya Fernandes Civicpost · Civicpost is a agriculture row for Civicpost in Santiago, Chile. The amount on this row is 385.00 CLP. It belongs on the Diary · Civicpost book and is not reused by another application.',
                'attachment_ref' => 'Santiago File reference 3',
                'cost_impact' => 385.00
            ]
        );
        PurchaseOrderFarmDiary::query()->updateOrCreate(
            ['entry_title' => 'Purchase Order Farm diary 4 · Owen Ibarra Civicpost · Civicpost'],
            [
                'entry_title' => 'Purchase Order Farm diary 4 · Owen Ibarra Civicpost · Civicpost',
                'happened_at' => '2026-12-09 11:15:00',
                'follow_up_on' => '2026-12-09',
                'entry_body' => 'Purchase Order Farm diary 4 · Owen Ibarra Civicpost · Civicpost is a agriculture row for Civicpost in Santiago, Chile. The amount on this row is 409.00 CLP. It belongs on the Diary · Civicpost book and is not reused by another application.',
                'attachment_ref' => 'Santiago File reference 4',
                'cost_impact' => 409.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'purchase-order-farm-open'],
            [
                'title' => 'How Civicpost opens Purchase Order Farm',
                'excerpt' => 'Santiago is where Civicpost put Purchase Order Farm. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Civicpost in Santiago runs Purchase Order Farm from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'purchase-order-farm-monday'],
            [
                'title' => 'Purchase Order Farm Monday checklist',
                'category' => 'agriculture',
                'body' => 'Open Purchase Order Farm, then Money · Civicpost, then Diary · Civicpost. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}

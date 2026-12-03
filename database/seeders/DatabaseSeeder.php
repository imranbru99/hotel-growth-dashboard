<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\HotelGrowthDashboardRecord;
use App\Models\HotelGrowthDashboardParty;
use App\Models\HotelGrowthDashboardCash;
use App\Models\HotelGrowthDashboardCrew;
use App\Models\HotelGrowthDashboardSupply;
use App\Models\HotelGrowthDashboardDiary;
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
                'name' => 'Swiftmill Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4800000575',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@hotel-growth-dashboard.test'],
            [
                'name' => 'Elena Silva Swiftmill',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+48000005751',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@hotel-growth-dashboard.test'],
            [
                'name' => 'Jonas Horvat Swiftmill',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+48000005752',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Swiftmill',
            'legal_name' => 'Swiftmill Hotel Growth Dashboard',
            'tagline' => 'Hotel Growth Dashboard in Warsaw',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Poland',
            'city' => 'Warsaw',
            'currency' => 'PLN',
            'address' => '675 Nowy Swiat, Warsaw, Poland',
            'timezone' => 'Europe/Warsaw',
            'locale' => 'pl_PL',
            'company_phone' => '+4800000575',
            'company_email' => 'hello@hotel-growth-dashboard.test',
            'whatsapp' => '4800000575',
            'service_area' => 'Warsaw, Poland',
            'tax_name' => 'VAT',
            'tax_rate' => '23',
            'invoice_prefix' => 'SWIF-0575',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                HotelGrowthDashboardRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Growth Dashboard record 1 · Elena Silva Swiftmill · Swiftmill'],
            [
                'folio_no' => 'Hotel Growth Dashboard record 1 · Elena Silva Swiftmill · Swiftmill',
                'room_code' => 'Warsaw Room 1',
                'checked_in' => true,
                'priority_band' => 'low',
                'tax_amount' => 1365.00,
                'sequence_no' => 37
            ]
        );
        HotelGrowthDashboardRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Growth Dashboard record 2 · Jonas Horvat Swiftmill · Swiftmill'],
            [
                'folio_no' => 'Hotel Growth Dashboard record 2 · Jonas Horvat Swiftmill · Swiftmill',
                'room_code' => 'Warsaw Room 2',
                'checked_in' => false,
                'priority_band' => 'normal',
                'tax_amount' => 1389.00,
                'sequence_no' => 42
            ]
        );
        HotelGrowthDashboardRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Growth Dashboard record 3 · Ines Silva Swiftmill · Swiftmill'],
            [
                'folio_no' => 'Hotel Growth Dashboard record 3 · Ines Silva Swiftmill · Swiftmill',
                'room_code' => 'Warsaw Room 3',
                'checked_in' => true,
                'priority_band' => 'high',
                'tax_amount' => 1413.00,
                'sequence_no' => 47
            ]
        );
        HotelGrowthDashboardRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Growth Dashboard record 4 · Hugo Horvat Swiftmill · Swiftmill'],
            [
                'folio_no' => 'Hotel Growth Dashboard record 4 · Hugo Horvat Swiftmill · Swiftmill',
                'room_code' => 'Warsaw Room 4',
                'checked_in' => false,
                'priority_band' => 'urgent',
                'tax_amount' => 1437.00,
                'sequence_no' => 52
            ]
        );
        HotelGrowthDashboardParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Growth Dashboard party 1 · Greta Silva Swiftmill · Swiftmill'],
            [
                'guest_name' => 'Hotel Growth Dashboard party 1 · Greta Silva Swiftmill · Swiftmill',
                'folio_no' => 'Warsaw Folio 1',
                'nights' => 37,
                'priority_band' => 'low',
                'quantity_count' => 37,
                'approved_flag' => true
            ]
        );
        HotelGrowthDashboardParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Growth Dashboard party 2 · Luca Horvat Swiftmill · Swiftmill'],
            [
                'guest_name' => 'Hotel Growth Dashboard party 2 · Luca Horvat Swiftmill · Swiftmill',
                'folio_no' => 'Warsaw Folio 2',
                'nights' => 42,
                'priority_band' => 'normal',
                'quantity_count' => 42,
                'approved_flag' => false
            ]
        );
        HotelGrowthDashboardParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Growth Dashboard party 3 · Freya Silva Swiftmill · Swiftmill'],
            [
                'guest_name' => 'Hotel Growth Dashboard party 3 · Freya Silva Swiftmill · Swiftmill',
                'folio_no' => 'Warsaw Folio 3',
                'nights' => 47,
                'priority_band' => 'high',
                'quantity_count' => 47,
                'approved_flag' => true
            ]
        );
        HotelGrowthDashboardParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Growth Dashboard party 4 · Mateo Horvat Swiftmill · Swiftmill'],
            [
                'guest_name' => 'Hotel Growth Dashboard party 4 · Mateo Horvat Swiftmill · Swiftmill',
                'folio_no' => 'Warsaw Folio 4',
                'nights' => 52,
                'priority_band' => 'urgent',
                'quantity_count' => 52,
                'approved_flag' => false
            ]
        );
        HotelGrowthDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Growth Dashboard cash 1 · Clara Silva Swiftmill · Swiftmill'],
            [
                'money_title' => 'Hotel Growth Dashboard cash 1 · Clara Silva Swiftmill · Swiftmill',
                'due_on' => '2026-12-09',
                'paid_amount' => 1387.00,
                'method_name' => 'cash',
                'reference_code' => 'Warsaw Reference 1',
                'approved_flag' => true
            ]
        );
        HotelGrowthDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Growth Dashboard cash 2 · Soren Horvat Swiftmill · Swiftmill'],
            [
                'money_title' => 'Hotel Growth Dashboard cash 2 · Soren Horvat Swiftmill · Swiftmill',
                'due_on' => '2026-12-10',
                'paid_amount' => 1411.00,
                'method_name' => 'card',
                'reference_code' => 'Warsaw Reference 2',
                'approved_flag' => false
            ]
        );
        HotelGrowthDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Growth Dashboard cash 3 · Petra Silva Swiftmill · Swiftmill'],
            [
                'money_title' => 'Hotel Growth Dashboard cash 3 · Petra Silva Swiftmill · Swiftmill',
                'due_on' => '2026-12-11',
                'paid_amount' => 1435.00,
                'method_name' => 'transfer',
                'reference_code' => 'Warsaw Reference 3',
                'approved_flag' => true
            ]
        );
        HotelGrowthDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Growth Dashboard cash 4 · Nolan Horvat Swiftmill · Swiftmill'],
            [
                'money_title' => 'Hotel Growth Dashboard cash 4 · Nolan Horvat Swiftmill · Swiftmill',
                'due_on' => '2026-12-12',
                'paid_amount' => 1459.00,
                'method_name' => 'credit',
                'reference_code' => 'Warsaw Reference 4',
                'approved_flag' => false
            ]
        );
        HotelGrowthDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Growth Dashboard crew 1 · Elena Silva Swiftmill · Swiftmill'],
            [
                'crew_name' => 'Hotel Growth Dashboard crew 1 · Elena Silva Swiftmill · Swiftmill',
                'hourly_rate' => 1398.00,
                'station_name' => 'Elena Silva Swiftmill',
                'skill_name' => 'Elena Silva Swiftmill',
                'review_on' => '2026-12-09',
                'crew_note' => 'Hotel Growth Dashboard crew 1 · Elena Silva Swiftmill · Swiftmill is a hospitality row for Swiftmill in Warsaw, Poland. The amount on this row is 1398.00 PLN. It belongs on the Crew · Warsaw book and is not reused by another application.'
            ]
        );
        HotelGrowthDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Growth Dashboard crew 2 · Jonas Horvat Swiftmill · Swiftmill'],
            [
                'crew_name' => 'Hotel Growth Dashboard crew 2 · Jonas Horvat Swiftmill · Swiftmill',
                'hourly_rate' => 1422.00,
                'station_name' => 'Jonas Horvat Swiftmill',
                'skill_name' => 'Jonas Horvat Swiftmill',
                'review_on' => '2026-12-10',
                'crew_note' => 'Hotel Growth Dashboard crew 2 · Jonas Horvat Swiftmill · Swiftmill is a hospitality row for Swiftmill in Warsaw, Poland. The amount on this row is 1422.00 PLN. It belongs on the Crew · Warsaw book and is not reused by another application.'
            ]
        );
        HotelGrowthDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Growth Dashboard crew 3 · Ines Silva Swiftmill · Swiftmill'],
            [
                'crew_name' => 'Hotel Growth Dashboard crew 3 · Ines Silva Swiftmill · Swiftmill',
                'hourly_rate' => 1446.00,
                'station_name' => 'Ines Silva Swiftmill',
                'skill_name' => 'Ines Silva Swiftmill',
                'review_on' => '2026-12-11',
                'crew_note' => 'Hotel Growth Dashboard crew 3 · Ines Silva Swiftmill · Swiftmill is a hospitality row for Swiftmill in Warsaw, Poland. The amount on this row is 1446.00 PLN. It belongs on the Crew · Warsaw book and is not reused by another application.'
            ]
        );
        HotelGrowthDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Growth Dashboard crew 4 · Hugo Horvat Swiftmill · Swiftmill'],
            [
                'crew_name' => 'Hotel Growth Dashboard crew 4 · Hugo Horvat Swiftmill · Swiftmill',
                'hourly_rate' => 1470.00,
                'station_name' => 'Hugo Horvat Swiftmill',
                'skill_name' => 'Hugo Horvat Swiftmill',
                'review_on' => '2026-12-12',
                'crew_note' => 'Hotel Growth Dashboard crew 4 · Hugo Horvat Swiftmill · Swiftmill is a hospitality row for Swiftmill in Warsaw, Poland. The amount on this row is 1470.00 PLN. It belongs on the Crew · Warsaw book and is not reused by another application.'
            ]
        );
        HotelGrowthDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Growth Dashboard supply 1 · Greta Silva Swiftmill · Swiftmill'],
            [
                'supplier_name' => 'Hotel Growth Dashboard supply 1 · Greta Silva Swiftmill · Swiftmill',
                'last_cost' => 1409.00,
                'lead_days' => 37,
                'preferred' => true,
                'tax_number' => 'Warsaw Tax number 1',
                'currency_code' => 'Warsaw Currency 1'
            ]
        );
        HotelGrowthDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Growth Dashboard supply 2 · Luca Horvat Swiftmill · Swiftmill'],
            [
                'supplier_name' => 'Hotel Growth Dashboard supply 2 · Luca Horvat Swiftmill · Swiftmill',
                'last_cost' => 1433.00,
                'lead_days' => 42,
                'preferred' => false,
                'tax_number' => 'Warsaw Tax number 2',
                'currency_code' => 'Warsaw Currency 2'
            ]
        );
        HotelGrowthDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Growth Dashboard supply 3 · Freya Silva Swiftmill · Swiftmill'],
            [
                'supplier_name' => 'Hotel Growth Dashboard supply 3 · Freya Silva Swiftmill · Swiftmill',
                'last_cost' => 1457.00,
                'lead_days' => 47,
                'preferred' => true,
                'tax_number' => 'Warsaw Tax number 3',
                'currency_code' => 'Warsaw Currency 3'
            ]
        );
        HotelGrowthDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Growth Dashboard supply 4 · Mateo Horvat Swiftmill · Swiftmill'],
            [
                'supplier_name' => 'Hotel Growth Dashboard supply 4 · Mateo Horvat Swiftmill · Swiftmill',
                'last_cost' => 1481.00,
                'lead_days' => 52,
                'preferred' => false,
                'tax_number' => 'Warsaw Tax number 4',
                'currency_code' => 'Warsaw Currency 4'
            ]
        );
        HotelGrowthDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Growth Dashboard diary 1 · Clara Silva Swiftmill · Swiftmill'],
            [
                'entry_title' => 'Hotel Growth Dashboard diary 1 · Clara Silva Swiftmill · Swiftmill',
                'location_name' => 'Clara Silva Swiftmill',
                'closed_flag' => true,
                'minutes_spent' => 37,
                'cost_impact' => 1420.00,
                'public_flag' => true
            ]
        );
        HotelGrowthDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Growth Dashboard diary 2 · Soren Horvat Swiftmill · Swiftmill'],
            [
                'entry_title' => 'Hotel Growth Dashboard diary 2 · Soren Horvat Swiftmill · Swiftmill',
                'location_name' => 'Soren Horvat Swiftmill',
                'closed_flag' => false,
                'minutes_spent' => 42,
                'cost_impact' => 1444.00,
                'public_flag' => false
            ]
        );
        HotelGrowthDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Growth Dashboard diary 3 · Petra Silva Swiftmill · Swiftmill'],
            [
                'entry_title' => 'Hotel Growth Dashboard diary 3 · Petra Silva Swiftmill · Swiftmill',
                'location_name' => 'Petra Silva Swiftmill',
                'closed_flag' => true,
                'minutes_spent' => 47,
                'cost_impact' => 1468.00,
                'public_flag' => true
            ]
        );
        HotelGrowthDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Growth Dashboard diary 4 · Nolan Horvat Swiftmill · Swiftmill'],
            [
                'entry_title' => 'Hotel Growth Dashboard diary 4 · Nolan Horvat Swiftmill · Swiftmill',
                'location_name' => 'Nolan Horvat Swiftmill',
                'closed_flag' => false,
                'minutes_spent' => 52,
                'cost_impact' => 1492.00,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'hotel-growth-dashboard-open'],
            [
                'title' => 'How Swiftmill opens Hotel Growth Dashboard',
                'excerpt' => 'Swiftmill\'s Hotel Growth Dashboard is the hospitality record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Swiftmill in Warsaw runs Hotel Growth Dashboard from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'hotel-growth-dashboard-monday'],
            [
                'title' => 'Hotel Growth Dashboard Monday checklist',
                'category' => 'hospitality',
                'body' => 'Open Hotel Growth Dashboard, then Money · Swiftmill, then Diary · Swiftmill. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}

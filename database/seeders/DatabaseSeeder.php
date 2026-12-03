<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SalonDashboardRecord;
use App\Models\SalonDashboardParty;
use App\Models\SalonDashboardCash;
use App\Models\SalonDashboardCrew;
use App\Models\SalonDashboardSupply;
use App\Models\SalonDashboardDiary;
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
                'name' => 'Juniperfield Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6600000686',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@salon-dashboard.test'],
            [
                'name' => 'Hana Suzuki Juniperfield',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+66000006861',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@salon-dashboard.test'],
            [
                'name' => 'Kenji Sato Juniperfield',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+66000006862',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Juniperfield',
            'legal_name' => 'Juniperfield Salon Dashboard',
            'tagline' => 'Salon Dashboard in Bangkok',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Thailand',
            'city' => 'Bangkok',
            'currency' => 'THB',
            'address' => '786 Sukhumvit, Bangkok, Thailand',
            'timezone' => 'Asia/Bangkok',
            'locale' => 'th_TH',
            'company_phone' => '+6600000686',
            'company_email' => 'hello@salon-dashboard.test',
            'whatsapp' => '6600000686',
            'service_area' => 'Bangkok, Thailand',
            'tax_name' => 'VAT',
            'tax_rate' => '7',
            'invoice_prefix' => 'JUNI-0686',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SalonDashboardRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Dashboard record 1 · Hana Suzuki Juniperfield · Juniperfield'],
            [
                'service_name' => 'Salon Dashboard record 1 · Hana Suzuki Juniperfield · Juniperfield',
                'stylist_name' => 'Hana Suzuki Juniperfield',
                'retail_added' => true,
                'reference_code' => 'Bangkok Reference 1',
                'location_name' => 'Hana Suzuki Juniperfield',
                'quantity_count' => 58
            ]
        );
        SalonDashboardRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Dashboard record 2 · Kenji Sato Juniperfield · Juniperfield'],
            [
                'service_name' => 'Salon Dashboard record 2 · Kenji Sato Juniperfield · Juniperfield',
                'stylist_name' => 'Kenji Sato Juniperfield',
                'retail_added' => false,
                'reference_code' => 'Bangkok Reference 2',
                'location_name' => 'Kenji Sato Juniperfield',
                'quantity_count' => 63
            ]
        );
        SalonDashboardRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Dashboard record 3 · Mei Suzuki Juniperfield · Juniperfield'],
            [
                'service_name' => 'Salon Dashboard record 3 · Mei Suzuki Juniperfield · Juniperfield',
                'stylist_name' => 'Mei Suzuki Juniperfield',
                'retail_added' => true,
                'reference_code' => 'Bangkok Reference 3',
                'location_name' => 'Mei Suzuki Juniperfield',
                'quantity_count' => 68
            ]
        );
        SalonDashboardRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Dashboard record 4 · Sora Sato Juniperfield · Juniperfield'],
            [
                'service_name' => 'Salon Dashboard record 4 · Sora Sato Juniperfield · Juniperfield',
                'stylist_name' => 'Sora Sato Juniperfield',
                'retail_added' => false,
                'reference_code' => 'Bangkok Reference 4',
                'location_name' => 'Sora Sato Juniperfield',
                'quantity_count' => 73
            ]
        );
        SalonDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Salon Dashboard party 1 · Minh Suzuki Juniperfield · Juniperfield'],
            [
                'account_name' => 'Salon Dashboard party 1 · Minh Suzuki Juniperfield · Juniperfield',
                'contact_name' => 'Minh Suzuki Juniperfield',
                'owner_name' => 'Minh Suzuki Juniperfield',
                'window_start' => '2026-12-12 08:15:00',
                'window_end' => '2026-12-12 08:15:00',
                'source_name' => 'Minh Suzuki Juniperfield'
            ]
        );
        SalonDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Salon Dashboard party 2 · Aya Sato Juniperfield · Juniperfield'],
            [
                'account_name' => 'Salon Dashboard party 2 · Aya Sato Juniperfield · Juniperfield',
                'contact_name' => 'Aya Sato Juniperfield',
                'owner_name' => 'Aya Sato Juniperfield',
                'window_start' => '2026-12-13 09:15:00',
                'window_end' => '2026-12-13 09:15:00',
                'source_name' => 'Aya Sato Juniperfield'
            ]
        );
        SalonDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Salon Dashboard party 3 · Wei Suzuki Juniperfield · Juniperfield'],
            [
                'account_name' => 'Salon Dashboard party 3 · Wei Suzuki Juniperfield · Juniperfield',
                'contact_name' => 'Wei Suzuki Juniperfield',
                'owner_name' => 'Wei Suzuki Juniperfield',
                'window_start' => '2026-12-14 10:15:00',
                'window_end' => '2026-12-14 10:15:00',
                'source_name' => 'Wei Suzuki Juniperfield'
            ]
        );
        SalonDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Salon Dashboard party 4 · Haruto Sato Juniperfield · Juniperfield'],
            [
                'account_name' => 'Salon Dashboard party 4 · Haruto Sato Juniperfield · Juniperfield',
                'contact_name' => 'Haruto Sato Juniperfield',
                'owner_name' => 'Haruto Sato Juniperfield',
                'window_start' => '2026-12-15 11:15:00',
                'window_end' => '2026-12-15 11:15:00',
                'source_name' => 'Haruto Sato Juniperfield'
            ]
        );
        SalonDashboardCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Dashboard cash 1 · Linh Suzuki Juniperfield · Juniperfield'],
            [
                'payer_name' => 'Salon Dashboard cash 1 · Linh Suzuki Juniperfield · Juniperfield',
                'due_on' => '2026-12-12',
                'tax_amount' => 3496.00,
                'paid_amount' => 3496.00,
                'reference_code' => 'Bangkok Reference 1',
                'receipt_sent' => true
            ]
        );
        SalonDashboardCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Dashboard cash 2 · Jiwoo Sato Juniperfield · Juniperfield'],
            [
                'payer_name' => 'Salon Dashboard cash 2 · Jiwoo Sato Juniperfield · Juniperfield',
                'due_on' => '2026-12-13',
                'tax_amount' => 3520.00,
                'paid_amount' => 3520.00,
                'reference_code' => 'Bangkok Reference 2',
                'receipt_sent' => false
            ]
        );
        SalonDashboardCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Dashboard cash 3 · An Suzuki Juniperfield · Juniperfield'],
            [
                'payer_name' => 'Salon Dashboard cash 3 · An Suzuki Juniperfield · Juniperfield',
                'due_on' => '2026-12-14',
                'tax_amount' => 3544.00,
                'paid_amount' => 3544.00,
                'reference_code' => 'Bangkok Reference 3',
                'receipt_sent' => true
            ]
        );
        SalonDashboardCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Dashboard cash 4 · Riku Sato Juniperfield · Juniperfield'],
            [
                'payer_name' => 'Salon Dashboard cash 4 · Riku Sato Juniperfield · Juniperfield',
                'due_on' => '2026-12-15',
                'tax_amount' => 3568.00,
                'paid_amount' => 3568.00,
                'reference_code' => 'Bangkok Reference 4',
                'receipt_sent' => false
            ]
        );
        SalonDashboardCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Dashboard crew 1 · Hana Suzuki Juniperfield · Juniperfield'],
            [
                'role_title' => 'Salon Dashboard crew 1 · Hana Suzuki Juniperfield · Juniperfield',
                'hourly_rate' => 3507.00,
                'hours_week' => 58,
                'active_crew' => true,
                'emergency_name' => 'Hana Suzuki Juniperfield',
                'language_name' => 'Hana Suzuki Juniperfield'
            ]
        );
        SalonDashboardCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Dashboard crew 2 · Kenji Sato Juniperfield · Juniperfield'],
            [
                'role_title' => 'Salon Dashboard crew 2 · Kenji Sato Juniperfield · Juniperfield',
                'hourly_rate' => 3531.00,
                'hours_week' => 63,
                'active_crew' => false,
                'emergency_name' => 'Kenji Sato Juniperfield',
                'language_name' => 'Kenji Sato Juniperfield'
            ]
        );
        SalonDashboardCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Dashboard crew 3 · Mei Suzuki Juniperfield · Juniperfield'],
            [
                'role_title' => 'Salon Dashboard crew 3 · Mei Suzuki Juniperfield · Juniperfield',
                'hourly_rate' => 3555.00,
                'hours_week' => 68,
                'active_crew' => true,
                'emergency_name' => 'Mei Suzuki Juniperfield',
                'language_name' => 'Mei Suzuki Juniperfield'
            ]
        );
        SalonDashboardCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Dashboard crew 4 · Sora Sato Juniperfield · Juniperfield'],
            [
                'role_title' => 'Salon Dashboard crew 4 · Sora Sato Juniperfield · Juniperfield',
                'hourly_rate' => 3579.00,
                'hours_week' => 73,
                'active_crew' => false,
                'emergency_name' => 'Sora Sato Juniperfield',
                'language_name' => 'Sora Sato Juniperfield'
            ]
        );
        SalonDashboardSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Dashboard supply 1 · Minh Suzuki Juniperfield · Juniperfield'],
            [
                'item_name' => 'Salon Dashboard supply 1 · Minh Suzuki Juniperfield · Juniperfield',
                'pack_qty' => 58,
                'contact_name' => 'Minh Suzuki Juniperfield',
                'contract_until' => '2026-12-12',
                'quality_ok' => true,
                'currency_code' => 'Bangkok Currency 1'
            ]
        );
        SalonDashboardSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Dashboard supply 2 · Aya Sato Juniperfield · Juniperfield'],
            [
                'item_name' => 'Salon Dashboard supply 2 · Aya Sato Juniperfield · Juniperfield',
                'pack_qty' => 63,
                'contact_name' => 'Aya Sato Juniperfield',
                'contract_until' => '2026-12-13',
                'quality_ok' => false,
                'currency_code' => 'Bangkok Currency 2'
            ]
        );
        SalonDashboardSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Dashboard supply 3 · Wei Suzuki Juniperfield · Juniperfield'],
            [
                'item_name' => 'Salon Dashboard supply 3 · Wei Suzuki Juniperfield · Juniperfield',
                'pack_qty' => 68,
                'contact_name' => 'Wei Suzuki Juniperfield',
                'contract_until' => '2026-12-14',
                'quality_ok' => true,
                'currency_code' => 'Bangkok Currency 3'
            ]
        );
        SalonDashboardSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Dashboard supply 4 · Haruto Sato Juniperfield · Juniperfield'],
            [
                'item_name' => 'Salon Dashboard supply 4 · Haruto Sato Juniperfield · Juniperfield',
                'pack_qty' => 73,
                'contact_name' => 'Haruto Sato Juniperfield',
                'contract_until' => '2026-12-15',
                'quality_ok' => false,
                'currency_code' => 'Bangkok Currency 4'
            ]
        );
        SalonDashboardDiary::query()->updateOrCreate(
            ['location_name' => 'Salon Dashboard diary 1 · Linh Suzuki Juniperfield · Juniperfield'],
            [
                'location_name' => 'Salon Dashboard diary 1 · Linh Suzuki Juniperfield · Juniperfield',
                'follow_up_on' => '2026-12-12',
                'severity' => 'info',
                'cost_impact' => 3529.00,
                'public_flag' => true,
                'happened_on' => '2026-12-12'
            ]
        );
        SalonDashboardDiary::query()->updateOrCreate(
            ['location_name' => 'Salon Dashboard diary 2 · Jiwoo Sato Juniperfield · Juniperfield'],
            [
                'location_name' => 'Salon Dashboard diary 2 · Jiwoo Sato Juniperfield · Juniperfield',
                'follow_up_on' => '2026-12-13',
                'severity' => 'watch',
                'cost_impact' => 3553.00,
                'public_flag' => false,
                'happened_on' => '2026-12-13'
            ]
        );
        SalonDashboardDiary::query()->updateOrCreate(
            ['location_name' => 'Salon Dashboard diary 3 · An Suzuki Juniperfield · Juniperfield'],
            [
                'location_name' => 'Salon Dashboard diary 3 · An Suzuki Juniperfield · Juniperfield',
                'follow_up_on' => '2026-12-14',
                'severity' => 'act',
                'cost_impact' => 3577.00,
                'public_flag' => true,
                'happened_on' => '2026-12-14'
            ]
        );
        SalonDashboardDiary::query()->updateOrCreate(
            ['location_name' => 'Salon Dashboard diary 4 · Riku Sato Juniperfield · Juniperfield'],
            [
                'location_name' => 'Salon Dashboard diary 4 · Riku Sato Juniperfield · Juniperfield',
                'follow_up_on' => '2026-12-15',
                'severity' => 'stop',
                'cost_impact' => 3601.00,
                'public_flag' => false,
                'happened_on' => '2026-12-15'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'salon-dashboard-open'],
            [
                'title' => 'How Juniperfield opens Salon Dashboard',
                'excerpt' => 'Bangkok is where Juniperfield put Salon Dashboard. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Juniperfield in Bangkok runs Salon Dashboard from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'salon-dashboard-monday'],
            [
                'title' => 'Salon Dashboard Monday checklist',
                'category' => 'salon and wellness',
                'body' => 'Open Salon Dashboard, then Money · Juniperfield, then Diary · Juniperfield. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ServiceQuoteGeneratorRecord;
use App\Models\ServiceQuoteGeneratorParty;
use App\Models\ServiceQuoteGeneratorCash;
use App\Models\ServiceQuoteGeneratorCrew;
use App\Models\ServiceQuoteGeneratorSupply;
use App\Models\ServiceQuoteGeneratorDiary;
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
                'name' => 'Goldenfield Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+21200000673',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@service-quote-generator.test'],
            [
                'name' => 'Amara Diallo Goldenfield',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+212000006731',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@service-quote-generator.test'],
            [
                'name' => 'Chika Bello Goldenfield',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+212000006732',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Goldenfield',
            'legal_name' => 'Goldenfield Service Quote Generator',
            'tagline' => 'Service Quote Generator in Casablanca',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Morocco',
            'city' => 'Casablanca',
            'currency' => 'MAD',
            'address' => '773 Boulevard Zerktouni, Casablanca, Morocco',
            'timezone' => 'Africa/Casablanca',
            'locale' => 'fr_MA',
            'company_phone' => '+21200000673',
            'company_email' => 'hello@service-quote-generator.test',
            'whatsapp' => '21200000673',
            'service_area' => 'Casablanca, Morocco',
            'tax_name' => 'VAT',
            'tax_rate' => '20',
            'invoice_prefix' => 'GOLD-0673',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ServiceQuoteGeneratorRecord::query()->updateOrCreate(
            ['quote_no' => 'Service Quote Generator record 1 · Amara Diallo Goldenfield · Goldenfield'],
            [
                'quote_no' => 'Service Quote Generator record 1 · Amara Diallo Goldenfield · Goldenfield',
                'prospect_name' => 'Amara Diallo Goldenfield',
                'margin_pct' => 45,
                'reference_code' => 'Casablanca Reference 1',
                'channel_name' => 'Amara Diallo Goldenfield',
                'location_name' => 'Amara Diallo Goldenfield'
            ]
        );
        ServiceQuoteGeneratorRecord::query()->updateOrCreate(
            ['quote_no' => 'Service Quote Generator record 2 · Chika Bello Goldenfield · Goldenfield'],
            [
                'quote_no' => 'Service Quote Generator record 2 · Chika Bello Goldenfield · Goldenfield',
                'prospect_name' => 'Chika Bello Goldenfield',
                'margin_pct' => 50,
                'reference_code' => 'Casablanca Reference 2',
                'channel_name' => 'Chika Bello Goldenfield',
                'location_name' => 'Chika Bello Goldenfield'
            ]
        );
        ServiceQuoteGeneratorRecord::query()->updateOrCreate(
            ['quote_no' => 'Service Quote Generator record 3 · Kwame Diallo Goldenfield · Goldenfield'],
            [
                'quote_no' => 'Service Quote Generator record 3 · Kwame Diallo Goldenfield · Goldenfield',
                'prospect_name' => 'Kwame Diallo Goldenfield',
                'margin_pct' => 55,
                'reference_code' => 'Casablanca Reference 3',
                'channel_name' => 'Kwame Diallo Goldenfield',
                'location_name' => 'Kwame Diallo Goldenfield'
            ]
        );
        ServiceQuoteGeneratorRecord::query()->updateOrCreate(
            ['quote_no' => 'Service Quote Generator record 4 · Amina Bello Goldenfield · Goldenfield'],
            [
                'quote_no' => 'Service Quote Generator record 4 · Amina Bello Goldenfield · Goldenfield',
                'prospect_name' => 'Amina Bello Goldenfield',
                'margin_pct' => 60,
                'reference_code' => 'Casablanca Reference 4',
                'channel_name' => 'Amina Bello Goldenfield',
                'location_name' => 'Amina Bello Goldenfield'
            ]
        );
        ServiceQuoteGeneratorParty::query()->updateOrCreate(
            ['account_name' => 'Service Quote Generator party 1 · Jelani Diallo Goldenfield · Goldenfield'],
            [
                'account_name' => 'Service Quote Generator party 1 · Jelani Diallo Goldenfield · Goldenfield',
                'contact_name' => 'Jelani Diallo Goldenfield',
                'owner_name' => 'Jelani Diallo Goldenfield',
                'location_name' => 'Jelani Diallo Goldenfield',
                'handler_name' => 'Jelani Diallo Goldenfield',
                'condition_note' => 'Service Quote Generator party 1 · Jelani Diallo Goldenfield · Goldenfield is a professional services row for Goldenfield in Casablanca, Morocco. The amount on this row is 3238.00 MAD. It belongs on the Accounts · Service Quote Generator book and is not reused by another application.'
            ]
        );
        ServiceQuoteGeneratorParty::query()->updateOrCreate(
            ['account_name' => 'Service Quote Generator party 2 · Zuri Bello Goldenfield · Goldenfield'],
            [
                'account_name' => 'Service Quote Generator party 2 · Zuri Bello Goldenfield · Goldenfield',
                'contact_name' => 'Zuri Bello Goldenfield',
                'owner_name' => 'Zuri Bello Goldenfield',
                'location_name' => 'Zuri Bello Goldenfield',
                'handler_name' => 'Zuri Bello Goldenfield',
                'condition_note' => 'Service Quote Generator party 2 · Zuri Bello Goldenfield · Goldenfield is a professional services row for Goldenfield in Casablanca, Morocco. The amount on this row is 3262.00 MAD. It belongs on the Accounts · Service Quote Generator book and is not reused by another application.'
            ]
        );
        ServiceQuoteGeneratorParty::query()->updateOrCreate(
            ['account_name' => 'Service Quote Generator party 3 · Kofi Diallo Goldenfield · Goldenfield'],
            [
                'account_name' => 'Service Quote Generator party 3 · Kofi Diallo Goldenfield · Goldenfield',
                'contact_name' => 'Kofi Diallo Goldenfield',
                'owner_name' => 'Kofi Diallo Goldenfield',
                'location_name' => 'Kofi Diallo Goldenfield',
                'handler_name' => 'Kofi Diallo Goldenfield',
                'condition_note' => 'Service Quote Generator party 3 · Kofi Diallo Goldenfield · Goldenfield is a professional services row for Goldenfield in Casablanca, Morocco. The amount on this row is 3286.00 MAD. It belongs on the Accounts · Service Quote Generator book and is not reused by another application.'
            ]
        );
        ServiceQuoteGeneratorParty::query()->updateOrCreate(
            ['account_name' => 'Service Quote Generator party 4 · Ayo Bello Goldenfield · Goldenfield'],
            [
                'account_name' => 'Service Quote Generator party 4 · Ayo Bello Goldenfield · Goldenfield',
                'contact_name' => 'Ayo Bello Goldenfield',
                'owner_name' => 'Ayo Bello Goldenfield',
                'location_name' => 'Ayo Bello Goldenfield',
                'handler_name' => 'Ayo Bello Goldenfield',
                'condition_note' => 'Service Quote Generator party 4 · Ayo Bello Goldenfield · Goldenfield is a professional services row for Goldenfield in Casablanca, Morocco. The amount on this row is 3310.00 MAD. It belongs on the Accounts · Service Quote Generator book and is not reused by another application.'
            ]
        );
        ServiceQuoteGeneratorCash::query()->updateOrCreate(
            ['payer_name' => 'Service Quote Generator cash 1 · Imani Diallo Goldenfield · Goldenfield'],
            [
                'payer_name' => 'Service Quote Generator cash 1 · Imani Diallo Goldenfield · Goldenfield',
                'issued_on' => '2026-12-26',
                'money_state' => 'draft',
                'receipt_sent' => true,
                'approved_flag' => true,
                'money_note' => 'Service Quote Generator cash 1 · Imani Diallo Goldenfield · Goldenfield is a professional services row for Goldenfield in Casablanca, Morocco. The amount on this row is 3249.00 MAD. It belongs on the Money · Goldenfield book and is not reused by another application.'
            ]
        );
        ServiceQuoteGeneratorCash::query()->updateOrCreate(
            ['payer_name' => 'Service Quote Generator cash 2 · Thabo Bello Goldenfield · Goldenfield'],
            [
                'payer_name' => 'Service Quote Generator cash 2 · Thabo Bello Goldenfield · Goldenfield',
                'issued_on' => '2026-12-27',
                'money_state' => 'sent',
                'receipt_sent' => false,
                'approved_flag' => false,
                'money_note' => 'Service Quote Generator cash 2 · Thabo Bello Goldenfield · Goldenfield is a professional services row for Goldenfield in Casablanca, Morocco. The amount on this row is 3273.00 MAD. It belongs on the Money · Goldenfield book and is not reused by another application.'
            ]
        );
        ServiceQuoteGeneratorCash::query()->updateOrCreate(
            ['payer_name' => 'Service Quote Generator cash 3 · Nia Diallo Goldenfield · Goldenfield'],
            [
                'payer_name' => 'Service Quote Generator cash 3 · Nia Diallo Goldenfield · Goldenfield',
                'issued_on' => '2026-12-01',
                'money_state' => 'partial',
                'receipt_sent' => true,
                'approved_flag' => true,
                'money_note' => 'Service Quote Generator cash 3 · Nia Diallo Goldenfield · Goldenfield is a professional services row for Goldenfield in Casablanca, Morocco. The amount on this row is 3297.00 MAD. It belongs on the Money · Goldenfield book and is not reused by another application.'
            ]
        );
        ServiceQuoteGeneratorCash::query()->updateOrCreate(
            ['payer_name' => 'Service Quote Generator cash 4 · Sefu Bello Goldenfield · Goldenfield'],
            [
                'payer_name' => 'Service Quote Generator cash 4 · Sefu Bello Goldenfield · Goldenfield',
                'issued_on' => '2026-12-02',
                'money_state' => 'paid',
                'receipt_sent' => false,
                'approved_flag' => false,
                'money_note' => 'Service Quote Generator cash 4 · Sefu Bello Goldenfield · Goldenfield is a professional services row for Goldenfield in Casablanca, Morocco. The amount on this row is 3321.00 MAD. It belongs on the Money · Goldenfield book and is not reused by another application.'
            ]
        );
        ServiceQuoteGeneratorCrew::query()->updateOrCreate(
            ['role_title' => 'Service Quote Generator crew 1 · Amara Diallo Goldenfield · Goldenfield'],
            [
                'role_title' => 'Service Quote Generator crew 1 · Amara Diallo Goldenfield · Goldenfield',
                'hourly_rate' => 3260.00,
                'phone_no' => 'Casablanca Phone 1',
                'active_crew' => true,
                'skill_name' => 'Amara Diallo Goldenfield',
                'crew_note' => 'Service Quote Generator crew 1 · Amara Diallo Goldenfield · Goldenfield is a professional services row for Goldenfield in Casablanca, Morocco. The amount on this row is 3260.00 MAD. It belongs on the Crew · Casablanca book and is not reused by another application.'
            ]
        );
        ServiceQuoteGeneratorCrew::query()->updateOrCreate(
            ['role_title' => 'Service Quote Generator crew 2 · Chika Bello Goldenfield · Goldenfield'],
            [
                'role_title' => 'Service Quote Generator crew 2 · Chika Bello Goldenfield · Goldenfield',
                'hourly_rate' => 3284.00,
                'phone_no' => 'Casablanca Phone 2',
                'active_crew' => false,
                'skill_name' => 'Chika Bello Goldenfield',
                'crew_note' => 'Service Quote Generator crew 2 · Chika Bello Goldenfield · Goldenfield is a professional services row for Goldenfield in Casablanca, Morocco. The amount on this row is 3284.00 MAD. It belongs on the Crew · Casablanca book and is not reused by another application.'
            ]
        );
        ServiceQuoteGeneratorCrew::query()->updateOrCreate(
            ['role_title' => 'Service Quote Generator crew 3 · Kwame Diallo Goldenfield · Goldenfield'],
            [
                'role_title' => 'Service Quote Generator crew 3 · Kwame Diallo Goldenfield · Goldenfield',
                'hourly_rate' => 3308.00,
                'phone_no' => 'Casablanca Phone 3',
                'active_crew' => true,
                'skill_name' => 'Kwame Diallo Goldenfield',
                'crew_note' => 'Service Quote Generator crew 3 · Kwame Diallo Goldenfield · Goldenfield is a professional services row for Goldenfield in Casablanca, Morocco. The amount on this row is 3308.00 MAD. It belongs on the Crew · Casablanca book and is not reused by another application.'
            ]
        );
        ServiceQuoteGeneratorCrew::query()->updateOrCreate(
            ['role_title' => 'Service Quote Generator crew 4 · Amina Bello Goldenfield · Goldenfield'],
            [
                'role_title' => 'Service Quote Generator crew 4 · Amina Bello Goldenfield · Goldenfield',
                'hourly_rate' => 3332.00,
                'phone_no' => 'Casablanca Phone 4',
                'active_crew' => false,
                'skill_name' => 'Amina Bello Goldenfield',
                'crew_note' => 'Service Quote Generator crew 4 · Amina Bello Goldenfield · Goldenfield is a professional services row for Goldenfield in Casablanca, Morocco. The amount on this row is 3332.00 MAD. It belongs on the Crew · Casablanca book and is not reused by another application.'
            ]
        );
        ServiceQuoteGeneratorSupply::query()->updateOrCreate(
            ['item_name' => 'Service Quote Generator supply 1 · Jelani Diallo Goldenfield · Goldenfield'],
            [
                'item_name' => 'Service Quote Generator supply 1 · Jelani Diallo Goldenfield · Goldenfield',
                'pack_qty' => 45,
                'lead_days' => 45,
                'preferred' => true,
                'quality_ok' => true,
                'currency_code' => 'Casablanca Currency 1'
            ]
        );
        ServiceQuoteGeneratorSupply::query()->updateOrCreate(
            ['item_name' => 'Service Quote Generator supply 2 · Zuri Bello Goldenfield · Goldenfield'],
            [
                'item_name' => 'Service Quote Generator supply 2 · Zuri Bello Goldenfield · Goldenfield',
                'pack_qty' => 50,
                'lead_days' => 50,
                'preferred' => false,
                'quality_ok' => false,
                'currency_code' => 'Casablanca Currency 2'
            ]
        );
        ServiceQuoteGeneratorSupply::query()->updateOrCreate(
            ['item_name' => 'Service Quote Generator supply 3 · Kofi Diallo Goldenfield · Goldenfield'],
            [
                'item_name' => 'Service Quote Generator supply 3 · Kofi Diallo Goldenfield · Goldenfield',
                'pack_qty' => 55,
                'lead_days' => 55,
                'preferred' => true,
                'quality_ok' => true,
                'currency_code' => 'Casablanca Currency 3'
            ]
        );
        ServiceQuoteGeneratorSupply::query()->updateOrCreate(
            ['item_name' => 'Service Quote Generator supply 4 · Ayo Bello Goldenfield · Goldenfield'],
            [
                'item_name' => 'Service Quote Generator supply 4 · Ayo Bello Goldenfield · Goldenfield',
                'pack_qty' => 60,
                'lead_days' => 60,
                'preferred' => false,
                'quality_ok' => false,
                'currency_code' => 'Casablanca Currency 4'
            ]
        );
        ServiceQuoteGeneratorDiary::query()->updateOrCreate(
            ['owner_name' => 'Service Quote Generator diary 1 · Imani Diallo Goldenfield · Goldenfield'],
            [
                'owner_name' => 'Service Quote Generator diary 1 · Imani Diallo Goldenfield · Goldenfield',
                'closed_flag' => true,
                'attachment_ref' => 'Casablanca File reference 1',
                'cost_impact' => 3282.00,
                'public_flag' => true,
                'happened_on' => '2026-12-26'
            ]
        );
        ServiceQuoteGeneratorDiary::query()->updateOrCreate(
            ['owner_name' => 'Service Quote Generator diary 2 · Thabo Bello Goldenfield · Goldenfield'],
            [
                'owner_name' => 'Service Quote Generator diary 2 · Thabo Bello Goldenfield · Goldenfield',
                'closed_flag' => false,
                'attachment_ref' => 'Casablanca File reference 2',
                'cost_impact' => 3306.00,
                'public_flag' => false,
                'happened_on' => '2026-12-27'
            ]
        );
        ServiceQuoteGeneratorDiary::query()->updateOrCreate(
            ['owner_name' => 'Service Quote Generator diary 3 · Nia Diallo Goldenfield · Goldenfield'],
            [
                'owner_name' => 'Service Quote Generator diary 3 · Nia Diallo Goldenfield · Goldenfield',
                'closed_flag' => true,
                'attachment_ref' => 'Casablanca File reference 3',
                'cost_impact' => 3330.00,
                'public_flag' => true,
                'happened_on' => '2026-12-01'
            ]
        );
        ServiceQuoteGeneratorDiary::query()->updateOrCreate(
            ['owner_name' => 'Service Quote Generator diary 4 · Sefu Bello Goldenfield · Goldenfield'],
            [
                'owner_name' => 'Service Quote Generator diary 4 · Sefu Bello Goldenfield · Goldenfield',
                'closed_flag' => false,
                'attachment_ref' => 'Casablanca File reference 4',
                'cost_impact' => 3354.00,
                'public_flag' => false,
                'happened_on' => '2026-12-02'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'service-quote-generator-open'],
            [
                'title' => 'How Goldenfield opens Service Quote Generator',
                'excerpt' => 'Service Quote Generator is the operating desk Goldenfield uses in Casablanca for professional services work: customers, stock, money, and the people on the office.',
                'body' => 'Goldenfield in Casablanca runs Service Quote Generator from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'service-quote-generator-monday'],
            [
                'title' => 'Service Quote Generator Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Service Quote Generator, then Money · Goldenfield, then Diary · Goldenfield. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}

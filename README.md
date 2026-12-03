# Goldenfield

Service Quote Generator is the operating desk Goldenfield uses in Casablanca for professional services work: customers, stock, money, and the people on the office.

![Dashboard of Goldenfield](docs/screenshots/dashboard.svg)

Service Quote Generator is the professional services desk Goldenfield runs in Casablanca, Morocco. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in MAD. Tax is seeded as VAT at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Goldenfield
- Admin at `/admin` with a dashboard that counts every book in MAD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `GOLD-0673`
- Three roles: owner, lead, and floor
- Sample rows that name Goldenfield and are not the rows of another app
- Chat on the public site
- Morocco profile: MAD, VAT 20%, timezone Africa/Casablanca, locale fr_MA, address 773 Boulevard Zerktouni
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Goldenfield uses Service Quote Generator to keep the day's work in Casablanca: the main record, the people who pay, the money in MAD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `GOLD-0673`

This copy is seeded for Morocco (MAD, VAT 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Goldenfield only.

## Books

### Service Quote Generator

Table `b0673_record`.

- **Quote number** (`quote_no`, string)
- **Prospect** (`prospect_name`, string)
- **Margin percent** (`margin_pct`, int)
- **Reference** (`reference_code`, string)
- **Channel** (`channel_name`, string)
- **Location** (`location_name`, string)

Sample rows already loaded:

- Service Quote Generator record 1 · Amara Diallo Goldenfield · Goldenfield · 3227.00
- Service Quote Generator record 2 · Chika Bello Goldenfield · Goldenfield · 3251.00
- Service Quote Generator record 3 · Kwame Diallo Goldenfield · Goldenfield · 3275.00
- Service Quote Generator record 4 · Amina Bello Goldenfield · Goldenfield · 3299.00

### Accounts · Service Quote Generator

Table `b0673_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Handler** (`handler_name`, string)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Service Quote Generator party 1 · Jelani Diallo Goldenfield · Goldenfield · 3238.00
- Service Quote Generator party 2 · Zuri Bello Goldenfield · Goldenfield · 3262.00
- Service Quote Generator party 3 · Kofi Diallo Goldenfield · Goldenfield · 3286.00
- Service Quote Generator party 4 · Ayo Bello Goldenfield · Goldenfield · 3310.00

### Money · Goldenfield

Table `b0673_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Money state** (`money_state`, select)
- **Receipt sent** (`receipt_sent`, bool)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Service Quote Generator cash 1 · Imani Diallo Goldenfield · Goldenfield · 3249.00
- Service Quote Generator cash 2 · Thabo Bello Goldenfield · Goldenfield · 3273.00
- Service Quote Generator cash 3 · Nia Diallo Goldenfield · Goldenfield · 3297.00
- Service Quote Generator cash 4 · Sefu Bello Goldenfield · Goldenfield · 3321.00

### Crew · Casablanca

Table `b0673_crew`.

- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Service Quote Generator crew 1 · Amara Diallo Goldenfield · Goldenfield · 3260.00
- Service Quote Generator crew 2 · Chika Bello Goldenfield · Goldenfield · 3284.00
- Service Quote Generator crew 3 · Kwame Diallo Goldenfield · Goldenfield · 3308.00
- Service Quote Generator crew 4 · Amina Bello Goldenfield · Goldenfield · 3332.00

### Suppliers · Service Quote Generator

Table `b0673_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Quality ok** (`quality_ok`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Service Quote Generator supply 1 · Jelani Diallo Goldenfield · Goldenfield · 3271.00
- Service Quote Generator supply 2 · Zuri Bello Goldenfield · Goldenfield · 3295.00
- Service Quote Generator supply 3 · Kofi Diallo Goldenfield · Goldenfield · 3319.00
- Service Quote Generator supply 4 · Ayo Bello Goldenfield · Goldenfield · 3343.00

### Diary · Goldenfield

Table `b0673_diary`.

- **Owner** (`owner_name`, string)
- **Closed** (`closed_flag`, bool)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Service Quote Generator diary 1 · Imani Diallo Goldenfield · Goldenfield · 3282.00
- Service Quote Generator diary 2 · Thabo Bello Goldenfield · Goldenfield · 3306.00
- Service Quote Generator diary 3 · Nia Diallo Goldenfield · Goldenfield · 3330.00
- Service Quote Generator diary 4 · Sefu Bello Goldenfield · Goldenfield · 3354.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Goldenfield Owner | admin@example.com | password | Every book, settings, and users |
| Amara Diallo Goldenfield | manager@service-quote-generator.test | password | Money, crew, and suppliers |
| Chika Bello Goldenfield | staff@service-quote-generator.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Service Quote Generator**. The first sample already there is “Service Quote Generator record 1 · Amara Diallo Goldenfield · Goldenfield”.
3. The lead checks **Money · Goldenfield** and marks what was paid.
4. Crew changes go on **Crew · Casablanca**. Supplier changes go on **Suppliers · Service Quote Generator**.
5. The day closes with a line on **Diary · Goldenfield**.
6. Settings is where the owner changes the logo, the Morocco tax, or the MAD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Goldenfield.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Goldenfield uses it for the desk assistant: draft a reply, summarize **Diary · Goldenfield**, or turn a professional services note into a customer message in the language of Morocco.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Goldenfield uses it when a MAD document has to print in the script Casablanca actually uses. An invoice prefix `GOLD-0673`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Service Quote Generator stay readable in the local script. A post, a knowledge article, or a record title from **Service Quote Generator** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Goldenfield in Casablanca
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in MAD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Morocco and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99


# Juniperfield

Bangkok is where Juniperfield put Salon Dashboard. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Juniperfield](docs/screenshots/dashboard.svg)

Salon Dashboard is the salon and wellness desk Juniperfield runs in Bangkok, Thailand. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in THB. Tax is seeded as VAT at 7%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Juniperfield
- Admin at `/admin` with a dashboard that counts every book in THB
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `JUNI-0686`
- Three roles: owner, lead, and floor
- Sample rows that name Juniperfield and are not the rows of another app
- Chat on the public site
- Thailand profile: THB, VAT 7%, timezone Asia/Bangkok, locale th_TH, address 786 Sukhumvit
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Juniperfield uses Salon Dashboard to keep the day's work in Bangkok: the main record, the people who pay, the money in THB, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `JUNI-0686`

This copy is seeded for Thailand (THB, VAT 7%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Juniperfield only.

## Books

### Salon Dashboard

Table `b0686_record`.

- **Service** (`service_name`, string)
- **Stylist** (`stylist_name`, string)
- **Retail added** (`retail_added`, bool)
- **Reference** (`reference_code`, string)
- **Location** (`location_name`, string)
- **Quantity** (`quantity_count`, int)

Sample rows already loaded:

- Salon Dashboard record 1 · Hana Suzuki Juniperfield · Juniperfield · 3474.00
- Salon Dashboard record 2 · Kenji Sato Juniperfield · Juniperfield · 3498.00
- Salon Dashboard record 3 · Mei Suzuki Juniperfield · Juniperfield · 3522.00
- Salon Dashboard record 4 · Sora Sato Juniperfield · Juniperfield · 3546.00

### Accounts · Salon Dashboard

Table `b0686_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Owner** (`owner_name`, string)
- **Window start** (`window_start`, datetime)
- **Window end** (`window_end`, datetime)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Salon Dashboard party 1 · Minh Suzuki Juniperfield · Juniperfield · 3485.00
- Salon Dashboard party 2 · Aya Sato Juniperfield · Juniperfield · 3509.00
- Salon Dashboard party 3 · Wei Suzuki Juniperfield · Juniperfield · 3533.00
- Salon Dashboard party 4 · Haruto Sato Juniperfield · Juniperfield · 3557.00

### Money · Juniperfield

Table `b0686_cash`.

- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Salon Dashboard cash 1 · Linh Suzuki Juniperfield · Juniperfield · 3496.00
- Salon Dashboard cash 2 · Jiwoo Sato Juniperfield · Juniperfield · 3520.00
- Salon Dashboard cash 3 · An Suzuki Juniperfield · Juniperfield · 3544.00
- Salon Dashboard cash 4 · Riku Sato Juniperfield · Juniperfield · 3568.00

### Crew · Bangkok

Table `b0686_crew`.

- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Salon Dashboard crew 1 · Hana Suzuki Juniperfield · Juniperfield · 3507.00
- Salon Dashboard crew 2 · Kenji Sato Juniperfield · Juniperfield · 3531.00
- Salon Dashboard crew 3 · Mei Suzuki Juniperfield · Juniperfield · 3555.00
- Salon Dashboard crew 4 · Sora Sato Juniperfield · Juniperfield · 3579.00

### Suppliers · Salon Dashboard

Table `b0686_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Salon Dashboard supply 1 · Minh Suzuki Juniperfield · Juniperfield · 3518.00
- Salon Dashboard supply 2 · Aya Sato Juniperfield · Juniperfield · 3542.00
- Salon Dashboard supply 3 · Wei Suzuki Juniperfield · Juniperfield · 3566.00
- Salon Dashboard supply 4 · Haruto Sato Juniperfield · Juniperfield · 3590.00

### Diary · Juniperfield

Table `b0686_diary`.

- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Severity** (`severity`, select)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Salon Dashboard diary 1 · Linh Suzuki Juniperfield · Juniperfield · 3529.00
- Salon Dashboard diary 2 · Jiwoo Sato Juniperfield · Juniperfield · 3553.00
- Salon Dashboard diary 3 · An Suzuki Juniperfield · Juniperfield · 3577.00
- Salon Dashboard diary 4 · Riku Sato Juniperfield · Juniperfield · 3601.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Juniperfield Owner | admin@example.com | password | Every book, settings, and users |
| Hana Suzuki Juniperfield | manager@salon-dashboard.test | password | Money, crew, and suppliers |
| Kenji Sato Juniperfield | staff@salon-dashboard.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Salon Dashboard**. The first sample already there is “Salon Dashboard record 1 · Hana Suzuki Juniperfield · Juniperfield”.
3. The lead checks **Money · Juniperfield** and marks what was paid.
4. Crew changes go on **Crew · Bangkok**. Supplier changes go on **Suppliers · Salon Dashboard**.
5. The day closes with a line on **Diary · Juniperfield**.
6. Settings is where the owner changes the logo, the Thailand tax, or the THB label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Juniperfield.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Juniperfield uses it for the desk assistant: draft a reply, summarize **Diary · Juniperfield**, or turn a salon and wellness note into a customer message in the language of Thailand.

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

Juniperfield uses it when a THB document has to print in the script Bangkok actually uses. An invoice prefix `JUNI-0686`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Salon Dashboard stay readable in the local script. A post, a knowledge article, or a record title from **Salon Dashboard** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Juniperfield in Bangkok
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this salon and wellness desk
- Print a Unicode PDF of a record in THB
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Thailand and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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


# Hearthbarn

For wholesale in Mumbai, Hearthbarn uses Wholesale Dashboard instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Hearthbarn](docs/screenshots/dashboard.svg)

Wholesale Dashboard is the wholesale desk Hearthbarn runs in Mumbai, India. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in INR. Tax is seeded as GST at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Hearthbarn
- Admin at `/admin` with a dashboard that counts every book in INR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `HEAR-0784`
- Three roles: owner, lead, and floor
- Sample rows that name Hearthbarn and are not the rows of another app
- Chat on the public site
- India profile: INR, GST 18%, timezone Asia/Kolkata, locale en_IN, address 884 Linking Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Hearthbarn uses Wholesale Dashboard to keep the day's work in Mumbai: the main record, the people who pay, the money in INR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `HEAR-0784`

This copy is seeded for India (INR, GST 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Hearthbarn only.

## Books

### Wholesale Dashboard

Table `b0784_record`.

- **Order number** (`order_no`, string)
- **Account** (`account_name`, string)
- **Priority** (`priority_band`, select)
- **Quantity** (`quantity_count`, int)
- **Handler** (`handler_name`, string)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Wholesale Dashboard record 1 · Amina Islam Hearthbarn · Hearthbarn · 536.00
- Wholesale Dashboard record 2 · Yusuf Begum Hearthbarn · Hearthbarn · 560.00
- Wholesale Dashboard record 3 · Noor Islam Hearthbarn · Hearthbarn · 584.00
- Wholesale Dashboard record 4 · Farid Begum Hearthbarn · Hearthbarn · 608.00

### Accounts · Wholesale Dashboard

Table `b0784_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Priority** (`priority_band`, select)
- **Handler** (`handler_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Wholesale Dashboard party 1 · Hana Islam Hearthbarn · Hearthbarn · 547.00
- Wholesale Dashboard party 2 · Imran Begum Hearthbarn · Hearthbarn · 571.00
- Wholesale Dashboard party 3 · Sadia Islam Hearthbarn · Hearthbarn · 595.00
- Wholesale Dashboard party 4 · Rahim Begum Hearthbarn · Hearthbarn · 619.00

### Money · Hearthbarn

Table `b0784_cash`.

- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Wholesale Dashboard cash 1 · Lamia Islam Hearthbarn · Hearthbarn · 558.00
- Wholesale Dashboard cash 2 · Kabir Begum Hearthbarn · Hearthbarn · 582.00
- Wholesale Dashboard cash 3 · Nusrat Islam Hearthbarn · Hearthbarn · 606.00
- Wholesale Dashboard cash 4 · Tariq Begum Hearthbarn · Hearthbarn · 630.00

### Crew · Mumbai

Table `b0784_crew`.

- **Phone** (`phone_no`, string)
- **Hours this week** (`hours_week`, int)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)
- **Shift** (`shift_name`, select)

Sample rows already loaded:

- Wholesale Dashboard crew 1 · Amina Islam Hearthbarn · Hearthbarn · 569.00
- Wholesale Dashboard crew 2 · Yusuf Begum Hearthbarn · Hearthbarn · 593.00
- Wholesale Dashboard crew 3 · Noor Islam Hearthbarn · Hearthbarn · 617.00
- Wholesale Dashboard crew 4 · Farid Begum Hearthbarn · Hearthbarn · 641.00

### Suppliers · Wholesale Dashboard

Table `b0784_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Wholesale Dashboard supply 1 · Hana Islam Hearthbarn · Hearthbarn · 580.00
- Wholesale Dashboard supply 2 · Imran Begum Hearthbarn · Hearthbarn · 604.00
- Wholesale Dashboard supply 3 · Sadia Islam Hearthbarn · Hearthbarn · 628.00
- Wholesale Dashboard supply 4 · Rahim Begum Hearthbarn · Hearthbarn · 652.00

### Diary · Hearthbarn

Table `b0784_diary`.

- **File reference** (`attachment_ref`, string)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)
- **Time** (`happened_at`, datetime)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)

Sample rows already loaded:

- Wholesale Dashboard diary 1 · Lamia Islam Hearthbarn · Hearthbarn · 591.00
- Wholesale Dashboard diary 2 · Kabir Begum Hearthbarn · Hearthbarn · 615.00
- Wholesale Dashboard diary 3 · Nusrat Islam Hearthbarn · Hearthbarn · 639.00
- Wholesale Dashboard diary 4 · Tariq Begum Hearthbarn · Hearthbarn · 663.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Hearthbarn Owner | admin@example.com | password | Every book, settings, and users |
| Amina Islam Hearthbarn | manager@wholesale-dashboard.test | password | Money, crew, and suppliers |
| Yusuf Begum Hearthbarn | staff@wholesale-dashboard.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Wholesale Dashboard**. The first sample already there is “Wholesale Dashboard record 1 · Amina Islam Hearthbarn · Hearthbarn”.
3. The lead checks **Money · Hearthbarn** and marks what was paid.
4. Crew changes go on **Crew · Mumbai**. Supplier changes go on **Suppliers · Wholesale Dashboard**.
5. The day closes with a line on **Diary · Hearthbarn**.
6. Settings is where the owner changes the logo, the India tax, or the INR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Hearthbarn.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Hearthbarn uses it for the desk assistant: draft a reply, summarize **Diary · Hearthbarn**, or turn a wholesale note into a customer message in the language of India.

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

Hearthbarn uses it when a INR document has to print in the script Mumbai actually uses. An invoice prefix `HEAR-0784`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Wholesale Dashboard stay readable in the local script. A post, a knowledge article, or a record title from **Wholesale Dashboard** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Hearthbarn in Mumbai
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this wholesale desk
- Print a Unicode PDF of a record in INR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for India and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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


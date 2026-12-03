# Grovehouse

Grovehouse's Manufacturing Dashboard is the manufacturing record: a customer, a job, a price, and the person who did the work.

![Dashboard of Grovehouse](docs/screenshots/dashboard.svg)

Manufacturing Dashboard is the manufacturing desk Grovehouse runs in Sydney, Australia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in AUD. Tax is seeded as GST at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Grovehouse
- Admin at `/admin` with a dashboard that counts every book in AUD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `GROV-0183`
- Three roles: owner, lead, and floor
- Sample rows that name Grovehouse and are not the rows of another app
- Chat on the public site
- Australia profile: AUD, GST 10%, timezone Australia/Sydney, locale en_AU, address 283 George Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Grovehouse uses Manufacturing Dashboard to keep the day's work in Sydney: the main record, the people who pay, the money in AUD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `GROV-0183`

This copy is seeded for Australia (AUD, GST 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Grovehouse only.

## Books

### Manufacturing Dashboard

Table `b0183_record`.

- **Work order** (`work_order_no`, string)
- **Batch** (`batch_code`, string)
- **Good quantity** (`qty_good`, int)
- **Plant note** (`plant_note`, text)
- **Location** (`location_name`, string)
- **Amount** (`money_amount`, decimal)

Sample rows already loaded:

- Manufacturing Dashboard record 1 · Elena Keller Grovehouse · Grovehouse · 3517.00
- Manufacturing Dashboard record 2 · Jonas Lind Grovehouse · Grovehouse · 3541.00
- Manufacturing Dashboard record 3 · Ines Keller Grovehouse · Grovehouse · 3565.00
- Manufacturing Dashboard record 4 · Hugo Lind Grovehouse · Grovehouse · 3589.00

### Accounts · Manufacturing Dashboard

Table `b0183_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Reference** (`reference_code`, string)
- **Due** (`due_on`, date)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Manufacturing Dashboard party 1 · Greta Keller Grovehouse · Grovehouse · 3528.00
- Manufacturing Dashboard party 2 · Luca Lind Grovehouse · Grovehouse · 3552.00
- Manufacturing Dashboard party 3 · Freya Keller Grovehouse · Grovehouse · 3576.00
- Manufacturing Dashboard party 4 · Mateo Lind Grovehouse · Grovehouse · 3600.00

### Money · Grovehouse

Table `b0183_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Manufacturing Dashboard cash 1 · Clara Keller Grovehouse · Grovehouse · 3539.00
- Manufacturing Dashboard cash 2 · Soren Lind Grovehouse · Grovehouse · 3563.00
- Manufacturing Dashboard cash 3 · Petra Keller Grovehouse · Grovehouse · 3587.00
- Manufacturing Dashboard cash 4 · Nolan Lind Grovehouse · Grovehouse · 3611.00

### Crew · Sydney

Table `b0183_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)
- **Skill** (`skill_name`, string)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Manufacturing Dashboard crew 1 · Elena Keller Grovehouse · Grovehouse · 3550.00
- Manufacturing Dashboard crew 2 · Jonas Lind Grovehouse · Grovehouse · 3574.00
- Manufacturing Dashboard crew 3 · Ines Keller Grovehouse · Grovehouse · 3598.00
- Manufacturing Dashboard crew 4 · Hugo Lind Grovehouse · Grovehouse · 3622.00

### Suppliers · Manufacturing Dashboard

Table `b0183_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Manufacturing Dashboard supply 1 · Greta Keller Grovehouse · Grovehouse · 3561.00
- Manufacturing Dashboard supply 2 · Luca Lind Grovehouse · Grovehouse · 3585.00
- Manufacturing Dashboard supply 3 · Freya Keller Grovehouse · Grovehouse · 3609.00
- Manufacturing Dashboard supply 4 · Mateo Lind Grovehouse · Grovehouse · 3633.00

### Diary · Grovehouse

Table `b0183_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Manufacturing Dashboard diary 1 · Clara Keller Grovehouse · Grovehouse · 3572.00
- Manufacturing Dashboard diary 2 · Soren Lind Grovehouse · Grovehouse · 3596.00
- Manufacturing Dashboard diary 3 · Petra Keller Grovehouse · Grovehouse · 3620.00
- Manufacturing Dashboard diary 4 · Nolan Lind Grovehouse · Grovehouse · 3644.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Grovehouse Owner | admin@example.com | password | Every book, settings, and users |
| Elena Keller Grovehouse | manager@manufacturing-dashboard.test | password | Money, crew, and suppliers |
| Jonas Lind Grovehouse | staff@manufacturing-dashboard.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Manufacturing Dashboard**. The first sample already there is “Manufacturing Dashboard record 1 · Elena Keller Grovehouse · Grovehouse”.
3. The lead checks **Money · Grovehouse** and marks what was paid.
4. Crew changes go on **Crew · Sydney**. Supplier changes go on **Suppliers · Manufacturing Dashboard**.
5. The day closes with a line on **Diary · Grovehouse**.
6. Settings is where the owner changes the logo, the Australia tax, or the AUD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Grovehouse.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Grovehouse uses it for the desk assistant: draft a reply, summarize **Diary · Grovehouse**, or turn a manufacturing note into a customer message in the language of Australia.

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

Grovehouse uses it when a AUD document has to print in the script Sydney actually uses. An invoice prefix `GROV-0183`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Manufacturing Dashboard stay readable in the local script. A post, a knowledge article, or a record title from **Manufacturing Dashboard** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Grovehouse in Sydney
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in AUD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Australia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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


# Clearandco

Clinic Backup at Clearandco is how a Mumbai clinic opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Clearandco](docs/screenshots/dashboard.svg)

Clinic Backup is the healthcare desk Clearandco runs in Mumbai, India. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in INR. Tax is seeded as GST at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Clearandco
- Admin at `/admin` with a dashboard that counts every book in INR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CLEA-0324`
- Three roles: owner, lead, and floor
- Sample rows that name Clearandco and are not the rows of another app
- Chat on the public site
- India profile: INR, GST 18%, timezone Asia/Kolkata, locale en_IN, address 424 Linking Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Clearandco uses Clinic Backup to keep the day's work in Mumbai: the main record, the people who pay, the money in INR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CLEA-0324`

This copy is seeded for India (INR, GST 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Clearandco only.

## Books

### Clinic Backup

Table `b0324_record`.

- **Chart** (`chart_no`, string)
- **Clinician** (`clinician_name`, string)
- **Fee** (`fee_amount`, decimal)
- **Due** (`due_on`, date)
- **Window start** (`window_start`, datetime)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Clinic Backup record 1 · Amina Islam Clearandco · Clearandco · 1396.00
- Clinic Backup record 2 · Yusuf Begum Clearandco · Clearandco · 1420.00
- Clinic Backup record 3 · Noor Islam Clearandco · Clearandco · 1444.00
- Clinic Backup record 4 · Farid Begum Clearandco · Clearandco · 1468.00

### Accounts · Clinic Backup

Table `b0324_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Next visit** (`next_visit`, date)
- **Account note** (`account_note`, text)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Clinic Backup party 1 · Hana Islam Clearandco · Clearandco · 1407.00
- Clinic Backup party 2 · Imran Begum Clearandco · Clearandco · 1431.00
- Clinic Backup party 3 · Sadia Islam Clearandco · Clearandco · 1455.00
- Clinic Backup party 4 · Rahim Begum Clearandco · Clearandco · 1479.00

### Money · Clearandco

Table `b0324_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Clinic Backup cash 1 · Lamia Islam Clearandco · Clearandco · 1418.00
- Clinic Backup cash 2 · Kabir Begum Clearandco · Clearandco · 1442.00
- Clinic Backup cash 3 · Nusrat Islam Clearandco · Clearandco · 1466.00
- Clinic Backup cash 4 · Tariq Begum Clearandco · Clearandco · 1490.00

### Crew · Mumbai

Table `b0324_crew`.

- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)

Sample rows already loaded:

- Clinic Backup crew 1 · Amina Islam Clearandco · Clearandco · 1429.00
- Clinic Backup crew 2 · Yusuf Begum Clearandco · Clearandco · 1453.00
- Clinic Backup crew 3 · Noor Islam Clearandco · Clearandco · 1477.00
- Clinic Backup crew 4 · Farid Begum Clearandco · Clearandco · 1501.00

### Suppliers · Clinic Backup

Table `b0324_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Lead days** (`lead_days`, int)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Clinic Backup supply 1 · Hana Islam Clearandco · Clearandco · 1440.00
- Clinic Backup supply 2 · Imran Begum Clearandco · Clearandco · 1464.00
- Clinic Backup supply 3 · Sadia Islam Clearandco · Clearandco · 1488.00
- Clinic Backup supply 4 · Rahim Begum Clearandco · Clearandco · 1512.00

### Diary · Clearandco

Table `b0324_diary`.

- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)
- **Time** (`happened_at`, datetime)
- **Closed** (`closed_flag`, bool)

Sample rows already loaded:

- Clinic Backup diary 1 · Lamia Islam Clearandco · Clearandco · 1451.00
- Clinic Backup diary 2 · Kabir Begum Clearandco · Clearandco · 1475.00
- Clinic Backup diary 3 · Nusrat Islam Clearandco · Clearandco · 1499.00
- Clinic Backup diary 4 · Tariq Begum Clearandco · Clearandco · 1523.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Clearandco Owner | admin@example.com | password | Every book, settings, and users |
| Amina Islam Clearandco | manager@clinic-backup.test | password | Money, crew, and suppliers |
| Yusuf Begum Clearandco | staff@clinic-backup.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Clinic Backup**. The first sample already there is “Clinic Backup record 1 · Amina Islam Clearandco · Clearandco”.
3. The lead checks **Money · Clearandco** and marks what was paid.
4. Crew changes go on **Crew · Mumbai**. Supplier changes go on **Suppliers · Clinic Backup**.
5. The day closes with a line on **Diary · Clearandco**.
6. Settings is where the owner changes the logo, the India tax, or the INR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Clearandco.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Clearandco uses it for the desk assistant: draft a reply, summarize **Diary · Clearandco**, or turn a healthcare note into a customer message in the language of India.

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

Clearandco uses it when a INR document has to print in the script Mumbai actually uses. An invoice prefix `CLEA-0324`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Clinic Backup stay readable in the local script. A post, a knowledge article, or a record title from **Clinic Backup** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Clearandco in Mumbai
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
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


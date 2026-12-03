# Pebbleandco

Amsterdam is where Pebbleandco put Course Manager. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Pebbleandco](docs/screenshots/dashboard.svg)

Course Manager is the education desk Pebbleandco runs in Amsterdam, Netherlands. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as BTW at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Pebbleandco
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `PEBB-0342`
- Three roles: owner, lead, and floor
- Sample rows that name Pebbleandco and are not the rows of another app
- Chat on the public site
- Netherlands profile: EUR, BTW 21%, timezone Europe/Amsterdam, locale nl_NL, address 442 Damrak
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Pebbleandco uses Course Manager to keep the day's work in Amsterdam: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, BTW, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `PEBB-0342`

This copy is seeded for Netherlands (EUR, BTW 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Pebbleandco only.

## Books

### Course Manager

Table `b0342_record`.

- **Course** (`course_name`, string)
- **Cohort** (`cohort_code`, string)
- **Seats** (`seat_count`, int)
- **Fee balance** (`fee_balance`, decimal)
- **Opened** (`opened_on`, date)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Course Manager record 1 · Elena Novak Pebbleandco · Pebbleandco · 1738.00
- Course Manager record 2 · Jonas Vogel Pebbleandco · Pebbleandco · 1762.00
- Course Manager record 3 · Ines Novak Pebbleandco · Pebbleandco · 1786.00
- Course Manager record 4 · Hugo Vogel Pebbleandco · Pebbleandco · 1810.00

### Accounts · Course Manager

Table `b0342_party`.

- **Learner** (`learner_name`, string)
- **Guardian** (`guardian_name`, string)
- **Attendance** (`attendance_pct`, int)
- **Enrolled** (`enrolled_on`, date)
- **Active** (`active_student`, bool)
- **Credit ok** (`credit_ok`, bool)

Sample rows already loaded:

- Course Manager party 1 · Greta Novak Pebbleandco · Pebbleandco · 1749.00
- Course Manager party 2 · Luca Vogel Pebbleandco · Pebbleandco · 1773.00
- Course Manager party 3 · Freya Novak Pebbleandco · Pebbleandco · 1797.00
- Course Manager party 4 · Mateo Vogel Pebbleandco · Pebbleandco · 1821.00

### Money · Pebbleandco

Table `b0342_cash`.

- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)
- **Issued** (`issued_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)

Sample rows already loaded:

- Course Manager cash 1 · Clara Novak Pebbleandco · Pebbleandco · 1760.00
- Course Manager cash 2 · Soren Vogel Pebbleandco · Pebbleandco · 1784.00
- Course Manager cash 3 · Petra Novak Pebbleandco · Pebbleandco · 1808.00
- Course Manager cash 4 · Nolan Vogel Pebbleandco · Pebbleandco · 1832.00

### Crew · Amsterdam

Table `b0342_crew`.

- **Station** (`station_name`, string)
- **Review** (`review_on`, date)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)
- **Shift** (`shift_name`, select)
- **Active** (`active_crew`, bool)

Sample rows already loaded:

- Course Manager crew 1 · Elena Novak Pebbleandco · Pebbleandco · 1771.00
- Course Manager crew 2 · Jonas Vogel Pebbleandco · Pebbleandco · 1795.00
- Course Manager crew 3 · Ines Novak Pebbleandco · Pebbleandco · 1819.00
- Course Manager crew 4 · Hugo Vogel Pebbleandco · Pebbleandco · 1843.00

### Suppliers · Course Manager

Table `b0342_supply`.

- **Currency** (`currency_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Course Manager supply 1 · Greta Novak Pebbleandco · Pebbleandco · 1782.00
- Course Manager supply 2 · Luca Vogel Pebbleandco · Pebbleandco · 1806.00
- Course Manager supply 3 · Freya Novak Pebbleandco · Pebbleandco · 1830.00
- Course Manager supply 4 · Mateo Vogel Pebbleandco · Pebbleandco · 1854.00

### Diary · Pebbleandco

Table `b0342_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **Severity** (`severity`, select)
- **Minutes** (`minutes_spent`, int)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Course Manager diary 1 · Clara Novak Pebbleandco · Pebbleandco · 1793.00
- Course Manager diary 2 · Soren Vogel Pebbleandco · Pebbleandco · 1817.00
- Course Manager diary 3 · Petra Novak Pebbleandco · Pebbleandco · 1841.00
- Course Manager diary 4 · Nolan Vogel Pebbleandco · Pebbleandco · 1865.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Pebbleandco Owner | admin@example.com | password | Every book, settings, and users |
| Elena Novak Pebbleandco | manager@course-manager.test | password | Money, crew, and suppliers |
| Jonas Vogel Pebbleandco | staff@course-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Course Manager**. The first sample already there is “Course Manager record 1 · Elena Novak Pebbleandco · Pebbleandco”.
3. The lead checks **Money · Pebbleandco** and marks what was paid.
4. Crew changes go on **Crew · Amsterdam**. Supplier changes go on **Suppliers · Course Manager**.
5. The day closes with a line on **Diary · Pebbleandco**.
6. Settings is where the owner changes the logo, the Netherlands tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Pebbleandco.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Pebbleandco uses it for the desk assistant: draft a reply, summarize **Diary · Pebbleandco**, or turn a education note into a customer message in the language of Netherlands.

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

Pebbleandco uses it when a EUR document has to print in the script Amsterdam actually uses. An invoice prefix `PEBB-0342`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Course Manager stay readable in the local script. A post, a knowledge article, or a record title from **Course Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Pebbleandco in Amsterdam
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this education desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Netherlands and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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


# OmniFlow - Digital Business Card Platform

> A comprehensive digital business card solution built with Laravel

---

## Table of Contents

1. [Overview](#overview)
2. [Technology Stack](#technology-stack)
3. [System Architecture](#system-architecture)
4. [Installation](#installation)
5. [Features](#features)
6. [User Guide](#user-guide)
7. [Admin Guide](#admin-guide)
8. [API Reference](#api-reference)
9. [Database Schema](#database-schema)
10. [Routes](#routes)
11. [Services](#services)
12. [Templates](#templates)
13. [Configuration](#configuration)
14. [Troubleshooting](#troubleshooting)

---

## Overview

OmniFlow is a SaaS platform that enables professionals to create, customize, and share digital business cards. Each card serves as a mobile-friendly web page with contact information, social links, services, products, and call-to-action buttons.

### Key Benefits

- **Instant Sharing** - Share via URL, QR code, or NFC
- **Multi-Language Support** - Available in 10+ languages
- **Mobile First** - PWA-ready, installable on any device
- **CRM Built-in** - Capture leads and track analytics
- **Customizable** - 18+ templates with full theme customization
- **Secure** - Password protection, password-hashed storage

---

## Technology Stack

| Component | Technology | Version |
|-----------|------------|---------|
| Framework | Laravel | 11.x |
| Language | PHP | 8.2+ |
| Database | SQLite | 3.x |
| Frontend | Blade + Tailwind CSS | 3.x |
| JavaScript | Alpine.js | 3.x |
| Build Tool | Vite | 7.x |
| Screenshot | Puppeteer | 24.x |

### Dependencies

```json
{
    "dependencies": {
        "puppeteer": "^24.40.0"
    },
    "devDependencies": {
        "tailwindcss": "^3.1.0",
        "alpinejs": "^3.4.2",
        "vite": "^7.0.7",
        "laravel-vite-plugin": "^2.0.0"
    }
}
```

---

## System Architecture

### Directory Structure

```
digitalvcard/
├── app/
│   ├── Console/           # Artisan commands
│   ├── Http/
│   │   ├── Controllers/  # Application controllers
│   │   ├── Middleware/    # Auth, admin checks
│   │   └── Requests/     # Form validation
│   ├── Models/           # Eloquent models
│   ├── Notifications/    # Email/notification templates
│   ├── Policies/         # Authorization policies
│   ├── Providers/         # Service providers
│   └── Services/         # Business logic services
├── config/               # Laravel configuration
├── database/
│   ├── factories/        # Model factories for testing
│   ├── migrations/       # Database schema
│   └── seeders/          # Sample data seeders
├── resources/
│   ├── css/              # Stylesheets
│   ├── js/               # JavaScript
│   └── views/            # Blade templates
│       ├── admin/        # Admin panel views
│       ├── templates/    # Card templates (18 templates)
│       └── cards/        # Card management views
├── routes/
│   ├── api.php           # API routes
│   ├── auth.php          # Authentication routes
│   ├── web.php           # Web routes
│   └── console.php       # Console routes
├── storage/              # Generated files, logs
└── tests/                # Unit & feature tests
```

### Architecture Diagram

```
┌─────────────────────────────────────────────────────────────┐
│                        CLIENTS                              │
│   (Mobile, Desktop, Tablet - PWA Enabled)                   │
└─────────────────────┬───────────────────────────────────────┘
                      │
                      ▼
┌─────────────────────────────────────────────────────────────┐
│                      LARAVEL APP                            │
├─────────────────────────────────────────────────────────────┤
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐      │
│  │   Public     │  │   User       │  │   Admin      │      │
│  │   Routes     │  │   Dashboard  │  │   Panel      │      │
│  └──────┬───────┘  └──────┬───────┘  └──────┬───────┘      │
│         │                 │                 │               │
│         ▼                 ▼                 ▼               │
│  ┌──────────────────────────────────────────────────┐      │
│  │              CONTROLLERS                          │      │
│  │  • PublicCardController  • CardController        │      │
│  │  • DashboardController   • AdminDashboardController│     │
│  │  • LeadController         • AnalyticsController   │      │
│  │  • InvoiceController       • ProductController     │      │
│  └──────────────────────────┬─────────────────────────┘      │
│                             │                                │
│                             ▼                                │
│  ┌──────────────────────────────────────────────────┐      │
│  │              SERVICES LAYER                        │      │
│  │  • FeatureAccessService  • ImageProcessingService  │      │
│  │  • CardPreviewService     • CustomQrCodeGenerator  │      │
│  │  • AnalyticsInsightsService • ZapierIntegration    │      │
│  └──────────────────────────┬─────────────────────────┘      │
│                             │                                │
│                             ▼                                │
│  ┌──────────────────────────────────────────────────┐      │
│  │              ELOQUENT MODELS                       │      │
│  │  Card, User, Plan, SocialLink, Service, Portfolio  │      │
│  │  Lead, Appointment, Product, Invoice, Quote        │      │
│  │  PaymentLink, Webhook, Subscription, Referral      │      │
│  └──────────────────────────┬─────────────────────────┘      │
│                             │                                │
└─────────────────────────────┼────────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────┐
│                      DATABASE                                │
│                   (SQLite)                                  │
│  Tables: users, cards, plans, subscriptions, features,      │
│  social_links, services, portfolios, leads, appointments,   │
│  products, invoices, quotes, webhooks, referrals, etc.     │
└─────────────────────────────────────────────────────────────┘
```

---

## Installation

### Prerequisites

- PHP 8.2+
- Composer
- Node.js 18+
- SQLite (or MySQL/PostgreSQL)

### Setup Steps

```bash
# 1. Clone the repository
git clone <repository-url>
cd digitalvcard

# 2. Install PHP dependencies
composer install

# 3. Install Node.js dependencies
npm install

# 4. Create environment file
cp .env.example .env

# 5. Generate application key
php artisan key:generate

# 6. Run database migrations
php artisan migrate

# 7. (Optional) Seed sample data
php artisan db:seed

# 8. Build assets
npm run build

# 9. Start the development server
php artisan serve
```

### Environment Variables

```env
APP_NAME="OmniFlow"
APP_ENV=local
APP_KEY=<generated-key>
APP_URL=http://localhost:8000

# Database (SQLite default)
DB_CONNECTION=sqlite
DB_DATABASE=/path/to/database.sqlite

# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS=hello@omniflow.com
MAIL_FROM_NAME="${APP_NAME}"

# SMS Provider (optional)
SMS_PROVIDER=twilio
SMS_API_KEY=
SMS_ACCOUNT_SID=
SMS_FROM_NUMBER=

# AI Provider (optional)
AI_PROVIDER=openai
AI_API_KEY=

# Location Service
LOCATION_DRIVER=ipapi
```

---

## Features

### 1. Card Management

#### Create Card
- Name, designation, company
- Profile photo & company logo
- Contact information (phone, email, WhatsApp)
- Address with Google Maps integration
- Bio/description

#### Templates (18 Available)

| Template | Description | Plan Required |
|----------|-------------|---------------|
| modern | Clean, gradient header | Free |
| minimal | Simple, text-focused | Free |
| dark | Dark theme | Pro |
| corporate | Professional blue | Pro |
| creative | Colorful, creative | Pro |
| medical | Healthcare-focused | Pro |
| tech | Technology style | Business |
| luxury | Premium gold accents | Business |
| fitness | Gym/health theme | Business |
| bold | Bold typography | Business |
| modern13 | Modern v13 | Business |
| elegant | Elegant minimalist | Premium |
| classic | Traditional style | Premium |
| nature | Green/eco theme | Premium |
| studio | Photography studio | Premium |
| cosmic | Space/tech theme | Premium |
| premium | Luxury professional | Premium |
| bold | Strong visual impact | Premium |

#### Customization Options

- **Colors**: Primary, secondary, accent, background, text
- **Fonts**: Google Fonts integration, custom font URLs
- **Animations**: Fade, slide, zoom, bounce effects
- **Video Background**: MP4 or YouTube embed
- **Custom CSS/JS**: Advanced customization

### 2. Contact Actions

| Action | Function | Button Color |
|--------|----------|--------------|
| Call | `tel:` link | Green |
| WhatsApp | `wa.me/` direct chat | Emerald |
| Email | `mailto:` link | Blue |
| Website | External link | Violet |
| Map | Google Maps directions | Red |
| Payment | UPI/payment links | Purple |

### 3. Social Links

Supported platforms:
- Facebook
- Twitter/X
- LinkedIn
- Instagram
- YouTube
- TikTok
- Pinterest
- Snapchat
- Discord
- Telegram
- Custom URL

### 4. Services Showcase

- Service cards with icons
- Title and description
- CTA button with custom URL

### 5. Portfolio/Gallery

- Image, video, or link-based portfolios
- Project descriptions
- External links

### 6. Products (E-Commerce)

- Product listing with prices
- Product images
- Descriptions

### 7. Lead Management (CRM)

#### Lead Capture Form
- Name, email, phone, message
- Source tracking (direct, QR, social, search)
- Device/browser/OS detection
- Location tracking (country, city)

#### Lead Scoring
- Automatic score calculation
- Engagement levels: Hot, Warm, Cold
- Follow-up reminders

### 8. Appointments

- Booking form with date/time
- Email notifications
- Status management (pending, confirmed, completed, cancelled)
- Calendly integration support

### 9. Invoices & Quotes

#### Invoice Features
- Auto-generated invoice numbers
- Line items with quantity/price
- Tax calculations
- Discount support
- PDF generation
- Share link

#### Quote Features
- Quote creation
- Validity period
- Convert to invoice (future)

### 10. Payment Links

- UPI payment integration
- Custom payment amounts
- Shareable payment URLs

### 11. Analytics & Tracking

#### Card Analytics
- Total views
- QR code scans
- Device breakdown (mobile, desktop, tablet)
- Browser statistics
- Geographic data
- Traffic sources

#### Integration Support
- Facebook Pixel
- Google Analytics 4

### 12. SEO & Sharing

- Custom meta title (70 chars)
- Custom meta description (160 chars)
- Keywords
- Open Graph tags
- Social sharing

### 13. PWA Support

- Installable as app
- Manifest.json generation
- Service worker
- Offline capability

### 14. QR Codes

- Custom colors
- Logo overlay
- Multiple styles
- Downloadable PNG

### 15. Security Features

- Password protection
- bcrypt password hashing
- Session-based verification
- Admin role management

### 16. AI Features (Ready)

- AI Bio Generator
- AI Analytics Insights
- Custom AI provider settings

### 17. Webhooks & Automation

Events available:
- `lead.created`
- `appointment.created`
- `card.view`
- `payment.received`

### 18. Referral System

- Unique referral codes
- Multi-tier rewards
- Referral tracking
- Admin-configurable offers

---

## User Guide

### Getting Started

1. **Register/Login**
   ```
   /register - Create account
   /login - Access dashboard
   ```

2. **Create Your First Card**
   ```
   Dashboard → Create Card → Fill details → Save
   ```

3. **Customize Your Card**
   ```
   Card Edit → Templates/Theme/Content
   ```

4. **Share Your Card**
   ```
   Card → Share → URL/QR Code/vCard
   ```

### Card Creation Flow

```mermaid
graph TD
    A[Login] --> B[Dashboard]
    B --> C[Create Card]
    C --> D[Basic Info]
    D --> E[Add Social Links]
    E --> F[Add Services]
    F --> G[Choose Template]
    G --> H[Customize Theme]
    H --> I[Marketing Settings]
    I --> J[Publish & Share]
```

### Managing Multiple Cards

- Create up to plan limit
- Duplicate existing cards
- Toggle active/inactive
- Set public/private

---

## Admin Guide

### Admin Panel

Access: `/admin` (requires admin role)

#### Dashboard
- Total users
- Total cards
- Active subscriptions
- Recent activity

#### User Management
- View all users
- Edit user details
- Suspend/activate users
- View user cards

#### Card Management
- View all cards
- Toggle card status
- Delete cards

#### Subscription Management
- View subscriptions
- Approve/pending subscriptions
- Plan management

#### Feature Management
- Define features per plan
- Enable/disable features
- Copy features between plans

#### Referral System
- View all referrals
- Manage referral offers
- Configure settings

#### Testimonial Management
- Add/edit testimonials
- Toggle visibility
- Set display order

#### Ad Settings
- Manage landing page ads
- Configure promotions

### Admin Routes

| Route | Description |
|-------|-------------|
| `/admin/dashboard` | Admin dashboard |
| `/admin/users` | User management |
| `/admin/cards` | Card management |
| `/admin/subscriptions` | Subscription management |
| `/admin/plans` | Plan management |
| `/admin/features` | Feature management |
| `/admin/referrals` | Referral management |
| `/admin/testimonials` | Testimonial management |
| `/admin/ads` | Ad settings |

---

## API Reference

### Public API

Base URL: `/api/v1/`

#### Authentication

```http
POST /api/v1/login
Content-Type: application/json

{
    "email": "user@example.com",
    "password": "password"
}
```

**Response:**
```json
{
    "success": true,
    "token": "jwt-token-here",
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "user@example.com"
    }
}
```

#### Cards

```http
GET /api/v1/cards
Authorization: Bearer {token}
```

```http
GET /api/v1/cards/{id}
```

```http
POST /api/v1/cards
Authorization: Bearer {token}
Content-Type: application/json

{
    "first_name": "John",
    "last_name": "Doe",
    "designation": "CEO",
    "company_name": "Acme Inc",
    "email": "john@acme.com",
    "phone": "+1234567890"
}
```

#### Leads

```http
GET /api/v1/leads
Authorization: Bearer {token}
```

#### Analytics

```http
GET /api/v1/analytics
Authorization: Bearer {token}
```

### Public Card API

#### View Card
```http
GET /card/{slug}
```

#### Download vCard
```http
GET /card/{slug}/vcard
```

#### Submit Lead
```http
POST /card/{slug}/lead
Content-Type: application/json

{
    "name": "Visitor Name",
    "email": "visitor@email.com",
    "phone": "+0987654321",
    "message": "Interested in your services"
}
```

#### QR Code
```http
GET /card/{slug}/qr-image
```

---

## Database Schema

### Core Tables

#### users
| Column | Type | Description |
|--------|------|-------------|
| id | INTEGER | Primary key |
| name | VARCHAR(255) | Full name |
| email | VARCHAR(255) | Email (unique) |
| username | VARCHAR(255) | Username (unique) |
| password | VARCHAR | Hashed password |
| phone | VARCHAR(20) | Phone number |
| avatar | VARCHAR | Avatar image path |
| company | VARCHAR(255) | Company name |
| is_admin | BOOLEAN | Admin flag |
| is_active | BOOLEAN | Active flag |
| referred_by | INTEGER | Referrer user ID |
| ai_provider | VARCHAR(50) | AI provider |
| ai_api_key | TEXT | Encrypted API key |
| created_at | TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | Update time |

#### cards
| Column | Type | Description |
|--------|------|-------------|
| id | INTEGER | Primary key |
| user_id | INTEGER | Owner user ID |
| slug | VARCHAR(255) | URL slug (unique) |
| first_name | VARCHAR(255) | First name |
| last_name | VARCHAR(255) | Last name |
| designation | VARCHAR(255) | Job title |
| company_name | VARCHAR(255) | Company name |
| email | VARCHAR(255) | Email |
| phone | VARCHAR(20) | Phone |
| whatsapp | VARCHAR(20) | WhatsApp number |
| website | VARCHAR(255) | Website URL |
| address | TEXT | Physical address |
| bio | TEXT | Description |
| latitude | DECIMAL | Location lat |
| longitude | DECIMAL | Location long |
| profile_photo | VARCHAR | Photo path |
| company_logo | VARCHAR | Logo path |
| theme | JSON | Theme settings |
| template | VARCHAR(50) | Template name |
| custom_css | TEXT | Custom CSS |
| custom_js | TEXT | Custom JS |
| is_active | BOOLEAN | Active flag |
| is_public | BOOLEAN | Public flag |
| show_in_directory | BOOLEAN | Directory visibility |
| views_count | INTEGER | Total views |
| qr_scans_count | INTEGER | QR scans |
| preview_image | VARCHAR | Preview image |
| facebook_pixel_id | VARCHAR(50) | FB Pixel |
| google_analytics_id | VARCHAR(50) | GA4 ID |
| seo_title | VARCHAR(70) | Meta title |
| seo_description | VARCHAR(160) | Meta description |
| seo_keywords | VARCHAR(255) | Keywords |
| video_background_url | VARCHAR(500) | Video URL |
| custom_font_family | VARCHAR(100) | Font family |
| custom_font_url | VARCHAR(500) | Font URL |
| animation_enabled | BOOLEAN | Animations |
| animation_type | VARCHAR(50) | Animation style |
| password | VARCHAR | Hashed password |
| password_enabled | BOOLEAN | Password protection |
| pwa_enabled | BOOLEAN | PWA enabled |
| calendly_url | VARCHAR(500) | Calendly link |
| custom_qr_settings | JSON | QR settings |
| created_at | TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | Update time |

#### plans
| Column | Type | Description |
|--------|------|-------------|
| id | INTEGER | Primary key |
| name | VARCHAR(255) | Plan name |
| slug | VARCHAR(255) | URL slug |
| description | TEXT | Description |
| price | DECIMAL(10,2) | Price |
| cards_limit | INTEGER | Max cards (-1 = unlimited) |
| analytics | BOOLEAN | Analytics access |
| custom_themes | BOOLEAN | Custom themes |
| crm_leads | BOOLEAN | CRM access |
| priority_support | BOOLEAN | Priority support |
| is_featured | BOOLEAN | Featured flag |
| is_active | BOOLEAN | Active flag |
| sort_order | INTEGER | Display order |

#### subscriptions
| Column | Type | Description |
|--------|------|-------------|
| id | INTEGER | Primary key |
| user_id | INTEGER | User ID |
| plan_id | INTEGER | Plan ID |
| status | VARCHAR(20) | Status |
| starts_at | TIMESTAMP | Start date |
| ends_at | TIMESTAMP | End date |
| created_at | TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | Update time |

#### social_links
| Column | Type | Description |
|--------|------|-------------|
| id | INTEGER | Primary key |
| card_id | INTEGER | Card ID |
| platform | VARCHAR(50) | Platform name |
| url | VARCHAR(500) | Profile URL |
| sort_order | INTEGER | Display order |
| is_active | BOOLEAN | Active flag |

#### services
| Column | Type | Description |
|--------|------|-------------|
| id | INTEGER | Primary key |
| card_id | INTEGER | Card ID |
| title | VARCHAR(255) | Service name |
| description | TEXT | Description |
| icon | VARCHAR(50) | Icon class |
| button_text | VARCHAR(100) | Button text |
| button_url | VARCHAR(500) | Button URL |
| sort_order | INTEGER | Display order |
| is_active | BOOLEAN | Active flag |

#### portfolios
| Column | Type | Description |
|--------|------|-------------|
| id | INTEGER | Primary key |
| card_id | INTEGER | Card ID |
| title | VARCHAR(255) | Project name |
| description | TEXT | Description |
| link | VARCHAR(500) | Project URL |
| video_url | VARCHAR(500) | Video URL |
| image | VARCHAR | Image path |
| sort_order | INTEGER | Display order |
| is_active | BOOLEAN | Active flag |

#### leads
| Column | Type | Description |
|--------|------|-------------|
| id | INTEGER | Primary key |
| card_id | INTEGER | Card ID |
| name | VARCHAR(255) | Lead name |
| email | VARCHAR(255) | Email |
| phone | VARCHAR(20) | Phone |
| message | TEXT | Message |
| source | VARCHAR(50) | Lead source |
| ip_address | VARCHAR(45) | IP address |
| user_agent | TEXT | User agent |
| country | VARCHAR(100) | Country |
| city | VARCHAR(100) | City |
| score | INTEGER | Lead score |
| engagement_level | VARCHAR(20) | Engagement |
| status | VARCHAR(20) | Status |
| follow_up_at | TIMESTAMP | Follow-up date |
| reminder_sent | BOOLEAN | Reminder sent |
| created_at | TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | Update time |

#### appointments
| Column | Type | Description |
|--------|------|-------------|
| id | INTEGER | Primary key |
| card_id | INTEGER | Card ID |
| name | VARCHAR(255) | Name |
| email | VARCHAR(255) | Email |
| phone | VARCHAR(20) | Phone |
| scheduled_at | TIMESTAMP | Appointment time |
| notes | TEXT | Notes |
| status | VARCHAR(20) | Status |

#### products
| Column | Type | Description |
|--------|------|-------------|
| id | INTEGER | Primary key |
| card_id | INTEGER | Card ID |
| name | VARCHAR(255) | Product name |
| description | TEXT | Description |
| price | DECIMAL(10,2) | Price |
| image | VARCHAR | Image path |
| link | VARCHAR(500) | Product link |
| sort_order | INTEGER | Display order |
| is_active | BOOLEAN | Active flag |

#### invoices
| Column | Type | Description |
|--------|------|-------------|
| id | INTEGER | Primary key |
| user_id | INTEGER | User ID |
| card_id | INTEGER | Card ID |
| invoice_number | VARCHAR(50) | Invoice number |
| customer_name | VARCHAR(255) | Customer name |
| customer_email | VARCHAR(255) | Customer email |
| subtotal | DECIMAL(10,2) | Subtotal |
| tax | DECIMAL(10,2) | Tax amount |
| discount | DECIMAL(10,2) | Discount |
| total | DECIMAL(10,2) | Total |
| status | VARCHAR(20) | Status |
| due_date | DATE | Due date |
| paid_at | TIMESTAMP | Paid date |
| share_token | VARCHAR(100) | Share token |

#### webhooks
| Column | Type | Description |
|--------|------|-------------|
| id | INTEGER | Primary key |
| user_id | INTEGER | User ID |
| url | VARCHAR(500) | Webhook URL |
| secret | VARCHAR(100) | Secret key |
| events | JSON | Trigger events |
| is_active | BOOLEAN | Active flag |

#### referrals
| Column | Type | Description |
|--------|------|-------------|
| id | INTEGER | Primary key |
| referrer_id | INTEGER | Referrer user ID |
| referred_id | INTEGER | Referred user ID |
| referral_code_id | INTEGER | Code used |
| status | VARCHAR(20) | Status |
| created_at | TIMESTAMP | Creation time |

---

## Routes

### Public Routes

| Method | URI | Description |
|--------|-----|-------------|
| GET | `/` | Landing page |
| GET | `/plans` | Pricing plans |
| GET | `/card/{slug}` | View card |
| GET | `/card/{slug}/vcard` | Download vCard |
| POST | `/card/{slug}/lead` | Submit lead |
| GET | `/card/{slug}/qr` | QR redirect |
| GET | `/card/{slug}/qr-image` | QR image |

### User Routes (Auth Required)

| Method | URI | Description |
|--------|-----|-------------|
| GET | `/dashboard` | User dashboard |
| GET | `/cards` | Card list |
| GET | `/cards/create` | Create card |
| POST | `/cards` | Store card |
| GET | `/cards/{card}` | View card |
| GET | `/cards/{card}/edit` | Edit card |
| PUT | `/cards/{card}` | Update card |
| DELETE | `/cards/{card}` | Delete card |
| GET | `/analytics` | Analytics |
| GET | `/leads` | Lead list |
| GET | `/products` | Product list |
| GET | `/invoices` | Invoice list |
| GET | `/quotes` | Quote list |
| GET | `/payment-links` | Payment links |
| GET | `/appointments` | Appointments |
| GET | `/webhooks` | Webhook list |
| GET | `/referrals` | Referral dashboard |
| GET | `/profile` | Profile settings |

### Admin Routes

| Method | URI | Description |
|--------|-----|-------------|
| GET | `/admin/dashboard` | Admin dashboard |
| GET | `/admin/users` | User list |
| GET | `/admin/cards` | Card list |
| GET | `/admin/subscriptions` | Subscription list |
| GET | `/admin/plans` | Plan list |
| GET | `/admin/features` | Feature list |
| GET | `/admin/referrals` | Referral list |
| GET | `/admin/testimonials` | Testimonial list |
| GET | `/admin/ads` | Ad settings |

### API Routes

| Method | URI | Description |
|--------|-----|-------------|
| POST | `/api/v1/login` | API login |
| POST | `/api/v1/register` | API register |
| GET | `/api/v1/cards` | List cards |
| POST | `/api/v1/cards` | Create card |
| GET | `/api/v1/leads` | List leads |
| GET | `/api/v1/analytics` | Get analytics |

---

## Services

### FeatureAccessService

Checks feature access based on user plan:

```php
$service = new FeatureAccessService($user);
$hasAccess = $service->hasAccess('custom-qr-codes');
```

### ImageProcessingService

Handles image uploads with optimization:

```php
$result = $imageService->processAndSave(
    file: $request->file('image'),
    userId: Auth::id(),
    type: 'profile_photo',
    maxWidth: 800,
    maxHeight: 800,
    quality: 85
);
```

### CardPreviewService

Generates card preview images using Puppeteer:

```php
$result = $cardPreviewService->generatePreview(
    userId: $card->user_id,
    html: $html,
    css: $customCss
);
```

### CustomQrCodeGenerator

Generates QR codes with customization:

```php
$qrGenerator = new CustomQrCodeGenerator();
$result = $qrGenerator->generateQrCode([
    'url' => $cardUrl,
    'size' => 300,
    'foreground_color' => '#000000',
    'background_color' => '#ffffff',
    'style' => 'square',
    'logo_path' => $logoPath,
]);
```

### AnalyticsInsightsService

Provides AI-powered analytics insights:

```php
$insights = $analyticsService->getInsights($card);
```

### ZapierIntegrationService

Webhook integration for Zapier:

```php
$zapier->trigger('lead.created', $leadData);
```

---

## Templates

### Template Structure

Each template is a Blade view in `resources/views/templates/`:

```
resources/views/templates/
├── modern.blade.php
├── minimal.blade.php
├── dark.blade.php
├── corporate.blade.php
├── creative.blade.php
├── medical.blade.php
├── tech.blade.php
├── luxury.blade.php
├── fitness.blade.php
├── bold.blade.php
├── modern13.blade.php
├── elegant.blade.php
├── classic.blade.php
├── nature.blade.php
├── studio.blade.php
├── cosmic.blade.php
├── premium.blade.php
└── partials/
    ├── bio.blade.php
    ├── contact-info.blade.php
    ├── social-links.blade.php
    ├── services.blade.php
    ├── products.blade.php
    ├── portfolios.blade.php
    ├── action-buttons.blade.php
    ├── book-call.blade.php
    ├── footer.blade.php
    ├── modals.blade.php
    └── scripts.blade.php
```

### Creating Custom Template

1. Create new Blade file in `resources/views/templates/`
2. Extend base structure
3. Include required partials
4. Add custom CSS/Tailwind classes
5. Register template in `PublicCardController`

---

## Configuration

### config/app.php

```php
return [
    'name' => env('APP_NAME', 'OmniFlow'),
    'env' => env('APP_ENV', 'production'),
    'debug' => (bool) env('APP_DEBUG', false),
    'url' => env('APP_URL', 'http://localhost'),
    'timezone' => 'Asia/Kolkata',
    'locale' => 'en',
    'fallback_locale' => 'en',
    'faker_locale' => 'en_IN',
    'key' => env('APP_KEY'),
    'cipher' => 'AES-256-CBC',
];
```

### config/services.php

```php
return [
    'location' => [
        'driver' => env('LOCATION_DRIVER', 'ipapi'),
        // Configuration for location providers
    ],
    'ai' => [
        'provider' => env('AI_PROVIDER', 'openai'),
        'api_key' => env('AI_API_KEY'),
    ],
];
```

### config/filesystems.php

Public storage for user uploads:

```php
'disks' => [
    'public' => [
        'driver' => 'local',
        'root' => storage_path('app/public'),
        'url' => env('APP_URL').'/storage',
        'visibility' => 'public',
    ],
],
```

---

## Troubleshooting

### Common Issues

#### Card Not Loading
- Check if card `is_active` is true
- Verify slug is correct
- Check user subscription is active

#### Image Upload Fails
- Check storage permissions: `chmod -R 775 storage`
- Verify disk space
- Check file size limits (max 2MB)

#### Preview Image Not Generated
- Ensure Puppeteer is installed: `npx puppeteer browsers install`
- Check PHP memory limit
- Verify temp directory is writable

#### QR Code Not Showing
- Clear cache: `php artisan cache:clear`
- Check custom_qr_settings format
- Verify logo path exists

#### Webhooks Not Triggering
- Verify webhook URL is accessible
- Check secret key matches
- Review webhook logs

### Artisan Commands

```bash
# Clear all caches
php artisan optimize:clear

# Clear config cache
php artisan config:clear

# Clear view cache
php artisan view:clear

# Clear route cache
php artisan route:clear

# Recreate storage link
php artisan storage:link

# Run pending migrations
php artisan migrate

# Seed database
php artisan db:seed

# Check for expired subscriptions
php artisan subscriptions:check

# Send lead reminders
php artisan leads:send-reminders
```

### Log Files

Location: `storage/logs/laravel.log`

Check for:
- SQL errors
- Validation failures
- File upload issues
- Service failures

---

## Security

### Best Practices

1. **Password Protection**
   - Use bcrypt hashing
   - Enable for sensitive cards
   - Session-based verification

2. **API Security**
   - Use API tokens
   - Rate limiting enabled
   - Validate all inputs

3. **File Uploads**
   - Validate file types
   - Limit file sizes
   - Sanitize filenames

4. **Webhooks**
   - Use HTTPS URLs
   - Verify webhook secrets
   - Log webhook triggers

### Permissions

```bash
# Directories
chmod -R 775 storage
chmod -R 775 bootstrap/cache

# Public files
chmod 644 .env
chmod 644 composer.json
```

---

## Support

### Documentation
- Inline code comments
- API docs at `/docs`

### Logs
- Application: `storage/logs/laravel.log`
- Database queries with slow query log

### Testing
```bash
# Run all tests
php artisan test

# Run specific test
php artisan test --filter=CardTest
```

---

## License

This project is proprietary software. All rights reserved.

---

## Changelog

### Version 1.0.0
- Initial release
- 18 card templates
- Full CRM functionality
- E-commerce features
- PWA support
- AI integration ready
- Multi-language support
- Referral system
- Webhooks & automation

# DigitalVCard - Feature Documentation

## Features Implemented

### 1. AI-Powered Features ✅

#### AI Bio Generator
- Generate professional bios from basic info
- Multiple tone options (Professional, Friendly, Formal, Casual)
- Template-based fallback when no API key is configured
- **Route:** `/ai/generate-bio`
- **Component:** `resources/views/components/ai-bio-generator.blade.php`

#### AI Analytics Insights
- Smart insights about card performance
- Peak activity times
- Conversion rate analysis
- Recommendations for improvement
- **Service:** `app/Services/AnalyticsInsightsService.php`

### 2. Marketing & SEO ✅

#### Facebook Pixel Integration
- Track conversions and optimize ads
- Enter your Pixel ID in Marketing Settings
- Automatically tracks page views
- **Location:** Card > Marketing Settings > Facebook Pixel

#### Google Analytics Integration
- Track website traffic and user behavior
- GA4 compatible
- **Location:** Card > Marketing Settings > Google Analytics

#### SEO Optimization
- Custom meta title (70 chars max)
- Custom meta description (160 chars max)
- Custom keywords
- Open Graph tags for social sharing
- **Location:** Card > Marketing Settings > SEO Settings

### 3. Card Customization ✅

#### Video Background
- Add intro video to card
- MP4 format recommended
- **Location:** Card > Marketing Settings > Video Background

#### Custom Fonts
- Use any Google Font
- Custom font family name
- Font URL from Google Fonts
- **Location:** Card > Marketing Settings > Custom Fonts

#### Animated Elements
- Enable/disable animations
- Multiple animation styles: Fade, Slide, Zoom, Bounce
- **Location:** Card > Marketing Settings > Animations

### 4. Security ✅

#### Password Protected Cards
- Require password to view card
- Bcrypt hashed passwords
- Session-based verification
- **Location:** Card > Marketing Settings > Password Protection

### 5. Communication ✅

#### WhatsApp Integration
- Direct WhatsApp link
- Click to chat functionality
- Already integrated in card view

#### Video Call Booking (Calendly)
- Add Calendly link to card
- Book a Call button appears automatically
- **Location:** Card > Marketing Settings > Calendly URL

### 6. E-Commerce ✅

#### Product Showcase
- Display products with prices
- Product images and descriptions
- Toggle products active/inactive
- Reorder products
- **Location:** Card > Products (in sidebar)

#### Invoice Generation
- Create professional invoices
- Auto-generated invoice numbers
- Add line items
- Tax and discount support
- Mark as paid functionality
- **Routes:**
  - `/invoices` - List invoices
  - `/invoices/create` - Create invoice
  - `/invoices/{id}` - View invoice

#### Quote Request System
- Create quotes with auto-generated numbers
- Set validity period
- Customer management
- Convert quotes to invoices (future)
- **Routes:**
  - `/quotes` - List quotes
  - `/quotes/create` - Create quote
  - `/quotes/{id}` - View quote

### 7. Lead Management (CRM) ✅

#### Lead Scoring
- Automatic score calculation
- Score based on: email, phone, message, source
- Hot/Warm/Cold classification
- **Model:** `app/Models/Lead.php`

#### Follow-up Reminders
- Set follow-up date for leads
- SMS notification support
- Command: `php artisan leads:send-reminders`
- **Service:** `app/Services/SmsNotificationService.php`

### 8. PWA & Mobile App ✅

#### Progressive Web App
- Installable on mobile
- Manifest.json generation
- Service worker registration
- **Routes:**
  - `/manifest.json` - Main manifest
  - `/{slug}/manifest.json` - Card-specific manifest

### 9. Developer Features ✅

#### Webhooks
- Create custom webhooks
- Event-based triggers
- Secret key for verification
- **Location:** Dashboard > Webhooks
- **Routes:** `/webhooks`

#### Zapier Integration
- Ready-to-use webhook service
- Trigger for: New Lead, New Appointment, Card View
- **Service:** `app/Services/ZapierIntegrationService.php`

## How to Use Each Feature

### Marketing Settings
1. Go to your card edit page
2. Click "Marketing & Settings" in the sidebar
3. Configure:
   - Facebook Pixel ID (from Facebook Events Manager)
   - Google Analytics ID (from GA4 property)
   - SEO title, description, keywords
   - Video background URL
   - Custom fonts
   - Animations
   - Password protection
   - Calendly URL

### Creating an Invoice
1. Go to `/invoices` from dashboard
2. Click "Create Invoice"
3. Select card, add customer details
4. Add line items with quantity and price
5. Add tax/discount if needed
6. Save and view PDF

### Creating a Quote
1. Go to `/quotes` from dashboard
2. Click "Create Quote"
3. Fill in customer and quote details
4. Add line items
5. Set validity date
6. Save and send to customer

### Setting up SMS Notifications
1. Configure SMS provider in `.env`:
   ```
   SMS_PROVIDER=twilio
   SMS_API_KEY=your_api_key
   SMS_ACCOUNT_SID=your_account_sid
   SMS_FROM_NUMBER=+1234567890
   ```
2. Run `php artisan leads:send-reminders` manually or set up cron

### Setting up Webhooks
1. Go to Dashboard > Webhooks
2. Add new webhook URL
3. Select events to trigger on
4. Copy the secret for verification

### Setting up Zapier
1. Create a Zap in Zapier
2. Use Webhook as trigger
3. Enter the webhook URL from your card's settings
4. Select trigger events

## Database Migrations

Run new migrations after updating:
```bash
php artisan migrate
```

New tables/columns added:
- `cards` table: facebook_pixel_id, google_analytics_id, seo_title, seo_description, seo_keywords, video_background_url, custom_font_family, custom_font_url, animation_enabled, animation_type, password, password_enabled, calendly_url
- `invoices` table (new)
- `invoice_items` table (new)
- `quotes` table (new)
- `quote_items` table (new)
- `leads` table: score, engagement_level, follow_up_at, reminder_sent

## API Endpoints

Public API available at `/api/v1/`:
- Authentication: `/api/v1/login`, `/api/v1/register`
- Cards: `/api/v1/cards`
- Leads: `/api/v1/leads`
- Analytics: `/api/v1/analytics`

## Support

For issues or questions, please check the Laravel logs at `storage/logs/`.

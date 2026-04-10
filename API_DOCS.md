# Digital VCard - API Documentation

## Table of Contents
- [Authentication](#authentication)
- [AI Image Enhancement](#ai-image-enhancement)
- [Payments (Stripe/Razorpay)](#payments-striperazorpay)
- [In-app Messaging](#in-app-messaging)
- [CRM Integration](#crm-integration)
- [Email Marketing (Mailchimp)](#email-marketing-mailchimp)
- [Mobile App SDK](#mobile-app-sdk)
- [GDPR Features](#gdpr-features)
- [Two-Factor Authentication](#two-factor-authentication)
- [Configuration](#configuration)

---

## Authentication

### Login
```
POST /api/v1/login
Content-Type: application/json

{
    "email": "admin@example.com",
    "password": "password"
}
```

**Response:**
```json
{
    "token": "1|xxxxx...",
    "user": {
        "id": 1,
        "name": "Admin User",
        "email": "admin@example.com"
    }
}
```

### Register
```
POST /api/v1/register
Content-Type: application/json

{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password",
    "password_confirmation": "password"
}
```

### Logout
```
POST /api/v1/logout
Authorization: Bearer {token}
```

---

## AI Image Enhancement

### Enhance Image
```
POST /api/v1/image/enhance
Authorization: Bearer {token}
Content-Type: multipart/form-data

image: (file)
auto_enhance: true
resize: true
width: 500
height: 500
```

### Remove Background
```
POST /api/v1/image/remove-background
Authorization: Bearer {token}
Content-Type: multipart/form-data

image: (file)
```

### Apply Filter
```
POST /api/v1/image/apply-filter
Authorization: Bearer {token}
Content-Type: multipart/form-data

image: (file)
filter: vivid|warm|cool|BW|soft|dramatic
```

### Crop to Circle
```
POST /api/v1/image/crop-circle
Authorization: Bearer {token}
Content-Type: multipart/form-data

image: (file)
```

### Get Available Filters
```
GET /api/v1/image/filters
Authorization: Bearer {token}
```

**Response:**
```json
{
    "filters": [
        {"id": "vivid", "name": "Vivid", "description": "Boost colors and contrast"},
        {"id": "warm", "name": "Warm", "description": "Add warm tones"},
        {"id": "cool", "name": "Cool", "description": "Add cool blue tones"},
        {"id": "BW", "name": "B&W", "description": "Black and white"},
        {"id": "soft", "name": "Soft", "description": "Soft and gentle look"},
        {"id": "dramatic", "name": "Dramatic", "description": "High contrast dramatic look"}
    ]
}
```

---

## Payments (Stripe/Razorpay)

### Create Payment Link
```
POST /api/v1/payments/create
Authorization: Bearer {token}
Content-Type: application/json

{
    "card_id": 1,
    "name": "Product Name",
    "description": "Product description",
    "amount": 99.99,
    "currency": "USD",
    "type": "product|service|invoice|custom"
}
```

### Update Payment Link
```
PUT /api/v1/payments/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
    "name": "New Name",
    "amount": 79.99,
    "is_active": true
}
```

### Delete Payment Link
```
DELETE /api/v1/payments/{id}
Authorization: Bearer {token}
```

### Get Payment Providers
```
GET /api/v1/payments/providers
Authorization: Bearer {token}
```

**Response:**
```json
{
    "providers": {
        "stripe": {
            "name": "Stripe",
            "currencies": ["USD", "EUR", "GBP", "INR", "AUD", "CAD"]
        },
        "razorpay": {
            "name": "Razorpay",
            "currencies": ["INR", "USD"]
        }
    },
    "current_provider": "stripe"
}
```

### Payment Webhook
```
POST /api/v1/payments/webhook/{provider}
Content-Type: application/json

{
    "type": "payment_link.completed",
    "data": {
        "object": {
            "metadata": {
                "payment_link_id": "1"
            }
        }
    }
}
```

---

## In-app Messaging

### Start Conversation
```
POST /api/v1/chat/start
Content-Type: application/json

{
    "card_id": 1,
    "visitor_name": "John Visitor",
    "visitor_email": "john@example.com",
    "initial_message": "Hello, I'm interested in your services!"
}
```

### Send Message
```
POST /api/v1/chat/{conversation_id}/message
Authorization: Bearer {token} (for owner)
Session: chat_visitor_id (for visitor)
Content-Type: application/json

{
    "content": "Thanks for reaching out!"
}
```

### Get Messages
```
GET /api/v1/chat/{conversation_id}/messages
Authorization: Bearer {token}
```

### Get All Conversations
```
GET /api/v1/chat/conversations
Authorization: Bearer {token}
```

### Get Unread Count
```
GET /api/v1/chat/unread-count
Authorization: Bearer {token}
```

### Mark as Read
```
POST /api/v1/chat/{conversation_id}/read
Authorization: Bearer {token}
```

### Delete Conversation
```
DELETE /api/v1/chat/{conversation_id}
Authorization: Bearer {token}
```

---

## CRM Integration

### Sync Lead to CRM
```
POST /api/v1/crm/sync-lead
Authorization: Bearer {token}
Content-Type: application/json

{
    "lead_id": 1
}
```

### Get CRM Status
```
GET /api/v1/crm/status
Authorization: Bearer {token}
```

**Response:**
```json
{
    "connected": true,
    "provider": "hubspot",
    "message": "Connected to HubSpot"
}
```

---

## Email Marketing (Mailchimp)

### Add Subscriber
```
POST /api/v1/mailchimp/add-subscriber
Authorization: Bearer {token}
Content-Type: application/json

{
    "email": "subscriber@example.com",
    "merge_fields": {
        "FNAME": "John",
        "LNAME": "Doe"
    }
}
```

### Add Lead as Subscriber
```
POST /api/v1/mailchimp/add-lead
Authorization: Bearer {token}
Content-Type: application/json

{
    "lead_id": 1
}
```

### Get Mailing Lists
```
GET /api/v1/mailchimp/lists
Authorization: Bearer {token}
```

### Remove Subscriber
```
POST /api/v1/mailchimp/remove-subscriber
Authorization: Bearer {token}
Content-Type: application/json

{
    "email": "subscriber@example.com"
}
```

### Get Connection Status
```
GET /api/v1/mailchimp/status
Authorization: Bearer {token}
```

---

## Mobile App SDK

### Authenticate App
```
POST /api/mobile/authenticate
Content-Type: application/json

{
    "app_id": "your_app_id",
    "app_secret": "your_app_secret"
}
```

### Get Card
```
GET /api/mobile/card/{slug}
Authorization: Bearer {token} (optional)
```

### Create Lead
```
POST /api/mobile/lead
Content-Type: application/json

{
    "card_id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "+1234567890",
    "message": "Interested in your services",
    "source": "mobile_app"
}
```

### Submit Contact Form
```
POST /api/mobile/contact
Content-Type: application/json

{
    "card_id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "+1234567890",
    "message": "Hello!"
}
```

### Get Share Data
```
GET /api/mobile/share/{card_id}
Authorization: Bearer {token}
```

### Register Push Token
```
POST /api/mobile/push-token
Authorization: Bearer {token}
Content-Type: application/json

{
    "user_id": "user_123",
    "token": "push_token_here",
    "platform": "ios|android"
}
```

### Send Push Notification
```
POST /api/mobile/notify
Authorization: Bearer {token}
Content-Type: application/json

{
    "user_id": "user_123",
    "title": "New Lead",
    "body": "You have a new lead!",
    "data": {"lead_id": 1}
}
```

### Get Analytics
```
GET /api/mobile/analytics/{card_id}
Authorization: Bearer {token}
```

### Get SDK Config
```
GET /api/mobile/config
```

### Initiate WhatsApp
```
POST /api/mobile/whatsapp
Content-Type: application/json

{
    "phone": "+1234567890",
    "message": "Hello!"
}
```

### Initiate Call
```
POST /api/mobile/call
Content-Type: application/json

{
    "phone": "+1234567890"
}
```

### Initiate Email
```
POST /api/mobile/email
Content-Type: application/json

{
    "email": "john@example.com",
    "subject": "Hello",
    "body": "Message here"
}
```

---

## GDPR Features

### Export User Data
```
GET /api/v1/gdpr/export
Authorization: Bearer {token}
Accept: application/json
```

**Or download as ZIP:**
```
GET /api/v1/gdpr/export?format=zip
Authorization: Bearer {token}
```

### Request Data Deletion
```
POST /api/v1/gdpr/delete
Authorization: Bearer {token}
Content-Type: application/json

{
    "reason": "No longer needed",
    "confirmation": true
}
```

### Request Data Anonymization
```
POST /api/v1/gdpr/anonymize
Authorization: Bearer {token}
Content-Type: application/json

{
    "confirmation": true
}
```

### Delete Specific Lead
```
DELETE /api/v1/gdpr/lead/{id}
Authorization: Bearer {token}
```

### Delete Specific Conversation
```
DELETE /api/v1/gdpr/conversation/{id}
Authorization: Bearer {token}
```

### Get Data Retention Policy
```
GET /api/v1/gdpr/retention-policy
```

**Response:**
```json
{
    "policy": {
        "active_accounts": "Data retained while account is active",
        "inactive_accounts": "Data retained for 2 years after last login",
        "leads": "Retained for 5 years for analytics purposes",
        "view_logs": "Retained for 1 year",
        "deleted_accounts": "Data deleted within 30 days"
    }
}
```

### Get Privacy Policy
```
GET /api/v1/gdpr/privacy-policy
```

---

## Two-Factor Authentication

### Get 2FA Status
```
GET /api/v1/2fa/status
Authorization: Bearer {token}
```

**Response:**
```json
{
    "success": true,
    "status": {
        "enabled": true,
        "verified_at": "2024-01-01T00:00:00+00:00",
        "methods": {
            "totp": {"enabled": true, "name": "Authenticator App"},
            "sms": {"enabled": false, "name": "SMS Code"}
        }
    }
}
```

### Setup 2FA
```
POST /api/v1/2fa/setup
Authorization: Bearer {token}
```

**Response:**
```json
{
    "success": true,
    "secret": "ABCD1234EFGH5678",
    "qr_code_url": "https://api.qrserver.com/v1/create-qr-code/?...",
    "message": "2FA secret generated. Scan the QR code with your authenticator app."
}
```

### Enable 2FA
```
POST /api/v1/2fa/enable
Authorization: Bearer {token}
Content-Type: application/json

{
    "code": "123456"
}
```

**Response:**
```json
{
    "success": true,
    "recovery_codes": [
        "A1B2C3D4",
        "E5F6G7H8",
        ...
    ],
    "message": "Two-factor authentication enabled successfully."
}
```

### Disable 2FA
```
POST /api/v1/2fa/disable
Authorization: Bearer {token}
Content-Type: application/json

{
    "password": "your_password"
}
```

### Verify 2FA Code
```
POST /api/v1/2fa/verify
Authorization: Bearer {token}
Content-Type: application/json

{
    "code": "123456"
}
```

### Verify Recovery Code
```
POST /api/v1/2fa/verify-recovery
Authorization: Bearer {token}
Content-Type: application/json

{
    "code": "A1B2C3D4"
}
```

### Send SMS Code
```
POST /api/v1/2fa/send-sms
Authorization: Bearer {token}
```

### Verify SMS Code
```
POST /api/v1/2fa/verify-sms
Authorization: Bearer {token}
Content-Type: application/json

{
    "code": "123456"
}
```

### Regenerate Recovery Codes
```
POST /api/v1/2fa/regenerate-recovery
Authorization: Bearer {token}
```

---

## Configuration

Add these variables to your `.env` file:

```env
# =======================
# AI Image Enhancement
# =======================
AI_IMAGE_API_KEY=your_removebg_api_key
AI_IMAGE_PROVIDER=local

# =======================
# Payments
# =======================
PAYMENT_PROVIDER=stripe
STRIPE_KEY=pk_test_xxx
STRIPE_SECRET=sk_test_xxx
RAZORPAY_KEY=rzp_test_xxx
RAZORPAY_SECRET=xxx

# =======================
# CRM Integration
# =======================
CRM_PROVIDER=hubspot
CRM_API_KEY=your_hubspot_api_key
CRM_API_SECRET=your_hubspot_secret
CRM_SUBDOMAIN=your_subdomain

# =======================
# Email Marketing
# =======================
MAILCHIMP_API_KEY=xxx-us1
MAILCHIMP_SERVER_PREFIX=us1
MAILCHIMP_LIST_ID=xxx

# =======================
# Mobile App SDK
# =======================
MOBILE_SDK_APP_ID=your_app_id
MOBILE_SDK_APP_SECRET=your_app_secret

# =======================
# Two-Factor Auth
# =======================
TWO_FA_PROVIDER=totp

# =======================
# SMS Notifications
# =======================
SMS_PROVIDER=twilio
SMS_API_KEY=your_twilio_api_key
SMS_API_SECRET=your_twilio_secret
SMS_FROM_NUMBER=+1234567890
```

---

## Default Credentials

After running `php artisan migrate --seed`:

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@example.com | password |
| User | test@example.com | password |

---

## Support

For issues or questions, please check the project repository or contact support.

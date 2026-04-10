# AGENT.md

## Project
Digital Visiting Card SaaS Platform

## Objective
Build a scalable SaaS application that allows users to create, customize, and share digital visiting cards with QR codes, NFC support, analytics, and lead capture.

---

# 1. Tech Stack

Backend: Laravel
Frontend: Blade + Tailwind CSS (Phase 1)
Advanced Frontend: Vue.js + Inertia (Phase 2)
Database: MySQL
Cache/Queues: Redis
Storage: S3 compatible storage
Payments: Razorpay / Stripe

---

# 2. Core Features

## User Features

- User registration and authentication
- Dashboard
- Create / edit / delete digital cards
- Card templates
- QR code generation
- Public card URL
- Contact save (VCF)
- Social media links
- Portfolio/gallery

## Card Features

- Profile photo
- Name & designation
- Company info
- Call / Email / WhatsApp buttons
- Website link
- Address with map
- Social links

## Sharing

- Share via link
- QR code
- NFC card

---

# 3. Advanced Features

### Lead Capture
Visitors can submit their details.

Fields:
- name
- phone
- email
- message

Store leads in CRM dashboard.

### Analytics
Track:

- card views
- QR scans
- link clicks
- lead conversions

### Card Builder
Drag-and-drop layout editor.

Components:

- text
- image
- icons
- buttons
- video

Save layout JSON.

### Appointment Booking
Allow visitors to schedule meetings.

### Payment Links
Users can add payment buttons.

---

# 4. Database Structure

## Tables

users
cards
social_links
services
portfolios
leads
card_views
subscriptions
plans

---

# 5. Card URL Structure

Example:

```
/domain.com/{username}
```

Example:

```
domain.com/vivek
```

---

# 6. API Endpoints

POST /api/register
POST /api/login
GET /api/cards
POST /api/cards
PUT /api/cards/{id}
DELETE /api/cards/{id}
GET /api/card/{slug}
POST /api/leads

---

# 7. UI Pages

Landing Page
Pricing Page
User Dashboard
Card Builder
Card Preview
Public Card Page
Admin Panel

---

# 8. Admin Features

Admin Dashboard
User management
Subscription management
Card analytics
System settings

---

# 9. SaaS Monetization

Free Plan
- 1 card
- basic template

Pro Plan
- multiple cards
- analytics
- custom themes

Business Plan
- team cards
- CRM leads
- priority support

---

# 10. Security

- Laravel authentication
- input validation
- rate limiting
- CSRF protection
- API authentication

---

# 11. Performance Optimization

- database indexing
- Redis caching
- queue jobs
- CDN for assets

---

# 12. Deployment

Server:

- Nginx
- PHP 8.2
- MySQL
- Redis

CI/CD:

- GitHub Actions

---

# 13. Folder Structure

app/

Http/Controllers
Models
Services
Repositories
Jobs
Events
Listeners

resources/views

card_templates
components
layouts

---

# 14. Future Roadmap

Phase 1
- MVP card builder
- QR sharing

Phase 2
- drag drop editor
- NFC card support

Phase 3
- AI card generator
- team collaboration

---

# 15. Success Metrics

Target:

- 1000 users in 3 months
- 10k users in 1 year
- recurring SaaS revenue

---

# End of File


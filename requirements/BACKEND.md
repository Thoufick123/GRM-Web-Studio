# BACKEND — PHP + MongoDB Atlas + Cloudinary
## Master Backend Architecture & Implementation Specification

### 1. Architecture
Use plain PHP 8.x.

No Laravel.
No Node.js backend.
No Express.
No React server.
No PHP framework.

Use Composer only for external PHP libraries.

Recommended architecture:

public_html/
├── index.php
├── .htaccess
├── composer.json
├── composer.lock
├── vendor/
├── config/
│   ├── env.php
│   ├── database.php
│   └── cloudinary.php
├── core/
│   ├── Router.php
│   ├── Request.php
│   ├── Response.php
│   ├── Session.php
│   ├── Validator.php
│   ├── Csrf.php
│   └── Auth.php
├── controllers/
│   ├── HomeController.php
│   ├── ProjectController.php
│   ├── ServiceController.php
│   ├── ContactController.php
│   └── AuthController.php
├── models/
│   ├── Project.php
│   ├── Service.php
│   ├── Category.php
│   ├── Testimonial.php
│   ├── Client.php
│   ├── Inquiry.php
│   ├── Admin.php
│   └── SiteSettings.php
├── services/
│   ├── CloudinaryService.php
│   ├── ProjectService.php
│   ├── MediaService.php
│   └── SeoService.php
├── views/
│   ├── layouts/
│   ├── components/
│   ├── home/
│   ├── projects/
│   ├── services/
│   └── contact/
├── admin/
│   ├── index.php
│   ├── login.php
│   ├── logout.php
│   ├── projects/
│   ├── services/
│   ├── categories/
│   ├── testimonials/
│   ├── clients/
│   ├── inquiries/
│   ├── media/
│   └── settings/
├── api/
│   ├── contact.php
│   ├── media-upload.php
│   └── admin/
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
└── storage/
    └── logs/

### 2. Environment Configuration
Never hard-code secrets.

Example environment values:

MONGODB_URI=...
MONGODB_DATABASE=...
CLOUDINARY_CLOUD_NAME=...
CLOUDINARY_API_KEY=...
CLOUDINARY_API_SECRET=...
APP_ENV=production
APP_URL=https://example.com

The production environment must not expose these values to browser JavaScript.

### 3. MongoDB Connection
Create one reusable MongoDB connection layer.

Requirements:
- Reuse the MongoDB client where possible.
- Select database from configuration.
- Handle connection exceptions.
- Do not print connection strings in errors.
- Use repository/model methods rather than scattered database code.

Example conceptual flow:

Request
→ Controller
→ Service/Model
→ MongoDB Atlas
→ Data
→ View

### 4. Suggested MongoDB Documents

#### projects
{
  _id,
  title,
  slug,
  shortDescription,
  description,
  categoryId,
  clientName,
  industry,
  services: [],
  coverImage,
  gallery: [],
  results: [],
  projectUrl,
  featured,
  status,
  seo: {
    title,
    description,
    keywords,
    ogImage
  },
  createdAt,
  updatedAt
}

#### services
{
  _id,
  title,
  slug,
  shortDescription,
  description,
  icon,
  image,
  benefits: [],
  deliverables: [],
  featured,
  status,
  sortOrder,
  createdAt,
  updatedAt
}

#### testimonials
{
  _id,
  name,
  role,
  company,
  avatar,
  quote,
  rating,
  status,
  createdAt,
  updatedAt
}

#### inquiries
{
  _id,
  name,
  email,
  phone,
  company,
  service,
  message,
  status,
  createdAt,
  updatedAt
}

#### site_settings
{
  _id,
  company,
  contact,
  social,
  seo,
  hero,
  footer,
  updatedAt
}

### 5. CRUD Pattern
Every admin module should follow:

GET list
→ query MongoDB
→ filter/search
→ render table

GET create
→ render form

POST create
→ validate CSRF
→ validate input
→ process Cloudinary upload if needed
→ insert MongoDB document
→ redirect with success message

GET edit
→ fetch document
→ render form

POST update
→ authenticate
→ validate CSRF
→ validate data
→ update Cloudinary if required
→ update MongoDB
→ redirect

POST delete
→ authenticate
→ validate CSRF
→ delete/soft-delete
→ remove media when appropriate
→ redirect

### 6. Cloudinary Service
Create one Cloudinary service.

Responsibilities:
- Upload image.
- Generate secure URL.
- Return public ID.
- Replace image.
- Delete image.
- Generate optimized delivery URLs.

Validation:
- Allowed MIME types: JPEG, PNG, WebP, AVIF where supported.
- Maximum upload size.
- Reject executable files.
- Do not trust extension alone.

Use Cloudinary transformations for:
- Width.
- Quality.
- Format.
- Responsive delivery.

### 7. Public Data Flow
Home request:

GET /
→ HomeController
→ SiteSettings model
→ Service model
→ Project model
→ Testimonial model
→ View
→ HTML response

Project request:

GET /projects/example-project
→ ProjectController
→ findBySlug()
→ MongoDB
→ project view

### 8. Admin Authentication
Use PHP sessions.

Login:
1. Validate email/password.
2. Find admin.
3. password_verify().
4. Regenerate session ID.
5. Store authenticated admin ID/role.
6. Redirect to dashboard.

Logout:
- Destroy session.
- Clear authentication cookie/session.

Protect every admin page with Auth middleware/helper.

### 9. CSRF
All state-changing admin forms must include CSRF tokens.

Validate:
- Token exists.
- Token matches session.
- Request is appropriate.

Never rely only on JavaScript protection.

### 10. Input Validation
Validate on server:

Email:
filter_var($email, FILTER_VALIDATE_EMAIL)

Text:
- Length limits.
- Required checks.
- Whitespace normalization.

Slug:
- Lowercase.
- URL-safe characters.
- Unique check.

URLs:
- Validate scheme and format.
- Prefer HTTPS.

Numbers:
- Validate range and type.

Never blindly insert raw request values.

### 11. Output Escaping
Use:

htmlspecialchars($value, ENT_QUOTES, 'UTF-8')

for normal HTML text.

Do not output arbitrary HTML from database fields unless a controlled rich-text sanitization strategy is implemented.

### 12. Error Handling
Production:
- Do not display PHP warnings/errors.
- Log internal details.
- Show user-friendly error pages.

Development:
- Detailed errors may be enabled locally only.

Never expose:
- MongoDB URI.
- Cloudinary API secret.
- File paths.
- Stack traces.
- Database exceptions.

### 13. Contact Form
Flow:

Browser
→ POST /api/contact.php
→ CSRF/validation where applicable
→ sanitize/validate
→ rate-limit/basic abuse protection
→ insert inquiry into MongoDB
→ JSON or redirect response

Admin:
Admin → Inquiries → view → mark status → archive/delete.

Statuses:
- new
- contacted
- qualified
- closed
- spam

### 14. SEO Data Flow
Admin edits SEO:
→ MongoDB site/page document
→ PHP renders:
<title>
<meta name="description">
<link rel="canonical">
<meta property="og:title">
<meta property="og:description">
<meta property="og:image">

Generate clean slugs and canonical URLs.

### 15. URL Strategy
Use clean URLs through .htaccess where supported.

Examples:

/
/about
/services
/services/web-development
/projects
/projects/project-name
/contact
/admin
/admin/projects
/admin/services

Do not expose internal database IDs in URLs when a stable slug can be used.

### 16. API Rules
The API is not a separate Node backend.

PHP endpoint:
api/contact.php
api/media-upload.php

Each endpoint:
- Validate method.
- Authenticate where required.
- Validate CSRF where applicable.
- Validate input.
- Call service/model.
- Return controlled response.
- Log failures internally.

### 17. File Upload Security
Never execute uploaded files.

Use:
- MIME inspection.
- Size validation.
- Safe filename handling.
- Cloudinary upload rather than local permanent storage for website images.
- Separate temporary upload handling.

Reject:
- PHP files.
- JS files.
- HTML files.
- SVG unless sanitized and explicitly required.

### 18. Caching/Performance
Avoid reconnecting to MongoDB repeatedly within one request.

Use:
- Reusable DB client.
- Projection to retrieve only required fields.
- Indexed queries.
- Pagination.
- Cloudinary optimized images.
- Lazy loading.
- Minimal JS.

### 19. Logging
Create structured logs for:
- Login failures.
- Admin actions.
- Upload failures.
- Database failures.
- Important configuration errors.

Never log secrets/passwords/tokens.

### 20. Deployment to Hostinger
Deployment should contain the PHP source, Composer dependencies, assets, and configuration appropriate for production.

Before deployment:
1. Set production environment values.
2. Install Composer dependencies.
3. Verify PHP version.
4. Enable required PHP MongoDB extension if the Hostinger plan supports it.
5. Verify outbound HTTPS connectivity to MongoDB Atlas and Cloudinary.
6. Configure MongoDB Atlas network access appropriately.
7. Upload project.
8. Set correct permissions.
9. Configure .htaccess.
10. Test admin login.
11. Test Cloudinary upload.
12. Test MongoDB CRUD.
13. Test public pages.
14. Test contact form.
15. Test responsive UI.

### 21. Important Hosting Constraint
MongoDB Atlas connectivity from PHP requires the PHP MongoDB driver/extension on the Hostinger server.

Before building the final deployment, verify that the selected Hostinger PHP environment supports the required MongoDB extension and Composer dependencies.

If it does not, do not silently redesign the application. Identify the hosting limitation and choose a compatible hosting/PHP environment.

### 22. Integration Contract Between PRD, UI, and Backend
PRD defines what the system must do.

UI defines how the public website and admin panel present it.

Backend defines how PHP obtains, validates, stores, and serves the data.

The implementation must preserve this dependency:

PRD
↓
UI components/templates
↓
Controllers
↓
Services
↓
Models
↓
MongoDB Atlas / Cloudinary

No UI component should invent database fields.
No controller should bypass validation.
No admin form should write directly to MongoDB without the appropriate service/model layer.

### 23. Final Quality Gate
Do not consider the project complete until:
- All PRD modules exist.
- UI matches the premium design requirements.
- Admin content updates the public website.
- MongoDB Atlas CRUD works.
- Cloudinary media management works.
- Authentication is secure.
- CSRF is implemented.
- Input/output validation is implemented.
- Responsive behavior is verified.
- Production errors are hidden.
- Secrets are protected.
- Hostinger deployment has been tested.

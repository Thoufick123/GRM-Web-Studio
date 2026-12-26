# PRD — Business Portfolio Website
## Master Product Requirements Document

### 1. Project Goal
Build a premium, modern, highly animated business portfolio website with a public landing experience and a secure admin panel.

The website must showcase the company's identity, services, capabilities, projects/work, testimonials, clients, achievements, and contact information. All important public content must be manageable from the admin panel without editing source code.

The project must be deployable directly to a Hostinger PHP hosting environment without Laravel, Node.js, Express, React, or another server framework.

### 2. Required Technology
- PHP 8.x — plain/native PHP only; no Laravel.
- HTML5.
- Bootstrap 5.x for responsive UI structure and utilities.
- Custom CSS for the premium visual identity and animations.
- Vanilla JavaScript for interactions and dynamic UI.
- MongoDB Atlas as the primary database.
- Cloudinary for images and media.
- Composer only for PHP packages required for MongoDB/Cloudinary integration.
- Hostinger shared hosting compatibility.
- Apache/.htaccess routing where required.

Do not introduce React, Vue, Angular, Next.js, Express, Node.js backend services, Laravel, or another PHP framework.

### 3. Core Principle
The public website and admin panel are two interfaces of the same PHP application.

Admin changes:
Admin Panel → PHP Logic → MongoDB Atlas / Cloudinary → Public Website

Public pages must read content dynamically from MongoDB Atlas.

### 4. Public Website Requirements

#### Home
- Premium hero section.
- Strong company headline and supporting statement.
- Primary and secondary CTA.
- Company/project visual.
- Animated background elements.
- Trust indicators.
- Featured services.
- Featured projects.
- Company introduction.
- Process/workflow.
- Client/partner logos.
- Testimonials.
- Call-to-action.
- Footer.

#### About
- Company story.
- Mission.
- Vision.
- Values.
- Statistics/achievements.
- Team section if enabled.

#### Services
- Service listing.
- Service detail content.
- Icon/image.
- Benefits.
- Process.
- CTA.

#### Portfolio / Works
- Project grid.
- Category filters.
- Project detail pages.
- Project image gallery.
- Project description.
- Client/industry.
- Services delivered.
- Results/impact.
- External project URL when available.

#### Testimonials
- Client name.
- Role/company.
- Avatar through Cloudinary.
- Rating if enabled.
- Testimonial content.

#### Contact
- Contact information.
- Contact form.
- Inquiry storage.
- Social links.
- Map/embed when configured.

### 5. Admin Panel Requirements

Secure admin authentication.

Modules:
1. Dashboard
2. Company Profile
3. Hero Content
4. About
5. Services
6. Portfolio/Projects
7. Categories
8. Testimonials
9. Clients/Partners
10. Team
11. Contact Information
12. Social Links
13. Media Library
14. Contact Inquiries
15. SEO Settings
16. Site Settings
17. Admin Users / Roles if required
18. Activity/Audit Log

Every CRUD screen should support:
- Create
- Read
- Update
- Delete
- Activate/deactivate
- Search
- Filtering
- Pagination where needed
- Validation
- Confirmation for destructive actions

### 6. Cloudinary Requirements
All large website images must use Cloudinary.

Use Cloudinary for:
- Hero images
- Project images
- Team photos
- Client logos
- Testimonial avatars
- Service images
- Other CMS media

Store only Cloudinary metadata/URLs/public IDs in MongoDB.

Never store image binaries inside MongoDB.

Admin upload flow:
Admin → PHP upload handler → Cloudinary → return secure URL/public ID → MongoDB document update.

Support:
- Image preview.
- Upload validation.
- File size validation.
- MIME validation.
- Replace image.
- Delete image from Cloudinary when appropriate.

### 7. MongoDB Atlas Requirements
Suggested collections:
- site_settings
- pages
- services
- projects
- project_categories
- testimonials
- clients
- team
- inquiries
- media
- admins
- activity_logs

Use consistent document structures and timestamps:
- createdAt
- updatedAt

Use indexes for commonly queried fields such as:
- slug
- status
- category
- createdAt
- email where appropriate

Use unique slugs for public content.

### 8. Security Requirements
- Passwords must use password_hash/password_verify.
- Never store plain-text admin passwords.
- Use PHP sessions securely.
- Regenerate session ID after login.
- Protect admin routes.
- Validate every request server-side.
- Sanitize output with htmlspecialchars where appropriate.
- Use prepared/validated database operations.
- Validate uploaded files by MIME/type/size.
- Never trust client-side validation.
- Keep API credentials outside publicly exposed source when possible.
- Add CSRF protection to admin forms.
- Prevent unauthorized CRUD operations.
- Escape redirects and URLs.
- Do not expose MongoDB or Cloudinary secrets to JavaScript.
- Add rate limiting/basic abuse protection for login/contact forms where practical.

### 9. SEO
- Editable page title.
- Meta description.
- Canonical URL.
- Open Graph fields.
- Twitter/X card fields.
- SEO-friendly slugs.
- XML sitemap generation strategy.
- robots.txt.
- Structured data where applicable.
- Semantic HTML.
- Image alt text.

### 10. Performance
- Lazy-load below-the-fold images.
- Use Cloudinary transformations/responsive images.
- Avoid unnecessary JavaScript.
- Minimize custom CSS/JS.
- Use Bootstrap selectively.
- Cache suitable read-heavy content where practical.
- Avoid repeated database queries.
- Paginate admin data.
- Optimize Cloudinary delivery.
- Keep first-load payload small.

### 11. Responsive Design
Must work across:
- Mobile phones
- Tablets
- Laptops
- Desktop
- Large screens

Test:
320px, 375px, 414px, 768px, 1024px, 1280px, 1440px+.

### 12. Animation Direction
Create premium motion, not excessive decoration.

Use:
- Smooth hero entrance.
- Scroll reveal.
- Staggered cards.
- Image hover effects.
- Button micro-interactions.
- Navigation transitions.
- Number/stat animations.
- Project image transitions.
- Section transitions.

Respect prefers-reduced-motion.

### 13. Architecture Rule
Keep business logic separate from templates.

Do not place large database queries inside HTML templates.

Use:
- config/
- core/
- controllers/
- models/
- services/
- views/
- admin/
- public assets/

The exact implementation structure is defined in BACKEND.md.

### 14. Acceptance Criteria
The project is complete only when:
- Public website loads correctly on Hostinger.
- Admin login works.
- Unauthorized users cannot access admin pages.
- Admin CRUD operations update MongoDB Atlas.
- Cloudinary uploads work.
- Public pages display admin-managed content.
- Project/service/category relationships work.
- Contact inquiries are stored.
- Forms have validation and CSRF protection.
- Responsive UI works.
- SEO fields are configurable.
- No Laravel or Node.js dependency exists.
- Credentials are not hard-coded into frontend code.
- Error handling does not expose secrets.

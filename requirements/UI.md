# UI — Business Portfolio Website
## Master UI/UX Specification

### 1. Design Objective
Create a premium, modern, confident business portfolio experience that feels like a high-end creative/technology/business agency website.

The design must communicate:
- Trust
- Quality
- Expertise
- Creativity
- Business maturity
- Strong visual identity

Avoid generic Bootstrap-looking pages. Bootstrap is only the structural foundation. The final visual language must be custom.

### 2. Visual Direction
Use:
- Strong typography hierarchy.
- Large editorial headings.
- Generous whitespace.
- Premium cards.
- Subtle borders.
- Layered backgrounds.
- High-quality Cloudinary imagery.
- Strong CTA hierarchy.
- Sophisticated hover states.
- Smooth section transitions.

Avoid:
- Excessive gradients.
- Random animations.
- Excessive rounded cards.
- Cluttered dashboards.
- Tiny typography.
- Template-like layouts.

### 3. Global Components

Create reusable PHP/HTML components:
- Header
- Desktop navigation
- Mobile navigation
- Breadcrumb
- Section heading
- CTA button
- Secondary button
- Project card
- Service card
- Testimonial card
- Client logo item
- Stat counter
- Footer
- Cookie/privacy area if required
- Loading state
- Empty state
- Error state

### 4. Header
Desktop:
- Logo.
- Navigation.
- Primary CTA.
- Sticky behavior after scroll.
- Transparent hero mode where appropriate.

Mobile:
- Compact logo.
- Menu button.
- Full-screen/slide navigation.
- Accessible keyboard/focus behavior.

### 5. Home UI

#### Hero
Use an immersive first viewport.

Structure:
- Small eyebrow.
- Large headline.
- Supporting paragraph.
- CTA buttons.
- Visual/media area.
- Trust indicators.

Animation:
- Text stagger.
- Image reveal.
- Subtle background movement.
- CTA hover micro-interaction.

#### Trust Strip
Show:
- Clients.
- Years.
- Projects.
- Services.
- Certifications/achievements where applicable.

#### Services
Use visually distinctive cards with:
- Number/icon.
- Title.
- Short description.
- Supporting visual.
- Hover interaction.

#### Featured Works
Use an editorial project layout instead of a simple repetitive grid.

Include:
- Large featured project.
- Smaller secondary projects.
- Category labels.
- Project metadata.
- Hover image transition.
- View project CTA.

#### About Preview
Use:
- Short story.
- Key statistics.
- Supporting image.
- CTA.

#### Process
Display 3–6 steps:
01 Discover
02 Strategize
03 Design
04 Build
05 Launch
06 Grow

Make the process visually connected.

#### Testimonials
Premium quote layout with:
- Client image.
- Name.
- Company.
- Quote.
- Optional rating.

#### Final CTA
Strong closing statement with:
- Headline.
- Supporting copy.
- Contact CTA.
- Visual background.

### 6. Portfolio UI
Project listing:
- Filter categories.
- Responsive grid/editorial layout.
- Hover preview.
- Project title.
- Category.
- Short description.

Project detail:
- Hero image.
- Project title.
- Client/industry.
- Services.
- Project story.
- Challenge.
- Solution.
- Results.
- Image gallery.
- CTA.

### 7. Services UI
Each service should have:
- Visual identity.
- Description.
- Benefits.
- Deliverables.
- Process.
- Related projects.
- CTA.

### 8. Contact UI
Make the form visually premium but simple.

Fields:
- Name
- Email
- Phone optional
- Company optional
- Service
- Message

States:
- Default
- Focus
- Validation error
- Loading
- Success
- Server error

### 9. Admin UI

Admin should feel like a professional CMS.

Layout:
- Sidebar.
- Top bar.
- Breadcrumb.
- Page title.
- Primary action.
- Content area.
- Responsive mobile navigation.

Dashboard:
- Total projects.
- Active services.
- New inquiries.
- Testimonials.
- Recent projects.
- Recent inquiries.
- Quick actions.

CRUD screens:
- Search.
- Filters.
- Table/card view.
- Status badges.
- Edit.
- Delete.
- Duplicate where useful.
- Pagination.

### 10. Admin Form UI
Forms should be divided into logical sections.

Example project editor:
1. Basic information
2. Project description
3. Category
4. Client details
5. Project results
6. Images
7. SEO
8. Publishing status

Image uploader:
- Drag/drop.
- Preview.
- Upload progress.
- Replace.
- Delete.
- Cloudinary result handling.

### 11. Responsive Rules
Desktop:
- Full navigation.
- Multi-column layouts.
- Large project visuals.

Tablet:
- Reduced spacing.
- Two-column content where appropriate.

Mobile:
- One-column layout.
- Large readable typography.
- Touch-friendly controls.
- No horizontal overflow.
- Tables become cards or horizontally scrollable containers.

### 12. Accessibility
Implement:
- Semantic HTML.
- Proper labels.
- Keyboard navigation.
- Visible focus states.
- Alt text.
- ARIA only where necessary.
- Sufficient contrast.
- Reduced motion support.

### 13. Animation System
Define a consistent motion language.

Fast:
- 150–250ms micro-interactions.

Medium:
- 300–500ms UI transitions.

Slow:
- 600–1000ms hero/section reveals.

Use easing consistently.

Never animate every element independently in a distracting way.

### 14. UI Data Dependency
The UI must never hard-code CMS content that should be editable.

Example:
PHP view:
<?= htmlspecialchars($project['title']) ?>

Image:
<img src="<?= htmlspecialchars($project['imageUrl']) ?>" alt="...">

The UI receives data from backend/model/service layers.

### 15. Error and Empty States
Design dedicated states for:
- No projects.
- No services.
- No testimonials.
- Failed image.
- Database unavailable.
- Form failure.
- Unauthorized admin.
- Invalid page.

Never show raw PHP/MongoDB errors to visitors.

### 16. Browser Quality
Verify:
- Chrome
- Edge
- Safari
- Firefox
- Mobile browsers

The final result must feel like a custom premium website, not an admin/template Bootstrap installation.

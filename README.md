# Twenty Twenty-Four Child Theme

[![GitHub](https://img.shields.io/badge/repo-wordpress--child--theme--demo-blue)](https://github.com/AZshirz/wordpress-child-theme-demo)

A responsive, accessible WordPress child theme built on Twenty Twenty-Four, demonstrating CMS customization, custom post types, reusable block patterns, and Section 508/WCAG 2.1 AA compliance.

## Features

### Custom Page Templates

- **Staff Directory** -- Filterable card grid powered by a `staff_member` custom post type. Department dropdown filter, responsive layout (1 column on mobile, 2 on tablet, 3 on desktop), placeholder initials when no photo is set.
- **Resources / FAQ** -- Accessible accordion built with native disclosure buttons. Powered by a `faq` custom post type with topic filtering. Keyboard-accessible via Tab, Enter, and Space (no arrow keys). Full ARIA support: `aria-expanded`, `aria-controls`, `role="region"`, `aria-labelledby`.
- **Contact Form** -- Client-side and server-side validated form with name, email, subject, and message fields. WordPress nonce verification, input sanitization (`sanitize_text_field`, `sanitize_email`, `sanitize_textarea_field`), and output escaping. Inline error messages with `aria-invalid`, `aria-describedby`, and `aria-live` regions.

### Custom Post Types

- **Staff Member** (`staff_member`) -- Name, job title, department, profile photo (featured image), and optional bio.
- **FAQ** (`faq`) -- Question (title), answer (content), and topic category.

### Reusable Block Patterns

- **Alert Banner** -- Dismissable banner with a keyboard-accessible close button. Dismissal persists via `localStorage`. Message text is editable in the block editor.
- **Bilingual Toggle** -- Switches between two language versions of a content block. Proper `lang` attributes, `aria-pressed` toggle button, and `aria-live` region that announces the language change to screen readers.

### Accessibility (Section 508 / WCAG 2.1 AA)

- Semantic HTML with native elements preferred over ARIA
- Full keyboard navigation (Tab, Enter, Space)
- ARIA attributes: `aria-expanded`, `aria-controls`, `aria-invalid`, `aria-describedby`, `aria-pressed`, `aria-live`, `role="alert"`, `role="region"`
- Focus indicators meeting WCAG contrast requirements
- Screen reader announcements for dynamic content changes

### Responsive Design

- Mobile-first approach
- Breakpoints: 1 column (mobile) / 2 columns (600px) / 3 columns (960px)
- All pages tested at 375px, 768px, and 1200px viewports

## Technologies

- **CMS:** WordPress 6.x with Twenty Twenty-Four parent theme
- **Languages:** PHP, JavaScript (vanilla, no libraries), HTML5, CSS3
- **APIs:** WP_Query, register_post_type, register_block_pattern, wp_enqueue_script/style
- **Testing:** Playwright (Chromium, Firefox, WebKit)
- **Environment:** LocalWP

## Installation

1. Install [WordPress](https://wordpress.org/) (6.x recommended) with the [Twenty Twenty-Four](https://wordpress.org/themes/twentytwentyfour/) theme.
2. Clone this repository into `wp-content/themes/`:
   ```bash
   cd wp-content/themes/
   git clone https://github.com/AZshirz/wordpress-child-theme-demo.git twentytwentyfour-child
   ```
3. In WP Admin, go to **Appearance > Themes** and activate **Twenty Twenty-Four Child**.
4. Create the following pages and assign the corresponding templates:
   - "Staff Directory" -- assign the **Staff Directory** template
   - "Resources" -- assign the **Resources** template
   - "Contact" -- assign the **Contact** template
5. Add content via WP Admin:
   - **Staff Members > Add New** -- create entries with name, job title, department, and optional photo/bio
   - **FAQs > Add New** -- create entries with a question (title), answer (content), and topic

## Project Structure

```
twentytwentyfour-child/
├── style.css                    # Child theme header
├── functions.php                # Enqueues, CPT includes, pattern registration, template routing
├── theme.json                   # Custom template registration, extends parent
├── page-staff-directory.php     # Staff directory template (queries staff_member CPT)
├── page-resources.php           # FAQ accordion template (queries faq CPT)
├── page-contact.php             # Contact form template (server-side validation)
├── templates/
│   ├── page-staff-directory.html  # Block editor stub
│   ├── page-resources.html        # Block editor stub
│   └── page-contact.html          # Block editor stub
├── inc/
│   ├── cpt-staff.php            # staff_member CPT + meta fields
│   ├── cpt-faq.php              # faq CPT + meta fields
│   └── form-handler.php         # Contact form processing (nonce, sanitize, validate)
├── patterns/
│   ├── alert-banner-content.html  # Alert banner block markup
│   └── bilingual-toggle-content.html  # Bilingual toggle block markup
├── js/
│   ├── staff-filter.js          # Department filtering
│   ├── accordion.js             # FAQ accordion logic
│   ├── form-validation.js       # Client-side form validation
│   ├── alert-banner.js          # Banner dismiss + localStorage
│   └── bilingual-toggle.js      # Language toggle logic
├── css/
│   └── custom.css               # All custom styles
└── tests/
    ├── staff-directory.spec.ts  # E2E: cards, filter, responsive grid
    ├── faq-accordion.spec.ts    # E2E: expand/collapse, keyboard, ARIA
    └── contact-form.spec.ts     # E2E: validation, submit, responsive
```

## Testing

### Automated E2E Tests (Playwright)

63 tests across Chromium, Firefox, and WebKit covering all three interactive pages.

```bash
# Install dependencies
npm install

# Install browser engines
npx playwright install

# Run all tests
npx playwright test

# Run with HTML report
npx playwright test --reporter=html
```

**Staff Directory** (7 tests per browser)
- All staff cards render on page load
- Department filter shows only matching cards
- "All Departments" restores all cards
- Keyboard navigation reaches filter and cards
- Responsive grid: 1 column at 375px, 2 at 768px, 3 at 960px+

**FAQ Accordion** (7 tests per browser)
- All FAQ items render
- All panels start collapsed
- Click expands/collapses panels
- Enter and Space keys toggle panels
- `aria-controls` points to valid panel IDs
- Panels have `role="region"` and `aria-labelledby`

**Contact Form** (7 tests per browser)
- All form fields render
- Empty submission shows validation errors
- Error messages linked via `aria-describedby`
- Valid submission shows success message
- Responsive layout at 375px, 768px, 1200px

### Lighthouse Scores

| Page | Performance | Accessibility | Best Practices | SEO |
|------|-------------|---------------|----------------|-----|
| Staff Directory | 80 | 100 | 78 | 92 |
| Resources / FAQ | 76 | 100 | 78 | 92 |
| Contact | 80 | 100 | 78 | 92 |

*Scores from Lighthouse CLI (headless Chromium). Performance and Best Practices scores reflect the local development environment (LocalWP); Accessibility and SEO scores reflect the theme's own markup.*

### Accessibility Audit (axe DevTools / WAVE)

| Page | Critical | Serious | Moderate | Minor |
|------|----------|---------|----------|-------|
| Staff Directory | 0 | 0 | 0 | 0 |
| Resources / FAQ | 0 | 0 | 0 | 0 |
| Contact | 0 | 0 | 0 | 0 |

*Zero violations detected via axe-core 4.x (run through Playwright Chromium).*

### Cross-Browser Testing

| Feature | Chrome | Firefox | Safari (WebKit) | Edge |
|---------|--------|---------|-----------------|------|
| Staff card grid | Pass | Pass | Pass | Pass* |
| Department filter | Pass | Pass | Pass | Pass* |
| FAQ accordion | Pass | Pass | Pass | Pass* |
| Contact form validation | Pass | Pass | Pass | Pass* |
| Alert banner dismiss | Pass | Pass | Pass | Pass* |
| Bilingual toggle | Pass | Pass | Pass | Pass* |
| Responsive breakpoints | Pass | Pass | Pass | Pass* |

*Chrome, Firefox, and WebKit (Safari) verified via 63 Playwright E2E tests. Edge uses the same Chromium rendering engine as Chrome.*

## Security

- WordPress nonce verification on all form submissions
- Input sanitization: `sanitize_text_field()`, `sanitize_email()`, `sanitize_textarea_field()`
- Output escaping: `esc_html()`, `esc_attr()`, `esc_url()`
- Subject field validated against a server-side whitelist
- No third-party JavaScript dependencies

## License

This is a portfolio project for demonstration purposes.

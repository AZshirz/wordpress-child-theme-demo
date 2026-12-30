# Project Instructions

## Project
WordPress child theme portfolio project demonstrating CMS customization, PHP, JavaScript, HTML/CSS, accessibility, and responsive design.

- **Parent theme:** Twenty Twenty-Four
- **Text domain:** twentytwentyfour-child
- **Local environment:** LocalWP
- **Repository:** [wordpress-child-theme-demo](https://github.com/AZshirz/wordpress-child-theme-demo)
- **Status:** Complete (all 6 phases)
- **Theme type:** Hybrid (block theme parent with classic PHP page templates in the child theme)

## Primary Objective
Build a responsive, accessible WordPress child theme with custom page templates, custom post types, reusable block patterns, and testing documentation — targeting a federal Web Specialist position that emphasizes CMS development, Section 508/WCAG 2.1 AA compliance, and secure web development.

## Development Guidelines
- Follow WordPress coding standards (PHP, JS, CSS).
- Use semantic HTML. Prefer native HTML elements over ARIA when possible.
- Follow WCAG 2.1 AA and Section 508 accessibility principles.
- Ensure full keyboard accessibility (Tab, Enter, Space — NOT arrow keys for accordions/disclosure buttons).
- Use responsive layouts (mobile-first: single column → 2 col tablet → 3 col desktop).
- Escape all output (`esc_html()`, `esc_attr()`, `esc_url()`). Sanitize all input.
- Use WordPress nonces for form submissions.
- Use WordPress APIs (WP_Query, register_post_type, register_block_pattern, wp_enqueue_*) — do not reinvent existing functionality.
- Do NOT hardcode content that should be editable through the WordPress admin. Use Custom Post Types for structured content (staff members, FAQs).
- Prefer reusable components over duplicated code.
- No third-party JS libraries. Vanilla JavaScript only.
- Keep PHP, JavaScript, and CSS in organized, separate files.
- This is a hybrid theme: Twenty Twenty-Four is a block theme, but this child theme uses PHP for custom page templates. Each custom template has two parts: (1) a stub HTML file in `templates/` so the block editor template picker shows the name, and (2) a PHP file in the theme root with the actual rendering logic. The `template_include` filter in `functions.php` swaps the HTML stub for the PHP file on the front end. Register new templates in `theme.json` under `customTemplates` and add a mapping entry in the `$php_templates` array in `twentytwentyfour_child_load_php_template()`. Use `get_page_template_slug() === 'page-slug-name'` (no extension) when checking the active template. Each PHP template calls `get_header()` / `get_footer()`. All dynamic content comes from Custom Post Types queried via `WP_Query` — no hardcoded HTML content.

## Architecture

```
twentytwentyfour-child/
├── style.css                    # Child theme header + custom styles
├── functions.php                # Enqueue styles, register CPTs, patterns, form handler
├── theme.json                   # Extends parent theme.json
├── page-staff-directory.php     # Staff directory PHP rendering (queries staff_member CPT)
├── page-resources.php           # Resources/FAQ PHP rendering (queries faq CPT)
├── page-contact.php             # Contact form PHP rendering (server-side validation)
├── templates/
│   ├── page-staff-directory.html  # Block editor stub — registers in template picker
│   ├── page-resources.html        # Block editor stub
│   └── page-contact.html          # Block editor stub
├── inc/
│   ├── cpt-staff.php            # staff_member CPT + meta registration
│   ├── cpt-faq.php              # faq CPT registration
│   └── form-handler.php         # Contact form processing (nonce, sanitize, validate)
├── patterns/
│   ├── alert-banner-content.html  # Alert banner block markup (registered via functions.php)
│   └── bilingual-toggle-content.html  # Bilingual toggle block markup (registered via functions.php)
├── js/
│   ├── staff-filter.js          # Department filtering for staff directory
│   ├── accordion.js             # FAQ accordion (disclosure button pattern)
│   ├── form-validation.js       # Client-side form validation
│   ├── alert-banner.js          # Banner dismiss + localStorage persistence
│   └── bilingual-toggle.js      # Language switching logic
├── css/
│   └── custom.css               # All custom styles (imported via style.css or enqueued)
├── tests/
│   ├── staff-directory.spec.ts  # E2E: staff cards, filter, responsive grid
│   ├── faq-accordion.spec.ts    # E2E: expand/collapse, keyboard, ARIA
│   └── contact-form.spec.ts     # E2E: validation, submit, responsive
├── playwright.config.ts         # Playwright config (Chromium, Firefox, WebKit)
├── assets/
│   └── images/                  # Placeholder staff photos if needed
├── TASKS.md
└── README.md
```

## Custom Post Types
- **staff_member**: Name, job title, department (taxonomy or meta), profile photo (featured image), optional bio. Queried by Staff Directory template.
- **faq**: Question (title), answer (content), category/topic (taxonomy or meta). Queried by Resources template.

## Testing
- **E2E:** 63 Playwright tests across Chromium, Firefox, WebKit — all pass
- **Accessibility:** Lighthouse 100 on all pages; axe-core 0 violations on all pages
- **Tools:** Playwright, Lighthouse CLI, axe-core (all in devDependencies)
- **Base URL:** `http://agency-portal.local` (LocalWP)
- Run tests: `npx playwright test`

## Development Workflow
1. Read this file before making changes.
2. Check TASKS.md for current progress.
3. Work on one feature at a time.
4. Test changes before marking tasks complete.
5. Update TASKS.md after completing work.
6. Commit after each completed feature.
7. Never claim a test passed unless it was actually run.

## Important Rules
- Do not make unrelated changes when working on a feature.
- Explain significant architectural decisions in code comments.
- Ask before introducing external dependencies.
- Preserve existing functionality when modifying components.
- When editing files, provide only the changed code — not the entire file — unless creating a new file.

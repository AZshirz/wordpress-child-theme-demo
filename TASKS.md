# Project Progress

**Current phase:** Phase 6 (Testing & Documentation)
**Last completed:** Phase 6 — Lighthouse, axe, cross-browser audits complete; README filled in
**Next action:** Final commit, push to GitHub

---

## Phase 1: Setup
- [x] Create LocalWP site with Twenty Twenty-Four
- [x] Initialize git repository
- [x] Scaffold child theme (style.css, functions.php, theme.json)
- [x] Activate child theme in WP Admin
- [x] Verify parent theme styles still render correctly
- [x] Initial commit

## Phase 2: Staff Directory (Custom Post Type + Template)
- [x] Register `staff_member` custom post type in inc/cpt-staff.php
- [x] Register custom meta fields (job title, department)
- [x] Include cpt-staff.php from functions.php
- [x] Create 6-8 sample staff members via WP Admin
- [x] Create page-staff-directory.php template
- [x] Build responsive card grid (1 col mobile / 2 col tablet / 3 col desktop)
- [x] Implement department filtering in js/staff-filter.js
- [x] Add ARIA labels to filter controls
- [x] Test keyboard navigation (Tab through cards and filters)
- [x] Test responsive breakpoints
- [x] Commit

## Phase 3: Resources / FAQ (Custom Post Type + Accordion)
- [x] Register `faq` custom post type in inc/cpt-faq.php
- [x] Include cpt-faq.php from functions.php
- [x] Create 8-10 sample FAQ entries via WP Admin
- [x] Create page-resources.php template
- [x] Implement accordion with disclosure buttons in js/accordion.js
- [x] ARIA: aria-expanded, aria-controls on buttons; proper IDs on panels
- [x] Keyboard: Tab between items, Enter/Space to toggle (NO arrow keys)
- [x] Test screen reader announces expanded/collapsed state
- [x] Commit

## Phase 4: Contact Form (Client + Server Validation)
- [x] Create page-contact.php template with form markup
- [x] Fields: name, email, subject dropdown, message textarea, submit
- [x] Implement client-side validation in js/form-validation.js
- [x] aria-invalid on errored fields, aria-live region for error messages
- [x] Implement server-side processing in inc/form-handler.php
- [x] WordPress nonce verification (wp_nonce_field / wp_verify_nonce)
- [x] Sanitize inputs (sanitize_text_field, sanitize_email, wp_kses)
- [x] Display success/error message after submission
- [x] Test: submit empty, submit invalid email, submit valid
- [x] Commit

## Phase 4.5: Playwright Cross-Browser E2E Testing
- [x] Install Playwright and browser engines (Chromium, Firefox, WebKit)
- [x] Configure playwright.config.ts with LocalWP base URL
- [x] Write staff-directory.spec.ts (cards render, filter, keyboard, responsive grid)
- [x] Write faq-accordion.spec.ts (collapse/expand, Enter/Space, ARIA attributes)
- [x] Write contact-form.spec.ts (empty submit, aria-describedby, valid submit, responsive)
- [x] All 63 tests pass across 3 browsers
- [x] Commit

## Phase 5: Reusable Block Patterns
- [x] Register alert banner pattern in patterns/alert-banner.php
- [x] Alert: dismissable, keyboard-accessible close button, localStorage persistence
- [x] Alert: editor can customize message text
- [x] Implement js/alert-banner.js
- [x] Register bilingual toggle pattern in patterns/bilingual-toggle.php
- [x] Toggle: proper lang="" attributes on content blocks
- [x] Toggle: ARIA toggle button, screen reader announces language change
- [x] Implement js/bilingual-toggle.js
- [x] Test both patterns added via block editor
- [x] All 63 Playwright tests still pass (no regressions)
- [x] Commit

## Phase 6: Testing & Documentation
- [x] Run Lighthouse on each template page — scores: 100 accessibility on all pages
- [x] Run axe-core on each page — 0 violations across all pages
- [x] Test in Chrome, Firefox, Safari (WebKit) — 63/63 Playwright tests pass
- [x] Test at mobile / tablet / desktop widths — responsive breakpoints verified in E2E tests
- [x] Write README.md with results: Lighthouse scores, axe results, cross-browser matrix
- [ ] Final commit
- [ ] Push to GitHub

# Project Progress

**Current phase:** Not started
**Last completed:** —
**Next action:** Setup — create LocalWP site, init git, scaffold child theme

---

## Phase 1: Setup
- [ ] Create LocalWP site with Twenty Twenty-Four
- [ ] Initialize git repository
- [ ] Scaffold child theme (style.css, functions.php, theme.json)
- [ ] Activate child theme in WP Admin
- [ ] Verify parent theme styles still render correctly
- [ ] Initial commit

## Phase 2: Staff Directory (Custom Post Type + Template)
- [ ] Register `staff_member` custom post type in inc/cpt-staff.php
- [ ] Register custom meta fields (job title, department)
- [ ] Include cpt-staff.php from functions.php
- [ ] Create 6-8 sample staff members via WP Admin
- [ ] Create page-staff-directory.php template
- [ ] Build responsive card grid (1 col mobile / 2 col tablet / 3 col desktop)
- [ ] Implement department filtering in js/staff-filter.js
- [ ] Add ARIA labels to filter controls
- [ ] Test keyboard navigation (Tab through cards and filters)
- [ ] Test responsive breakpoints
- [ ] Commit

## Phase 3: Resources / FAQ (Custom Post Type + Accordion)
- [ ] Register `faq` custom post type in inc/cpt-faq.php
- [ ] Include cpt-faq.php from functions.php
- [ ] Create 8-10 sample FAQ entries via WP Admin
- [ ] Create page-resources.php template
- [ ] Implement accordion with disclosure buttons in js/accordion.js
- [ ] ARIA: aria-expanded, aria-controls on buttons; proper IDs on panels
- [ ] Keyboard: Tab between items, Enter/Space to toggle (NO arrow keys)
- [ ] Test screen reader announces expanded/collapsed state
- [ ] Commit

## Phase 4: Contact Form (Client + Server Validation)
- [ ] Create page-contact.php template with form markup
- [ ] Fields: name, email, subject dropdown, message textarea, submit
- [ ] Implement client-side validation in js/form-validation.js
- [ ] aria-invalid on errored fields, aria-live region for error messages
- [ ] Implement server-side processing in inc/form-handler.php
- [ ] WordPress nonce verification (wp_nonce_field / wp_verify_nonce)
- [ ] Sanitize inputs (sanitize_text_field, sanitize_email, wp_kses)
- [ ] Display success/error message after submission
- [ ] Test: submit empty, submit invalid email, submit valid
- [ ] Commit

## Phase 5: Reusable Block Patterns
- [ ] Register alert banner pattern in patterns/alert-banner.php
- [ ] Alert: dismissable, keyboard-accessible close button, localStorage persistence
- [ ] Alert: editor can customize message text
- [ ] Implement js/alert-banner.js
- [ ] Register bilingual toggle pattern in patterns/bilingual-toggle.php
- [ ] Toggle: proper lang="" attributes on content blocks
- [ ] Toggle: ARIA toggle button, screen reader announces language change
- [ ] Implement js/bilingual-toggle.js
- [ ] Test both patterns added via block editor
- [ ] Commit

## Phase 6: Testing & Documentation
- [ ] Run Lighthouse on each template page — record scores
- [ ] Run axe DevTools or WAVE on each page — fix issues
- [ ] Test in Chrome, Firefox, Safari (if available), Edge
- [ ] Test at mobile / tablet / desktop widths
- [ ] Write README.md: what it includes, install steps, test results
- [ ] Final commit
- [ ] Push to GitHub

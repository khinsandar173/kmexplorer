# Knowledge Base — SilkRoad Voyages

University thesis project: **cross-border travel comparison** between Myanmar and South Korea.

This folder is the current source of truth for product, design, security, and architecture.  
`PROJECT_MEMORY.md` and `TRAE.md` at the repo root are **stale** (last updated May 2026) and should not be trusted over these files.

## How to use

| File | What it answers |
|------|-----------------|
| [01-project-overview.md](./01-project-overview.md) | What this app is, who uses it, stack, schema, routes |
| [02-design-system.md](./02-design-system.md) | Colors, type, spacing, CSS tokens, components |
| [03-ui-ux-rules.md](./03-ui-ux-rules.md) | How screens must behave and look |
| [04-security-check.md](./04-security-check.md) | What is already safe, what must be fixed |
| [05-feature-roadmap.md](./05-feature-roadmap.md) | Done / in progress / remaining work |
| [06-project-adr.md](./06-project-adr.md) | Why the architecture looks the way it does |

## Snapshot (2026-12-10)

- **Working now:** custom auth & roles, destinations catalog, comparisons of any two places (written notes optional), tours, booking requests (with user pending cancellation), polymorphic user ratings & reviews (for Places & Tours with 1–5 star ratings, breakdown bars, user edit/delete, and admin moderation), contact inbox (with admin delete), profile/password, real dashboard counts, distinct user dashboard, About / Privacy / Terms, full EN / MY / KO localization across UI chrome, seeded catalog content (`lang/{en,my,ko}/catalog.php`), and dynamic Admin Dashboard translations (`content_translations` including comparison climate info & dynamic multilingual search), Multi-Provider AI Concierge Chatbot (Gemini + OpenAI with Admin live switching & Hybrid RAG context), Wikimedia photos with credits, and Signature Dish Spotlight UI.
- **Not built yet:** payment gateway, live weather API, monthly climate charts. Password reset, email verification, and reviews/ratings are built and fully working.
- **Public name:** KM Explore. Older “SilkRoad Voyages” wording in root docs is retired.
- **Recent additions (2026-12-10):** Any two places can be compared, including the same country. The pair page keeps the `/compare` picker, prefilled. Places “Add to Compare” sends the form CSRF token in the request body, not only in a header.

## Agent rules

1. Read `01-project-overview.md` and the relevant topic file before changing code.
2. Keep CSS in `public/assets/css/` and cache-bust with `?v={{ filemtime(...) }}`.
3. Do not introduce Vite/Tailwind/Livewire on custom pages.
4. Visitor-facing chrome goes through `lang/{en,my,ko}/pages.php` (and `messages.php` for nav). Do not hardcode a new English-only label on a public page.
5. After a meaningful feature or security change, update `05-feature-roadmap.md` and `04-security-check.md`.

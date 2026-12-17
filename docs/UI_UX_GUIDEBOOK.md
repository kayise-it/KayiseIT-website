# KAYISE IT — UI / UX Guidebook

**Purpose:** one living record of how this product should look, feel, and behave — plus a verified inventory of where the frontend currently drifts.  
**Audience:** Cursor agents and humans shipping public pages or dashboard UI.  
**Source of truth for tokens:** `resources/css/ki-ui.css`  
**Agent rule:** `.cursor/rules/ui-ux-unity.mdc` (always on)  
**Agent fix / prevent playbook:** [`docs/_GUIDEBOOK.md`](./_GUIDEBOOK.md) — forbid list, recipes, fix order, ship checklist. Agents start there for implementation.

When you invent a pattern that will be reused, **update this guidebook and `_GUIDEBOOK.md` (if agent behaviour changes) in the same change**. Unity beats novelty.

---

## 0. Frontend inconsistency inventory (audit)

Audited against `resources/css/ki-ui.css`, Blade under `resources/views/`, and CSS under `resources/css/`. Use this table as the fix backlog. **P** = priority (H / M / L).

| # | Area | Inconsistency | Where it shows up (examples) | Canonical standard | P |
|---|---|---|---|---|---|
| 1 | **Buttons** | At least 6 competing button systems: navy `.ki-btn`, About-only `.ki-about-btn`, hero-scoped `.hero-btn` (green), Breeze `x-primary-button` (gray + indigo focus), Tailwind `bg-blue-600` / `bg-indigo-600`, legacy `btn-primary` + overrides, `front-end-btn` colour variants | `home.blade.php` (`.hero-btn`); `about.blade.php` (`.ki-about-btn`); `services.blade.php` (`.ki-btn`); `opportunities.blade.php` (`btn-primary … bg-blue-600`); `components/primary-button.blade.php`; `admin/staff/newstaff.blade.php` (`bg-indigo-600`); `training-skills.blade.php` (inline `#16A34A` pills) | Public marketing → `.ki-btn` / `--ghost` / `--on-dark`. About editorial blocks → `.ki-about-btn`. Auth / forms → align primary with `--ki-blue` (`kb-*`), not gray/indigo. Admin list actions → shared `kb` recipe or `.ki-btn` | H |
| 2 | **Buttons** | `.ki-btn-sm` is **used but not defined** in `ki-ui.css` | `admin/dashboard/cta/index.blade.php`; `components/media/library.blade.php` | Add `.ki-btn-sm` to `ki-ui.css` (smaller pad + min-height) or stop using the class | H |
| 3 | **Colours** | Generic Tailwind blue (`blue-600`) and Breeze indigo/purple/violet instead of brand `kb-*` / `--ki-blue` | Legal: `privacy.blade.php`, `terms.blade.php`, `dpa.blade.php`. Admin: `people/index`, `admin_dashboard`, `modules/index` (`text-indigo-600`), `blogs.blade.php`, `careermapping/_tabs`. Profile / student: `student/dashboard`, portfolio partials. Auth focus rings: indigo | Links & accents → `text-kb-600` / `var(--ki-blue)`. Focus → `--ki-focus`. No purple/indigo as brand chrome | H |
| 4 | **Colours** | Hardcoded greens that are not tokenised the same way (`#16A34A`, `#22C55E`, rgba greens) sit beside `--ki-green` / `--ki-green-bright` | `home.blade.php` notification bar + gallery CTA; `training-skills.blade.php` hero/CTAs; inline “Latest Updates” / “Why Choose Us” pills on home | Use `var(--ki-green-bright)` / `kg-*` only; no one-off hex in Blade `style=` | H |
| 5 | **Badges / labels** | Editorial `.ki-badge` (underline, square) vs green `rounded-full` pills vs Tailwind status chips vs admin type pills vs nav cert badge | Announcements archive: `.ki-badge`. Home notifications: green pill + emoji. Profile applications: `rounded-full bg-yellow-100`. People index: `bg-purple-100` / `bg-blue-100`. Blog categories: `rounded-full bg-indigo-500`. Nav: `.navbar-cert-badge`. Contact: `.ki-contact-chip` | Metadata / category on public → `.ki-badge`. Status → one shared status recipe (`kb`/`kg`/amber tokens). Admin type filters may be soft chips — one recipe, no purple | H |
| 6 | **Cards / panels** | Public editorial `.ki-card` (square, left navy rule) vs SaaS `rounded-2xl shadow-*` cards vs ad-hoc dark boxes vs admin `bg-white rounded-xl shadow-sm` still used beside `.ki-panel` | Good: `services`, programs cards, case studies. Drift: `training-skills.blade.php`, `components/career/card.blade.php`, `_projects.blade.php`, `services.blade.php` dark CTA box, `student/dashboard.blade.php`, many admin show pages still not on `.ki-panel` | Public content → `.ki-card` / `.ki-media-card`. Admin → `.ki-panel`. Do not invent a third card language | H |
| 7 | **Radius** | Public marketing mixes square chrome with `rounded-full` CTAs and `rounded-2xl` cards | `training-skills`, home notifications / gallery CTA, `career-mapping` mentor CTA, `service-tier` filter pills, services icon circles | Public editorial → square / `2px` (`.ki-btn`). Soft radii belong on **admin** panels/inputs. Icon discs OK if documented; pill CTAs on public are not | H |
| 8 | **Spacing / shell** | Allowed scale is 4·8·12·16·24·32·48; many pages use `p-5`/`p-7`/`gap-10`/`py-20`/`space-y-10`. Public still mixes `container` + `px-*` with `ki-shell` | `career-mapping`, `_projects`, `_contactinfo`, legal pages, footer (`space-y-2.5`), training/career landings; many `container` layouts vs relatively few pure `ki-shell` pages | Public horizontal layout → `ki-shell` only. Gaps/padding on the 8px grid. Dashboard → `ki-page` (no nested extra `p-6`) | M |
| 9 | **Typography** | Kickers: `.ki-kicker` on refactored pages; ad-hoc green uppercase spans / `hero-kicker` elsewhere. Fonts: Montserrat (`--ki-font`) on public vs Inter in `dashboard.css` for profile shell | Missing/ad-hoc kickers: `training-skills`, `career-mapping`, home section pills. Legacy: `_projects` (`bigtxt`). Profile Inter vs public Montserrat | Section labels → `.ki-kicker` (+ `--on-dark` on dark bands). One brand face: `--ki-font` / Montserrat | M |
| 10 | **Forms** | Dashboard `.ki-input` vs Breeze `x-text-input` (indigo focus) vs contact `form-input` / gray labels vs long duplicated Tailwind field strings | Good: newer `admin/dashboard/*`. Drift: `components/text-input.blade.php`, `client-form`, `newstaff`, contact form fields, certification / checkout | Admin → `.ki-page` + `.ki-input` / `.ki-select`. Replace indigo focus with `--ki-focus` / `kb`. Contact → shared contact field styles or `.ki-input` | M |
| 11 | **Tables / actions** | Newer indexes use `.ki-table-actions` (flex + gap); many tables still use `space-x-*` on `<td>`, which breaks when actions wrap. Edit/View link colours mix indigo / blue / kb | `space-x-*`: modules, academy, internship-programs, blogs, partners, applications, … (50+ view files). Good: staff, leads, clients, access, case-studies indexes | Always wrap actions in `.ki-table-actions`. Links → `text-kb-600 hover:text-kb-900` | M |
| 12 | **Empty states** | No shared empty-state partial; mix of `ki-panel text-center`, plain `p-12`, dashed rounded boxes, gray rounded-xl | Proposals/services (structured); people index / opportunities / home / training (ad hoc) | One pattern: `ki-panel` (or public equivalent) + short copy + optional `.ki-btn` | L |
| 13 | **Icons** | `.ki-icon-btn` (2.5rem) vs mixed `w-4`/`w-6`/`w-16`; icon wrapper colours purple/indigo/blue | Toolbars using `.ki-icon-btn` (good). People/dashboard stats and legacy admin use random sizes + non-brand colours | Toolbar → `.ki-icon-btn`. Inline → prefer `w-5 h-5` (1.25rem). Colour → `text-kb-600` / `currentColor` | L |
| 14 | **Motion** | Restrained `.ki-card` hover vs training/career `hover:-translate-y-1`, `hover:scale-105`, heavy shadows | `training-skills`, career cards, home notification CTA / lightbox controls | Prefer border/colour transitions; reserve lift/scale for rare, intentional moments (nav cascade, `ki-reveal`) | L |
| 15 | **Emoji in UI** | Guidebook forbids emoji as UI chrome; home notification badge uses emoji | `home.blade.php` notification badge | Remove emoji; use `.ki-badge` or text only | L |
| 16 | **CSS dual source** | `app.css` imports `ki-ui.css` but also **duplicates** slices (`.ki-btn`, `.ki-badge`, card helpers) with hardcoded hex — drift risk | `resources/css/app.css` vs `resources/css/ki-ui.css` | Tokens + component rules live only in `ki-ui.css`; `app.css` should import, not fork | M |
| 17 | **Legacy / dual admin chrome** | Modern `admin/dashboard/layout` + `ki-page`/`ki-panel`/`kb` vs old admin screens (indigo, dark: classes, gray buttons) | `admin_dashboard.blade.php`, `admin/blogs.blade.php`, `admin/staff/newstaff.blade.php`, many pre-migration CRUD views | Migrate to dashboard layout + tokens; strip unused `dark:` if product is not dark-first | M |
| 18 | **Nav / footer** | Main nav is unified (`NavMenuService`, hover cascade, click auth). Footer programme labels (“Internships” / “TVET Placements”) both point at `programs` — unclear UX, not a second Services tree | `layouts/navigation.blade.php` + `breeze-nav-menu` (good). `layouts/footer.blade.php` programme links | Keep Services from `NavMenuService` / `KayiseOffers` only. Footer links → real distinct routes or shared nav config | L |
| 19 | **Status / urgency colour** | Amber reserved for certification urgency; yellow/amber status pills appear without a shared token | Profile application status chips; cert flows | Document semantic status tokens (success green, warn amber, danger red, info navy) and reuse | L |
| 20 | **Vue / Inertia crumbs** | Blade primary is gray/indigo; Vue `PrimaryButton` still Breeze defaults if used | `resources/js/Components/PrimaryButton.vue` | Same brand primary as Blade: navy / `kb`, focus `--ki-focus` | L |

### Fix order (suggested)

1. **Conversion paths first** — home hero + notifications, training-skills, opportunities, auth primary button, contact fields.
2. **Public card/badge/kicker unity** — training, career-mapping, home section labels → `.ki-card` / `.ki-badge` / `.ki-kicker` / `.ki-btn`.
3. **Define or remove `.ki-btn-sm`**.
4. **Admin colour sweep** — indigo/purple/violet → `kb`/`kg`; table actions → `.ki-table-actions`.
5. **Shell + spacing** — remaining public `container` → `ki-shell`; kill non-grid padding.
6. **Cleanup** — `app.css` duplicates, dead `dark:`, emoji, empty-state partial.

### Already in good shape

| Area | Evidence |
|---|---|
| Public nav | `NavMenuService`, hover open + cascade, click auth menu |
| Core offers / programs / about / CTA blocks | Mostly `.ki-btn`, `.ki-card`, `.ki-kicker`, `.ki-shell` |
| Modern admin modules | Proposals, staff/leads/clients/access/services indexes — `ki-page`, `ki-panel`, `ki-table-actions`, `kb` |
| Token file | Rich `--ki-*` map + layout primitives in `ki-ui.css` |

---

## 0b. Consistency measurement matrix

This is the **instrument** used to judge whether a surface is consistent. Re-score after each major UI pass. Baseline dated **2026-12-16**.

### Score scale (0–4)

| Score | Label | Meaning |
|:---:|---|---|
| **4** | Aligned | Uses guidebook / `ki-ui` patterns; no competing system on this dimension |
| **3** | Mostly consistent | Canonical pattern dominates; small local drift only |
| **2** | Mixed | Roughly half canonical, half ad-hoc / second system |
| **1** | Ad-hoc | Mostly one-offs; tokens rarely used |
| **0** | Conflicting | Multiple incompatible systems fighting on the same screen |
| **—** | N/A | Dimension does not apply to this surface |

### Verdict bands (surface average)

| Avg | Verdict | Ship stance |
|:---:|---|---|
| **≥ 3.5** | Consistent | Maintain; only extend patterns |
| **3.0 – 3.4** | Acceptable | Fix remaining drift when touching the file |
| **2.0 – 2.9** | Inconsistent | Needs a deliberate pass before new features |
| **&lt; 2.0** | Broken unity | Do not copy patterns from here; refactor first |

---

### Dimensions — UI (visual system)

| ID | Dimension | Pass (score ≥ 3) looks like | Fail looks like |
|---|---|---|---|
| **U1** | Colour tokens | `kb` / `kg` / `--ki-*` only for brand chrome | Indigo / purple / violet / generic `blue-600` / raw hex in Blade |
| **U2** | Typography | `--ki-font` / Montserrat; section labels via `.ki-kicker` | Inter / ad-hoc green pills as “kickers”; random heading scales |
| **U3** | Spacing & shell | `ki-shell` (public) or `ki-page` (admin); 4·8·12·16·24·32·48 | `container` + `px-*` mix; `p-5` / `p-7` / `gap-10` |
| **U4** | Buttons / CTAs | `.ki-btn` (+ variants); About → `.ki-about-btn` only | `.hero-btn`, Breeze gray, `bg-blue-600`, green pill CTAs |
| **U5** | Cards / panels | Public `.ki-card`; admin `.ki-panel` | `rounded-2xl shadow-*` SaaS cards; ad-hoc white boxes |
| **U6** | Badges / status | `.ki-badge` editorial; one status recipe | Mix of underline badges, `rounded-full` pills, purple type chips |
| **U7** | Forms / focus | `.ki-input` / contact field system; `--ki-focus` | Indigo Breeze rings; three field class families on one funnel |
| **U8** | Radius language | Public square / 2px; admin soft 0.375–0.75rem | Public `rounded-full` CTAs + `rounded-2xl` cards |
| **U9** | Icons | `.ki-icon-btn` in toolbars; ~1.25rem inline | Random `w-4`/`w-6`/`w-16` + purple icon tiles |
| **U10** | Motion / chrome | Nav cascade, `ki-reveal`, card border hover | Habitual `scale-105`, heavy lift shadows, emoji UI |

### Dimensions — UX (behaviour & cognition)

| ID | Dimension | Pass (score ≥ 3) looks like | Fail looks like |
|---|---|---|---|
| **X1** | Wayfinding | One nav source (`NavMenuService`); footer links match real destinations; active states clear | Duplicate menus; footer labels that don’t map to distinct routes |
| **X2** | Interaction model | Public dropdowns hover; auth/admin click; consistent open/close | Same control type opens differently across pages |
| **X3** | Hierarchy / one job | One purpose per section; lean hero (brand, headline, line, CTA) | Stats + promos + schedules stacked in first viewport |
| **X4** | Brand presence | Brand test passes without logo in nav alone | Generic IT SaaS page after stripping logo |
| **X5** | Feedback | One flash/toast/empty pattern; colour + text (not colour alone) | Inline green bars + SweetAlert + Bootstrap alerts + bare `p-12` empties |
| **X6** | Task density | Toolbars / tables scannable; actions wrap with even gaps | `space-x-*` action piles; competing CTAs |
| **X7** | Accessibility basics | Focus visible; icon-only `aria-label`; buttons not naked divs | Removed outlines; icon buttons without labels |
| **X8** | Cross-surface continuity | Public ↔ auth ↔ profile ↔ admin feel like one company | Each portal looks like a different product |

---

### Matrix A — UI scores by surface (0–4)

| Surface | U1 Colour | U2 Type | U3 Shell | U4 Btns | U5 Cards | U6 Badge | U7 Forms | U8 Radius | U9 Icons | U10 Motion | **UI avg** | **Verdict** |
|---|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|---|
| Public nav + footer | 3 | 4 | 4 | 4 | — | 3 | — | 3 | 4 | 4 | **3.6** | Consistent |
| Public about | 3 | 4 | 3 | 4 | 4 | 3 | — | 4 | 3 | 3 | **3.4** | Acceptable |
| Modern admin (layout, leads, clients, services, proposals) | 2 | 3 | 4 | 3 | 4 | 2 | 3 | 4 | 3 | 2 | **3.0** | Acceptable |
| Services / CTA / tier | 3 | 3 | 2 | 3 | 2 | 2 | — | 2 | 3 | 3 | **2.6** | Inconsistent |
| Contact + form | 3 | 3 | 2 | 3 | 3 | 3 | 2 | 3 | — | — | **2.8** | Inconsistent |
| Programs (programs page alone) | 3 | 3 | 3 | 3 | 4 | 4 | — | 3 | — | 3 | **3.3** | Acceptable |
| Opportunities / training / career cluster | 1 | 2 | 1 | 1 | 1 | 1 | — | 1 | 2 | 1 | **1.2** | Broken unity |
| Public home | 2 | 2 | 2 | 2 | 2 | 1 | — | 2 | 2 | 2 | **1.9** | Broken unity |
| Auth (login / register) | 2 | 2 | 2 | 1 | — | — | 1 | 2 | — | — | **1.7** | Broken unity |
| Profile + student portal | 1 | 1 | 2 | 1 | 2 | 2 | 2 | 2 | 2 | 2 | **1.7** | Broken unity |
| Legacy admin (admin_dashboard, blogs, newstaff, old CRUD) | 1 | 2 | 1 | 1 | 1 | 1 | 1 | 2 | 1 | 1 | **1.2** | Broken unity |
| Shared chrome (flash, modal, empty, breadcrumb) | 2 | 2 | 2 | 2 | 2 | 2 | — | 2 | — | — | **2.0** | Inconsistent |

### Matrix B — UX scores by surface (0–4)

| Surface | X1 Wayfind | X2 Interact | X3 Hierarchy | X4 Brand | X5 Feedback | X6 Density | X7 A11y | X8 Continuity | **UX avg** | **Verdict** |
|---|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|---|
| Public nav + footer | 4 | 4 | 4 | 4 | — | 4 | 3 | 3 | **3.7** | Consistent |
| Public about | 3 | 3 | 4 | 4 | 3 | 4 | 3 | 3 | **3.4** | Acceptable |
| Modern admin | 4 | 4 | 3 | 3 | 2 | 3 | 3 | 3 | **3.1** | Acceptable |
| Services / CTA / tier | 3 | 3 | 3 | 3 | 2 | 3 | 3 | 3 | **2.9** | Inconsistent |
| Contact + form | 3 | 3 | 3 | 3 | 3 | 3 | 3 | 2 | **2.9** | Inconsistent |
| Programs page | 3 | 3 | 3 | 3 | 2 | 3 | 3 | 3 | **2.9** | Inconsistent |
| Opportunities / training / career | 2 | 2 | 2 | 1 | 2 | 2 | 2 | 1 | **1.8** | Broken unity |
| Public home | 3 | 2 | 2 | 2 | 2 | 2 | 2 | 2 | **2.1** | Inconsistent |
| Auth | 3 | 3 | 3 | 1 | 2 | 3 | 2 | 1 | **2.3** | Inconsistent |
| Profile + student | 3 | 3 | 2 | 1 | 2 | 2 | 2 | 1 | **2.0** | Inconsistent |
| Legacy admin | 2 | 2 | 2 | 1 | 1 | 1 | 2 | 1 | **1.5** | Broken unity |
| Shared chrome | 2 | 2 | — | — | 1 | 2 | 2 | 1 | **1.7** | Broken unity |

### Combined scorecard (UI avg × UX avg)

| Surface | UI | UX | Combined* | Status |
|---|:---:|:---:|:---:|---|
| Public nav + footer | 3.6 | 3.7 | **3.7** | Consistent |
| Public about | 3.4 | 3.4 | **3.4** | Acceptable |
| Modern admin | 3.0 | 3.1 | **3.1** | Acceptable |
| Programs page | 3.3 | 2.9 | **3.1** | Acceptable |
| Contact + form | 2.8 | 2.9 | **2.9** | Inconsistent |
| Services / CTA / tier | 2.6 | 2.9 | **2.8** | Inconsistent |
| Public home | 1.9 | 2.1 | **2.0** | Inconsistent / near broken |
| Auth | 1.7 | 2.3 | **2.0** | Inconsistent / near broken |
| Profile + student | 1.7 | 2.0 | **1.9** | Broken unity |
| Shared chrome | 2.0 | 1.7 | **1.9** | Broken unity |
| Opportunities / training / career | 1.2 | 1.8 | **1.5** | Broken unity |
| Legacy admin | 1.2 | 1.5 | **1.4** | Broken unity |

\*Combined = mean of UI avg and UX avg (equal weight). Raise a surface only when **both** UI and UX clear the band you want.

### Dimension rollup (where the product is strongest / weakest)

| Dimension | Typical score | Consistent? | Notes |
|---|:---:|:---:|---|
| X1 Wayfinding (main nav) | 4 | Yes | `NavMenuService` + hover cascade |
| X2 Interaction model (nav) | 4 | Yes | Hover public / click auth |
| U5 Cards on about / programs / modern admin | 3–4 | Yes | `.ki-card` / `.ki-panel` |
| U4 Buttons on refactored marketing | 3–4 | Partial | Breaks on home / training / auth |
| U1 Colour tokens sitewide | 1–3 | No | Indigo/purple/hex still widespread |
| U6 Badges / status | 1–3 | No | Multiple badge languages |
| U7 Forms / focus | 1–3 | No | Breeze indigo vs `.ki-input` |
| X5 Feedback | 1–2 | No | SweetAlert toast + inline Tailwind alerts + ad-hoc empties |
| X8 Continuity (portals) | 1–3 | No | Profile/student/legacy admin feel foreign |
| Opportunities / training visual system | ~1 | No | Worst public drift cluster |

### Cross-cutting system health

| Check | Score | Consistent? | Evidence |
|---|:---:|:---:|---|
| Single CSS source of truth | 2 | No | `app.css` imports then re-declares `.ki-btn` / `.ki-badge` / cards |
| Public vs admin boundary | 2 | Partial | Clear on migrated pages; bleeds via `dashboard.css` + SaaS cards |
| Component reuse before inventing | 2 | Partial | Strong CTA/nav/programs; weak primary-button / front-end-btn / legacy CRUD |
| Documented patterns followed by new work | 3 | Mostly | Newer dashboard modules follow guidebook; landings lag |

### How to re-measure (agents / humans)

1. Pick a **surface** (one page or coherent cluster).  
2. For each applicable **U\*** and **X\*** dimension, score 0–4 using the pass/fail column — cite 1–2 file evidences.  
3. Compute UI avg, UX avg, combined.  
4. Update the matrices in this section and the changelog.  
5. A surface is **consistent** only if combined ≥ 3.5 **and** no single critical dimension (U1, U4, U5, X1, X5) is ≤ 1.

### Evidence anchors (baseline)

| Surface | Key files |
|---|---|
| Nav / footer | `layouts/navigation.blade.php`, `layouts/partials/breeze-nav-menu.blade.php`, `layouts/footer.blade.php` |
| About | `about.blade.php`, `_about.blade.php` |
| Home | `home.blade.php` (`.hero-btn`, hex greens, emoji badge vs later `.ki-btn`) |
| Services | `services.blade.php`, `service-tier.blade.php`, `components/cta/block.blade.php` |
| Programs cluster | `programs.blade.php`, `programs/_card.blade.php`, `opportunities.blade.php`, `training-skills.blade.php`, `career-mapping.blade.php` |
| Contact | `contact.blade.php`, `components/contact-form.blade.php` |
| Auth | `auth/login.blade.php`, `components/primary-button.blade.php` |
| Profile / student | `profile/edit.blade.php`, `student/dashboard.blade.php`, `css/dashboard.css` |
| Modern admin | `admin/dashboard/layout.blade.php`, `*/leads|clients|services|access/index.blade.php`, `admin/services/proposals/*` |
| Legacy admin | `admin/admin_dashboard.blade.php`, `admin/blogs.blade.php`, `admin/staff/newstaff.blade.php` |
| Shared chrome | `components/alerting.blade.php` (SweetAlert), inline `session('success')` bars, `components/modal.blade.php`, `errors/partials/shell.blade.php` |

---

## 1. Brand personality

| Signal | Meaning |
|---|---|
| **Navy (`--ki-blue` / `#183ea4`)** | Authority, systems, enterprise delivery |
| **Green (`--ki-green` / bright `#22c55e`)** | Growth, youth pathways, active / success accent |
| **Square edges on public editorial chrome** | Institutional, not “SaaS purple pill” |
| **Dark public chrome** | Navbar / footer sit on near-black; content can be light |
| **Montserrat** | `--ki-font` — public brand type. Prefer CSS variables over inventing stacks |

**Avoid (AI-default traps):** purple-indigo gradients, cream+terracotta editorial kits, broadsheet hairline newspaper layouts, neon glow stacks, emoji as UI, multi-layer drop shadows, `rounded-full` pill forests on public marketing surfaces.

**Brand test:** if you strip the logo from the first viewport and the page could belong to any generic IT firm, branding is too weak — strengthen navy/green, type, and real photography.

---

## 2. Colour map (use tokens, not hex soup)

### Brand
- Navy: `--ki-blue`, `--ki-blue-dark`, `--ki-blue-50`
- Green: `--ki-green`, `--ki-green-bright`, `--ki-green-50`
- Tailwind aliases: `kb-*` (blue), `kg-*` (green) — map to the same CSS vars

### Text & surface
- Strong / body / muted: `--ki-text-strong`, `--ki-text-body`, `--ki-text`, `--ki-text-muted`
- On dark: `--ki-text-on-dark`, `--ki-text-on-dark-muted`
- Surfaces: `--ki-surface`, `--ki-surface-muted`, `--ki-muted`, `--ki-navy`
- Borders: `--ki-border`, `--ki-border-gray`, `--ki-border-input`

### Semantic accents in chrome
- Active nav underline: green (`#22c55e` / `--ki-green-bright`)
- Focus rings: `--ki-focus` / navy ring on admin controls
- Urgent CTA (certification): amber `#f59e0b` — reserved; do not reuse for ordinary buttons

**Do not use for brand chrome:** Tailwind `indigo-*`, `purple-*`, `violet-*`, generic `blue-600` (use `kb-*` instead).

---

## 3. Spacing (8px grid — non-negotiable)

Allowed rhythm: **4 · 8 · 12 · 16 · 24 · 32 · 48**.  
Do not invent 10 / 18 / 20 / 28 padding. Prefer avoiding `p-5` (20px), `p-7` (28px), `gap-10` (40px) unless mapped to a named token deliberately.

| Token / utility | Size | Use |
|---|---|---|
| `--ki-space-control` / `gap-2` | 8px | Icon + label, tight controls |
| `--ki-space-cluster` / `gap-3` | 12px | Related fields, badge + select |
| `--ki-space-card` / `p-6` | 24px | Card / panel padding |
| `--ki-space-stack` / `gap-6` | 24px | Between cards / blocks |
| `--ki-space-page` | 24px | Dashboard page gutter |
| `--ki-space-section` | 7em | Public section vertical rhythm |

**Layout primitives (prefer over one-offs):**
- Public shell: `ki-shell` (navbar, footer, public sections) — **do not** mix with `container` + `px-4 sm:px-6 lg:px-8`
- Dashboard page: `ki-page` (do not also wrap in another `p-6`)
- Stacks: `ki-stack` / `ki-stack-tight`
- Toolbars: `ki-toolbar` + `ki-toolbar-start` / `ki-toolbar-end`
- Table actions: `ki-table-actions` (`flex` + `gap`, never wrapping `space-x-*`)
- Admin cards: `ki-panel` — **not** `.ki-card` (that is public editorial)
- Offer catalogs: `ki-content-grid` (1 → 2 md → 4 lg)

Horizontal groups: `display: flex` (or grid) + `align-items: center` + `gap`.

---

## 4. Two surfaces, one system

### A. Public site
- Fixed dark navbar (`#main-navbar` / `kayise-site-nav`) — white/88% links, green inset underline when active
- Heroes: full-bleed dark with starfield / photo; brand can be hero-level; keep first viewport lean (brand, one headline, one line, one CTA group, one dominant visual)
- Sections: `ki-about-section` patterns — kicker (`ki-kicker`) + heading + short lead; one job per section. Left-aligned heads: `ki-about-section-head--start`. Dark bands: `ki-about-section--dark` (+ `--on-dark` / `--light` / `--muted` text variants)
- Editorial cards: `.ki-card` — white, **square** (`border-radius: 0`), left navy rule that turns green on hover (including on dark bands via `ki-about-values`)
- Buttons: `.ki-btn` variants (`ghost`, `on-dark`) — prefer these for marketing CTAs; `.ki-about-btn` only inside About editorial blocks
- Public dropdowns (Services / Explore): **open on hover** (desktop); children **cascade stagger** (`.kayise-nav-cascade-item`); white panel, square under the bar

### B. Dashboard / admin
- Soft panels: `ki-panel`, rounded controls (`0.375rem`–`0.75rem` is fine here)
- Toolbars for list ↔ chart ↔ actions
- Prefer existing Blade components (`x-dropdown` click unless nav hover, icon buttons, tables) over new chrome
- Organogram: shared `x-organogram-canvas` — editable + zoom in admin; read-only / no zoom on About

---

## 5. Navigation UX

| Context | Behaviour |
|---|---|
| Desktop public dropdown | Hover open; leave closes; cascade items stagger in |
| Mobile public | Tap / expand; cascade still OK; no hover reliance |
| Auth user menu | Click toggle (not hover) |
| Services children | From `KayiseOffers` via `NavMenuService::ensureServicesNavItem()` — do not hardcode a second list in Blade |
| Active state | Green underline / stronger weight; trigger active if any child route matches |

**Copy:** Title Case labels. Services list includes “All services” then each offer name.

---

## 6. Typography & hierarchy

1. **Kicker** — `ki-kicker`: small, bold, uppercase, wide tracking, navy; green underline bar  
2. **Section heading** — strong, restrained; never overpower brand in heroes  
3. **Lead** — one short supporting sentence  
4. **Body** — muted gray; keep line length readable inside `ki-shell`

Do not introduce Inter / Roboto / Arial as the brand face on public pages. Prefer `--ki-font` / existing stacks.

---

## 7. Buttons (canonical)

| Surface | Class | Notes |
|---|---|---|
| Public marketing CTA | `.ki-btn` | Navy fill, ~2px radius, min-height 44px |
| Ghost / secondary | `.ki-btn-ghost` | Transparent + navy text |
| On dark hero / bands | `.ki-btn-on-dark` (+ optional ghost) | White fill or outline |
| About page editorial | `.ki-about-btn--*` | Uppercase, square — About only |
| Full width | `.ki-btn-block` | |
| Compact (admin tools) | `.ki-btn-sm` | **Must be defined in `ki-ui.css` before use** |
| Auth / Breeze | Align with navy | Do not ship gray-800 + indigo focus |

Do **not** invent page-local `.hero-btn` or inline `#16A34A` pill buttons on public pages.

---

## 8. Badges & status

| Need | Use |
|---|---|
| Editorial label (category, programme type) | `.ki-badge` — uppercase, navy, underline — **not** a pill |
| Contact interest chips | `.ki-contact-chip` |
| CTA builder micro-badges | `.ki-cta-badge` |
| Admin / profile status | One shared recipe (tinted surface + text); colours from tokens — success `kg`, info `kb`, warn amber, danger red |
| Certification urgency | Amber reserved |

Public marketing should not default to `rounded-full` green pills for section labels — use `.ki-kicker` or `.ki-badge`.

---

## 9. Motion

Ship intentional motion, not decoration noise.

| Pattern | Where |
|---|---|
| Cascade stagger (`kayise-nav-cascade`, ~55ms × index) | Public nav dropdown items on hover open |
| Reveal / rise (`ki-reveal`) | Public section entrances |
| Hover colour / border-left swap | `.ki-card` |
| Fit / expand (no wheel zoom) | Public organogram |
| Avoid | Continuous glow pulses, parallax stacking, auto-playing carousels without pause, habitual `hover:scale-105` on cards |

---

## 10. Imagery & media

- Prefer **real** programme / team / delivery photos over stock
- Gallery albums live in admin Gallery + `/gallery`; About teases with CTA, does not hardcode orphan mosaics
- Organogram photos from staff profiles; missing photo → initials chip
- Hero images: edge-to-edge plane; no floating inset collage cards in the first viewport

---

## 11. Components inventory (reuse before inventing)

| Need | Use |
|---|---|
| Page hero | `x-page-header` / `x-page-hero` |
| Public nav | `layouts/navigation` + `breeze-nav-menu` + `NavMenuService` |
| Dropdown | `x-dropdown` (`hover` only for public nav) |
| Organogram | `x-organogram-canvas` + `public/js/organogram-canvas.js` |
| Spacing / shells | `ki-shell`, `ki-page`, `ki-toolbar`, `ki-panel`, `ki-stack` |
| Public CTA | `.ki-btn` (+ variants) |
| Editorial card | `.ki-card` |
| Admin card | `.ki-panel` |
| Tokens | `resources/css/ki-ui.css` only (do not fork into `app.css`) |
| Public nav CSS fallbacks | `public/css/style.css` (`#main-navbar…`) |

Edit views/CSS/JS under **`public/resources/`** (workspace `resources/`). Parent `../resources` is a symlink — see `.cursor/rules/resources-single-source.mdc`.

---

## 12. Accessibility & interaction basics

- Visible focus on interactive controls; do not remove outlines without a replacement ring  
- Icon-only buttons need `aria-label`  
- Dropdown triggers: button, not a naked div  
- Colour is not the only active-state cue (weight / underline too)  
- Public organogram: no zoom gestures that trap scroll; Fit / Expand remain  

---

## 13. Agent checklist (before shipping UI)

1. Tokens from `ki-ui.css` — no random hex unless adding a named token  
2. Spacing on the 8px grid; layout via `ki-*` primitives  
3. Public vs admin chrome chosen deliberately (square editorial vs soft panel)  
4. Nav/services data from `NavMenuService` / offers — no duplicate menus  
5. Hover cascade only on desktop public dropdowns  
6. No purple-gradient / cream-serif / glow-kit defaults  
7. Buttons: `.ki-btn` (or documented About / admin variant) — not a new local class  
8. Labels: `.ki-kicker` / `.ki-badge` — not one-off green pills  
9. If a reusable pattern is new → **append a short note here** and, if fixing drift, tick the inventory row  

---

<!-- ui-ux-guide:patterns:start -->
### Living patterns

This block is written by `App\Support\UiUxGuide` on the next local page load when `patterns()` changes or a new `ki-*`, phone, or quote component file appears. Edit the PHP catalog, not this block.

| Pattern | Use | Rule |
|---|---|---|
| Phone | `<x-phone-input name="phone" :value="$phone" />` | Country code plus national number on every phone, cell, telephone, fax, and WhatsApp field. Default +27. The form still posts one international value such as +27 821234567. Do not use a plain tel input. |
| Dropdown | `<x-ki-dropdown name="country" :options="$options" searchable />` | White panel, ink text, selected row in brand blue. Turn search on for long lists such as countries. The scrollbar shows only the thumb, coloured with var(--ki-blue) from brand settings. Do not use a browser datalist. |
| Quote request | `<x-quote-request :service-id="$service->service_id" :service-name="$service->name" />` | Service and package requests open this form on the same page. Buttons use data-quote-request. The visitor is not sent to the contact page. The form includes a WhatsApp icon button (ki-icon-btn ki-icon-btn--whatsapp) that opens wa.me with the service named and glows green on hover. Copy stays: Tell us what you need and we will get back to you today. |
| Feature card | `<x-ki-feature-card :title="$title" :items="$items">…</x-ki-feature-card>` | Public offer card. Put actions in the footer slot. A quote button on the card must use data-quote-request, not a link to the contact page. |
| Space graph card | `<x-ki-space-graph-card />` | Template the space canvas clones for each line. Do not rebuild the card markup in the page. |
| Perspective grid | `<x-ki-perspective-grid />` | One-point perspective guide. Draw it through KiPerspectiveGrid in resources/js/ki-perspective-grid.js. toggleGrid(), toggleLines(), and toggleAnimationLines() turn the depth rectangles, the vanishing lines, and the card paths on and off. |

### Patterns that still need a line

| Component | What to do |
|---|---|
| — | Every matching component has a pattern row. |
<!-- ui-ux-guide:patterns:end -->

## 14. Change log

| Date | Change |
|---|---|
| 2026-12-17 | Living patterns block is rewritten by `UiUxGuide` on local page load. Phone, dropdown, and quote request are catalogued there. |
| 2026-12-16 | Home dual-mandate (“Why Kayise”) rebuilt on About primitives: `ki-about-section--dark`, `ki-about-section-head--start`, `ki-about-values` + `.ki-card`, `ki-about-intro-media`, `ki-reveal`, `.ki-btn-on-dark`. Removed parallel `.ki-why-*` kit, glow band, and custom spine observer. |
| 2026-12-16 | Guidebook created. Public Services dropdown (hover + cascade). Organogram public fit / no zoom. Spacing + shell rules already in force. |
| 2026-12-16 | Full frontend inconsistency inventory (§0) added: buttons, colours, badges, cards, radius, spacing, type, forms, tables, icons, CSS dual-source, legacy admin. Canonical button/badge sections expanded. |
| 2026-12-16 | §0b Consistency measurement matrix: 0–4 rubric, UI (U1–U10) + UX (X1–X8) dimensions, surface scorecards, verdict bands, dimension rollups, re-measure protocol. |
| 2026-12-16 | Linked agent playbook `docs/_GUIDEBOOK.md` for fix order + regression prevention. |

---

*KAYISE IT: profitable technology delivery + youth pathways — the UI should feel like one company, not a theme pack.*

# KAYISE IT — Agent UI/UX playbook

**Audience:** code agents (and humans) shipping Blade / CSS / JS.  
**Job of this file:** fix existing drift and **stop new drift**.  
**Design reference (tokens, scores, inventory):** [`docs/UI_UX_GUIDEBOOK.md`](./UI_UX_GUIDEBOOK.md)  
**Tokens file (only source of truth):** `resources/css/ki-ui.css`  
**Edit views/CSS/JS under:** `resources/` (symlink-backed — see `.cursor/rules/resources-single-source.mdc`)

If this playbook and a local page disagree, **this playbook + `ki-ui.css` win**. Do not copy patterns from surfaces scored &lt; 2.0 in the guidebook matrix.

---

## 0. Mandatory gate (every UI touch)

Before writing or editing any view/CSS that users see:

1. Read **this file** (§1 forbid list + §2 recipes for the component you need).
2. Open [`UI_UX_GUIDEBOOK.md`](./UI_UX_GUIDEBOOK.md) §0 / §0b only if you need inventory IDs or scores.
3. Prefer an existing `ki-*` class over a new Tailwind soup.
4. After the change, run the **§5 ship checklist**. If you invent a reusable pattern, update **both** guidebooks in the same change.

**Do not** open a “broken unity” page (`home` hero/notifications, `training-skills`, `opportunities`, legacy admin, Breeze primary button) and copy its classes into new work.

---

## 1. Forbidden (never introduce)

| Forbidden | Use instead |
|---|---|
| `bg-indigo-*`, `text-indigo-*`, `focus:ring-indigo-*`, `bg-purple-*`, `bg-violet-*` | `kb-*` / `kg-*` / `var(--ki-*)` / `--ki-focus` |
| Generic `bg-blue-600` / `text-blue-600` for brand | `bg-kb-600` / `text-kb-600` / `.ki-btn` |
| Raw hex in Blade `style=` for brand greens/blues (`#16A34A`, `#183ea4`, …) | CSS vars / tokens in `ki-ui.css` |
| New page-local button classes (`.hero-btn`, etc.) | `.ki-btn` (+ `ki-btn-ghost`, `ki-btn-on-dark`) |
| Public `rounded-full` CTAs / `rounded-2xl` marketing cards | Square / 2px; `.ki-card` |
| `container` + `px-4 sm:px-6 lg:px-8` on public | `ki-shell` |
| Nested `p-6` inside `ki-page` | One gutter only |
| `p-5`, `p-7`, `gap-10`, `gap-[…]` off-grid | 4 / 8 / 12 / 16 / 24 / 32 / 48 |
| `space-x-*` on table action cells | `<div class="ki-table-actions">` |
| Hardcoded Services nav children in Blade | `NavMenuService` / `KayiseOffers` |
| Purple / cream-serif / glow / emoji-as-UI | Brand navy + green; text labels |
| Duplicating `.ki-*` rules into `app.css` | Edit `ki-ui.css` only |
| Using `.ki-btn-sm` without defining it in `ki-ui.css` | Define the class first, or use full `.ki-btn` |
| Copying Breeze `x-primary-button` gray+indigo into new screens | Navy primary aligned with `.ki-btn` / `kb` |

---

## 2. Canonical recipes (copy these)

### Public page shell

```html
<section class="ki-about-section">
  <div class="ki-shell">
    <div class="ki-about-section-head"> <!-- add ki-about-section-head--start for left align -->
      <p class="ki-kicker">Section label</p>
      <h2 class="ki-about-heading">…</h2>
      <p class="ki-about-lead">One short lead.</p>
    </div>
    <!-- content: prefer .ki-card / .ki-about-values / .ki-content-grid -->
  </div>
</section>
```

Dark band: `ki-about-section ki-about-section--dark` + `ki-kicker--on-dark` + `ki-about-heading--light` + `ki-about-lead--muted` + `.ki-btn-on-dark`.

### Public CTA

```html
<a href="…" class="ki-btn">Primary</a>
<a href="…" class="ki-btn ki-btn-ghost">Secondary</a>
<!-- on dark hero / band -->
<a href="…" class="ki-btn ki-btn-on-dark">Primary</a>
<a href="…" class="ki-btn ki-btn-on-dark ki-btn-ghost">Secondary</a>
```

About page editorial blocks only: `.ki-about-btn` / `--primary` / `--ghost` / `--on-dark`.

### Public card

```html
<article class="ki-card">
  <h3 class="ki-card-title">…</h3>
  <p class="ki-card-body">…</p>
  <a class="ki-card-link" href="…">Learn more</a>
</article>
```

Catalog grids: wrap cards in `ki-content-grid`.

### Badge / kicker

```html
<p class="ki-kicker">Programmes</p>
<span class="ki-badge">Internship</span>
```

Do **not** invent green `rounded-full` pills for section labels.

### Admin page

```html
<div class="ki-page">
  <div class="ki-toolbar ki-panel">
    <div class="ki-toolbar-start">…</div>
    <div class="ki-toolbar-end">…</div>
  </div>
  <div class="ki-panel">
    <table class="ki-table">…</table>
  </div>
</div>
```

### Admin table actions

```html
<td>
  <div class="ki-table-actions">
    <a href="…" class="text-kb-600 hover:text-kb-900">Edit</a>
    <a href="…" class="text-kb-600 hover:text-kb-900">View</a>
  </div>
</td>
```

### Forms (admin)

```html
<input class="ki-input" …>
<select class="ki-select" …>
<textarea class="ki-textarea" …></textarea>
<p class="ki-field-error">…</p>
```

Focus colour: `--ki-focus` / navy — **never** indigo.

### Icon toolbar button

```html
<button type="button" class="ki-icon-btn" aria-label="Refresh">…</button>
```

### Empty state (admin)

```html
<div class="ki-panel text-center py-12">
  <p class="text-sm text-gray-600 mb-4">No items yet.</p>
  <a href="…" class="ki-btn">Create one</a>
</div>
```

---

## 3. Fix playbooks (map inventory → action)

Work in this order unless the user names a different surface. After each playbook, bump the surface scores in `UI_UX_GUIDEBOOK.md` §0b if they change.

| Priority | Playbook | Do this |
|:---:|---|---|
| 1 | **Home conversion** | Replace `.hero-btn` → `.ki-btn` / `ki-btn-on-dark`. Replace hex green pills / emoji notification badge → `.ki-badge` or tokenised status. Gallery CTA → `.ki-btn`. Section “Latest Updates” pills → `.ki-kicker`. |
| 2 | **Training / career / opportunities** | `training-skills`, `career-mapping`, `opportunities`: `container` → `ki-shell`; pill CTAs → `.ki-btn`; `rounded-2xl` cards → `.ki-card`; remove lift/scale hover; drop `#16A34A` inline styles. |
| 3 | **`.ki-btn-sm`** | Either add a real `.ki-btn-sm` rule to `ki-ui.css` or remove the class from CTA builder + media library. |
| 4 | **Auth primary** | Align `components/primary-button.blade.php` (+ Vue twin if used) to navy / `kb`, focus `--ki-focus`. Sweep `focus:ring-indigo` on login forms. |
| 5 | **Contact fields** | Keep chips/kickers; move inputs toward shared contact / `.ki-input` styling; no indigo focus. |
| 6 | **Admin colour + tables** | Replace indigo/purple links and chips with `kb`/`kg`. Wrap `space-x-*` action cells in `.ki-table-actions`. Prefer `.ki-panel` over ad-hoc `rounded-xl shadow-sm`. |
| 7 | **Shared feedback** | Prefer one flash path (dashboard already has `<x-alerting />`). Stop adding new inline `bg-green-100` bars when toast exists; extract a single empty-state partial when touching empties. |
| 8 | **CSS dual source** | Delete forked `.ki-*` blocks from `app.css`; keep `@import './ki-ui.css'` only. |
| 9 | **Shell sweep** | Remaining public `container` layouts → `ki-shell`. Legal pages: keep document shell if needed, but links → `text-kb-600`. |
| 10 | **Legacy admin / profile** | Migrate screens onto `admin/dashboard/layout` + `ki-page` when touched; do not extend indigo Breeze chrome. |

Detailed IDs and file lists: `UI_UX_GUIDEBOOK.md` §0 inventory rows 1–20.

---

## 4. Decision tree (agent)

```
Need a control?
├─ Phone / cell / WhatsApp?  → x-phone-input (living patterns)
├─ Long choice list?         → x-ki-dropdown searchable (living patterns)
├─ Quote on a service page?  → x-quote-request + data-quote-request
├─ Public marketing CTA?     → .ki-btn (+ ghost / on-dark)
├─ About editorial CTA?      → .ki-about-btn--*
├─ Admin primary action?     → .ki-btn or bg-kb-* recipe already on that screen
├─ Admin icon-only?          → .ki-icon-btn + aria-label
└─ Auth submit?              → brand navy primary (not gray-800)

Need a box?
├─ Public content card?      → .ki-card / .ki-media-card
├─ Admin section?            → .ki-panel
└─ Stats / soft admin tile?  → .ki-panel or .ki-panel-muted (no purple)

Need a label?
├─ Section name?             → .ki-kicker
├─ Category / meta?          → .ki-badge
└─ Status (accepted/etc.)?   → one tinted recipe (kg success, kb info, amber warn, red danger) — no purple

Need layout?
├─ Public width?             → .ki-shell
├─ Admin page?               → .ki-page
├─ Header + actions?         → .ki-toolbar
└─ Card catalog?             → .ki-content-grid

Tempted to hardcode Services links?
└─ STOP → NavMenuService / KayiseOffers only
```

---

## 5. Ship checklist (paste into PR / reply)

Mark each before claiming UI work done:

- [ ] No new indigo / purple / violet / raw brand hex in the diff
- [ ] Public pages use `ki-shell` (not a new `container` + `px-*` stack)
- [ ] CTAs use `.ki-btn` (or documented About / admin variant) — no new local button class
- [ ] Cards: `.ki-card` (public) or `.ki-panel` (admin)
- [ ] Labels: `.ki-kicker` / `.ki-badge` — no new green pill forests on public
- [ ] Spacing on 4·8·12·16·24·32·48; no `p-5` / `p-7` / `gap-10` unless justified
- [ ] Table actions use `.ki-table-actions` if tables changed
- [ ] Forms use `.ki-input` / existing contact fields; focus not indigo
- [ ] Nav/services not duplicated
- [ ] No new `.ki-*` rules in `app.css` — only `ki-ui.css`
- [ ] If a **new reusable** pattern was added → documented in `UI_UX_GUIDEBOOK.md` + a one-line note here if agents must change behaviour
- [ ] Did not copy classes from a &lt; 2.0 surface

---

## 6. Regression prevention (for agents)

| Rule | Why |
|---|---|
| **Extend, don’t invent** | Second button/badge systems are how scores collapse |
| **Touch = leave cleaner** | If you edit a file with indigo or `space-x-*` actions, fix those in the same change when cheap |
| **Broken surfaces are quarantine** | Home notifications, training-skills, opportunities, legacy admin, Breeze primary — quarantine until playbook §3 done |
| **Scores are gates** | After a surface refactor, update §0b matrices; combined ≥ 3.0 before calling it “aligned” |
| **Always-on Cursor rule** | `.cursor/rules/ui-ux-unity.mdc` points here — do not weaken it |
| **One token file** | `resources/css/ki-ui.css` only |

---

## 7. Quick reference — class map

| Need | Class |
|---|---|
| Public width | `ki-shell` |
| Admin page | `ki-page` |
| Stack | `ki-stack` / `ki-stack-tight` |
| Toolbar | `ki-toolbar` + `ki-toolbar-start` / `ki-toolbar-end` |
| Admin card | `ki-panel` / `ki-panel-muted` |
| Public card | `ki-card` |
| Offer grid | `ki-content-grid` |
| Button | `ki-btn` / `ki-btn-ghost` / `ki-btn-on-dark` / `ki-btn-block` |
| About button | `ki-about-btn` + modifiers |
| Kicker | `ki-kicker` / `ki-kicker--on-dark` |
| Badge | `ki-badge` |
| Input | `ki-input` / `ki-select` / `ki-textarea` |
| Table actions | `ki-table-actions` |
| Icon button | `ki-icon-btn` |
| Colour utilities | `kb-*`, `kg-*` |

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

## 8. Change log

| Date | Change |
|---|---|
| 2026-12-17 | Living patterns block is rewritten by `UiUxGuide` on local page load. Add new components in `UiUxGuide::patterns()`. |
| 2026-12-16 | Home “Why Kayise” dual-mandate band: reuse `ki-about-section--dark` + `ki-card` / `ki-about-values` / `ki-reveal` / `ki-btn-on-dark` — do not invent a parallel `.ki-why-*` kit. Left-aligned heads use `ki-about-section-head--start`. |
| 2026-12-16 | Agent playbook created: forbid list, recipes, fix order, decision tree, ship checklist, regression rules. |

---

*Agents: unity beats novelty. If unsure, use `.ki-btn` + `ki-shell` + tokens — never invent a parallel kit.*

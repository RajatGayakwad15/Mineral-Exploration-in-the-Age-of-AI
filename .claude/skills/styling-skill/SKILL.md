---
name: styling-skill
description: >
  Comprehensive styling skill — typography, spacing, layout, color, and component guidelines for building UIs with Tailwind CSS. Use this skill whenever building new pages, sections, components, or layouts. Trigger on any UI/frontend work including: creating landing pages, building card grids, adding hero sections, styling text, choosing colors, setting up responsive layouts, creating buttons or CTAs, designing section headers, or any task involving visual design decisions with Tailwind. Even if the user doesn't explicitly mention "design system", use this skill whenever you're writing HTML/JSX/TSX with Tailwind classes for UI elements.
---

# Styling Skill

This skill defines a complete visual system for building polished, production-ready UIs. It is **stack-agnostic** — works with React, Astro, Vue, Svelte, or plain HTML — and assumes **Tailwind CSS 4** for styling.

Before writing any UI code, consult this system for the correct classes, spacing, and patterns. Consistency matters more than creativity — use the defined tokens, don't invent new ones.

---

## Quick Start: CSS Setup

Every project using this design system needs CSS custom properties and utility definitions in the global stylesheet. See `references/setup.md` for the complete CSS to copy into your project.

---

## Color System

The palette has two layers: **fixed colors** that never change, and **brand colors** that are project-specific.

### Fixed Colors (Always Present)

| Token     | Hex       | Tailwind Class | Usage                           |
|-----------|-----------|----------------|---------------------------------|
| white     | `#ffffff` | `bg-white`     | Default page background         |
| beige     | `#F9F6F1` | `bg-beige`     | Alternating warm section bg     |
| black     | `#000000` | `text-black`   | Pure black (rare, use ink)      |
| ink       | `#101010` | `text-ink`     | Primary text color              |
| muted     | `#555555` | `text-muted`   | Secondary/supporting text       |

### Brand Colors (User-Provided, 3-4 Colors)

Ask the user for **3-4 brand colors** with fun fruit/veggie names. Each color auto-generates a full **100-900 shade scale**. The user provides a single hex — the palette generator creates all shades.

**Naming convention**: Use fruit and veggie names — easy to remember, fun to use. Examples:
- `apple` (greens), `grape` (purples), `lime` (bright greens), `lemon` (yellows)
- `cherry` (reds), `peach` (warm pinks), `plum` (deep purples), `mango` (oranges)
- `mint` (cool greens), `berry` (blue-purples), `olive` (earthy greens), `coral` (warm reds)

**Generate the palette** by running the bundled script:
```bash
node scripts/generate-palette.js --name apple --hex "#279251" --name grape --hex "#a961bc" --name lime --hex "#80BF23"
```

This outputs CSS custom properties (`apple-100` through `apple-900`, etc.) ready to paste into your `@theme` block.

**If the user has no color preference**, use this default set:
- `apple` → `#279251` (green — primary actions, CTAs)
- `grape` → `#a961bc` (purple — accent cards, highlights)
- `lime` → `#80BF23` (bright green — badges, accents)

### How Shades Work

| Shade | Role                                        | Example Usage                    |
|-------|---------------------------------------------|----------------------------------|
| 100   | Lightest tint — subtle backgrounds          | `bg-grape-100` (light card bg)   |
| 200   | Light — secondary backgrounds               | `bg-lime-200` (card bg)          |
| 300   | Medium light — borders, highlights          | `bg-lime-300` (CTA background)   |
| 400   | Medium — hover states                       | `bg-apple-400`                   |
| 500   | Base — the color the user provided          | `bg-apple-500` (primary buttons) |
| 600   | Medium dark — text accents, active states   | `text-apple-600` (accent text)   |
| 700   | Dark — emphasis                             | `bg-grape-700`                   |
| 800   | Very dark — dark card backgrounds           | `bg-apple-800`                   |
| 900   | Darkest — dark sections, footer bg          | `bg-apple-900` (dark sections)   |

See `references/colors.md` for full semantic usage guide and card theming patterns.

---

## Typography

The type system uses three font families and a fixed scale of responsive utility classes. Headings use **serif**, body text uses **sans-serif**, and labels/eyebrows use **monospace**.

### Font Families

| Role     | CSS Variable      | Tailwind Class | Example Fonts                             |
|----------|--------------------|----------------|-------------------------------------------|
| Headings | `--font-serif`     | `font-serif`   | Gentium Plus, Playfair Display, Lora      |
| Body     | `--font-sans`      | `font-sans`    | Inter, DM Sans, Work Sans                |
| Labels   | `--font-mono`      | `font-mono`    | Fragment Mono, JetBrains Mono, Fira Code  |

### Type Scale (Utility Classes)

These are custom `@utility` classes — use them directly as class names. They handle font-size, line-height, letter-spacing, font-weight, and responsive scaling automatically.

| Class          | Mobile       | sm (640px)   | lg (1024px)  | Weight   | Font  | Use For                        |
|----------------|-------------|-------------|-------------|----------|-------|--------------------------------|
| `display-2xl`  | 32px/1.08   | 56px/1.1    | 80px/1.1    | inherit  | serif | Page hero titles               |
| `display-xl`   | 32px/0.9    | 48px/1.1    | 64px/1.1    | inherit  | serif | Section hero titles            |
| `display-lg`   | 32px/1.16   | 32px/1.16   | 48px/1.2    | inherit  | serif | Sub-section titles             |
| `display-md`   | 28px/1.2    | 32px/1.2    | 32px/1.2    | inherit  | serif | Card titles, smaller headings  |
| `headline-md`  | 21px/1.3    | 21px/1.2    | 24px/1.2    | 600      | sans  | Card headings, feature titles  |
| `headline-sm`  | 17px/1.35   | 21px        | 21px        | 600      | sans  | List item titles, small heads  |
| `body-lg`      | 17px/1.55   | 21px        | 21px/1.45   | 400      | sans  | Lead paragraphs, intros        |
| `body-md`      | 14px/1.5    | 17px        | 17px/1.45   | 400      | sans  | Standard body text             |
| `body-sm`      | 14px/20px   | 14px/20px   | 14px/20px   | 400      | sans  | Captions, secondary text       |
| `body-xs`      | 12px/1.2    | 12px/1.2    | 12px/1.2    | 400      | sans  | Fine print, metadata           |
| `eyebrow`      | 14px/1.2    | 14px/1.2    | 14px/1.2    | 500      | mono  | Section labels, categories     |

### Typography Rules

- All headings (`h1`-`h6`) automatically use `font-serif` via base styles
- All headings and paragraphs get `text-pretty` for better line breaks
- `eyebrow` is always `uppercase` — the utility handles this
- Display classes inherit font-weight from the element (headings get browser default bold)
- Headline classes force `font-sans` and `font-weight: 600` — they override heading defaults
- Constrain body text width with `max-w-prose` (65ch) or explicit `max-w-[600px]`-`max-w-[720px]`

### Tracking (Letter Spacing) Tokens

| Token                | Value      | Used By                    |
|----------------------|------------|----------------------------|
| `--tracking-tightest`| -0.02em   | display-2xl, display-xl    |
| `--tracking-tighter` | -0.016em  | display-2xl                |
| `--tracking-tight`   | -0.012em  | display-lg                 |
| `--tracking-normal`  | -0.01em   | display-md, headlines, body|
| `--tracking-label`   | 0.02em    | (available for labels)     |

---

## Spacing

### Section Padding

Every `<section>` follows this pattern:

```
Horizontal: px-6 (always, all breakpoints — 24px)
Vertical:   py-{16|20|24|32} with responsive scaling
```

Common vertical padding patterns (pick based on visual weight):

| Pattern                  | Mobile | sm     | Use For                              |
|--------------------------|--------|--------|--------------------------------------|
| `py-16 sm:py-20`         | 64px   | 80px   | Standard sections                    |
| `py-16 sm:py-24`         | 64px   | 96px   | Hero/lead sections                   |
| `py-20 sm:py-32`         | 80px   | 128px  | Major sections, testimonials, teams  |
| `py-32 sm:py-40`         | 128px  | 160px  | Statement/impact sections            |
| `py-32`                  | 128px  | 128px  | CTA banners                          |

### Container

Always center content with a max-width:

```html
<div class="max-w-[1312px] mx-auto">
```

Full section pattern:
```html
<section class="px-6 py-20 sm:py-32">
  <div class="max-w-[1312px] mx-auto">
    <!-- content -->
  </div>
</section>
```

For narrower content (e.g., text-heavy sections):
```html
<div class="max-w-[960px] mx-auto">
```

### Content Gaps

Use `gap-` utilities on flex/grid containers. Scale up at breakpoints:

| Pattern                          | Use For                              |
|----------------------------------|--------------------------------------|
| `gap-1`                          | Tight: label + stat pairs            |
| `gap-2`                          | List items, title + subtitle pairs   |
| `gap-3`                          | Icon + text rows                     |
| `gap-4`                          | Card internal spacing, small grids   |
| `gap-4 sm:gap-6`                 | Card grids, section content blocks   |
| `gap-6`                          | Standard content flow                |
| `gap-4 sm:gap-5`                 | Card internal with responsive bump   |
| `gap-8 sm:gap-12`               | Stat grids                           |
| `gap-10 sm:gap-12 lg:gap-16`    | Section header to content            |
| `gap-16 sm:gap-24`              | Major content blocks within a page   |

### Content Width Constraints

| Class              | Width  | Use For                                |
|--------------------|--------|----------------------------------------|
| `max-w-[1312px]`   | 1312px | Page container                         |
| `max-w-[960px]`    | 960px  | Narrower content sections              |
| `max-w-[840px]`    | 840px  | Wide headings                          |
| `max-w-[720px]`    | 720px  | Headings, description blocks           |
| `max-w-[640px]`    | 640px  | Centered text blocks                   |
| `max-w-[600px]`    | 600px  | Body text blocks                       |
| `max-w-prose`      | 65ch   | Body text (preferred for running text) |

---

## Layout Patterns

See `references/layout-patterns.md` for detailed examples with full markup. Here's the summary:

### 12-Column Grid (Primary Layout)

```html
<div class="grid grid-cols-12 gap-6 w-full max-w-[1312px] mx-auto">
  <div class="col-span-full lg:col-span-7"><!-- main --></div>
  <div class="col-span-full lg:col-span-5"><!-- aside --></div>
</div>
```

Use `grid-cols-subgrid` for nested grids that align to the parent's columns.

### Responsive Card Grids

| Cards | Classes                                         |
|-------|-------------------------------------------------|
| 2-col | `grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8`|
| 3-col | `grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6`|
| 4-col | `grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6` |

### Centered Section (Hero/Statement)

```html
<div class="max-w-[1312px] mx-auto flex flex-col items-center text-center gap-4 sm:gap-6">
  <h2 class="display-xl max-w-[720px]">Title</h2>
  <p class="body-lg text-muted max-w-[640px]">Description</p>
</div>
```

### Section Header (Left-Aligned)

```html
<div class="flex flex-col gap-6">
  <p class="eyebrow text-muted">Section Label</p>
  <h2 class="display-2xl">Section Title</h2>
</div>
```

### Section Header (Centered)

```html
<div class="flex flex-col sm:items-center sm:text-center gap-4 sm:gap-6">
  <p class="eyebrow text-muted">Label</p>
  <h2 class="display-xl max-w-[720px]">Title</h2>
  <p class="body-lg text-muted max-w-[640px]">Description</p>
</div>
```

---

## Component Patterns

See `references/component-patterns.md` for full markup examples.

### Buttons

Three variants, all share: `font-mono uppercase text-sm rounded-[24px]`

| Variant     | Classes                                              |
|-------------|------------------------------------------------------|
| Primary     | `bg-{brand}-300 text-ink` (e.g., `bg-lime-300`)     |
| Secondary   | `bg-{brand}-900 text-white` (e.g., `bg-apple-900`)  |
| Outline     | `bg-transparent text-ink border border-ink`          |

Default size: `px-6 py-3 min-h-11`
Small size: `px-4 py-2`

Hover: `hover:rounded-none hover:scale-102` (pill morphs to rectangle)

### Cards

Standard card padding scales responsively:
```
p-5 sm:p-6 lg:p-8    (standard cards)
p-5 sm:p-6 lg:p-10   (feature cards with more breathing room)
```

Cards use `flex flex-col gap-4 sm:gap-5` for internal spacing.

### CTA Banner

```html
<section class="px-6 py-32">
  <div class="grid grid-cols-12 gap-6 w-full max-w-[1312px] mx-auto">
    <article class="col-span-full bg-lime-300 px-6 py-24 flex flex-col items-center justify-center text-center gap-6">
      <h2 class="display-md">Call to action title</h2>
      <p class="body-lg text-muted max-w-150">Description text</p>
      <!-- Button here -->
    </article>
  </div>
</section>
```

---

## Responsive Strategy

Mobile-first with three breakpoints:

| Breakpoint | Width  | What Changes                                    |
|------------|--------|-------------------------------------------------|
| Base       | <640px | Single column, smaller type, tighter spacing    |
| `sm:`      | 640px  | Type scales up, 2-col grids begin, more padding |
| `md:`      | 768px  | Multi-column grids activate                     |
| `lg:`      | 1024px | Full type scale, widest grids, max padding      |

### Key Responsive Patterns

1. **Typography**: Sizes step up at `sm:` and `lg:` (handled by utility classes)
2. **Section padding**: Vertical padding increases at `sm:` (e.g., `py-16 sm:py-20`)
3. **Grids**: `grid-cols-1` -> `md:grid-cols-2` or `md:grid-cols-3` -> sometimes `lg:grid-cols-4`
4. **Buttons**: `w-full sm:w-auto` (full-width on mobile, auto on desktop)
5. **Flex direction**: `flex-col sm:flex-row` for horizontal layouts on desktop
6. **Text alignment**: `text-left sm:text-center` for centered sections
7. **Gaps**: Scale up: `gap-4 sm:gap-6`, `gap-10 sm:gap-12 lg:gap-16`

---

## Reference Files

For detailed implementation with full copy-paste markup:

- `references/setup.md` — Complete CSS setup (custom properties, utilities, base styles)
- `references/layout-patterns.md` — Full section markup templates
- `references/colors.md` — Color system, shade usage, card theming, semantic patterns
- `references/component-patterns.md` — Button, card, banner, header pattern markup
- `scripts/generate-palette.js` — Run to generate 100-900 shade scales from brand colors

# Color System

## Two Layers

### 1. Fixed Colors (Never Change)

These are universal across every project:

| Token   | Hex       | Class        | Purpose                                |
|---------|-----------|--------------|----------------------------------------|
| white   | `#ffffff` | `bg-white`   | Default page background                |
| beige   | `#F9F6F1` | `bg-beige`   | Warm alternating section background    |
| black   | `#000000` | `text-black` | Pure black (rarely used directly)      |
| ink     | `#101010` | `text-ink`   | Primary text — nearly black, softer    |
| muted   | `#555555` | `text-muted` | Secondary text, descriptions, captions |

### 2. Brand Colors (Project-Specific)

Each project gets **3-4 brand colors**, named after fruits/veggies. The user provides one hex per color, and the palette generator creates a full 100-900 shade scale.

**Naming examples**: apple, grape, lime, lemon, cherry, peach, plum, mango, mint, berry, olive, coral

**Generate shades**:
```bash
node scripts/generate-palette.js --name apple --hex "#279251" --name grape --hex "#a961bc" --name lime --hex "#80BF23"
```

**Default palette** (when user has no preference):

| Name   | Base Hex  | Vibe                     |
|--------|-----------|--------------------------|
| apple  | `#279251` | Green — primary, CTAs    |
| grape  | `#a961bc` | Purple — accent cards    |
| lime   | `#80BF23` | Bright green — highlights|

---

## Shade Scale Reference

Every brand color generates these 9 shades:

| Shade | Lightness         | Common Usage                                    |
|-------|-------------------|-------------------------------------------------|
| 100   | Very light tint   | `bg-grape-100` — subtle card backgrounds        |
| 200   | Light             | `bg-lime-200` — card backgrounds, surfaces      |
| 300   | Medium light      | `bg-lime-300` — CTA backgrounds, banners        |
| 400   | Medium            | `bg-apple-400` — hover states for 300           |
| 500   | Base (user input) | `bg-apple-500` — primary buttons, key accents   |
| 600   | Medium dark       | `text-apple-600` — accent text on light bg      |
| 700   | Dark              | `bg-grape-700` — emphasis, active states        |
| 800   | Very dark         | `bg-apple-800` — dark card backgrounds          |
| 900   | Darkest           | `bg-apple-900` — dark sections, footer bg       |

---

## Semantic Usage Guide

### Page Backgrounds

Alternate between these to create visual rhythm:

```
bg-white          -> Default
bg-beige          -> Warm alternate
bg-{brand}-900    -> Dark dramatic (e.g., bg-apple-900 text-white)
bg-{brand}-300    -> CTA / banner highlight (e.g., bg-lime-300)
```

### Text on Light Backgrounds (`bg-white`, `bg-beige`, `bg-{brand}-100`)

```
text-ink          -> Primary text (headings, body)
text-muted        -> Secondary text (descriptions, captions)
text-{brand}-600  -> Accent text (highlights, tags, links)
```

### Text on Dark Backgrounds (`bg-{brand}-900`)

```
text-white        -> Primary text
text-white/60     -> Secondary text (descriptions)
text-white/40     -> Tertiary text (labels, eyebrows)
text-{brand}-300  -> Accent highlights (e.g., text-lime-300)
```

### Text on Accent Backgrounds (`bg-{brand}-300`)

```
text-ink          -> Primary text (headings)
text-muted        -> Secondary text (descriptions)
```

---

## Card Theming Patterns

Cards cycle through different brand color backgrounds for visual variety:

| Theme     | Background        | Text         | Secondary Text  |
|-----------|-------------------|--------------|-----------------|
| Neutral   | `bg-beige`        | `text-ink`   | `text-muted`    |
| Color A   | `bg-grape-100`    | `text-ink`   | `text-muted`    |
| Color B   | `bg-lime-200`     | `text-ink`   | `text-muted`    |
| Dark      | `bg-apple-900`    | `text-white` | `text-white/60` |

Pick light shades (100-200) for card backgrounds on light pages. On dark sections, use `bg-white/5` for subtle cards or `bg-beige` for strong contrast.

### Card hover states

Shift one shade darker on hover:
```
bg-grape-100  -> hover:bg-grape-200
bg-lime-200   -> hover:bg-lime-300
bg-beige      -> hover:bg-beige (already neutral, use hover:rounded-2xl instead)
```

---

## Borders and Dividers

```
border-ink/8    -> Header bottom border (very subtle)
border-ink/10   -> Dividers on light backgrounds
border-white/10 -> Dividers on dark backgrounds
```

---

## Focus States

All interactive elements use:
```
focus-visible:outline-none
focus-visible:ring-1
focus-visible:ring-offset-4
focus-visible:ring-offset-white
focus-visible:ring-{brand}-600    (e.g., focus-visible:ring-apple-600)
```

---

## Hover States

```
hover:text-{brand}-600  -> Link hover on light bg
hover:opacity-100       -> Opacity-based hover (from opacity-70)
hover:bg-{brand}-300    -> Card hover (from bg-{brand}-200)
hover:bg-{brand}-200    -> Card hover (from bg-{brand}-100)
```

---

## Color Combinations Cheatsheet

### Light sections
```html
<section class="px-6 py-20 sm:py-32">
  <!-- text-ink for headings, text-muted for body -->
</section>

<section class="px-6 py-20 sm:py-32 bg-beige">
  <!-- same text treatment, warmer background -->
</section>
```

### Dark sections
```html
<section class="px-6 py-20 sm:py-32 bg-apple-900 text-white">
  <!-- text-white for headings -->
  <!-- text-white/60 for body -->
  <!-- text-white/40 for labels/eyebrows -->
  <!-- text-lime-300 for accent highlights -->
</section>
```

### CTA banner
```html
<article class="bg-lime-300 text-ink">
  <!-- text-ink for heading -->
  <!-- text-muted for description -->
  <!-- Outline button variant works best here -->
</article>
```

### Themed card set
```html
<div class="bg-beige p-8">...</div>
<div class="bg-grape-100 p-8">...</div>
<div class="bg-lime-200 p-8">...</div>
<div class="bg-apple-900 text-white p-8">...</div>
```

# Component Patterns

Reusable component markup templates with exact Tailwind classes. Examples use the default fruit-named palette (apple, grape, lime) — substitute with your project's brand color names.

---

## Buttons

Three visual variants sharing a common base. The signature interaction is the pill-to-rectangle morph on hover.

### Base Classes (All Variants)

```
group text-sm font-mono uppercase rounded-[24px]
hover:rounded-none
flex items-center justify-center
transition-all duration-300 ease-out
hover:scale-102 active:scale-[0.98]
relative hover:pl-8
```

### Sizes

| Size    | Classes                              |
|---------|--------------------------------------|
| Default | `px-6 py-3 w-full sm:w-auto min-h-11`|
| Small   | `px-4 py-2 w-full sm:w-auto`        |

### Variants

```html
<!-- Primary (brand accent — use your lightest vibrant shade) -->
<a class="group text-sm font-mono uppercase rounded-[24px] hover:rounded-none flex items-center justify-center transition-all duration-300 ease-out hover:scale-102 active:scale-[0.98] relative hover:pl-8 bg-lime-300 text-ink px-6 py-3 w-full sm:w-auto min-h-11" href="#">
  <span class="w-2 h-2 absolute left-4 opacity-0 transition-all duration-300 ease-out group-hover:opacity-100 bg-ink"></span>
  Button Label
</a>

<!-- Secondary (dark brand shade) -->
<a class="group text-sm font-mono uppercase rounded-[24px] hover:rounded-none flex items-center justify-center transition-all duration-300 ease-out hover:scale-102 active:scale-[0.98] relative hover:pl-8 bg-apple-900 text-white px-6 py-3 w-full sm:w-auto min-h-11" href="#">
  <span class="w-2 h-2 absolute left-4 opacity-0 transition-all duration-300 ease-out group-hover:opacity-100 bg-white"></span>
  Button Label
</a>

<!-- Outline -->
<a class="group text-sm font-mono uppercase rounded-[24px] hover:rounded-none flex items-center justify-center transition-all duration-300 ease-out hover:scale-102 active:scale-[0.98] relative hover:pl-8 bg-transparent text-ink border border-ink px-6 py-3 w-full sm:w-auto min-h-11" href="#">
  <span class="w-2 h-2 absolute left-4 opacity-0 transition-all duration-300 ease-out group-hover:opacity-100 bg-ink"></span>
  Button Label
</a>
```

### Hover Pixel Indicator

Every button contains a small square indicator that fades in on hover. It sits absolutely positioned at `left-4` and the button shifts content right with `hover:pl-8` to make room.

```html
<span class="w-2 h-2 absolute left-4 opacity-0 transition-all duration-300 ease-out group-hover:opacity-100 bg-ink"></span>
```

The pixel color matches the text color of each variant:
- Primary: `bg-ink`
- Secondary: `bg-white`
- Outline: `bg-ink`

---

## Cards

### Standard Content Card

Responsive padding, flex column layout, themed background.

```html
<div class="p-5 sm:p-6 lg:p-8 flex flex-col gap-4 sm:gap-5 bg-grape-100">
  <p class="eyebrow text-muted">Label</p>
  <h3 class="headline-sm">Card Title</h3>
  <p class="body-md text-muted">Card description text.</p>
</div>
```

### Stat Card

Prominent stat with label underneath.

```html
<div class="bg-apple-900 text-white p-5 sm:p-6 lg:p-8 flex flex-col gap-3">
  <p class="display-lg text-white">42</p>
  <p class="eyebrow text-white/40">Stat Label</p>
  <p class="body-sm text-lime-300">Highlight detail</p>
</div>
```

### Feature Card (Larger)

More padding, with image and text content in alternating order.

```html
<a class="col-span-full md:col-span-6 lg:col-span-4 flex flex-col group p-8 gap-8 lg:p-10 lg:gap-10 bg-grape-100 hover:rounded-2xl transition-all duration-200" href="#">
  <div class="flex items-center justify-center">
    <!-- Image (w-44 sm:w-52 lg:w-60) -->
  </div>
  <div class="flex gap-4 flex-col">
    <p class="headline-md">Feature Title</p>
    <p class="body-sm opacity-70">Feature description.</p>
  </div>
</a>
```

### Testimonial Card

Centered content with avatar and quote.

```html
<article class="bg-beige text-ink p-6 flex flex-col gap-8 px-6 py-12 text-center md:py-16">
  <p class="body-lg">"Quote text goes here."</p>

  <div class="body-sm mt-auto text-muted flex gap-4 flex-col items-center">
    <!-- Avatar: size-12 rounded-full -->
    <img class="size-12 rounded-full object-cover" src="..." alt="Name" />
    <!-- Or initials fallback: -->
    <div class="size-12 rounded-full bg-lime-200 text-ink flex items-center justify-center font-semibold">
      AB
    </div>
    <div>
      <p>Person Name</p>
      <p>Title, Company</p>
    </div>
  </div>
</article>
```

### Card on Dark Background

Subtle card surface using white transparency.

```html
<div class="bg-white/5 p-5 sm:p-6 lg:p-8 flex flex-col gap-4 sm:gap-5">
  <div class="flex flex-col gap-1">
    <p class="display-lg">Stat</p>
    <p class="eyebrow text-white/40">Label</p>
  </div>
  <div class="flex flex-col gap-2">
    <h3 class="headline-sm">Title</h3>
    <p class="body-md text-white/60">Description.</p>
  </div>
</div>
```

### Linkable Card

```html
<a class="flex flex-col p-6 rounded-xl justify-between gap-6 w-full min-h-80 bg-lime-200 hover:bg-lime-300 transition-colors" href="#">
  <div>
    <!-- Tags or metadata -->
  </div>
  <div class="flex flex-col gap-4">
    <p class="headline-md leading-snug">Card Title</p>
    <p class="body-md text-current/60">Read More</p>
  </div>
</a>
```

---

## Section Headers

### Pattern 1: Left-Aligned with Eyebrow

```html
<div class="flex flex-col gap-6">
  <p class="eyebrow text-muted">Section Label</p>
  <h2 class="display-2xl">Section Title</h2>
</div>
```

### Pattern 2: Centered with Description

```html
<div class="flex flex-col sm:items-center sm:text-center gap-4 sm:gap-6">
  <p class="eyebrow text-muted">Section Label</p>
  <h2 class="display-xl max-w-[840px]">Section Title</h2>
  <p class="body-lg text-muted max-w-[720px]">
    Section description paragraph.
  </p>
</div>
```

### Pattern 3: Centered with CTA

```html
<div class="flex flex-col sm:items-center sm:text-center gap-4 sm:gap-6">
  <h2 class="display-xl max-w-[720px]">Section Title</h2>
  <p class="body-lg text-white/60 max-w-[720px]">Description.</p>
  <div class="w-full sm:w-auto">
    <!-- Button here -->
  </div>
</div>
```

---

## CTA Banner

Full-width banner with accent background, centered content.

```html
<section class="px-6 py-32">
  <div class="grid grid-cols-12 gap-6 w-full max-w-[1312px] mx-auto">
    <article class="col-span-full bg-lime-300 px-6 py-24 flex flex-col items-center justify-center text-center gap-6 relative">
      <h2 class="display-md">Call to action title</h2>
      <p class="body-lg text-muted max-w-150">
        Description text for the call to action.
      </p>
      <!-- Outline button variant works best here -->
    </article>
  </div>
</section>
```

---

## Lists with Dot Indicators

Bullet items using small square dots instead of default list styles.

```html
<ul class="flex flex-col gap-2">
  <li class="flex gap-3">
    <span class="shrink-0 mt-2 size-1.5 bg-muted"></span>
    <span class="body-sm text-muted">List item text</span>
  </li>
</ul>
```

On dark backgrounds, change the dot to `bg-white/40` and text to `text-white/60`.

---

## Dividers

```html
<!-- On light backgrounds -->
<hr class="border-t border-ink/10" />

<!-- On dark backgrounds -->
<hr class="border-t border-white/10" />
```

---

## Icon + Text Row

Common pattern for checklist or feature items.

```html
<div class="flex gap-3">
  <!-- Icon: size-6 shrink-0 text-apple-600 mt-0.5 -->
  <div class="flex flex-col gap-1">
    <h3 class="headline-sm">Title</h3>
    <p class="body-md text-muted">Description.</p>
  </div>
</div>
```

---

## Avatar

### Image Avatar
```html
<img class="size-12 rounded-full object-cover" src="..." alt="Name" loading="lazy" />
```

### Initials Fallback
```html
<div class="size-12 rounded-full bg-lime-200 text-ink flex items-center justify-center font-semibold">
  AB
</div>
```

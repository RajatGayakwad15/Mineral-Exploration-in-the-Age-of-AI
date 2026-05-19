# Layout Patterns

Complete markup templates for common section layouts. Copy and adapt these. Examples use the default fruit palette (apple, grape, lime) — substitute with your project's brand color names.

---

## 1. Hero Section (Two-Column)

Content on the left (7 cols), image/media on the right (5 cols). Stacks on mobile.

```html
<section class="px-6 py-16 sm:py-24">
  <div class="grid grid-cols-1 items-center w-full max-w-[1312px] mx-auto gap-10 lg:grid-cols-12 lg:gap-6">
    <div class="flex flex-col gap-6 items-start lg:col-span-7">
      <h1 class="display-xl">Hero Heading Goes Here</h1>
      <p class="body-lg max-w-prose text-muted">
        Supporting paragraph with more detail about the value proposition.
      </p>
      <div class="w-full sm:w-auto">
        <!-- Button component here -->
      </div>
    </div>
    <div class="w-full lg:col-span-5">
      <!-- Image or media here -->
    </div>
  </div>
</section>
```

---

## 2. Centered Statement Section

Impact statement or problem framing. Narrow content, centered.

```html
<section class="px-6 py-32 sm:py-40 bg-beige">
  <div class="max-w-[1312px] mx-auto flex flex-col items-center text-center gap-4 sm:gap-6">
    <h2 class="display-xl max-w-[720px]">Bold Statement Title</h2>
    <p class="body-lg text-apple-600 max-w-[640px]">
      Highlighted supporting line.
    </p>
    <p class="body-md text-muted max-w-[600px]">
      Additional context and explanation.
    </p>
  </div>
</section>
```

---

## 3. Section with Card Grid (3-Column)

Centered header followed by a responsive card grid. The most common section pattern.

```html
<section class="px-6 py-16 sm:py-20 bg-beige">
  <div class="max-w-[1312px] mx-auto flex flex-col items-center gap-10 sm:gap-12 lg:gap-16">
    <!-- Header -->
    <div class="flex flex-col sm:items-center sm:text-center gap-4 sm:gap-6">
      <p class="eyebrow text-muted">Section Label</p>
      <h2 class="display-xl max-w-[840px]">Section Title Here</h2>
      <p class="body-lg text-muted max-w-[720px]">
        Section description text.
      </p>
    </div>

    <!-- Card Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6 w-full">
      <!-- Cards here -->
    </div>
  </div>
</section>
```

---

## 4. Section with Card Grid (4-Column Stats)

For stat/metric cards that go 1 -> 2 -> 4 columns.

```html
<section class="px-6 py-16 sm:py-20 bg-beige">
  <div class="max-w-[1312px] mx-auto flex flex-col items-center gap-10 sm:gap-12 lg:gap-16">
    <h2 class="display-xl sm:text-center">Section Title</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 w-full">
      <div class="bg-apple-900 text-white p-5 sm:p-6 lg:p-8 flex flex-col gap-3">
        <p class="display-lg text-white">Stat</p>
        <p class="eyebrow text-white/40">Label</p>
        <p class="body-sm text-lime-300">Highlight</p>
      </div>
      <!-- More cards -->
    </div>
  </div>
</section>
```

---

## 5. Section with 2-Column Content Grid

Checklist or feature items in a 2-column layout.

```html
<section class="px-6 py-16 sm:py-20">
  <div class="max-w-[960px] mx-auto flex flex-col items-center gap-10 sm:gap-12 lg:gap-16">
    <h2 class="display-xl sm:text-center">Section Title</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8 w-full">
      <div class="flex gap-3">
        <!-- Icon (size-6 shrink-0 mt-0.5) -->
        <div class="flex flex-col gap-1">
          <h3 class="headline-sm">Item Title</h3>
          <p class="body-md text-muted">Item description.</p>
        </div>
      </div>
      <!-- More items -->
    </div>
  </div>
</section>
```

---

## 6. Two-Column Split (Content + Cards)

Left column has header text, right column has content items.

```html
<section class="px-6 py-20 sm:py-32 bg-beige">
  <div class="w-full max-w-[1312px] mx-auto grid grid-cols-1 md:grid-cols-2 gap-12">
    <!-- Left: Header content -->
    <div class="col-span-1 flex flex-col gap-6 items-start">
      <p class="eyebrow text-muted">Section Label</p>
      <h2 class="display-lg">Section Title</h2>
      <p class="body-md text-muted">Description paragraph.</p>
    </div>

    <!-- Right: Content items -->
    <div class="col-span-1 grid grid-cols-1 gap-12">
      <div class="flex flex-col sm:flex-row items-center gap-6">
        <!-- Image (max-w-60) -->
        <div class="flex flex-col">
          <p class="body-lg font-semibold">Name</p>
          <p class="eyebrow text-muted">Title</p>
          <p class="body-sm text-muted">Bio text.</p>
        </div>
      </div>
      <!-- More items -->
    </div>
  </div>
</section>
```

---

## 7. 12-Column Grid with Subgrid

For complex layouts where nested grids align to the parent's column tracks.

```html
<section class="px-6 py-20 sm:py-32">
  <div class="grid grid-cols-12 gap-6 w-full max-w-[1312px] mx-auto">
    <!-- Section header -->
    <div class="col-span-full flex flex-col gap-6 mb-16 sm:mb-24">
      <p class="eyebrow">Section Label</p>
      <h2 class="display-2xl">Section Title</h2>
    </div>

    <!-- Content groups using subgrid -->
    <div class="col-span-full grid grid-cols-subgrid gap-x-6 gap-y-16 md:gap-y-32">
      <div class="col-span-full grid grid-cols-subgrid gap-6">
        <div class="col-span-full flex flex-col gap-6 mb-6 lg:col-span-6">
          <h2 class="display-lg">Group Title</h2>
          <p class="body-lg max-w-prose">Group description.</p>
        </div>
        <div class="col-span-full grid grid-cols-subgrid gap-6">
          <div class="col-span-full md:col-span-6 lg:col-span-4 p-8 gap-8 lg:p-10 lg:gap-10 bg-grape-100">
            <!-- Card content -->
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
```

---

## 8. Page Lead (Centered)

Simple centered page header for index/listing pages.

```html
<section class="px-6 py-20 sm:py-32">
  <div class="w-full max-w-[1312px] mx-auto gap-6 flex flex-col items-center justify-center text-center">
    <h1 class="display-xl">Page Title</h1>
    <p class="body-lg max-w-prose text-muted">
      Page description text.
    </p>
  </div>
</section>
```

---

## 9. Page Lead (Left-Aligned with Grid Below)

For pages with a left-aligned header followed by a grid of items.

```html
<section class="px-6 py-16 sm:py-24">
  <div class="w-full max-w-[1312px] mx-auto flex flex-col gap-16 sm:gap-24">
    <div class="flex flex-col gap-6">
      <p class="eyebrow text-apple-600">Section Label</p>
      <h1 class="display-xl max-w-[720px]">Page Title</h1>
      <p class="body-lg text-muted max-w-[65ch]">
        Description paragraph.
      </p>
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
      <!-- Grid items -->
    </div>
  </div>
</section>
```

---

## 10. Dark Section (Full-Width Background)

For high-contrast sections with dark backgrounds.

```html
<section class="px-6 py-20 sm:py-32 bg-apple-900 text-white">
  <div class="max-w-[1312px] mx-auto flex flex-col items-center gap-10 sm:gap-12 lg:gap-16">
    <div class="flex flex-col sm:items-center sm:text-center gap-4 sm:gap-6">
      <h2 class="display-xl max-w-[720px]">Title</h2>
      <p class="body-lg text-white/60 max-w-[720px]">Description.</p>
    </div>

    <!-- Cards on dark bg -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6 w-full">
      <div class="bg-white/5 p-5 sm:p-6 lg:p-8 flex flex-col gap-4 sm:gap-5">
        <p class="display-lg">Stat</p>
        <p class="eyebrow text-white/40">Label</p>
        <h3 class="headline-sm">Title</h3>
        <p class="body-md text-white/60">Description.</p>
      </div>
    </div>
  </div>
</section>
```

---

## 11. Inline Stat Grid (No Cards)

Stats displayed as text without card containers.

```html
<div class="grid grid-cols-2 md:grid-cols-4 gap-8 sm:gap-12 w-full max-w-[960px]">
  <div class="flex flex-col gap-1 sm:items-center sm:text-center">
    <p class="display-md text-white">6</p>
    <p class="eyebrow text-white/40">Label</p>
  </div>
  <!-- More stats -->
</div>
```

---

## 12. Footer

Dark background with links in a responsive row.

```html
<footer class="px-6 pt-20 pb-6 bg-apple-900 text-white mt-auto">
  <div class="w-full max-w-[1312px] mx-auto flex flex-col gap-6 md:flex-row md:justify-between md:items-center">
    <p class="text-sm uppercase font-medium tracking-wide opacity-70">
      Footer text
    </p>
    <div class="flex flex-wrap items-center gap-6 md:gap-8">
      <a class="text-sm uppercase tracking-wide font-mono opacity-70 hover:opacity-100" href="#">
        Link
      </a>
    </div>
  </div>
</footer>
```

---

## 13. Header / Navbar

Sticky header with centered nav links and CTA button.

```html
<header class="px-6 py-4 sticky top-0 bg-white z-10 border-b border-ink/8">
  <div class="w-full max-w-[1312px] mx-auto flex items-center justify-between relative">
    <!-- Logo (left) -->
    <a class="w-40 md:w-52" href="/">Logo</a>

    <!-- Nav links (absolute center) -->
    <div class="hidden md:flex gap-12 items-center absolute left-1/2 transform -translate-x-1/2">
      <a class="eyebrow hover:text-apple-600 py-2" href="#">Link</a>
    </div>

    <!-- CTA (right) -->
    <div class="hidden md:block">
      <!-- Button component -->
    </div>

    <!-- Mobile menu toggle -->
    <div class="md:hidden">
      <!-- Mobile menu -->
    </div>
  </div>
</header>
```

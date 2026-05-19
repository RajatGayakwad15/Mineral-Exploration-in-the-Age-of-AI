# Seminar Landing Page Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Build a two-version (light `/`, dark `/dark`) single-page seminar site for "The Future of Mining with AI" using the local styling-skill token system, with a custom registration form that posts into a Google Form.

**Architecture:** Astro 6 + Tailwind 4 (Vite plugin, already configured). All content lives once in `src/data/seminar.ts`; one set of theme-aware `.astro` components is composed by two thin route pages. Pure logic (countdown, form validation) is unit-tested with Vitest; visual components are verified by `astro build` + manual browser checks. All typography/spacing/color come from `.claude/skills/styling-skill` tokens — no arbitrary values.

**Tech Stack:** Astro, Tailwind CSS 4, TypeScript, Vitest, vanilla client-side JS (no framework islands).

---

## File Structure

| File | Responsibility |
|---|---|
| `package.json` | Add `vitest` dev dep + `test` script |
| `src/globals.css` | styling-skill CSS setup: tokens, brand palette, dark surfaces, fonts, base, utilities, form input utility |
| `src/layouts/Layout.astro` | `<head>`, fonts, Lenis; accepts `theme` → `<body>` class + page `<title>` |
| `src/data/seminar.ts` | Single source of truth: event, speakers, agenda, "what's included", form/Google config, `Theme` type |
| `src/lib/countries.ts` | Country name + ISO + dial-code list for the form |
| `src/lib/countdown.ts` | Pure function: ms-to-target → `{days,hours,minutes,seconds,done}` |
| `src/lib/countdown.test.ts` | Vitest unit tests for countdown |
| `src/lib/validateForm.ts` | Pure registration validation → `{valid, errors}` |
| `src/lib/validateForm.test.ts` | Vitest unit tests for validation |
| `src/components/Nav.astro` | Sticky nav: wordmark, anchors, CTA |
| `src/components/Hero.astro` | Title, date/time, CTA, compact countdown strip |
| `src/components/About.astro` | What it covers / who should attend |
| `src/components/Speakers.astro` | Speaker cards |
| `src/components/Countdown.astro` | Large dramatic countdown band |
| `src/components/Details.astro` | Venue, agenda timeline, what's included |
| `src/components/RegisterForm.astro` | Custom form → hidden-iframe Google POST |
| `src/components/Footer.astro` | Wordmark, contact, links |
| `src/pages/index.astro` | Version B — composes components, `theme="light"` |
| `src/pages/dark.astro` | Version C — composes components, `theme="dark"` |
| `GOOGLE_FORM_SETUP.md` | Client guide to wire the real Google Form |
| _delete_ `src/components/Welcome.astro`, `src/assets/astro.svg`, `src/assets/background.svg` | Unused starter assets |

**Theme convention:** every component takes `theme: "light" | "dark"` (type imported from `seminar.ts`). At the top of each component frontmatter: one `const c = theme === "dark" ? { ... } : { ... }` map of class strings drawn only from styling-skill tokens. No inline ternaries in markup.

---

## Task 1: Test runner setup

**Files:**
- Modify: `package.json`
- Create: `vitest.config.ts`

- [ ] **Step 1: Add Vitest dev dependency and test script**

Run:
```bash
npm install -D vitest@^2.1.0
```

- [ ] **Step 2: Set the test script in `package.json`**

In `package.json`, change the `"scripts"` block to:
```json
  "scripts": {
    "dev": "astro dev",
    "build": "astro build",
    "preview": "astro preview",
    "astro": "astro",
    "test": "vitest run"
  },
```

- [ ] **Step 3: Create `vitest.config.ts`**

```ts
import { defineConfig } from "vitest/config";

export default defineConfig({
  test: {
    include: ["src/**/*.test.ts"],
    environment: "node",
  },
});
```

- [ ] **Step 4: Verify the runner works (no tests yet is OK)**

Run: `npm test`
Expected: Vitest runs and exits 0 with "No test files found" (or similar). If it errors on missing binary, re-run `npm install`.

- [ ] **Step 5: Commit**

```bash
git add package.json package-lock.json vitest.config.ts
git commit -m "chore: add vitest test runner"
```
> If this directory is not a git repo, skip every commit step (and tell the user once). Otherwise run `git init` before Task 1 only if the user approved it.

---

## Task 2: Countdown logic (TDD)

**Files:**
- Create: `src/lib/countdown.ts`
- Test: `src/lib/countdown.test.ts`

- [ ] **Step 1: Write the failing test**

`src/lib/countdown.test.ts`:
```ts
import { describe, it, expect } from "vitest";
import { getCountdown } from "./countdown";

const TARGET = Date.UTC(2026, 4, 21, 6, 30, 0); // 2026-05-21 12:00 IST == 06:30 UTC

describe("getCountdown", () => {
  it("computes whole days/hours/minutes/seconds remaining", () => {
    const now = TARGET - ((2 * 86400 + 3 * 3600 + 4 * 60 + 5) * 1000);
    expect(getCountdown(TARGET, now)).toEqual({
      days: 2, hours: 3, minutes: 4, seconds: 5, done: false,
    });
  });

  it("returns all zeros and done=true at or past target", () => {
    expect(getCountdown(TARGET, TARGET)).toEqual({
      days: 0, hours: 0, minutes: 0, seconds: 0, done: true,
    });
    expect(getCountdown(TARGET, TARGET + 10_000)).toEqual({
      days: 0, hours: 0, minutes: 0, seconds: 0, done: true,
    });
  });
});
```

- [ ] **Step 2: Run test to verify it fails**

Run: `npx vitest run src/lib/countdown.test.ts`
Expected: FAIL — cannot find module `./countdown` / `getCountdown is not a function`.

- [ ] **Step 3: Write minimal implementation**

`src/lib/countdown.ts`:
```ts
export interface Countdown {
  days: number;
  hours: number;
  minutes: number;
  seconds: number;
  done: boolean;
}

export function getCountdown(targetMs: number, nowMs: number = Date.now()): Countdown {
  const diff = targetMs - nowMs;
  if (diff <= 0) {
    return { days: 0, hours: 0, minutes: 0, seconds: 0, done: true };
  }
  const totalSeconds = Math.floor(diff / 1000);
  return {
    days: Math.floor(totalSeconds / 86400),
    hours: Math.floor((totalSeconds % 86400) / 3600),
    minutes: Math.floor((totalSeconds % 3600) / 60),
    seconds: totalSeconds % 60,
    done: false,
  };
}
```

- [ ] **Step 4: Run test to verify it passes**

Run: `npx vitest run src/lib/countdown.test.ts`
Expected: PASS (2 tests).

- [ ] **Step 5: Commit**

```bash
git add src/lib/countdown.ts src/lib/countdown.test.ts
git commit -m "feat: add countdown calculation with tests"
```

---

## Task 3: Form validation logic (TDD)

**Files:**
- Create: `src/lib/validateForm.ts`
- Test: `src/lib/validateForm.test.ts`

- [ ] **Step 1: Write the failing test**

`src/lib/validateForm.test.ts`:
```ts
import { describe, it, expect } from "vitest";
import { validateRegistration } from "./validateForm";

const ok = {
  fullName: "Asha Rao",
  email: "asha@example.com",
  country: "IN",
  phone: "9876543210",
  organization: "ACME Mining",
  jobTitle: "Geologist",
};

describe("validateRegistration", () => {
  it("passes a fully valid submission", () => {
    expect(validateRegistration(ok)).toEqual({ valid: true, errors: {} });
  });

  it("flags missing required fields", () => {
    const r = validateRegistration({ ...ok, fullName: "  ", organization: "" });
    expect(r.valid).toBe(false);
    expect(r.errors.fullName).toBeTruthy();
    expect(r.errors.organization).toBeTruthy();
  });

  it("rejects malformed email", () => {
    const r = validateRegistration({ ...ok, email: "not-an-email" });
    expect(r.valid).toBe(false);
    expect(r.errors.email).toBeTruthy();
  });

  it("rejects a phone with fewer than 6 digits", () => {
    const r = validateRegistration({ ...ok, phone: "123" });
    expect(r.valid).toBe(false);
    expect(r.errors.phone).toBeTruthy();
  });
});
```

- [ ] **Step 2: Run test to verify it fails**

Run: `npx vitest run src/lib/validateForm.test.ts`
Expected: FAIL — cannot find module `./validateForm`.

- [ ] **Step 3: Write minimal implementation**

`src/lib/validateForm.ts`:
```ts
export interface RegistrationInput {
  fullName: string;
  email: string;
  country: string;
  phone: string;
  organization: string;
  jobTitle: string;
}

export interface ValidationResult {
  valid: boolean;
  errors: Partial<Record<keyof RegistrationInput, string>>;
}

const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

export function validateRegistration(input: RegistrationInput): ValidationResult {
  const errors: ValidationResult["errors"] = {};
  const req = (v: string) => v.trim().length > 0;

  if (!req(input.fullName)) errors.fullName = "Please enter your full name.";
  if (!req(input.email)) errors.email = "Please enter your email.";
  else if (!EMAIL_RE.test(input.email.trim())) errors.email = "Enter a valid email address.";
  if (!req(input.country)) errors.country = "Select your country.";
  if (!req(input.phone)) errors.phone = "Enter your phone number.";
  else if (input.phone.replace(/\D/g, "").length < 6) errors.phone = "Enter a valid phone number.";
  if (!req(input.organization)) errors.organization = "Enter your organization.";
  if (!req(input.jobTitle)) errors.jobTitle = "Enter your job title.";

  return { valid: Object.keys(errors).length === 0, errors };
}
```

- [ ] **Step 4: Run test to verify it passes**

Run: `npx vitest run src/lib/validateForm.test.ts`
Expected: PASS (4 tests).

- [ ] **Step 5: Commit**

```bash
git add src/lib/validateForm.ts src/lib/validateForm.test.ts
git commit -m "feat: add registration validation with tests"
```

---

## Task 4: Country + dial-code data

**Files:**
- Create: `src/lib/countries.ts`

- [ ] **Step 1: Create the country list**

`src/lib/countries.ts` (representative international list; extend later if the client needs the full ISO set — structure stays the same):
```ts
export interface Country {
  iso: string;
  name: string;
  dial: string;
}

export const COUNTRIES: Country[] = [
  { iso: "IN", name: "India", dial: "+91" },
  { iso: "US", name: "United States", dial: "+1" },
  { iso: "GB", name: "United Kingdom", dial: "+44" },
  { iso: "AU", name: "Australia", dial: "+61" },
  { iso: "CA", name: "Canada", dial: "+1" },
  { iso: "DE", name: "Germany", dial: "+49" },
  { iso: "FR", name: "France", dial: "+33" },
  { iso: "ZA", name: "South Africa", dial: "+27" },
  { iso: "BR", name: "Brazil", dial: "+55" },
  { iso: "CL", name: "Chile", dial: "+56" },
  { iso: "PE", name: "Peru", dial: "+51" },
  { iso: "RU", name: "Russia", dial: "+7" },
  { iso: "CN", name: "China", dial: "+86" },
  { iso: "JP", name: "Japan", dial: "+81" },
  { iso: "KR", name: "South Korea", dial: "+82" },
  { iso: "ID", name: "Indonesia", dial: "+62" },
  { iso: "KZ", name: "Kazakhstan", dial: "+7" },
  { iso: "SE", name: "Sweden", dial: "+46" },
  { iso: "FI", name: "Finland", dial: "+358" },
  { iso: "NO", name: "Norway", dial: "+47" },
  { iso: "PL", name: "Poland", dial: "+48" },
  { iso: "ES", name: "Spain", dial: "+34" },
  { iso: "IT", name: "Italy", dial: "+39" },
  { iso: "NL", name: "Netherlands", dial: "+31" },
  { iso: "AE", name: "United Arab Emirates", dial: "+971" },
  { iso: "SA", name: "Saudi Arabia", dial: "+966" },
  { iso: "SG", name: "Singapore", dial: "+65" },
  { iso: "MY", name: "Malaysia", dial: "+60" },
  { iso: "PH", name: "Philippines", dial: "+63" },
  { iso: "NG", name: "Nigeria", dial: "+234" },
  { iso: "GH", name: "Ghana", dial: "+233" },
  { iso: "KE", name: "Kenya", dial: "+254" },
  { iso: "EG", name: "Egypt", dial: "+20" },
  { iso: "MX", name: "Mexico", dial: "+52" },
  { iso: "AR", name: "Argentina", dial: "+54" },
  { iso: "CO", name: "Colombia", dial: "+57" },
  { iso: "NZ", name: "New Zealand", dial: "+64" },
  { iso: "TR", name: "Turkey", dial: "+90" },
  { iso: "UA", name: "Ukraine", dial: "+380" },
  { iso: "VN", name: "Vietnam", dial: "+84" },
  { iso: "TH", name: "Thailand", dial: "+66" },
  { iso: "PT", name: "Portugal", dial: "+351" },
  { iso: "CH", name: "Switzerland", dial: "+41" },
  { iso: "BE", name: "Belgium", dial: "+32" },
  { iso: "AT", name: "Austria", dial: "+43" },
  { iso: "IE", name: "Ireland", dial: "+353" },
  { iso: "IL", name: "Israel", dial: "+972" },
  { iso: "MN", name: "Mongolia", dial: "+976" },
  { iso: "ZM", name: "Zambia", dial: "+260" },
  { iso: "CD", name: "DR Congo", dial: "+243" },
];
```

- [ ] **Step 2: Type-check**

Run: `npx astro check` (or `npx tsc --noEmit`)
Expected: no errors from `countries.ts`.

- [ ] **Step 3: Commit**

```bash
git add src/lib/countries.ts
git commit -m "feat: add country + dial-code data"
```

---

## Task 5: Content data module

**Files:**
- Create: `src/data/seminar.ts`

- [ ] **Step 1: Create the content module**

`src/data/seminar.ts` (all `PLACEHOLDER` values are client-editable):
```ts
export type Theme = "light" | "dark";

export const event = {
  title: "The Future of Mining with AI",
  eyebrow: "1-Day Seminar · IIT Bombay",
  host: "Prof. Asim Tewari · CMInDS, IIT Bombay",
  dateLabel: "21 May 2026 · 12:00 PM IST",
  // 2026-05-21 12:00 IST == 06:30 UTC
  targetUtcMs: Date.UTC(2026, 4, 21, 6, 30, 0),
  venue: "IIT Bombay, Powai, Mumbai — Lecture Hall PLACEHOLDER",
  feeNote: "Registration: PLACEHOLDER (free / paid — confirm with organizer)",
  contactEmail: "PLACEHOLDER@iitb.ac.in",
};

export const about = {
  paragraphs: [
    "Mineral mining is entering a new era. From autonomous exploration and ore-grade prediction to predictive maintenance and safer operations, artificial intelligence is reshaping how the industry finds, extracts, and processes the resources the world depends on.",
    "This one-day seminar brings together researchers and practitioners to map what is real today and what is coming next in AI for mineral mining.",
  ],
  audience: [
    "Mining engineers and geoscientists",
    "AI / ML practitioners and data scientists",
    "Industry leaders and operations heads",
    "Researchers and students",
  ],
};

export interface Speaker {
  name: string;
  title: string;
  bio: string;
  image: string;
  featured?: boolean;
}

export const speakers: Speaker[] = [
  {
    name: "Prof. Asim Tewari",
    title: "Professor, CMInDS, IIT Bombay",
    bio: "Keynote speaker and host. Centre for Machine Intelligence and Data Science, IIT Bombay. [Full bio — PLACEHOLDER]",
    image: "/images/speaker_1.png",
    featured: true,
  },
  {
    name: "Speaker Two — PLACEHOLDER",
    title: "Designation, Affiliation — PLACEHOLDER",
    bio: "Short speaker bio goes here. [PLACEHOLDER]",
    image: "/images/speaker_2.png",
  },
];

export interface AgendaItem {
  time: string;
  title: string;
  detail: string;
}

export const agenda: AgendaItem[] = [
  { time: "12:00 PM", title: "Registration & Welcome", detail: "Check-in and opening remarks. [PLACEHOLDER]" },
  { time: "12:30 PM", title: "Keynote: AI in Mineral Mining", detail: "Prof. Asim Tewari. [PLACEHOLDER]" },
  { time: "01:30 PM", title: "Session 2 — PLACEHOLDER", detail: "Talk / panel detail. [PLACEHOLDER]" },
  { time: "03:00 PM", title: "Session 3 — PLACEHOLDER", detail: "Talk / panel detail. [PLACEHOLDER]" },
  { time: "04:30 PM", title: "Closing & Networking", detail: "Wrap-up and discussion. [PLACEHOLDER]" },
];

export const included: string[] = [
  "Full-day seminar access",
  "Seminar materials",
  "Networking with speakers & attendees",
  "Certificate of participation [PLACEHOLDER]",
];

// === Google Form wiring — replace PLACEHOLDER ids per GOOGLE_FORM_SETUP.md ===
export const googleForm = {
  action: "https://docs.google.com/forms/d/e/PLACEHOLDER_FORM_ID/formResponse",
  fields: {
    fullName: "entry.PLACEHOLDER_1",
    email: "entry.PLACEHOLDER_2",
    country: "entry.PLACEHOLDER_3",
    phone: "entry.PLACEHOLDER_4",
    organization: "entry.PLACEHOLDER_5",
    jobTitle: "entry.PLACEHOLDER_6",
  },
};
```

- [ ] **Step 2: Type-check**

Run: `npx astro check`
Expected: no errors from `seminar.ts`.

- [ ] **Step 3: Commit**

```bash
git add src/data/seminar.ts
git commit -m "feat: add seminar content data module"
```

---

## Task 6: Global CSS — styling-skill setup

**Files:**
- Modify: `src/globals.css` (currently empty)

- [ ] **Step 1: Write the full stylesheet**

Replace the entire contents of `src/globals.css` with the styling-skill setup, brand palette (generated for this project), dark-surface tokens, fonts, base styles, all type utilities, plus a form-input utility:

```css
@import "tailwindcss";

html { scroll-behavior: smooth; }

@theme {
  /* === FIXED COLORS === */
  --color-white: #ffffff;
  --color-beige: #F9F6F1;
  --color-black: #000000;
  --color-ink: #101010;
  --color-muted: #555555;

  /* === DARK-THEME SURFACES (Version C) === */
  --color-night: #0a1430;
  --color-abyss: #040814;
  --color-frost: #e8f6ff;
  --color-haze:  #9fb3c8;

  /* kiwi — base: #14B8C4 */
  --color-kiwi-100: #e3f6f8;
  --color-kiwi-200: #c4edf0;
  --color-kiwi-300: #95dfe4;
  --color-kiwi-400: #5bcdd6;
  --color-kiwi-500: #14B8C4;
  --color-kiwi-600: #119ca7;
  --color-kiwi-700: #0e7d85;
  --color-kiwi-800: #0a5c62;
  --color-kiwi-900: #063b3f;

  /* grape — base: #A961BC */
  --color-grape-100: #f5ecf7;
  --color-grape-200: #ead8ee;
  --color-grape-300: #d8b8e1;
  --color-grape-400: #c390d0;
  --color-grape-500: #A961BC;
  --color-grape-600: #9052a0;
  --color-grape-700: #734280;
  --color-grape-800: #55315e;
  --color-grape-900: #361f3c;

  /* === TYPE SCALE === */
  --text-80: 80px; --text-72: 72px; --text-64: 64px; --text-56: 56px;
  --text-48: 48px; --text-32: 32px; --text-28: 28px; --text-24: 24px;
  --text-21: 21px; --text-17: 17px; --text-14: 14px; --text-12: 12px;

  /* === LINE HEIGHTS === */
  --leading-tight: 1.1; --leading-snug: 1.2; --leading-body: 1.45;

  /* === LETTER SPACING === */
  --tracking-tightest: -0.02em; --tracking-tighter: -0.016em;
  --tracking-tight: -0.012em; --tracking-normal: -0.01em; --tracking-label: 0.02em;

  /* === FONT WEIGHTS === */
  --font-weight-regular: 400; --font-weight-medium: 500; --font-weight-semibold: 600;

  /* === FONT FAMILIES === */
  --font-sans: "Inter", sans-serif;
  --font-mono: "JetBrains Mono", monospace;
  --font-serif: "Playfair Display", serif;
}

@layer base {
  a {
    @apply focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-offset-4 focus-visible:ring-offset-white focus-visible:ring-kiwi-600;
  }
  h1, h2, h3, h4, h5, h6 { font-family: var(--font-serif); }
  h1, h2, h3, h4, h5, h6, p { @apply text-pretty; }
}

/* === DISPLAY UTILITIES === */
@utility display-2xl {
  font-size: var(--text-32); letter-spacing: var(--tracking-tighter); line-height: 1.08;
  @media (min-width: 640px) { font-size: var(--text-56); line-height: var(--leading-tight); }
  @media (min-width: 1024px) { font-size: var(--text-80); }
}
@utility display-xl {
  font-size: var(--text-32); letter-spacing: var(--tracking-tightest); line-height: 0.9;
  @media (min-width: 640px) { font-size: var(--text-48); line-height: var(--leading-tight); }
  @media (min-width: 1024px) { font-size: var(--text-64); }
}
@utility display-lg {
  font-size: var(--text-32); letter-spacing: var(--tracking-tight); line-height: 1.16;
  @media (min-width: 640px) { font-size: var(--text-32); }
  @media (min-width: 1024px) { font-size: var(--text-48); line-height: var(--leading-snug); }
}
@utility display-md {
  font-size: var(--text-28); letter-spacing: var(--tracking-normal); line-height: 1.2;
  @media (min-width: 640px) { font-size: var(--text-32); line-height: var(--leading-snug); }
}

/* === HEADLINE UTILITIES === */
@utility headline-md {
  font-family: var(--font-sans); font-size: var(--text-21);
  font-weight: var(--font-weight-semibold); letter-spacing: var(--tracking-normal); line-height: 1.3;
  @media (min-width: 640px) { font-size: var(--text-21); line-height: var(--leading-snug); }
  @media (min-width: 1024px) { font-size: var(--text-24); }
}
@utility headline-sm {
  font-family: var(--font-sans); font-size: var(--text-17);
  font-weight: var(--font-weight-semibold); letter-spacing: var(--tracking-normal); line-height: 1.35;
  @media (min-width: 640px) { font-size: var(--text-21); }
  @media (min-width: 1024px) { font-size: var(--text-21); }
}

/* === BODY UTILITIES === */
@utility body-lg {
  font-family: var(--font-sans); font-size: var(--text-17);
  font-weight: var(--font-weight-regular); letter-spacing: var(--tracking-normal); line-height: 1.55;
  @media (min-width: 640px) { font-size: var(--text-21); }
  @media (min-width: 1024px) { font-size: var(--text-21); line-height: var(--leading-body); }
}
@utility body-md {
  font-family: var(--font-sans); font-size: var(--text-14);
  font-weight: var(--font-weight-regular); letter-spacing: var(--tracking-normal); line-height: 1.5;
  @media (min-width: 640px) { font-size: var(--text-17); }
  @media (min-width: 1024px) { font-size: var(--text-17); line-height: var(--leading-body); }
}
@utility body-sm {
  font-family: var(--font-sans); font-size: var(--text-14);
  font-weight: var(--font-weight-regular); letter-spacing: -0.003em; line-height: 20px;
}
@utility body-xs {
  font-family: var(--font-sans); font-size: var(--text-12);
  font-weight: var(--font-weight-regular); letter-spacing: var(--tracking-normal); line-height: 1.2;
}

/* === EYEBROW === */
@utility eyebrow {
  font-family: var(--font-mono); font-size: var(--text-14);
  letter-spacing: var(--tracking-normal); text-transform: uppercase;
  font-weight: var(--font-weight-medium); line-height: 1.2;
}

/* === FORM FIELD (shared by both themes; color set per theme via classes) === */
@utility field-base {
  width: 100%;
  font-family: var(--font-sans);
  font-size: var(--text-17);
  line-height: 1.4;
  padding: 0.75rem 1rem;
  border-width: 1px;
  border-style: solid;
  border-radius: 0;
  background: transparent;
  outline: none;
}
```

- [ ] **Step 2: Verify the build compiles the CSS**

Run: `npm run build`
Expected: build succeeds (Welcome.astro still present is fine for now). If `@utility`/`@theme` errors appear, confirm Tailwind 4 is installed and `@tailwindcss/vite` is in `astro.config.mjs` (it already is).

- [ ] **Step 3: Commit**

```bash
git add src/globals.css
git commit -m "feat: add styling-skill CSS system with project palette"
```

---

## Task 7: Layout — fonts + theme

**Files:**
- Modify: `src/layouts/Layout.astro`

- [ ] **Step 1: Replace `Layout.astro`**

```astro
---
import "../globals.css";
import type { Theme } from "../data/seminar";

interface Props { theme: Theme; }
const { theme } = Astro.props;
const bodyClass =
  theme === "dark"
    ? "antialiased font-sans text-frost bg-abyss"
    : "antialiased font-sans text-ink bg-white";
---

<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width" />
    <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
    <meta name="generator" content={Astro.generator} />
    <title>Future of Mining with AI | IIT Bombay</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:wght@600;700;800&family=JetBrains+Mono:wght@400;500&display=swap"
      rel="stylesheet"
    />

    <script src="https://unpkg.com/lenis@1.1.2/dist/lenis.min.js"></script>
  </head>
  <body class={bodyClass}>
    <slot />
    <script is:inline>
      window.addEventListener("DOMContentLoaded", () => {
        if (window.Lenis) {
          const lenis = new window.Lenis();
          function raf(t) { lenis.raf(t); requestAnimationFrame(raf); }
          requestAnimationFrame(raf);
        }
      });
    </script>
  </body>
</html>
```

- [ ] **Step 2: Verify build**

Run: `npm run build`
Expected: build succeeds. (Pages still render `Welcome` — replaced in Task 16.)

- [ ] **Step 3: Commit**

```bash
git add src/layouts/Layout.astro
git commit -m "feat: theme-aware layout with serif/sans/mono fonts"
```

---

## Task 8: Nav component

**Files:**
- Create: `src/components/Nav.astro`

- [ ] **Step 1: Create component**

```astro
---
import type { Theme } from "../data/seminar";
import { event } from "../data/seminar";
interface Props { theme: Theme; }
const { theme } = Astro.props;
const c = theme === "dark"
  ? { wrap: "bg-abyss/80 border-white/10", link: "text-frost/70 hover:text-kiwi-300",
      brand: "text-frost", btn: "bg-kiwi-400 text-abyss", pixel: "bg-abyss" }
  : { wrap: "bg-white/90 border-ink/8", link: "text-ink hover:text-kiwi-600",
      brand: "text-ink", btn: "bg-kiwi-300 text-ink", pixel: "bg-ink" };
const links = [
  { href: "#about", label: "About" },
  { href: "#speakers", label: "Speakers" },
  { href: "#details", label: "Details" },
  { href: "#register", label: "Register" },
];
---
<header class={`px-6 py-4 sticky top-0 z-20 backdrop-blur border-b ${c.wrap}`}>
  <div class="w-full max-w-[1312px] mx-auto flex items-center justify-between relative">
    <a class={`headline-sm ${c.brand}`} href="#top">{event.host.split(" · ")[1] ?? "IIT Bombay"}</a>
    <nav class="hidden md:flex gap-10 items-center absolute left-1/2 -translate-x-1/2">
      {links.map((l) => (
        <a class={`eyebrow py-2 ${c.link}`} href={l.href}>{l.label}</a>
      ))}
    </nav>
    <a
      class={`group text-sm font-mono uppercase rounded-[24px] hover:rounded-none flex items-center justify-center transition-all duration-300 ease-out hover:scale-102 active:scale-[0.98] relative hover:pl-8 px-4 py-2 ${c.btn}`}
      href="#register"
    >
      <span class={`w-2 h-2 absolute left-4 opacity-0 transition-all duration-300 ease-out group-hover:opacity-100 ${c.pixel}`}></span>
      Reserve Seat
    </a>
  </div>
</header>
```

- [ ] **Step 2: Type-check + build**

Run: `npm run build`
Expected: success.

- [ ] **Step 3: Commit**

```bash
git add src/components/Nav.astro
git commit -m "feat: add theme-aware Nav component"
```

---

## Task 9: Hero component

**Files:**
- Create: `src/components/Hero.astro`

- [ ] **Step 1: Create component** (compact countdown strip is server-rendered then hydrated by the script in Task 12's shared countdown init — here it just renders placeholder spans with data attributes)

```astro
---
import type { Theme } from "../data/seminar";
import { event } from "../data/seminar";
interface Props { theme: Theme; }
const { theme } = Astro.props;
const c = theme === "dark"
  ? {
      section: "bg-abyss text-frost",
      bg: "bg-[url('/images/hero_bg.png')] bg-cover bg-center opacity-40",
      grid: "[background-image:linear-gradient(rgba(34,211,238,.06)_1px,transparent_1px),linear-gradient(90deg,rgba(34,211,238,.06)_1px,transparent_1px)] [background-size:32px_32px]",
      eyebrow: "text-kiwi-300", sub: "text-haze",
      btn: "bg-kiwi-400 text-abyss", pixel: "bg-abyss",
      chip: "border border-kiwi-400/50 text-kiwi-300", strip: "text-frost",
    }
  : {
      section: "bg-beige text-ink",
      bg: "hidden", grid: "hidden",
      eyebrow: "text-muted", sub: "text-muted",
      btn: "bg-kiwi-300 text-ink", pixel: "bg-ink",
      chip: "border border-ink/20 text-ink", strip: "text-ink",
    };
---
<section id="top" class={`relative px-6 py-24 sm:py-32 overflow-hidden ${c.section}`}>
  <div class={`absolute inset-0 ${c.bg}`} aria-hidden="true"></div>
  <div class={`absolute inset-0 ${c.grid}`} aria-hidden="true"></div>
  <div class="relative max-w-[1312px] mx-auto flex flex-col gap-6 items-start">
    <p class={`eyebrow ${c.eyebrow}`}>{event.eyebrow}</p>
    <h1 class="display-2xl max-w-[960px]">{event.title}</h1>
    <p class={`body-lg max-w-prose ${c.sub}`}>
      Mineral mining, reimagined through artificial intelligence — a one-day seminar at IIT Bombay.
    </p>
    <div class="flex flex-wrap items-center gap-3">
      <span class={`eyebrow px-4 py-2 ${c.chip}`}>{event.dateLabel}</span>
      <span class={`eyebrow px-4 py-2 ${c.chip}`}>{event.venue.split(" — ")[0]}</span>
    </div>
    <div class="w-full sm:w-auto">
      <a
        class={`group text-sm font-mono uppercase rounded-[24px] hover:rounded-none flex items-center justify-center transition-all duration-300 ease-out hover:scale-102 active:scale-[0.98] relative hover:pl-8 px-6 py-3 w-full sm:w-auto min-h-11 ${c.btn}`}
        href="#register"
      >
        <span class={`w-2 h-2 absolute left-4 opacity-0 transition-all duration-300 ease-out group-hover:opacity-100 ${c.pixel}`}></span>
        Reserve Your Seat
      </a>
    </div>
    <div class={`mt-4 flex gap-6 font-mono ${c.strip}`} data-countdown>
      {["days","hours","minutes","seconds"].map((u) => (
        <div class="flex flex-col">
          <span class="display-md" data-cd={u}>--</span>
          <span class="eyebrow opacity-60">{u}</span>
        </div>
      ))}
    </div>
  </div>
</section>
```

- [ ] **Step 2: Build**

Run: `npm run build`
Expected: success.

- [ ] **Step 3: Commit**

```bash
git add src/components/Hero.astro
git commit -m "feat: add theme-aware Hero with countdown strip"
```

---

## Task 10: About component

**Files:**
- Create: `src/components/About.astro`

- [ ] **Step 1: Create component**

```astro
---
import type { Theme } from "../data/seminar";
import { about } from "../data/seminar";
interface Props { theme: Theme; }
const { theme } = Astro.props;
const c = theme === "dark"
  ? { section: "bg-night text-frost", sub: "text-haze", dot: "bg-kiwi-400", li: "text-haze", eyebrow: "text-kiwi-300" }
  : { section: "bg-white text-ink", sub: "text-muted", dot: "bg-muted", li: "text-muted", eyebrow: "text-muted" };
---
<section id="about" class={`px-6 py-20 sm:py-32 ${c.section}`}>
  <div class="max-w-[960px] mx-auto flex flex-col gap-10 sm:gap-12">
    <div class="flex flex-col gap-4 sm:gap-6">
      <p class={`eyebrow ${c.eyebrow}`}>About the Seminar</p>
      <h2 class="display-xl max-w-[840px]">Why AI, why mining, why now</h2>
    </div>
    <div class="flex flex-col gap-6">
      {about.paragraphs.map((p) => (
        <p class={`body-lg ${c.sub}`}>{p}</p>
      ))}
    </div>
    <div class="flex flex-col gap-4">
      <p class="headline-md">Who should attend</p>
      <ul class="flex flex-col gap-2">
        {about.audience.map((a) => (
          <li class="flex gap-3">
            <span class={`shrink-0 mt-2 size-1.5 ${c.dot}`}></span>
            <span class={`body-md ${c.li}`}>{a}</span>
          </li>
        ))}
      </ul>
    </div>
  </div>
</section>
```

- [ ] **Step 2: Build**

Run: `npm run build`
Expected: success.

- [ ] **Step 3: Commit**

```bash
git add src/components/About.astro
git commit -m "feat: add theme-aware About component"
```

---

## Task 11: Speakers component

**Files:**
- Create: `src/components/Speakers.astro`

- [ ] **Step 1: Create component**

```astro
---
import type { Theme } from "../data/seminar";
import { speakers } from "../data/seminar";
interface Props { theme: Theme; }
const { theme } = Astro.props;
const c = theme === "dark"
  ? { section: "bg-abyss text-frost", card: "bg-white/5", sub: "text-haze", eyebrow: "text-kiwi-300", ring: "ring-1 ring-kiwi-400/30" }
  : { section: "bg-white text-ink", card: "bg-beige", sub: "text-muted", eyebrow: "text-muted", ring: "" };
---
<section id="speakers" class={`px-6 py-20 sm:py-32 ${c.section}`}>
  <div class="max-w-[1312px] mx-auto flex flex-col items-center gap-10 sm:gap-12 lg:gap-16">
    <div class="flex flex-col sm:items-center sm:text-center gap-4 sm:gap-6">
      <p class={`eyebrow ${c.eyebrow}`}>Speakers</p>
      <h2 class="display-xl max-w-[840px]">Voices shaping AI in mining</h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8 w-full">
      {speakers.map((s) => (
        <article class={`p-5 sm:p-6 lg:p-8 flex flex-col gap-4 sm:gap-5 ${c.card}`}>
          <img
            src={s.image}
            alt={s.name}
            loading="lazy"
            class={`w-full aspect-[4/3] object-cover ${c.ring}`}
          />
          <div class="flex flex-col gap-2">
            <h3 class="headline-md">{s.name}</h3>
            <p class={`eyebrow ${c.eyebrow}`}>{s.title}</p>
            <p class={`body-md ${c.sub}`}>{s.bio}</p>
          </div>
        </article>
      ))}
    </div>
  </div>
</section>
```

- [ ] **Step 2: Build**

Run: `npm run build`
Expected: success.

- [ ] **Step 3: Commit**

```bash
git add src/components/Speakers.astro
git commit -m "feat: add theme-aware Speakers component"
```

---

## Task 12: Countdown band component + shared timer script

**Files:**
- Create: `src/components/Countdown.astro`

- [ ] **Step 1: Create component** (this component owns the single client script that updates BOTH its own digits and the Hero strip via `[data-cd]`)

```astro
---
import type { Theme } from "../data/seminar";
import { event } from "../data/seminar";
interface Props { theme: Theme; }
const { theme } = Astro.props;
const c = theme === "dark"
  ? { section: "bg-abyss text-frost", glow: "bg-[radial-gradient(circle_at_50%_30%,rgba(20,184,196,.18),transparent_60%)]",
      box: "border border-kiwi-400/30 bg-white/5", num: "text-kiwi-300", label: "text-haze", eyebrow: "text-kiwi-300" }
  : { section: "bg-ink text-white", glow: "hidden",
      box: "border border-white/10 bg-white/5", num: "text-white", label: "text-white/50", eyebrow: "text-white/60" };
---
<section class={`relative px-6 py-20 sm:py-32 overflow-hidden ${c.section}`}>
  <div class={`absolute inset-0 ${c.glow}`} aria-hidden="true"></div>
  <div class="relative max-w-[1312px] mx-auto flex flex-col items-center text-center gap-8 sm:gap-12">
    <div class="flex flex-col gap-4 sm:gap-6 sm:items-center">
      <p class={`eyebrow ${c.eyebrow}`}>Countdown</p>
      <h2 class="display-xl max-w-[720px]">Seats close when the timer hits zero</h2>
      <p class={`body-lg ${c.label}`}>{event.dateLabel}</p>
    </div>
    <div class="grid grid-cols-4 gap-3 sm:gap-6 w-full max-w-[720px]" data-countdown>
      {["days","hours","minutes","seconds"].map((u) => (
        <div class={`flex flex-col gap-2 py-6 sm:py-8 ${c.box}`}>
          <span class={`font-mono display-lg ${c.num}`} data-cd={u}>--</span>
          <span class={`eyebrow ${c.label}`}>{u}</span>
        </div>
      ))}
    </div>
  </div>
</section>

<script is:inline define:vars={{ target: event.targetUtcMs }}>
  (function () {
    function pad(n) { return String(n).padStart(2, "0"); }
    function tick() {
      const diff = target - Date.now();
      let d = 0, h = 0, m = 0, s = 0;
      if (diff > 0) {
        const t = Math.floor(diff / 1000);
        d = Math.floor(t / 86400);
        h = Math.floor((t % 86400) / 3600);
        m = Math.floor((t % 3600) / 60);
        s = t % 60;
      }
      const v = { days: pad(d), hours: pad(h), minutes: pad(m), seconds: pad(s) };
      document.querySelectorAll("[data-countdown]").forEach((root) => {
        Object.keys(v).forEach((k) => {
          const el = root.querySelector('[data-cd="' + k + '"]');
          if (el) el.textContent = v[k];
        });
      });
    }
    tick();
    setInterval(tick, 1000);
  })();
</script>
```

- [ ] **Step 2: Build**

Run: `npm run build`
Expected: success.

- [ ] **Step 3: Commit**

```bash
git add src/components/Countdown.astro
git commit -m "feat: add countdown band with live timer driving hero + band"
```

---

## Task 13: Details component

**Files:**
- Create: `src/components/Details.astro`

- [ ] **Step 1: Create component**

```astro
---
import type { Theme } from "../data/seminar";
import { event, agenda, included } from "../data/seminar";
interface Props { theme: Theme; }
const { theme } = Astro.props;
const c = theme === "dark"
  ? { section: "bg-night text-frost", sub: "text-haze", line: "border-white/10", dot: "bg-kiwi-400", eyebrow: "text-kiwi-300", card: "bg-white/5" }
  : { section: "bg-beige text-ink", sub: "text-muted", line: "border-ink/10", dot: "bg-muted", eyebrow: "text-muted", card: "bg-white" };
---
<section id="details" class={`px-6 py-20 sm:py-32 ${c.section}`}>
  <div class="max-w-[1312px] mx-auto grid grid-cols-1 md:grid-cols-2 gap-12">
    <div class="flex flex-col gap-6 items-start">
      <p class={`eyebrow ${c.eyebrow}`}>Seminar Details</p>
      <h2 class="display-lg">Everything you need to know</h2>
      <div class="flex flex-col gap-4">
        <div class="flex flex-col gap-1">
          <p class="headline-sm">Date &amp; Time</p>
          <p class={`body-md ${c.sub}`}>{event.dateLabel}</p>
        </div>
        <div class="flex flex-col gap-1">
          <p class="headline-sm">Venue</p>
          <p class={`body-md ${c.sub}`}>{event.venue}</p>
        </div>
        <div class="flex flex-col gap-1">
          <p class="headline-sm">Fees</p>
          <p class={`body-md ${c.sub}`}>{event.feeNote}</p>
        </div>
      </div>
      <div class="flex flex-col gap-2">
        <p class="headline-sm">What's included</p>
        <ul class="flex flex-col gap-2">
          {included.map((i) => (
            <li class="flex gap-3">
              <span class={`shrink-0 mt-2 size-1.5 ${c.dot}`}></span>
              <span class={`body-md ${c.sub}`}>{i}</span>
            </li>
          ))}
        </ul>
      </div>
    </div>
    <div class={`flex flex-col p-5 sm:p-6 lg:p-8 ${c.card}`}>
      <p class="headline-md mb-4">Agenda</p>
      <ol class="flex flex-col">
        {agenda.map((a, idx) => (
          <li class={`flex gap-4 py-4 ${idx > 0 ? `border-t ${c.line}` : ""}`}>
            <span class={`eyebrow ${c.eyebrow} shrink-0 w-20`}>{a.time}</span>
            <div class="flex flex-col gap-1">
              <p class="headline-sm">{a.title}</p>
              <p class={`body-sm ${c.sub}`}>{a.detail}</p>
            </div>
          </li>
        ))}
      </ol>
    </div>
  </div>
</section>
```

- [ ] **Step 2: Build**

Run: `npm run build`
Expected: success.

- [ ] **Step 3: Commit**

```bash
git add src/components/Details.astro
git commit -m "feat: add theme-aware Details component"
```

---

## Task 14: RegisterForm component

**Files:**
- Create: `src/components/RegisterForm.astro`

- [ ] **Step 1: Create component** (custom fields, hidden-iframe Google POST, client validation reusing `validateRegistration`)

```astro
---
import type { Theme } from "../data/seminar";
import { googleForm } from "../data/seminar";
import { COUNTRIES } from "../lib/countries";
interface Props { theme: Theme; }
const { theme } = Astro.props;
const c = theme === "dark"
  ? { section: "bg-abyss text-frost", sub: "text-haze", eyebrow: "text-kiwi-300",
      field: "field-base border-white/20 text-frost placeholder:text-haze/60 focus:border-kiwi-400",
      label: "text-frost", btn: "bg-kiwi-400 text-abyss", pixel: "bg-abyss",
      err: "text-grape-300", ok: "bg-white/5 border border-kiwi-400/40" }
  : { section: "bg-white text-ink", sub: "text-muted", eyebrow: "text-muted",
      field: "field-base border-ink/20 text-ink placeholder:text-muted/60 focus:border-kiwi-600",
      label: "text-ink", btn: "bg-kiwi-300 text-ink", pixel: "bg-ink",
      err: "text-grape-700", ok: "bg-beige border border-ink/10" };
---
<section id="register" class={`px-6 py-20 sm:py-32 ${c.section}`}>
  <div class="max-w-[720px] mx-auto flex flex-col gap-10">
    <div class="flex flex-col gap-4 sm:gap-6">
      <p class={`eyebrow ${c.eyebrow}`}>Register</p>
      <h2 class="display-xl">Reserve your seat</h2>
      <p class={`body-lg ${c.sub}`}>International attendees welcome. We'll confirm your spot by email.</p>
    </div>

    <form id="reg-form" class="flex flex-col gap-5" novalidate
      action={googleForm.action} method="POST" target="hidden_gform">
      <div class="flex flex-col gap-2">
        <label class={`eyebrow ${c.label}`} for="fullName">Full name</label>
        <input class={c.field} id="fullName" name={googleForm.fields.fullName} type="text" autocomplete="name" />
        <p class={`body-xs ${c.err}`} data-err="fullName"></p>
      </div>
      <div class="flex flex-col gap-2">
        <label class={`eyebrow ${c.label}`} for="email">Email</label>
        <input class={c.field} id="email" name={googleForm.fields.email} type="email" autocomplete="email" />
        <p class={`body-xs ${c.err}`} data-err="email"></p>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div class="flex flex-col gap-2">
          <label class={`eyebrow ${c.label}`} for="country">Country</label>
          <select class={c.field} id="country" name={googleForm.fields.country}>
            <option value="">Select country</option>
            {COUNTRIES.map((co) => (
              <option value={co.name} data-dial={co.dial}>{co.name}</option>
            ))}
          </select>
          <p class={`body-xs ${c.err}`} data-err="country"></p>
        </div>
        <div class="flex flex-col gap-2">
          <label class={`eyebrow ${c.label}`} for="phone">Phone</label>
          <div class="flex gap-2">
            <span class={`field-base !w-auto ${theme === "dark" ? "border-white/20 text-haze" : "border-ink/20 text-muted"}`} data-dial-code>+--</span>
            <input class={c.field} id="phone" name={googleForm.fields.phone} type="tel" inputmode="tel" autocomplete="tel" />
          </div>
          <p class={`body-xs ${c.err}`} data-err="phone"></p>
        </div>
      </div>
      <div class="flex flex-col gap-2">
        <label class={`eyebrow ${c.label}`} for="organization">Organization</label>
        <input class={c.field} id="organization" name={googleForm.fields.organization} type="text" autocomplete="organization" />
        <p class={`body-xs ${c.err}`} data-err="organization"></p>
      </div>
      <div class="flex flex-col gap-2">
        <label class={`eyebrow ${c.label}`} for="jobTitle">Job title</label>
        <input class={c.field} id="jobTitle" name={googleForm.fields.jobTitle} type="text" autocomplete="organization-title" />
        <p class={`body-xs ${c.err}`} data-err="jobTitle"></p>
      </div>

      <button type="submit"
        class={`group text-sm font-mono uppercase rounded-[24px] hover:rounded-none flex items-center justify-center transition-all duration-300 ease-out hover:scale-102 active:scale-[0.98] relative hover:pl-8 px-6 py-3 w-full sm:w-auto min-h-11 disabled:opacity-60 ${c.btn}`}>
        <span class={`w-2 h-2 absolute left-4 opacity-0 transition-all duration-300 ease-out group-hover:opacity-100 ${c.pixel}`}></span>
        <span data-btn-label>Submit Registration</span>
      </button>

      <div class={`hidden p-5 sm:p-6 ${c.ok}`} data-success>
        <p class="headline-sm">You're registered.</p>
        <p class={`body-md ${c.sub}`}>Thanks — we've recorded your details and will email confirmation.</p>
      </div>
      <p class={`hidden body-sm ${c.err}`} data-fail>Something went wrong sending your registration. Please try again.</p>
    </form>
  </div>

  <iframe name="hidden_gform" title="hidden" style="display:none" aria-hidden="true"></iframe>
</section>

<script>
  import { validateRegistration } from "../lib/validateForm";

  const form = document.getElementById("reg-form") as HTMLFormElement | null;
  if (form) {
    const get = (id: string) => (form.querySelector("#" + id) as HTMLInputElement | HTMLSelectElement);
    const setErr = (k: string, msg: string) => {
      const p = form.querySelector(`[data-err="${k}"]`);
      if (p) p.textContent = msg || "";
    };
    const country = form.querySelector("#country") as HTMLSelectElement;
    const dialEl = form.querySelector("[data-dial-code]") as HTMLElement;
    country.addEventListener("change", () => {
      const opt = country.selectedOptions[0];
      dialEl.textContent = (opt && opt.getAttribute("data-dial")) || "+--";
    });

    let submitting = false;
    form.addEventListener("submit", (e) => {
      const data = {
        fullName: (get("fullName") as HTMLInputElement).value,
        email: (get("email") as HTMLInputElement).value,
        country: (get("country") as HTMLSelectElement).value,
        phone: (get("phone") as HTMLInputElement).value,
        organization: (get("organization") as HTMLInputElement).value,
        jobTitle: (get("jobTitle") as HTMLInputElement).value,
      };
      const { valid, errors } = validateRegistration(data);
      ["fullName","email","country","phone","organization","jobTitle"]
        .forEach((k) => setErr(k, (errors as Record<string,string>)[k] || ""));
      if (!valid) { e.preventDefault(); return; }
      if (submitting) { e.preventDefault(); return; }

      submitting = true;
      const btn = form.querySelector("[data-btn-label]");
      if (btn) btn.textContent = "Submitting…";
      const iframe = document.querySelector('iframe[name="hidden_gform"]') as HTMLIFrameElement;
      const done = () => {
        form.querySelector("[data-success]")?.classList.remove("hidden");
        form.querySelectorAll("input,select,button").forEach((el) => ((el as HTMLInputElement).disabled = true));
        clearTimeout(failTimer);
      };
      iframe.addEventListener("load", done, { once: true });
      const failTimer = setTimeout(() => {
        form.querySelector("[data-fail]")?.classList.remove("hidden");
        submitting = false;
        if (btn) btn.textContent = "Submit Registration";
      }, 12000);
      // native POST to googleForm.action with target=hidden_gform proceeds
    });
  }
</script>
```

- [ ] **Step 2: Build**

Run: `npm run build`
Expected: success (the `<script>` is bundled by Astro; `validateForm` import resolves).

- [ ] **Step 3: Commit**

```bash
git add src/components/RegisterForm.astro
git commit -m "feat: add registration form with validation + Google POST"
```

---

## Task 15: Footer component

**Files:**
- Create: `src/components/Footer.astro`

- [ ] **Step 1: Create component**

```astro
---
import type { Theme } from "../data/seminar";
import { event } from "../data/seminar";
interface Props { theme: Theme; }
const { theme } = Astro.props;
const c = theme === "dark"
  ? { f: "bg-night text-frost", link: "opacity-70 hover:opacity-100" }
  : { f: "bg-ink text-white", link: "opacity-70 hover:opacity-100" };
const links = [
  { href: "#about", label: "About" },
  { href: "#speakers", label: "Speakers" },
  { href: "#details", label: "Details" },
  { href: "#register", label: "Register" },
];
---
<footer class={`px-6 pt-20 pb-6 mt-auto ${c.f}`}>
  <div class="w-full max-w-[1312px] mx-auto flex flex-col gap-6 md:flex-row md:justify-between md:items-center">
    <div class="flex flex-col gap-1">
      <p class="headline-sm">{event.host}</p>
      <p class="body-sm opacity-70">{event.contactEmail}</p>
    </div>
    <div class="flex flex-wrap items-center gap-6 md:gap-8">
      {links.map((l) => (
        <a class={`text-sm uppercase tracking-wide font-mono ${c.link}`} href={l.href}>{l.label}</a>
      ))}
    </div>
  </div>
  <p class="w-full max-w-[1312px] mx-auto body-xs opacity-50 mt-10">
    © 2026 IIT Bombay · The Future of Mining with AI
  </p>
</footer>
```

- [ ] **Step 2: Build**

Run: `npm run build`
Expected: success.

- [ ] **Step 3: Commit**

```bash
git add src/components/Footer.astro
git commit -m "feat: add theme-aware Footer component"
```

---

## Task 16: Route pages (Version B `/` and Version C `/dark`)

**Files:**
- Modify: `src/pages/index.astro`
- Create: `src/pages/dark.astro`
- Delete: `src/components/Welcome.astro`

- [ ] **Step 1: Replace `src/pages/index.astro` (Version B — light)**

```astro
---
import Layout from "../layouts/Layout.astro";
import Nav from "../components/Nav.astro";
import Hero from "../components/Hero.astro";
import About from "../components/About.astro";
import Speakers from "../components/Speakers.astro";
import Countdown from "../components/Countdown.astro";
import Details from "../components/Details.astro";
import RegisterForm from "../components/RegisterForm.astro";
import Footer from "../components/Footer.astro";
const theme = "light" as const;
---
<Layout theme={theme}>
  <Nav theme={theme} />
  <Hero theme={theme} />
  <About theme={theme} />
  <Speakers theme={theme} />
  <Countdown theme={theme} />
  <Details theme={theme} />
  <RegisterForm theme={theme} />
  <Footer theme={theme} />
</Layout>
```

- [ ] **Step 2: Create `src/pages/dark.astro` (Version C — dark)**

Identical to Step 1 but `const theme = "dark" as const;`:
```astro
---
import Layout from "../layouts/Layout.astro";
import Nav from "../components/Nav.astro";
import Hero from "../components/Hero.astro";
import About from "../components/About.astro";
import Speakers from "../components/Speakers.astro";
import Countdown from "../components/Countdown.astro";
import Details from "../components/Details.astro";
import RegisterForm from "../components/RegisterForm.astro";
import Footer from "../components/Footer.astro";
const theme = "dark" as const;
---
<Layout theme={theme}>
  <Nav theme={theme} />
  <Hero theme={theme} />
  <About theme={theme} />
  <Speakers theme={theme} />
  <Countdown theme={theme} />
  <Details theme={theme} />
  <RegisterForm theme={theme} />
  <Footer theme={theme} />
</Layout>
```

- [ ] **Step 3: Delete unused starter files**

```bash
rm src/components/Welcome.astro src/assets/astro.svg src/assets/background.svg
```

- [ ] **Step 4: Build + run tests**

Run: `npm run build && npm test`
Expected: build succeeds, both routes (`/index.html`, `/dark/index.html`) emitted in `dist/`; all Vitest tests pass.

- [ ] **Step 5: Commit**

```bash
git add src/pages/index.astro src/pages/dark.astro
git commit -m "feat: wire light (/) and dark (/dark) route versions"
```

---

## Task 17: Google Form setup guide

**Files:**
- Create: `GOOGLE_FORM_SETUP.md`

- [ ] **Step 1: Create the guide**

```markdown
# Connecting the Registration Form to Google

The site form posts directly into a Google Form (which auto-saves to its linked
Google Sheet). One-time setup:

1. Create a Google Form with these questions, all "Short answer" (Country can be
   "Short answer" too):
   - Full name
   - Email
   - Country
   - Phone
   - Organization
   - Job title
2. Click the three-dot menu → **Get pre-filled link**. Fill each field with the
   field name (e.g. type "Full name" in the Full name box), then **Get link**.
3. In the generated link, each field looks like `entry.123456789=Full+name`.
   Copy each `entry.NNNNNNN` number.
4. Open `src/data/seminar.ts` and replace, in the `googleForm` object:
   - `action`: `https://docs.google.com/forms/d/e/<YOUR_FORM_ID>/formResponse`
     (form ID is in the form's share/edit URL between `/d/e/` and `/viewform`)
   - each `entry.PLACEHOLDER_*` with the real `entry.NNNNNNN` value
5. Rebuild/redeploy. Submit a test registration and confirm a row appears in the
   Google Form's **Responses → Sheet**.

No server is required; submission uses a hidden iframe so the page does not
navigate away.
```

- [ ] **Step 2: Commit**

```bash
git add GOOGLE_FORM_SETUP.md
git commit -m "docs: add Google Form wiring guide"
```

---

## Task 18: Full verification pass

**Files:** none (verification only)

- [ ] **Step 1: Run the test suite**

Run: `npm test`
Expected: all countdown + validation tests PASS.

- [ ] **Step 2: Production build**

Run: `npm run build`
Expected: success; `dist/index.html` and `dist/dark/index.html` exist.

- [ ] **Step 3: Manual browser verification**

Run: `npm run dev`, then in a browser check **both** `http://localhost:4321/` and `http://localhost:4321/dark` at viewport widths ~375px, ~768px, ~1280px:
- [ ] Typography uses styling-skill utilities (serif headings, mono eyebrows); no raw `text-[..]`/arbitrary spacing in rendered markup.
- [ ] Section rhythm matches spec order: Nav → Hero → About → Speakers → Countdown → Details → Register → Footer.
- [ ] Light (`/`) is the editorial B look; dark (`/dark`) shows hero image, grid texture, neon glows (C look).
- [ ] Countdown digits in both Hero strip and Countdown band tick every second and show time remaining to 21 May 2026 12:00 IST.
- [ ] Form: submitting empty shows per-field errors; invalid email/short phone blocked; selecting a country updates the dial-code prefix.
- [ ] Form submit with placeholder Google action: with valid input the page does NOT navigate (hidden iframe); success panel appears on iframe load (full end-to-end capture is verified by the client after real `entry` IDs are pasted — documented as expected).
- [ ] Speaker images load (`speaker_1.png`, `speaker_2.png`); hero background loads on `/dark`.

- [ ] **Step 4: Commit any fixes discovered**

```bash
git add -A
git commit -m "fix: address issues found in verification pass"
```
(If no issues, skip this commit.)

---

## Self-Review

**Spec coverage:** Two routes B/C (T16) · styling-skill tokens in CSS (T6) + used in every component (T8–15) · shared content module (T5) · countdown to 2026-05-21 12:00 IST (T2, T12) · speakers with Asim Tewari featured + placeholder speaker on stock images (T5, T11) · international form fields name/email/country/phone+dialcode/org/title (T4, T14) · hidden-iframe Google POST + setup guide (T14, T17) · validation (T3, T14) · fonts serif/sans/mono (T6, T7) · delete starter files (T16) · build + browser verification (T18). All spec sections mapped.

**Placeholder scan:** Content `PLACEHOLDER`s in `seminar.ts` are intentional client-fill values explicitly called out in the spec's "Open placeholders" — not plan gaps. No "TBD/implement later" in steps; every code step has full code.

**Type consistency:** `Theme` defined in `seminar.ts` (T5), imported everywhere. `getCountdown(targetMs, nowMs)` signature consistent (T2) with `event.targetUtcMs` (T5) used by Countdown script (T12). `validateRegistration(RegistrationInput)` (T3) matches the object built in RegisterForm (T14) and `googleForm.fields` keys (T5). Country `data-dial` attribute set in T14 matches `COUNTRIES[].dial` (T4).

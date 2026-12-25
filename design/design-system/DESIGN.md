---
name: "Sekolah Pascasarjana Poliban"
description: "Formal, authoritative academic portal design system for Sekolah Pascasarjana Politeknik Negeri Banjarmasin with deep navy, crisp white, soft gray, and subtle gold accents."
---

## Overview

This design system defines the public institutional web portal for **Sekolah Pascasarjana Politeknik Negeri Banjarmasin (Poliban)**. It projects academic authority, institutional credibility, and administrative clarity for prospective graduate students (S2 & S3), faculty, researchers, and industry partners.

The aesthetic follows a **Corporate / Modern Editorial** direction: generous whitespace, disciplined 12-column grid alignment, crisp typographic hierarchy pairing authoritative serif headlines with humanist sans-serif body copy, and restrained hairline gold accents that frame key institutional moments without visual clutter.

## Colors

The palette is anchored in deep institutional navy (`#000E24` and `#0F2440`), balanced by pure white content cards (`#FFFFFF`) on soft neutral-gray grounds (`#FBF9FB` and `#F5F3F6`). A restrained muted gold (`#C59B27`) serves strictly as a hairline accent, divider, and ceremonial highlight.

- **Primary:** Deep institutional navy for headers, primary actions, and authoritative hero framing.
- **Surface:** Crisp white and soft cool-gray tiers for clear reading hierarchy without heavy shadows.
- **Gold Accent:** Thin, understated gold (`#C59B27`) for academic crest rules, active indicators, and subtle card borders.
- **Seminar Status:** Semantic status pairs exclusively for the seminar schedule badges (*Akan datang*, *Sedang berlangsung*, *Selesai*).

```yaml
colors:
  gold-accent: "#C59B27"
  gold-soft: "#F7F1E1"
  status-upcoming: "#000E24"
  status-upcoming-bg: "#D5E3FF"
  status-ongoing: "#14532D"
  status-ongoing-bg: "#DCFCE7"
  status-completed: "#1B1B1E"
  status-completed-bg: "#E4E2E5"
  light:
    primary: "#000E24"
    on-primary: "#FFFFFF"
    primary-container: "#0F2440"
    on-primary-container: "#D5E3FF"
    secondary: "#585F6C"
    on-secondary: "#FFFFFF"
    secondary-container: "#DCE2F3"
    on-secondary-container: "#1D314D"
    tertiary: "#7A5731"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#FFEEE0"
    on-tertiary-container: "#462A08"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#FBF9FB"
    on-background: "#1B1B1E"
    surface: "#FBF9FB"
    surface-dim: "#DBD9DC"
    surface-bright: "#FFFFFF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F5F3F6"
    surface-container: "#EFEDF0"
    surface-container-high: "#E9E7EA"
    surface-container-highest: "#E4E2E5"
    on-surface: "#1B1B1E"
    surface-variant: "#E1E2EA"
    on-surface-variant: "#44474D"
    outline: "#74777E"
    outline-variant: "#C4C6CE"
    inverse-surface: "#303033"
    inverse-on-surface: "#F2F0F3"
    inverse-primary: "#B4C7EB"
    shadow: "#000000"
    scrim: "#000000"
  dark:
    primary: "#B4C7EB"
    on-primary: "#1D314D"
    primary-container: "#0F2440"
    on-primary-container: "#D5E3FF"
    secondary: "#C0C7D6"
    on-secondary: "#2A313D"
    secondary-container: "#404754"
    on-secondary-container: "#DCE2F3"
    tertiary: "#ECBE90"
    on-tertiary: "#462A08"
    tertiary-container: "#371E00"
    on-tertiary-container: "#FFDCBB"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#121315"
    on-background: "#E4E2E5"
    surface: "#121315"
    surface-dim: "#121315"
    surface-bright: "#39393B"
    surface-container-lowest: "#0D0E10"
    surface-container-low: "#1B1B1E"
    surface-container: "#1F1F22"
    surface-container-high: "#292A2C"
    surface-container-highest: "#343537"
    on-surface: "#E4E2E5"
    surface-variant: "#44474D"
    on-surface-variant: "#C4C6CE"
    outline: "#8E9098"
    outline-variant: "#44474D"
    inverse-surface: "#E4E2E5"
    inverse-on-surface: "#303033"
    inverse-primary: "#4C5F7E"
    shadow: "#000000"
    scrim: "#000000"
```

## Typography

A classic editorial-academic pairing: **PT Serif** gives institutional gravitas to display titles and section headings, while **PT Sans** ensures crisp, high-legibility reading across program descriptions, seminar schedules, and mobile viewports. **Source Code Pro** is reserved for tabular dates, accreditation codes, and reference numbers.

```yaml
typography:
  display-lg:
    fontFamily: "PT Serif"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "PT Serif"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "PT Serif"
    fontSize: 34px
    fontWeight: 700
    lineHeight: 42px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "PT Serif"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: 0px
  headline-md:
    fontFamily: "PT Serif"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: 0px
  title-lg:
    fontFamily: "PT Sans"
    fontSize: 20px
    fontWeight: 700
    lineHeight: 28px
    letterSpacing: 0px
  title-md:
    fontFamily: "PT Sans"
    fontSize: 16px
    fontWeight: 700
    lineHeight: 24px
    letterSpacing: 0.1px
  body-lg:
    fontFamily: "PT Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "PT Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0.1px
  label-lg:
    fontFamily: "PT Sans"
    fontSize: 14px
    fontWeight: 700
    lineHeight: 20px
    letterSpacing: 0.2px
  label-md:
    fontFamily: "PT Sans"
    fontSize: 12px
    fontWeight: 700
    lineHeight: 16px
    letterSpacing: 0.4px
  mono-sm:
    fontFamily: "Source Code Pro"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0.2px
```

## Layout & Spacing

The portal uses a **12-column Fixed-Max-Width Grid** (`max-w-7xl`, 1280px) on desktop (`1366px`) with `24px`–`32px` gutters, collapsing cleanly to a single-column **Fluid Grid** with `16px` page margins on mobile (`360px`). All spacing adheres to a strict `8px` base scale (with `4px` micro-steps).

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section-sm: 48px
  section-lg: 72px
  page-margin: 16px
```

## Elevation & Depth

Hierarchy relies on **Tonal Layering** and **Low-Contrast Outlines** (`1px` `outline-variant` borders) rather than heavy drop shadows. Elevated cards sit on `surface-container-lowest` (`#FFFFFF`) against `surface-container-low` (`#F5F3F6`) section bands, using subtle `1px` borders and thin `gold-accent` top or bottom rules for key institutional callouts.

## Shapes

Controlled, architectural corner radii convey institutional stability. Cards and containers use `8px` (`DEFAULT`), buttons and form controls use `6px` (`sm`), and status pills use `9999px` (`full`).

```yaml
rounded:
  none: 0px
  sm: 6px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  full: 9999px
```

## Motion & Micro-interaction

Motion is crisp, dignified, and understated. Interactive state transitions (button hover, tab switches, mobile drawer open/close) complete within `150ms–220ms` using `ease-out` deceleration. Nothing loops or bounces.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

- **Tone of voice:** Formal, dignified, informative, and welcoming in standard Indonesian (*Bahasa Indonesia baku*). Avoid casual slang or marketing hype.
- **Capitalisation:** Title Case for navigation items, program names, and section titles; Sentence case for descriptions, requirements, and body copy.
- **Terminology:** Consistently use *Program Studi*, *Jenjang S2 (Magister Terapan)*, *Jenjang S3 (Doktor Terapan)*, *Jadwal Seminar*, *Penerimaan Mahasiswa Baru*, and *Direktur Sekolah Pascasarjana*.
- **Dates & numbers:** Indonesian format (`14 Januari 2027`, `09.00 – 11.30 WITA`), with `tabular-nums` on all dates, times, and durations.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Tabs** → `@components/tabs.html` — `tabs-horizontal`, `tabs-with-icon`

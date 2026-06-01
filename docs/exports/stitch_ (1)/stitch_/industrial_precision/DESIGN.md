---
name: Industrial Precision
colors:
  surface: '#0e141c'
  surface-dim: '#0e141c'
  surface-bright: '#343a42'
  surface-container-lowest: '#090f16'
  surface-container-low: '#161c24'
  surface-container: '#1a2028'
  surface-container-high: '#242a33'
  surface-container-highest: '#2f353e'
  on-surface: '#dde3ee'
  on-surface-variant: '#d8c3ad'
  inverse-surface: '#dde3ee'
  inverse-on-surface: '#2b3139'
  outline: '#a08e7a'
  outline-variant: '#534434'
  surface-tint: '#ffb95f'
  primary: '#ffc174'
  on-primary: '#472a00'
  primary-container: '#f59e0b'
  on-primary-container: '#613b00'
  inverse-primary: '#855300'
  secondary: '#bcc7de'
  on-secondary: '#263143'
  secondary-container: '#3e495d'
  on-secondary-container: '#aeb9d0'
  tertiary: '#bfcde6'
  on-tertiary: '#233144'
  tertiary-container: '#a3b2ca'
  on-tertiary-container: '#374559'
  error: '#ffb4ab'
  on-error: '#690005'
  error-container: '#93000a'
  on-error-container: '#ffdad6'
  primary-fixed: '#ffddb8'
  primary-fixed-dim: '#ffb95f'
  on-primary-fixed: '#2a1700'
  on-primary-fixed-variant: '#653e00'
  secondary-fixed: '#d8e3fb'
  secondary-fixed-dim: '#bcc7de'
  on-secondary-fixed: '#111c2d'
  on-secondary-fixed-variant: '#3c475a'
  tertiary-fixed: '#d5e3fd'
  tertiary-fixed-dim: '#b9c7e0'
  on-tertiary-fixed: '#0d1c2f'
  on-tertiary-fixed-variant: '#3a485c'
  background: '#0e141c'
  on-background: '#dde3ee'
  surface-variant: '#2f353e'
typography:
  display-lg:
    fontFamily: Barlow Condensed
    fontSize: 48px
    fontWeight: '700'
    lineHeight: '1.1'
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Barlow Condensed
    fontSize: 32px
    fontWeight: '600'
    lineHeight: '1.2'
  headline-md:
    fontFamily: Barlow Condensed
    fontSize: 24px
    fontWeight: '600'
    lineHeight: '1.2'
  body-lg:
    fontFamily: Inter
    fontSize: 18px
    fontWeight: '400'
    lineHeight: '1.6'
  body-md:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: '1.5'
  label-mono:
    fontFamily: JetBrains Mono
    fontSize: 12px
    fontWeight: '500'
    lineHeight: '1.0'
    letterSpacing: 0.05em
  headline-lg-mobile:
    fontFamily: Barlow Condensed
    fontSize: 28px
    fontWeight: '600'
    lineHeight: '1.2'
spacing:
  base: 4px
  xs: 4px
  sm: 8px
  md: 16px
  lg: 24px
  xl: 48px
  gutter: 16px
  margin: 24px
---

## Brand & Style

This design system is engineered for **ООО «АлмазСервис»**, reflecting a brand identity built on mechanical reliability, structural integrity, and automation excellence. The aesthetic avoids the "neon-glow" of consumer cyberpunk in favor of a **Functional Industrial** style—reminiscent of high-end machinery interfaces and technical blueprints.

The target audience consists of engineers, industrial managers, and logistics partners who require high-density information layouts that remain legible in low-light environments. The emotional response is one of **unshakeable stability and technical mastery**.

Visual hallmarks include:
- **Utilitarianism:** Form follows function; every line and border serves a structural purpose.
- **Precision:** Heavy use of 1px dividers and grid-aligned elements.
- **Materiality:** Use of semi-transparent overlays on industrial photography to ground the digital interface in the physical world of steel and diamonds.

## Colors

The palette is rooted in a deep, monochromatic foundation to reduce eye strain in industrial settings, with a high-visibility amber accent used exclusively for critical actions and status indicators.

- **Background (#0B0F14):** Deep obsidian for maximum contrast with technical data.
- **Surface (#151B23):** Used for cards, sidebars, and nested containers to create structural hierarchy.
- **Accent (#F59E0B):** "Industrial Amber." Reserved for Call-to-Actions (CTAs), active toggle states, and warning-level notifications.
- **Functional Colors:** 
    - *Success:* #10B981 (Emerald) for nominal operations.
    - *Error:* #EF4444 (Crimson) for machine failure or critical alerts.
    - *Border:* #1E293B for subtle structural definition.

## Typography

The typographic system balances the condensed, authoritative nature of industrial signage with the high legibility of modern interface fonts.

1.  **Headlines (Barlow Condensed):** Used for page titles and section headers. The condensed nature allows for long Russian technical terms to fit without excessive wrapping.
2.  **Body (Inter):** The primary workhorse for descriptions, documentation, and data entry.
3.  **Data & Metrics (JetBrains Mono):** Used for serial numbers, sensor readings, and timestamps. The monospaced nature ensures that fluctuating numerical values do not cause layout shifts.

*Stylistic Note:* All "Display" and "Headline Large" styles should be set in uppercase to reinforce the authoritative industrial tone.

## Layout & Spacing

This design system utilizes a **Fixed Grid** philosophy with high information density, reflecting the complex nature of engineering workflows.

- **Grid System:** A 12-column grid for desktop (1440px max-width) and a 4-column grid for mobile.
- **Rhythm:** A strict 4px baseline grid governs all vertical spacing.
- **Dividers:** Instead of large whitespace gaps, use 1px borders (`#1E293B`) to separate content modules. This maximizes screen real estate while maintaining organization.
- **Photography:** When using imagery of heavy machinery, apply a 40% black overlay with a subtle CSS `backdrop-filter: contrast(110%)` to ensure typography remains legible over complex mechanical textures.

## Elevation & Depth

In an industrial context, "soft" shadows feel out of place. Depth is instead communicated through **Tonal Layering** and **Line Accents**.

- **Z-0 (Background):** #0B0F14 (The base "floor").
- **Z-1 (Surface):** #151B23 with a 1px solid border of #1E293B.
- **Z-2 (Overlay/Modals):** #1C232C with a 1px Amber (#F59E0B) top-border to indicate focus.
- **Accents:** Use 1px Amber lines to "frame" key sections or to indicate active navigation states. Avoid outer glows; keep lines crisp and "hard-wired."

## Shapes

The shape language is **Strictly Geometric**. 

- **Corners:** 0px radius (Sharp) for all primary components (Buttons, Inputs, Cards). This evokes the feeling of machined metal parts and heavy-duty equipment.
- **Exceptions:** Very small UI icons or circular status indicators (LED style) are the only elements permitted to have curves.
- **Interactive States:** Use a diagonal "clipped corner" (using `clip-path`) on primary buttons to provide a technical, customized feel without defaulting to soft rounded corners.

## Components

- **Buttons:** 
    - *Primary:* Solid Amber (#F59E0B) with Black text. Sharp corners.
    - *Secondary:* Transparent with 1px #F8FAFC border.
    - *Ghost:* No background, #F8FAFC text, underlines on hover only.
- **Input Fields:** Darker than the surface (#0B0F14 background). 1px #1E293B border that turns Amber (#F59E0B) on focus. Labels use `label-mono` style sitting above the field.
- **Chips / Status Tags:** Rectangular with no radius. Backgrounds are low-opacity versions of the status color (e.g., 10% Green for "Running").
- **Data Tables:** High-density. Header row uses #151B23 background with `label-mono` text. Row dividers are 1px #1E293B. Hover state highlights the entire row in #1C232C.
- **Technical Grid:** A background pattern of 1px dots or lines spaced every 32px can be used in headers or empty states to reinforce the "blueprint" aesthetic.
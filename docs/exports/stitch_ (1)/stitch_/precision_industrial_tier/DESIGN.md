---
name: Precision Industrial Tier
colors:
  surface: '#fff8f6'
  surface-dim: '#ead6ce'
  surface-bright: '#fff8f6'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#fff1ec'
  surface-container: '#ffeae2'
  surface-container-high: '#f9e4dc'
  surface-container-highest: '#f3ded7'
  on-surface: '#241915'
  on-surface-variant: '#57423a'
  inverse-surface: '#3a2e29'
  inverse-on-surface: '#ffede7'
  outline: '#8a7268'
  outline-variant: '#dec0b5'
  surface-tint: '#a14009'
  primary: '#9f3e07'
  on-primary: '#ffffff'
  primary-container: '#c05621'
  on-primary-container: '#fffeff'
  inverse-primary: '#ffb596'
  secondary: '#555f71'
  on-secondary: '#ffffff'
  secondary-container: '#d6e0f6'
  on-secondary-container: '#596376'
  tertiary: '#00648d'
  on-tertiary: '#ffffff'
  tertiary-container: '#007eb1'
  on-tertiary-container: '#ffffff'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#ffdbcd'
  primary-fixed-dim: '#ffb596'
  on-primary-fixed: '#360f00'
  on-primary-fixed-variant: '#7d2d00'
  secondary-fixed: '#d9e3f9'
  secondary-fixed-dim: '#bdc7dc'
  on-secondary-fixed: '#121c2c'
  on-secondary-fixed-variant: '#3d4759'
  tertiary-fixed: '#c7e7ff'
  tertiary-fixed-dim: '#85cfff'
  on-tertiary-fixed: '#001e2e'
  on-tertiary-fixed-variant: '#004c6c'
  background: '#fff8f6'
  on-background: '#241915'
  surface-variant: '#f3ded7'
typography:
  headline-xl:
    fontFamily: Inter
    fontSize: 48px
    fontWeight: '700'
    lineHeight: 56px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Inter
    fontSize: 32px
    fontWeight: '700'
    lineHeight: 40px
    letterSpacing: -0.01em
  headline-lg-mobile:
    fontFamily: Inter
    fontSize: 24px
    fontWeight: '700'
    lineHeight: 32px
  headline-md:
    fontFamily: Inter
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  body-lg:
    fontFamily: Inter
    fontSize: 18px
    fontWeight: '400'
    lineHeight: 28px
  body-md:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  label-md:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '600'
    lineHeight: 20px
    letterSpacing: 0.05em
  label-sm:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '500'
    lineHeight: 16px
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  base: 8px
  xs: 4px
  sm: 12px
  md: 24px
  lg: 48px
  xl: 80px
  gutter: 24px
  margin-mobile: 16px
  margin-desktop: 64px
---

## Brand & Style
The design system is engineered for the high-end industrial B2B sector, prioritizing clarity, expertise, and a premium "engineered" aesthetic. It targets decision-makers in manufacturing and logistics who value efficiency and structural integrity over fleeting trends.

The visual direction follows a **Warm Minimalism** approach. It rejects the cold, sterile blues common in tech in favor of an organic, architectural palette. The interface evokes the feeling of a well-lit, high-tech atelier—utilizing generous whitespace, precise thin borders, and a sophisticated, subdued color rhythm. There are no decorative illustrations; the visual weight is carried by high-quality industrial photography and rigorous typographic alignment.

## Colors
The palette is rooted in tactile, earthy materials. 

*   **Primary (Terracotta/Rust):** Used exclusively for high-priority calls to action and critical status indicators. It provides a warm, high-contrast focal point against the neutral base.
*   **Secondary (Charcoal):** Provides the structural foundation for text and icons, ensuring maximum legibility and a sense of "heavy" reliability.
*   **Neutral (Warm Off-White):** The canvas for the entire system. This off-white reduces eye strain and provides a premium, paper-like quality compared to pure white.
*   **Border (Stone):** A thin, low-contrast separator used to define structure without adding visual noise.

## Typography
This design system utilizes **Inter** for its systematic, utilitarian precision. The typographic hierarchy is driven by high contrast between weight and scale.

Headlines are set in Bold (700) or Semi-Bold (600) to convey authority and structural permanence. Body copy is kept in Regular (400) with generous line heights to ensure readability of technical data. Label styles leverage uppercase transformations and slight tracking increases to differentiate metadata from editorial content.

## Layout & Spacing
The layout follows a **Fixed Grid** philosophy on desktop to maintain a premium, editorial feel, while transitioning to a fluid model on mobile devices.

*   **Desktop:** 12-column grid with a max-width of 1440px. 24px gutters.
*   **Tablet:** 8-column grid with 24px margins.
*   **Mobile:** 4-column fluid grid with 16px margins.

Spacing is strictly based on an 8px linear scale. Generous "air" (48px to 80px) should be used between major sections to emphasize the premium, unhurried nature of the brand. Thin borders (`1px` at `#E8E4DE`) are used to separate logical groupings where whitespace alone is insufficient.

## Elevation & Depth
Depth in this design system is achieved through **Tonal Layering** and **Low-Contrast Outlines** rather than traditional shadows.

The background is `#FAFAF8`. Elements that require "lift"—such as cards or dropdowns—use a pure white (`#FFFFFF`) surface. To define these elevated states, apply a 1px border of `#E8E4DE`. Shadows should be avoided entirely; if absolutely necessary for interaction (e.g., a dragged element), use a very soft, diffused ambient shadow with 0% offset and 15% opacity of the secondary color.

## Shapes
The shape language is "Soft-Industrial." All standard UI components (buttons, inputs, cards) utilize an **8px (0.5rem)** corner radius. 

This specific radius balances the rigidity of industrial engineering with the modern approachability of a premium software service. Larger containers, like modal overlays, should use **16px (1rem)** for a more distinct structural presence. Icons should follow a consistent 2px stroke weight with slightly rounded terminals to match the component geometry.

## Components

*   **Buttons:** Primary actions use the Terracotta (`#C05621`) background with White text. Secondary actions use the Charcoal (`#2D3748`) outline or a transparent background with Charcoal text. All buttons have an 8px radius and horizontal padding of 24px.
*   **Input Fields:** Surfaces are White with a 1px Stone (`#E8E4DE`) border. On focus, the border thickens slightly or transitions to Charcoal. Labels sit above the field in the `label-sm` style.
*   **Cards:** Pure white background, 8px radius, and a 1px Stone border. No shadow. Content inside should have 24px (md) padding.
*   **Chips/Tags:** Used for status. They utilize low-saturation backgrounds (tinted versions of the status color) with high-saturation text to maintain the "calm" feel.
*   **Industrial Photography:** All imagery must be high-contrast, professionally lit shots of machinery, architecture, or hardware. Images should be placed in containers with 8px corner radii and often serve as the primary visual anchor of a page.
*   **Data Tables:** Essential for industrial systems. Use thin horizontal rules (`#E8E4DE`) and no vertical rules. Headers should be `label-md` with Charcoal text.
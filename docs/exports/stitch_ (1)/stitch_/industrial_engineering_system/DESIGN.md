---
name: Industrial Engineering System
colors:
  surface: '#f7f9fc'
  surface-dim: '#d8dadd'
  surface-bright: '#f7f9fc'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f2f4f7'
  surface-container: '#eceef1'
  surface-container-high: '#e6e8eb'
  surface-container-highest: '#e0e3e6'
  on-surface: '#191c1e'
  on-surface-variant: '#43474e'
  inverse-surface: '#2d3133'
  inverse-on-surface: '#eff1f4'
  outline: '#73777f'
  outline-variant: '#c3c6cf'
  surface-tint: '#436084'
  primary: '#002444'
  on-primary: '#ffffff'
  primary-container: '#1b3a5c'
  on-primary-container: '#87a4cc'
  inverse-primary: '#abc9f2'
  secondary: '#0051d5'
  on-secondary: '#ffffff'
  secondary-container: '#316bf3'
  on-secondary-container: '#fefcff'
  tertiary: '#331f00'
  on-tertiary: '#ffffff'
  tertiary-container: '#4f3300'
  on-tertiary-container: '#c49b5f'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#d2e4ff'
  primary-fixed-dim: '#abc9f2'
  on-primary-fixed: '#001c38'
  on-primary-fixed-variant: '#2b486b'
  secondary-fixed: '#dbe1ff'
  secondary-fixed-dim: '#b4c5ff'
  on-secondary-fixed: '#00174b'
  on-secondary-fixed-variant: '#003ea8'
  tertiary-fixed: '#ffddb1'
  tertiary-fixed-dim: '#ecbf80'
  on-tertiary-fixed: '#291800'
  on-tertiary-fixed-variant: '#5f410c'
  background: '#f7f9fc'
  on-background: '#191c1e'
  surface-variant: '#e0e3e6'
typography:
  headline-xl:
    fontFamily: Inter
    fontSize: 40px
    fontWeight: '700'
    lineHeight: '1.2'
    letterSpacing: -0.02em
  headline-xl-mobile:
    fontFamily: Inter
    fontSize: 32px
    fontWeight: '700'
    lineHeight: '1.2'
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Inter
    fontSize: 30px
    fontWeight: '600'
    lineHeight: '1.3'
  headline-md:
    fontFamily: Inter
    fontSize: 24px
    fontWeight: '600'
    lineHeight: '1.4'
  body-lg:
    fontFamily: Inter
    fontSize: 18px
    fontWeight: '400'
    lineHeight: '1.6'
  body-md:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: '1.6'
  label-md:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '500'
    lineHeight: '1'
    letterSpacing: 0.05em
  label-sm:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '500'
    lineHeight: '1'
rounded:
  sm: 0.125rem
  DEFAULT: 0.25rem
  md: 0.375rem
  lg: 0.5rem
  xl: 0.75rem
  full: 9999px
spacing:
  base: 8px
  container-max: 1280px
  gutter: 24px
  margin-mobile: 16px
  margin-desktop: 40px
  stack-sm: 8px
  stack-md: 16px
  stack-lg: 32px
---

## Brand & Style
The design system is engineered for ООО «АлмазСервис» to project a sense of structural integrity, technical precision, and corporate reliability. The aesthetic follows a **Corporate / Modern** direction, characterized by a disciplined use of space, high-contrast legibility, and a total absence of decorative "noise."

The UI mirrors industrial blueprints: organized, functional, and intentional. It emphasizes clear hierarchy to ensure that complex engineering data or service descriptions are immediately digestible. The target audience—ranging from procurement officers to site engineers—should feel a sense of stability and institutional trust upon interaction.

## Colors
The palette is rooted in professional "Cold Light Gray" and "Deep Corporate Navy," establishing a high-trust environment. 

- **Primary Navy (#1B3A5C):** Used for navigation, headings, and primary structural elements to anchor the design.
- **Accent Blue (#2563EB):** Reserved exclusively for interactive elements and calls to action, providing a clear visual signal for user progression.
- **Background (#F4F6F9):** A cool-toned gray that reduces eye strain compared to pure white, while maintaining a clean, industrial feel.
- **Border (#E2E8F0):** Used to define technical boundaries without creating visual clutter.

## Typography
We utilize **Inter** across all levels for its systematic and utilitarian character. It provides the neutral, professional clarity required for engineering documentation and corporate communications.

Headlines are bold and authoritative, utilizing tight letter spacing to appear more grounded and precise. The body text is set at a comfortable 18px for primary content to ensure high readability for technical specifications. Labels and metadata should use Medium weights to distinguish them from standard body copy.

## Layout & Spacing
This design system employs a **12-column fixed grid** for desktop environments, centered with a maximum width of 1280px to maintain content density. 

The spacing rhythm is built on an **8px base unit**. Gutters are set to 24px to provide clear separation between technical modules. For mobile devices, the layout transitions to a single-column fluid grid with 16px side margins. Horizontal padding within components (like buttons or cards) should always be double the vertical padding to maintain an "industrial" wide-set look.

## Elevation & Depth
In line with the engineering focus, depth is conveyed through **Low-Contrast Outlines** and **Tonal Layers** rather than heavy shadows. 

- **Surface Levels:** The primary background is #F4F6F9. Content cards use a pure white (#FFFFFF) background to lift them off the page.
- **Borders:** Every container must have a 1px solid border (#E2E8F0) to define its geometric footprint.
- **Shadows:** Use a single "Soft Shadow" for hovered states: `0px 4px 12px rgba(27, 58, 92, 0.08)`. This creates a tactile response without compromising the flat, professional aesthetic.
- **No Blurs:** Avoid background blurs or glassmorphism, as these detract from the "precision engineering" narrative.

## Shapes
The shape language is **Soft (Level 1)**. This uses a 4px (0.25rem) corner radius for most UI elements like buttons and input fields. Larger containers like cards may use up to 8px (0.5rem).

This minimal rounding softens the "harshness" of an industrial brand while maintaining the rigid, rectangular structure associated with engineering blueprints and technical equipment. Do not use pill-shaped buttons; they are too casual for this brand's professional positioning.

## Components
- **Buttons:** Primary buttons use the Navy background with white text. CTA buttons use the Accent Blue. All buttons should have a minimum height of 48px for a sturdy, tactile feel.
- **Input Fields:** Use white backgrounds with the 1px #E2E8F0 border. Focus states should switch the border to Accent Blue with a 1px inner glow.
- **Cards:** Cards are white with a 1px border. No shadows in the default state; apply the subtle ambient shadow only on hover to indicate interactivity.
- **Chips/Tags:** Used for categorizing services or equipment types. These should have a subtle gray background (#E2E8F0) and 14px Medium weight text.
- **Data Tables:** Tables are critical for this brand. Use a simple horizontal line separator approach with no vertical lines. The header row should have a light gray fill (#EDF2F7).
- **Checkboxes:** Square with a 2px radius. When checked, use Primary Navy with a white checkmark.
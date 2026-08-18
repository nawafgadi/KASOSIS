---
name: Luminous Ledger
colors:
  surface: '#f7f9fb'
  surface-dim: '#d8dadc'
  surface-bright: '#f7f9fb'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f2f4f6'
  surface-container: '#eceef0'
  surface-container-high: '#e6e8ea'
  surface-container-highest: '#e0e3e5'
  on-surface: '#191c1e'
  on-surface-variant: '#3d4a3e'
  inverse-surface: '#2d3133'
  inverse-on-surface: '#eff1f3'
  outline: '#6c7b6d'
  outline-variant: '#bbcbbb'
  surface-tint: '#006d37'
  primary: '#006d37'
  on-primary: '#ffffff'
  primary-container: '#2ecc71'
  on-primary-container: '#005027'
  inverse-primary: '#4ae183'
  secondary: '#006397'
  on-secondary: '#ffffff'
  secondary-container: '#5cb8fd'
  on-secondary-container: '#00476e'
  tertiary: '#b4271d'
  on-tertiary: '#ffffff'
  tertiary-container: '#ff9687'
  on-tertiary-container: '#8e0505'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#6bfe9c'
  primary-fixed-dim: '#4ae183'
  on-primary-fixed: '#00210c'
  on-primary-fixed-variant: '#005228'
  secondary-fixed: '#cce5ff'
  secondary-fixed-dim: '#92ccff'
  on-secondary-fixed: '#001d31'
  on-secondary-fixed-variant: '#004b73'
  tertiary-fixed: '#ffdad5'
  tertiary-fixed-dim: '#ffb4a9'
  on-tertiary-fixed: '#410000'
  on-tertiary-fixed-variant: '#910807'
  background: '#f7f9fb'
  on-background: '#191c1e'
  surface-variant: '#e0e3e5'
typography:
  display-lg:
    fontFamily: Inter
    fontSize: 48px
    fontWeight: '700'
    lineHeight: 56px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Inter
    fontSize: 32px
    fontWeight: '600'
    lineHeight: 40px
    letterSpacing: -0.01em
  headline-lg-mobile:
    fontFamily: Inter
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  title-md:
    fontFamily: Inter
    fontSize: 20px
    fontWeight: '600'
    lineHeight: 28px
  body-lg:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  body-sm:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  label-caps:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '700'
    lineHeight: 16px
    letterSpacing: 0.05em
  numeric-data:
    fontFamily: Inter
    fontSize: 18px
    fontWeight: '500'
    lineHeight: 24px
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  unit: 4px
  xs: 4px
  sm: 8px
  md: 16px
  lg: 24px
  xl: 40px
  gutter: 24px
  margin-mobile: 16px
  margin-desktop: 64px
---

## Brand & Style

The design system is engineered for a modern financial management experience that balances professional rigor with a motivating, growth-oriented atmosphere. The target audience includes tech-savvy individuals and small business owners who require a tool that feels both technically reliable and approachable.

The aesthetic follows a **Corporate Modern** direction with a **Glassmorphic** touch. It avoids the cold, clinical feel of traditional banking by utilizing generous whitespace, vibrant accent colors, and soft depth cues. The goal is to evoke a sense of "financial clarity"—where the UI recedes to let data and insights take center stage, using subtle motion and depth to guide the user's attention.

## Colors

The palette is designed to signal financial health and stability through high-chroma accents set against a clinical neutral base.

- **Primary (Fresh Green - #2ECC71):** Used for positive growth, savings goals, income, and primary "Success" actions. It represents the "Go" signal in financial progress.
- **Secondary (Trust Blue - #3498DB):** Applied to investment data, stability indicators, and secondary navigation elements. It provides a calming counterpoint to the energetic green.
- **Tertiary (Alert Red - #E74C3C):** Reserved strictly for expenses, budget overages, and critical destructive actions.
- **Neutral (Soft Gray/White - #F8FAFC):** The primary canvas color. Use `#FFFFFF` for elevated cards and `#F8FAFC` for the global background to create a subtle distinction between the interface and the content containers.

## Typography

This design system utilizes **Inter** exclusively to maintain a highly functional, systematic, and legible interface. The type hierarchy relies on weight and tracking rather than decorative flourishes.

For financial figures, always enable **Tabular Numerals** (`tnum`) to ensure columns of data align perfectly in tables and lists. Large "Display" sizes should use tighter letter spacing to maintain a premium, editorial feel, while smaller "Label" text should have increased tracking for legibility at small scales.

## Layout & Spacing

The design system employs a **Fluid-Fixed Hybrid Grid**. The sidebar and navigation elements occupy fixed widths, while the main content area utilizes a 12-column fluid grid.

- **Desktop:** 12 columns, 24px gutters, 64px outside margins. Content is organized into "Financial Cards" that span 3, 4, 6, or 12 columns.
- **Mobile:** 4 columns, 16px gutters, 16px outside margins. All cards stack vertically into a single column.
- **Rhythm:** All vertical spacing must be a multiple of the 4px base unit. Component-to-component spacing defaults to 24px (lg), while internal component padding defaults to 16px (md).

## Elevation & Depth

Hierarchy is established through **Ambient Shadows** and **Tonal Layering**. The background is a soft gray, while active content surfaces are pure white.

- **Level 0 (Background):** #F8FAFC.
- **Level 1 (Cards):** Pure #FFFFFF with a 1px border of #E2E8F0 and a very soft, diffused shadow: `0px 4px 20px rgba(0, 0, 0, 0.04)`.
- **Level 2 (Active/Hover):** Increase shadow spread and slightly lift the element: `0px 12px 30px rgba(0, 0, 0, 0.08)`.
- **Level 3 (Modals/Popovers):** Deep, wide shadow to focus attention: `0px 20px 50px rgba(0, 0, 0, 0.12)`.

Glassmorphic blurs (Backdrop-filter: blur(12px)) should be used sparingly on top-level navigation bars to maintain context of the content scrolling beneath.

## Shapes

The shape language is characterized by **Generous Roundness**, communicating approachability and modern tech-forwardness.

- **Standard (16px / 1rem):** Used for all primary content cards, data containers, and large buttons.
- **Large (24px / 1.5rem):** Used for "Featured" dashboard hero cards or main layout containers.
- **Small (8px / 0.5rem):** Used for input fields, checkboxes, and nested UI elements.
- **Interactive:** Buttons should use the 16px radius to match the cards, ensuring a cohesive visual language when nested.

## Components

### Buttons
Primary buttons use a solid Fresh Green (#2ECC71) fill with white text and 16px rounded corners. Secondary buttons use a transparent background with a 1px Trust Blue (#3498DB) border and matching text. All buttons have a minimum height of 48px to ensure accessibility.

### Cards
Cards are the primary structural unit. They must feature a white background, 16px corner radius, and a 1px subtle border. Internal padding is strictly 24px. Headers within cards should use `title-md` typography.

### Input Fields
Inputs use an 8px radius with a light gray border (#E2E8F0). On focus, the border transitions to Trust Blue (#3498DB) with a 2px "glow" (shadow) using the same color at 15% opacity.

### Chips & Badges
Small, pill-shaped indicators for transaction categories or status. Use low-opacity fills of the primary/secondary/tertiary colors (e.g., 10% opacity) with high-contrast text of the same hue.

### Data Visualizations
Charts should utilize the Primary Green for positive data and Secondary Blue for neutral/benchmark data. Line charts should use a 3px stroke width with rounded joints and a soft gradient fill below the line.

### Icons
Use a thick-stroke (2pt) linear icon set with rounded terminals. Avoid filled icons unless used as an active state in navigation. Icons should be paired with a circular background of 8% opacity in the brand colors to denote different financial categories.
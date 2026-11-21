---
name: Indigo Kinetic
colors:
  surface: '#f9fafd'
  surface-dim: '#d9dce5'
  surface-bright: '#f9fafd'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f2f4fa'
  surface-container: '#edeff6'
  surface-container-high: '#e7eaf2'
  surface-container-highest: '#e1e4ed'
  on-surface: '#262a33'
  on-surface-variant: '#4f525c'
  inverse-surface: '#343842'
  inverse-on-surface: '#eff1f8'
  outline: '#858791'
  outline-variant: '#cbcbd6'
  surface-tint: '#6f75a5'
  primary: '#2c3364'
  on-primary: '#fbfbfe'
  primary-container: '#333a6e'
  on-primary-container: '#a7add6'
  inverse-primary: '#ccd1ef'
  secondary: '#7a6430'
  on-secondary: '#fbfbfe'
  secondary-container: '#efd071'
  on-secondary-container: '#6b5a22'
  tertiary: '#22323c'
  on-tertiary: '#fbfbfe'
  tertiary-container: '#2a3d49'
  on-tertiary-container: '#7cc4e6'
  error: '#c05048'
  on-error: '#fdfbfb'
  error-container: '#f6dedb'
  on-error-container: '#7a3530'
  primary-fixed: '#e4e6f6'
  primary-fixed-dim: '#ccd1ef'
  on-primary-fixed: '#262c5c'
  on-primary-fixed-variant: '#3f4675'
  secondary-fixed: '#f8e6a8'
  secondary-fixed-dim: '#e9d48a'
  on-secondary-fixed: '#2b2408'
  on-secondary-fixed-variant: '#5c4c1c'
  tertiary-fixed: '#cfe8f7'
  tertiary-fixed-dim: '#a3d3ec'
  on-tertiary-fixed: '#16242c'
  on-tertiary-fixed-variant: '#35505f'
  background: '#f7f8fc'
  on-background: '#262a33'
  surface-variant: '#e1e4ed'
typography:
  display-xl:
    fontFamily: Plus Jakarta Sans
    fontSize: 56px
    fontWeight: '800'
    lineHeight: 64px
    letterSpacing: -0.03em
  display-xl-mobile:
    fontFamily: Plus Jakarta Sans
    fontSize: 36px
    fontWeight: '800'
    lineHeight: 44px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 38px
    fontWeight: '700'
    lineHeight: 48px
    letterSpacing: -0.02em
  headline-lg-mobile:
    fontFamily: Plus Jakarta Sans
    fontSize: 28px
    fontWeight: '700'
    lineHeight: 36px
    letterSpacing: -0.01em
  headline-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 26px
    fontWeight: '700'
    lineHeight: 34px
    letterSpacing: -0.01em
  headline-sm:
    fontFamily: Plus Jakarta Sans
    fontSize: 20px
    fontWeight: '600'
    lineHeight: 28px
    letterSpacing: 0em
  category-eyebrow:
    fontFamily: Plus Jakarta Sans
    fontSize: 13px
    fontWeight: '800'
    lineHeight: 18px
    letterSpacing: 0.14em
  body-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 18px
    fontWeight: '400'
    lineHeight: 28px
    letterSpacing: -0.01em
  body-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 15px
    fontWeight: '400'
    lineHeight: 24px
    letterSpacing: 0em
  body-sm:
    fontFamily: Plus Jakarta Sans
    fontSize: 13px
    fontWeight: '400'
    lineHeight: 20px
    letterSpacing: 0em
  label-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 14px
    fontWeight: '700'
    lineHeight: 20px
    letterSpacing: 0.02em
  label-sm:
    fontFamily: Plus Jakarta Sans
    fontSize: 11px
    fontWeight: '700'
    lineHeight: 16px
    letterSpacing: 0.06em
rounded:
  sm: 0.125rem
  DEFAULT: 0.25rem
  md: 0.375rem
  lg: 0.5rem
  xl: 0.75rem
  full: 9999px
spacing:
  gutter: 1.5rem
  gutter-mobile: 1rem
  margin: 3rem
  margin-mobile: 1.25rem
  space-xs: 0.25rem
  space-sm: 0.5rem
  space-md: 1rem
  space-lg: 1.5rem
  space-xl: 2.5rem
  space-2xl: 4rem
---

## Brand & Style

The design system establishes the visual voice for a premier Indonesian enterprise software house founded in 2010. It projects authority and technical rigor through the original indigo identity, rendered with gentler contrast so long reading sessions stay comfortable.

### Design Movement: Modern Corporate Kinetic
The system fuses structured Swiss-style corporate information architecture with restrained diagonal geometry inspired by the Durio Indigo physical brand brochure. It keeps sharp structural divisions and navy/gold color blocking, but every extreme is dialed back: dark blocks are lifted, accent golds are softened, and pure whites are replaced by a faint blue-white.

### Core Visual Motifs
- **The Chevron Cut:** A bold, signature 12-degree to 15-degree diagonal panel or clip-path division slicing through hero banners, card headers, and thematic transitions.
- **Micro-Tracked Numerals & Eyebrows:** Editorial mono-spaced index markers (e.g., `01 — LAYANAN`, `02 — PORTFOLIO`) set in heavy uppercase with generous letter tracking.
- **Crisp Structural Discipline:** Generous whitespace anchored by razor-thin borders, high-contrast block backgrounds, and purposeful enterprise status accents.

## Colors

The palette keeps the original Indigo Kinetic hue family — indigo navy, golden yellow, ribbon sky blue — and lowers the contrast of each role. Darks are lifted toward a softer navy instead of near-black, brights are reduced toward ochre and powder tones, and the canvas avoids pure white. The identity reads the same; it simply stops straining the eye.

### Palette Roles & Usage Ratios
- **Soft Indigo (`#2C3364` — Primary / 40% Visual Weight):** The former near-black navy, lifted to a readable mid-navy. Used for headlines and body-adjacent UI; large blocks use `#333A6E`.
- **Deep Indigo Panel (`#333A6E` — Primary Container):** Backdrop for footers, hero bands, and dark panels. Contrast against `on-primary` (`#FBFBFE`) stays comfortably above AA but is no longer the ~14:1 harshness of the original.
- **Muted Gold (`#EFD071` — Secondary Container):** The original `#FDCC18` desaturated toward ochre. Used for chevrons, badges, and CTA fills; text on it is `#2B2408` rather than pure black.
- **Powder Sky (`#7CC4E6` — Tertiary Accent):** The original `#29A8E0` softened. Used for active indicators, secondary links, and tech tags; text-heavy sky usage is reserved for dark `#22323C` bands.
- **Ink Text (`#262A33` — On-Surface):** A lifted near-black with a cool cast. Canonical body pairing is `#262A33` on `#F9FAFD`.
- **Blue-White Surfaces:**
  - `#FFFFFF` (Surface Container Lowest): raised cards and inputs only, so they still read as "paper" against the canvas.
  - `#F9FAFD` (Surface) and `#F7F8FC` (Background): the main canvas, a faint blue-white that removes glare.
  - `#F2F4FA` → `#E1E4ED` (Container Low → Highest): each step is a small lightness change, never a jump.
- **Soft Semantic Accents:** Success stays green but shifted to `#4E8F66`; error becomes `#C05048` instead of alarm red; both keep their meaning while blending with the indigo family.

### Contrast & Transition Discipline
- Keep the same hue mapping as the original brand — do not replace indigo with green, or gold with sand. This palette is a contrast adjustment, not a re-theme.
- Body text stays at AA or better; avoid pure `#000000` on pure `#FFFFFF`. The canonical pairing is `#262A33` on `#F9FAFD`.
- Dark panels are lifted (`#333A6E`, `#22323C`) so white text sits around 9–11:1 instead of 15:1+.
- Adjacent surfaces should differ by **no more than 3–5% perceived lightness** unless separated by a hairline border.
- Accent gold (`#EFD071`) never sits directly on white without dark text; use it as a fill, not thin colored text, on light surfaces.
- Prefer the tinted blue-greys above over neutral greys so surfaces stay in the same temperature family.

## Typography

The typography leverages `Plus Jakarta Sans` across all roles to convey modern Indonesian software engineering prowess. 

### Typographic Hierarchy & Character
- **Headlines & Display:** Set tight with negative tracking (`-0.02em` to `-0.03em`) and heavy weights (`700` and `800`) to mirror authoritative offset brochure headers.
- **Section Prefixes (`category-eyebrow`):** Strict uppercase treatment with wide tracking (`0.14em`) paired with leading index numerals (e.g., `03 — SOLUSI DIGITAL`) to structure document flow.
- **Body Copy:** Set with generous line heights (`1.55` to `1.6`) to maintain legibility across dual-column white and slate surfaces.

## Layout & Spacing

The layout model adapts the geometric grid of multi-page technical brochures to modern screens using a 12-column responsive fluid grid.

### Breakpoint Structure
- **Desktop (≥ 1280px):** 12-column grid, `margin: 3rem`, `gutter: 1.5rem`. Max layout width capped at `1280px` for structured readability.
- **Tablet (768px - 1279px):** 8-column grid, `margin: 2rem`, `gutter: 1.25rem`.
- **Mobile (< 768px):** 4-column grid, `margin: 1.25rem`, `gutter: 1rem`. Multi-column brochure rows stack into linear narrative cards.

### The Chevron Section Divider Technique
Section breaks leverage an angled CSS clip-path or SVG mask (`clip-path: polygon(0 0, 100% 0, 100% calc(100% - 3vw), 0 100%)`) to create the physical brochure's trademark wedge separator between Deep Indigo and Blue-White surfaces.

## Elevation & Depth

This design system uses gentle ambient shadows paired with planar stratification and hairline borders. Depth should read as layered paper under soft light, never as a floating panel with a heavy drop.

### Depth Stratification Principles
- **Base Planar Contrast:** Depth comes from alternating fills (`#333A6E` Deep Indigo, `#22323C` Ink Teal, `#F2F4FA` Blue-White) whose lightness differs moderately, not dramatically.
- **Hairline Framing:** Cards and surfaces use a 1px solid border (`rgba(44, 51, 100, 0.10)` on light mode, `rgba(251, 251, 254, 0.14)` on dark Indigo panels).
- **Soft Ambient Shadows:** Elevated components use wide, low-opacity shadows tinted with indigo:
  - **Level 1 (Resting Card):** `0px 2px 8px rgba(38, 42, 51, 0.05), 0px 1px 3px rgba(38, 42, 51, 0.03)`
  - **Level 2 (Hover / Active Overlay):** `0px 12px 28px -8px rgba(44, 51, 100, 0.10), 0px 4px 10px -4px rgba(44, 51, 100, 0.05)`
  - **Accent Shadow:** Gold CTA buttons use a soft drop, not a hard 4px offset: `box-shadow: 0px 6px 16px -4px rgba(122, 100, 48, 0.28)`.

## Shapes

The shape system adopts a deliberate "Soft Structural" profile (`roundedness: 1`), keeping corner radii small and disciplined (`4px` base, `8px` container) to honor engineering precision while avoiding harsh industrial brutalism.

### Corner Treatment
- **Buttons, Form Inputs, & Interactive Badges:** `4px` (`0.25rem`) corner radius.
- **Display Cards, Dialogs, & Device Enclosures:** `8px` (`0.5rem`) corner radius.
- **Pill Exceptions:** Category tag labels and metric counters use full rounded pill geometry (`9999px`) to contrast against rectangular grid modules.
- **Diagonal Trims:** Outer banner containers utilize 12-degree to 15-degree clipped corner notches on upper-right or lower-left axes reflecting the chevron brand motif.

## Components

### Buttons
- **Primary CTA (Brochure CTA):** Background in Muted Gold (`#EFD071`), text in Deep Ink (`#2B2408`), font weight `700`, uppercase, `4px` radius. Hover shifts to `#E3C25E` with a gentle `translateY(-1px)`. The hue stays gold; only the saturation drops.
- **Corporate Action (Verification):** Background in Soft Green (`#4E8F66`), text in `#FBFBFE`. Reserved for high-intent conversion actions and completed milestones.
- **Indigo Secondary:** Background in Deep Indigo (`#333A6E`), text in `#FBFBFE`, with a hairline border in `rgba(251, 251, 254, 0.16)`.
- **Ghost / Outline:** Transparent fill, 1.5px border in `#2C3364` on light backgrounds, or `rgba(124, 196, 230, 0.55)` (Powder Sky) on dark Indigo panels.

### Badges & Category Chips
- Set in `label-sm` with full uppercase tracking (`0.06em`).
- **Index Tag:** Muted Gold fill (`#EFD071`) with Deep Ink text (`#2B2408`), accompanying Roman or numerical taxonomy markers (e.g., `EST. 2010`).
- **Tech Stack Capsule:** Blue-White fill (`#F2F4FA`), 1px border in `rgba(44, 51, 100, 0.12)`, Powder Sky dot indicator (`#7CC4E6`).

### Cards & Service Tiles
- **Light Theme Variant:** Soft White fill (`#FFFFFF`) with `1px` border in `rgba(44, 51, 100, 0.10)`. Hover reveals a 3px Muted Gold top-border accent.
- **Indigo Dark Variant:** Solid `#333A6E` fill with 1px border in `rgba(124, 196, 230, 0.22)`. Headings in `#FBFBFE`, sub-labels in Muted Gold (`#EFD071`).

### Form Fields & Inputs
- Background in `#FFFFFF`, border `1.5px` solid `rgba(44, 51, 100, 0.18)`, `4px` corner radius.
- Focused state transitions to border `#2C3364` with a soft outer ring of `3px rgba(124, 196, 230, 0.22)` and a faint blue-white fill (`#FCFCFF`). No muddy drop shadows.

### Realistic Device Frames & Brochure Showcases
- Portfolio mockups must be framed inside realistic flat hardware frames (macOS dark titanium window frames or minimal matte smartphone bezels) resting on Blue-White canvas pods (`#F2F4FA`) with 1px hairline boundary rules.
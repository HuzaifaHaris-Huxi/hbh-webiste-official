# HBH Properties - Design System (Refined)

## Brand Identity
A "Quiet Luxury" aesthetic defined by editorial typography, liquid glassmorphism, and a sophisticated color palette. With the removal of background images, the design relies on depth through light-play, layered transparency, and premium gradients.

## Color Palette
- **Primary (Gold):** `#FFD43A` - Used for primary actions, active states, and highlights.
- **Primary Hover:** `#E5BE34` - A slightly deeper gold for hover states.
- **Dark (Cocoa Brown):** `#40350F` - The core brand color. Used for backgrounds and dark-glass elements.
- **Surface Gradient:** `linear-gradient(135deg, #40350F 0%, #211B08 100%)` - The primary background for the hero section, replacing images.
- **Liquid Glass (Light):** `rgba(255, 255, 255, 0.08)` with `backdrop-filter: blur(30px)` - For use over dark backgrounds.
- **Liquid Glass (Dark):** `rgba(33, 27, 8, 0.85)` with `backdrop-filter: blur(20px)` - For use over light/white backgrounds.

## Typography
- **Primary Font:** `Google Sans Flex`, Sans-Serif.
- **Editorial Hierarchy:**
  - **Hero Title:** `3rem` (Desktop), `Font-Weight: 500`, `Line-Height: 1.1`.
  - **Section Headers:** `1.4rem`, `Font-Weight: 700`.
  - **Body / Labels:** `0.85rem` to `0.95rem`, `Font-Weight: 500`.
  - **Decreased Overall Size:** All UI elements should feel refined and compact, not bulky.

## Design System Tokens
- **Corner Radius:**
  - Large Search Bar: `80px` (Full Pill).
  - Filter Tabs: `50px`.
  - Dropdowns: `24px`.
- **Borders (Liquid Glow):**
  - Light Glass: `1px solid rgba(255, 255, 255, 0.15)` with an inner glow.
  - Dark Glass: `1px solid rgba(255, 255, 255, 0.05)`.
- **Shadows:**
  - Depth Shadow: `0 30px 60px rgba(0,0,0,0.25)`.
  - Inner Glow: `inset 0 0 0 1px rgba(255,255,255,0.08)`.

## Liquid Glass Implementation (No Image Strategy)
Without background images, the glass effect must create its own depth:
1. **The Hero Backdrop:** The `Surface Gradient` provides the foundation.
2. **Layering:** Use `backdrop-filter` even over solid gradients to create a "misted" look that feels premium.
3. **Contrast:** Use the **Gold** (`#FFD43A`) sparingly to draw the eye to primary calls to action against the deep Cocoa Brown.
4. **Micro-Interactions:** Buttons and tabs should have subtle scaling (`scale(1.02)`) and background opacity shifts.


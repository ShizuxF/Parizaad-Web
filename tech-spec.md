# Alizeh Farmhouse — Technical Specification

## 1. Development Environment

| Technology | Version | Purpose |
|-----------|---------|---------|
| React | 19.x | UI framework |
| TypeScript | ~5.6 | Type safety |
| Vite | ~6.x | Build tool & dev server |
| Tailwind CSS | 3.x | Utility-first styling |
| shadcn/ui | latest | Base component primitives (minimal use) |

---

## 2. Dependencies

### Production Dependencies

| Package | Version | Purpose |
|---------|---------|---------|
| `react` | ^19.0.0 | Core UI library |
| `react-dom` | ^19.0.0 | React DOM renderer |
| `gsap` | ^3.12.7 | Core animation engine — timelines, tweens, ScrollTrigger, Flip plugin |
| `framer-motion` | ^12.0.0 | React-integrated micro-interactions — AnimatePresence, layout animations, hover/press states |
| `lenis` | ^1.1.18 | Smooth scroll with inertia for the full page |
| `react-countup` | ^6.5.3 | Animated number counting for live price calculator |
| `date-fns` | ^4.1.0 | Calendar date arithmetic, formatting, range selection |
| `@fontsource/playfair-display` | ^5.0.0 | Self-hosted Display font (weights 400, 700) |
| `@fontsource/inter` | ^5.0.0 | Self-hosted Body font (weights 300, 400, 500, 600, 700) |
| `@fontsource/great-vibes` | ^5.0.0 | Self-hosted Script accent font (weight 400) |

### Dev Dependencies

| Package | Version | Purpose |
|---------|---------|---------|
| `typescript` | ~5.6.0 | TypeScript compiler |
| `vite` | ~6.0.0 | Build tool |
| `@vitejs/plugin-react` | ^4.3.0 | React fast-refresh for Vite |
| `tailwindcss` | ^3.4.0 | CSS utility framework |
| `postcss` | ^8.4.0 | CSS processing pipeline |
| `autoprefixer` | ^10.4.0 | Vendor prefix automation |
| `@types/react` | ^19.0.0 | React type definitions |
| `@types/react-dom` | ^19.0.0 | ReactDOM type definitions |

### GSAP Plugin Registration

All GSAP plugins used are free as of 2025 (Club GSAP features became free). Register at app initialization:

```typescript
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { Flip } from 'gsap/Flip';
import { Observer } from 'gsap/Observer';

gsap.registerPlugin(ScrollTrigger, Flip, Observer);
```

### External Resources (CDN / HTML head)

| Resource | Source | Purpose |
|----------|--------|---------|
| Font Awesome 6 | CDN (`https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css`) | All icons (amenities, social, UI) |

---

## 3. Component Inventory

### 3.1 shadcn/ui Components

This project is a highly bespoke luxury design with extensive custom styling. shadcn/ui provides minimal value; only the following base primitives are used:

| Component | Installation | Usage | Customization |
|-----------|-------------|-------|---------------|
| `button` | `npx shadcn add button` | Base structure for all 3 button variants | Heavy — golden gradient fills, pill border-radius, custom shadows, glow effects |

### 3.2 Custom Components

#### Layout Components

| Component | File | Props | Description |
|-----------|------|-------|-------------|
| `Navbar` | `components/Navbar.tsx` | `scrollY: number` | Fixed glassmorphism nav. Transparent → opaque on scroll. Desktop links + mobile hamburger menu. |
| `MobileMenu` | `components/MobileMenu.tsx` | `isOpen: boolean, onClose: () => void` | Fullscreen overlay menu with staggered link entrance. |
| `SectionHeader` | `components/SectionHeader.tsx` | `script: string, title: string, subtitle?: string` | Reusable section header with script accent, title, optional subtitle, and golden divider. |
| `Footer` | `components/Footer.tsx` | — | 4-column footer + bottom bar. |

#### Hero System Components

| Component | File | Props | Description |
|-----------|------|-------|-------------|
| `HeroSection` | `sections/HeroSection.tsx` | — | Orchestrates all hero layers and entrance choreography. |
| `SunsetGradient` | `components/effects/SunsetGradient.tsx` | — | CSS-animated gradient layer with breathing color shift (20s loop). |
| `HorizonGlow` | `components/effects/HorizonGlow.tsx` | — | Radial glow overlay at bottom 30% with opacity pulse. |
| `ParticleCanvas` | `components/effects/ParticleCanvas.tsx` | `count: number` | Canvas 2D particle system. 80-120 particles drift upward with sine oscillation. |
| `LightRays` | `components/effects/LightRays.tsx` | — | CSS radial gradient wedges with slow rotation (120s). |
| `WaterRipples` | `components/effects/WaterRipples.tsx` | — | Concentric expanding ellipses at bottom 15% (4s cycle, 1.5s stagger). |
| `LensFlares` | `components/effects/LensFlares.tsx` | — | Periodic flare bursts (8-12s interval, 2s flash). |
| `CustomCursor` | `components/effects/CustomCursor.tsx` | — | Golden dot cursor with lerp follow. Expands on interactive elements. Desktop only. |
| `BookingCard` | `components/BookingCard.tsx` | `variant: 'hero' \| 'section'` | Compact booking form with date/time/guest inputs and live price. Hero variant is the overlay card; section variant is integrated into BookingCalendar. |

#### Content Section Components

| Component | File | Props | Description |
|-----------|------|-------|-------------|
| `AboutSection` | `sections/AboutSection.tsx` | — | Two-column layout with body text, highlight stats, decorative image frame. |
| `GallerySection` | `sections/GallerySection.tsx` | — | Masonry grid of 6 images with hover zoom + fullscreen popup viewer. |
| `AmenitiesSection` | `sections/AmenitiesSection.tsx` | — | 4-column grid of 12 feature cards with 3D hover and floating icons. |
| `PricingSection` | `sections/PricingSection.tsx` | — | 5 pricing plan cards with rotating golden border on featured card. |
| `BookingCalendarSection` | `sections/BookingCalendarSection.tsx` | — | Full calendar + booking details panel with live price calculator. |
| `ContactSection` | `sections/ContactSection.tsx` | — | Contact info cards, social links, Google Maps embed. |

#### Reusable Card Components

| Component | File | Props | Description |
|-----------|------|-------|-------------|
| `FeatureCard` | `components/cards/FeatureCard.tsx` | `icon: string, title: string, description: string` | Card with icon circle, title, description. 3D tilt on hover via mouse position. Floating icon animation. |
| `PricingCard` | `components/cards/PricingCard.tsx` | `plan: PricingPlan, isFeatured?: boolean` | Price card with rotating gradient border (CSS conic-gradient animation). Features list + CTA. |
| `GalleryImage` | `components/cards/GalleryImage.tsx` | `image: GalleryImageType, index: number, onClick: () => void` | Image container with hover zoom overlay + expand icon. |
| `ContactCard` | `components/cards/ContactCard.tsx` | `icon: string, iconBg: string, label: string, value: string, href?: string` | Contact info card with icon, label, value. |

#### Interactive Components

| Component | File | Props | Description |
|-----------|------|-------|-------------|
| `Calendar` | `components/Calendar.tsx` | `selectedRange, onSelect, bookedDates` | Month-view calendar with date-fns. Date range selection, booked/unavailable highlighting. |
| `GuestCounter` | `components/GuestCounter.tsx` | `value, onChange, min, max, baseGuests` | +/- counter with bounce animation. Price calculation for extra guests. |
| `GalleryPopup` | `components/GalleryPopup.tsx` | `images, currentIndex, onClose, onNavigate` | Fullscreen image viewer with FLIP animation, keyboard navigation, prev/next arrows. |
| `LivePrice` | `components/LivePrice.tsx` | `price, currency` | Animated price display using react-countup with golden glow pulse on update. |
| `PlanSelector` | `components/PlanSelector.tsx` | `value, onChange, plans` | Dropdown for selecting pricing plan. |
| `TimeSelector` | `components/TimeSelector.tsx` | `label, value, onChange` | Dropdown with time slot options (8 AM – 11 PM). |

#### UI Primitives

| Component | File | Props | Description |
|-----------|------|-------|-------------|
| `GoldenButton` | `components/ui/GoldenButton.tsx` | `variant: 'primary' \| 'secondary' \| 'ghost', children, ...` | 3 button variants with hover effects. |
| `GoldenUnderline` | `components/ui/GoldenUnderline.tsx` | `children, href?` | Link with left-to-right golden underline grow on hover. |

---

## 4. Animation Implementation Plan

### 4.1 Animation Library Assignment

| Animation | Library / Approach | Implementation | Complexity |
|-----------|-------------------|----------------|------------|
| **Hero Load Choreography** | GSAP Timeline | Master timeline sequencing all hero layers: gradient fade → particles start → rays fade → text stagger → card slide-in → ripples start. | High |
| **Sunset Gradient Breathing** | CSS `@keyframes` | Gradient stop position shift ±5% over 20s infinite. Pure CSS, no JS needed. | Low |
| **Horizon Glow Pulse** | CSS `@keyframes` | Opacity 0.3→0.5 over 8s infinite. Pure CSS. | Low |
| **Floating Particles** | Canvas 2D + `requestAnimationFrame` | Custom particle engine. 80-120 particles with upward drift, sine-wave X oscillation, spawn/fade lifecycle, glow effects. | High |
| **Light Rays Rotation** | CSS `@keyframes` | `transform: rotate(360deg)` over 120s linear infinite. | Low |
| **Water Ripples** | CSS `@keyframes` | 3-5 ellipses with scale(0.5→2) + opacity(0.3→0), 4s duration, 1.5s stagger. | Medium |
| **Lens Flares** | GSAP or CSS `@keyframes` | Periodic opacity flash (0→0.4→0) over 2s every 8-12s. Positioned near sun point. | Low |
| **Hero Text Entrance** | GSAP Timeline | Staggered fade+translateY: script → title → subtitle → CTAs. Part of master hero timeline. | Medium |
| **Booking Card Slide-in** | GSAP | `translateX(100px→0)` + opacity, 1s ease-out-expo. Part of hero timeline. | Low |
| **Scroll-Section Entrances** | GSAP ScrollTrigger | IntersectionObserver-based reveal. Title → subtitle → items with stagger. Used by all content sections. | Medium |
| **3D Card Hover (Amenities)** | Framer Motion `useMotionValue` | `perspective: 1000px`, rotateX/Y from cursor position (max ±10°), `translateZ: 20px`. Spring return on leave. | Medium |
| **Rotating Golden Border (Pricing)** | CSS `@keyframes` | `conic-gradient` border with `animation: rotate 4s linear infinite`. | Low |
| **Gallery Image Hover** | CSS Transitions | `scale(1→1.08)` on image, overlay fade-in, expand icon appear. 0.6s ease-out-smooth. | Low |
| **Gallery Popup FLIP** | GSAP Flip Plugin | Capture grid position → animate to fullscreen center. Reverse on close. | High |
| **Custom Cursor** | Framer Motion `useMotionValue` + `useSpring` | Lerp-follow (factor 0.15) golden dot. Scale expand on interactive elements via hover detection. | Medium |
| **Smooth Scroll** | Lenis | Global smooth scroll with `lerp: 0.1`, integrated with GSAP ScrollTrigger via `lenis.on('scroll', ScrollTrigger.update)`. | Low |
| **Navbar Scroll Transition** | CSS + Scroll State | Background opacity and border transition at 100px scroll threshold. | Low |
| **Mobile Menu** | Framer Motion `AnimatePresence` | Slide-down overlay, staggered link entrances (0.1s each), hamburger→X morph. | Medium |
| **Icon Float (Amenities)** | CSS `@keyframes` | `translateY(-5px↔5px)` 3s ease-in-out infinite. Random phase offset per card via CSS custom property. | Low |
| **Calendar Date Select** | Framer Motion | Scale pulse (1→1.1→1) on click. Golden background transition. | Low |
| **Guest Counter Bounce** | Framer Motion | `scale(1→1.2→1)` on value change, 0.3s. Shake animation at max limit. | Low |
| **Live Price Count** | react-countup | Slot-machine number cycling. 0.5s duration. Golden glow pulse via CSS on update. | Low |
| **Star Rating Pop-in** | Framer Motion | Sequential spring bounce: `scale(0→1.2→1)`, 0.1s stagger per star. | Low |
| **Golden Underline Hover** | CSS Transitions | `::after` pseudo-element, `transform: scaleX(0→1)`, `transform-origin: left`. 0.3s. | Low |
| **Price Card Hover** | CSS Transitions | `scale(1.03)`, shadow intensify, border speed-up. 0.4s ease. | Low |
| **Parallax (Hero Mouse)** | Framer Motion `useMotionValue` | Layers shift at different factors (text 0.02, particles 0.05, rays rotation, card 0.01). | Medium |
| **Parallax (Section Decor)** | GSAP ScrollTrigger | Background elements translate at 0.3x scroll speed. | Low |
| **Button Loading State** | CSS `@keyframes` | Golden spinner rotation (1s). Checkmark scale bounce on success. | Low |

### 4.2 Easing Constants

```typescript
// src/lib/easings.ts
export const EASINGS = {
  easeOutSmooth: 'cubic-bezier(0.25, 0.46, 0.45, 0.94)',
  easeOutExpo: 'cubic-bezier(0.16, 1, 0.3, 1)',
  easeInOutSmooth: 'cubic-bezier(0.45, 0.05, 0.55, 0.95)',
  easeSpring: 'cubic-bezier(0.34, 1.56, 0.64, 1)',
} as const;
```

---

## 5. State & Logic Plan

### 5.1 Global State

No external state library needed. React `useState` + `useContext` for the following shared states:

| State | Scope | Type | Description |
|-------|-------|------|-------------|
| `scrollY` | Global | `number` | Current scroll position. Navbar reads this for glassmorphism transition. |
| `activeSection` | Global | `string` | Currently visible section ID. Navbar highlights corresponding link. Derived from ScrollTrigger. |
| `mobileMenuOpen` | Global | `boolean` | Mobile menu overlay visibility. |
| `isLoading` | Global | `boolean` | Page load state. Triggers hero entrance sequence when false. |

**Implementation:** `AppContext` provider wrapping the app. Scroll position updated via scroll listener or Lenis callback.

### 5.2 Component-Level State

| Component | State | Type | Description |
|-----------|-------|------|-------------|
| `BookingCard` | `selectedDate` | `Date \| null` | Selected booking date |
| `BookingCard` | `checkInTime` | `string \| null` | Selected check-in time |
| `BookingCard` | `checkOutTime` | `string \| null` | Selected check-out time |
| `BookingCard` | `guestCount` | `number` | Number of guests (default 5) |
| `BookingCalendarSection` | `dateRange` | `{ start: Date \| null, end: Date \| null }` | Calendar date range selection |
| `BookingCalendarSection` | `selectedPlan` | `string` | Selected pricing plan (default "Full Day") |
| `BookingCalendarSection` | `startTime` | `string \| null` | Time slot start |
| `BookingCalendarSection` | `endTime` | `string \| null` | Time slot end |
| `GallerySection` | `popupOpen` | `boolean` | Gallery popup visibility |
| `GallerySection` | `popupIndex` | `number` | Currently viewed image index |

### 5.3 Data Flow

```
AppContext (scrollY, activeSection, mobileMenuOpen)
    ├── Navbar ← reads scrollY, activeSection, mobileMenuOpen
    ├── MobileMenu ← reads/writes mobileMenuOpen
    ├── HeroSection ← reads isLoading (triggers entrance)
    │   └── BookingCard ← local state (date, time, guests)
    ├── AboutSection
    ├── GallerySection ← local state (popupOpen, popupIndex)
    │   └── GalleryPopup
    ├── AmenitiesSection
    ├── PricingSection
    ├── BookingCalendarSection ← local state (range, plan, times, guests)
    ├── ContactSection
    └── Footer
```

### 5.4 Business Logic

#### Price Calculation Engine

```typescript
// src/lib/pricing.ts
interface PriceBreakdown {
  planPrice: number;
  extraGuests: number;
  extraGuestCost: number;
  total: number;
}

const PLAN_PRICES: Record<string, number> = {
  'Hourly': 20000,
  'Half Day': 70000,
  'Full Day': 120000,
  'Weekend': 200000,
  'VIP Package': 350000,
};

const BASE_GUESTS: Record<string, number> = {
  'Hourly': 5,
  'Half Day': 10,
  'Full Day': 15,
  'Weekend': 20,
  'VIP Package': 999, // unlimited
};

const EXTRA_GUEST_RATE = 3000;

function calculatePrice(plan: string, guestCount: number): PriceBreakdown {
  const planPrice = PLAN_PRICES[plan] || 0;
  const baseGuests = BASE_GUESTS[plan] || 5;
  const extraGuests = Math.max(0, guestCount - baseGuests);
  const extraGuestCost = extraGuests * EXTRA_GUEST_RATE;
  
  return {
    planPrice,
    extraGuests,
    extraGuestCost,
    total: planPrice + extraGuestCost,
  };
}
```

#### Calendar Logic (date-fns)

- Month grid generation using `date-fns` (`startOfMonth`, `endOfMonth`, `eachDayOfInterval`, `getDay`)
- Date range selection: click start date → click end date → highlight range
- Booked dates: Static array of ISO date strings, marked with red tint
- Navigation: Previous/next month with chevron buttons

#### Time Slot Generation

- Generate hourly slots from 8:00 AM to 11:00 PM
- Format: "8:00 AM", "9:00 AM", ... "11:00 PM"
- End time options filtered to be after selected start time

---

## 6. Project File Structure

```
├── public/
│   ├── images/
│   │   ├── logo.png                    # Site logo (200×60)
│   │   ├── favicon.ico                 # Golden sun favicon
│   │   ├── gallery/
│   │   │   ├── pool.jpg                # 800×1000 portrait
│   │   │   ├── exterior.jpg            # 800×600 landscape
│   │   │   ├── interior.jpg            # 800×800 square
│   │   │   ├── bbq.jpg                 # 800×600 landscape
│   │   │   ├── bedroom.jpg             # 800×1000 portrait
│   │   │   └── bonfire.jpg             # 800×800 square
│   │   └── about/
│   │       └── farmhouse.jpg           # Decorative about section image
│   └── fonts/                          # (if not using @fontsource)
│
├── src/
│   ├── main.tsx                        # Entry point, GSAP plugin registration
│   ├── App.tsx                         # Root component, Lenis init, AppContext provider
│   ├── index.css                       # Global styles, Tailwind directives, CSS custom properties, font imports, keyframe animations
│   │
│   ├── context/
│   │   └── AppContext.tsx              # Global context: scrollY, activeSection, mobileMenuOpen, isLoading
│   │
│   ├── lib/
│   │   ├── easings.ts                  # Easing curve constants
│   │   ├── pricing.ts                  # Price calculation engine
│   │   ├── calendar.ts                 # Calendar helpers (date-fns wrappers)
│   │   ├── timeslots.ts                # Time slot generation
│   │   └── utils.ts                    # Shared utilities (cn helper, etc.)
│   │
│   ├── types/
│   │   └── index.ts                    # TypeScript interfaces (PricingPlan, GalleryImage, etc.)
│   │
│   ├── components/
│   │   ├── Navbar.tsx                  # Fixed glassmorphism navbar
│   │   ├── MobileMenu.tsx              # Fullscreen mobile menu overlay
│   │   ├── SectionHeader.tsx           # Reusable section header (script + title + subtitle)
│   │   ├── Footer.tsx                  # 4-column footer + bottom bar
│   │   ├── BookingCard.tsx             # Booking form card (hero + calendar sections)
│   │   ├── Calendar.tsx                # Interactive month-view calendar
│   │   ├── GuestCounter.tsx            # +/- guest counter with animations
│   │   ├── GalleryPopup.tsx            # Fullscreen image viewer with FLIP
│   │   ├── LivePrice.tsx               # Animated price with countup
│   │   ├── PlanSelector.tsx            # Pricing plan dropdown
│   │   ├── TimeSelector.tsx            # Time slot dropdown
│   │   ├── CustomCursor.tsx            # Golden dot cursor (desktop only)
│   │   │
│   │   ├── cards/
│   │   │   ├── FeatureCard.tsx         # Amenities card with 3D tilt hover
│   │   │   ├── PricingCard.tsx         # Pricing plan card with rotating border
│   │   │   ├── GalleryImage.tsx        # Gallery image with hover zoom
│   │   │   └── ContactCard.tsx         # Contact info card
│   │   │
│   │   ├── effects/
│   │   │   ├── SunsetGradient.tsx      # Animated CSS gradient background
│   │   │   ├── HorizonGlow.tsx         # Pulsing horizon glow overlay
│   │   │   ├── ParticleCanvas.tsx      # Canvas 2D particle system
│   │   │   ├── LightRays.tsx           # Rotating light rays overlay
│   │   │   ├── WaterRipples.tsx        # Expanding ripple ellipses
│   │   │   └── LensFlares.tsx          # Periodic lens flare bursts
│   │   │
│   │   └── ui/                         # (shadcn/ui installed components)
│   │       └── button.tsx
│   │
│   ├── sections/
│   │   ├── HeroSection.tsx             # Hero: effect layers + text + booking card
│   │   ├── AboutSection.tsx            # About: text + stats + image frame
│   │   ├── GallerySection.tsx          # Gallery: masonry grid + popup
│   │   ├── AmenitiesSection.tsx        # Amenities: 12 feature cards grid
│   │   ├── PricingSection.tsx          # Pricing: 5 plan cards
│   │   ├── BookingCalendarSection.tsx  # Calendar + booking details panel
│   │   └── ContactSection.tsx          # Contact cards + map + socials
│   │
│   └── hooks/
│       ├── useScrollPosition.ts        # Returns current scrollY (for navbar)
│       ├── useInView.ts                # IntersectionObserver wrapper for section reveals
│       ├── useMousePosition.ts         # Normalized mouse position for parallax + 3D tilt
│       ├── useMediaQuery.ts            # Responsive breakpoint detection
│       └── useLenis.ts                 # Lenis smooth scroll instance access
│
├── index.html                          # HTML entry with Font Awesome CDN, meta tags
├── vite.config.ts                      # Vite configuration
├── tailwind.config.js                  # Tailwind config: custom colors, fonts, breakpoints, animations
├── postcss.config.js                   # PostCSS with Tailwind + Autoprefixer
└── tsconfig.json                       # TypeScript configuration
```

---

## 7. Tailwind Configuration

### Custom Theme Extensions

```javascript
// tailwind.config.js
module.exports = {
  content: ['./index.html', './src/**/*.{ts,tsx}'],
  theme: {
    extend: {
      colors: {
        'primary-dark': '#0a0a0f',
        'primary-charcoal': '#111118',
        'golden': '#d4a843',
        'golden-light': '#e8c76a',
        'golden-dark': '#a8822a',
        'border-gray': '#2a2a3a',
        'success': '#2ecc71',
        'danger': '#e74c3c',
      },
      fontFamily: {
        display: ['"Playfair Display"', 'serif'],
        body: ['Inter', 'sans-serif'],
        accent: ['"Great Vibes"', 'cursive'],
      },
      animation: {
        'gradient-shift': 'gradientShift 20s ease-in-out infinite',
        'glow-pulse': 'glowPulse 8s ease-in-out infinite',
        'ray-rotate': 'rayRotate 120s linear infinite',
        'ripple-expand': 'rippleExpand 4s ease-out infinite',
        'icon-float': 'iconFloat 3s ease-in-out infinite',
        'border-rotate': 'borderRotate 4s linear infinite',
        'lens-flare': 'lensFlare 2s ease-out',
        'spin-slow': 'spin 1s linear infinite',
      },
      keyframes: {
        gradientShift: {
          '0%, 100%': { backgroundPosition: '0% 50%' },
          '50%': { backgroundPosition: '100% 50%' },
        },
        glowPulse: {
          '0%, 100%': { opacity: '0.3' },
          '50%': { opacity: '0.5' },
        },
        rayRotate: {
          '0%': { transform: 'rotate(0deg)' },
          '100%': { transform: 'rotate(360deg)' },
        },
        rippleExpand: {
          '0%': { transform: 'scale(0.5)', opacity: '0.3' },
          '100%': { transform: 'scale(2)', opacity: '0' },
        },
        iconFloat: {
          '0%, 100%': { transform: 'translateY(-5px)' },
          '50%': { transform: 'translateY(5px)' },
        },
        borderRotate: {
          '0%': { '--angle': '0deg' },
          '100%': { '--angle': '360deg' },
        },
        lensFlare: {
          '0%': { opacity: '0', transform: 'scale(0.8)' },
          '50%': { opacity: '0.4', transform: 'scale(1)' },
          '100%': { opacity: '0', transform: 'scale(0.8)' },
        },
      },
    },
  },
  plugins: [],
};
```

---

## 8. Key Implementation Notes

### 8.1 Performance Considerations

| Concern | Strategy |
|---------|----------|
| **Particle Canvas** | Use Canvas 2D (not WebGL) — 80-120 particles is well within Canvas 2D performance. Use `requestAnimationFrame` with delta-time for frame-rate independence. Reduce particle count to 40 on mobile. |
| **GSAP ScrollTrigger** | Batch all section entrance ScrollTriggers. Use `refreshPriority` to ensure proper recalculation on resize. Call `ScrollTrigger.refresh()` after Lenis init. |
| **Gallery FLIP** | Use GSAP Flip plugin for the popup animation. Capture state before layout change, then `Flip.from()`. Ensure images are preloaded. |
| **Font Loading** | Use `@fontsource` for self-hosted fonts with `font-display: swap`. Preload critical fonts (Playfair Display 700, Inter 400) in `index.html`. |
| **Image Optimization** | Use modern formats (WebP with JPEG fallback). Lazy load gallery and about images. Hero effects are CSS/Canvas — no large background images. |
| **Reduced Motion** | Wrap all continuous animations in `@media (prefers-reduced-motion: no-preference)`. Disable particles, ripples, lens flares, rotating borders when reduced motion is preferred. |

### 8.2 Responsive Strategy

| Breakpoint | Behavior |
|------------|----------|
| **≥1200px** (Desktop) | Full layouts: hero 60/40 split, amenities 4-col, pricing 5-col, calendar 60/40, contact 45/55. All canvas effects active. Custom cursor enabled. |
| **768–1199px** (Tablet) | Single column hero (booking card below), amenities 2-col, pricing horizontal scroll, calendar stacked, contact stacked. Particle count reduced. |
| **<768px** (Mobile) | Fully stacked. Single column everything. Mobile menu. Booking card full-width. Gallery 1-col. Particle count 40. No custom cursor. |

### 8.3 Lenis + GSAP Integration

```typescript
// In App.tsx — initialize Lenis and connect to GSAP ScrollTrigger
const lenis = new Lenis({ lerp: 0.1 });

lenis.on('scroll', ScrollTrigger.update);

gsap.ticker.add((time) => {
  lenis.raf(time * 1000);
});
gsap.ticker.lagSmoothing(0);
```

### 8.4 Hero Entrance Sequence (GSAP Timeline)

```typescript
// Master timeline triggers after fonts + critical assets load
gsap.timeline({ delay: 0.3 })
  // 0ms: Background fade in
  .fromTo('.sunset-gradient', { opacity: 0 }, { opacity: 1, duration: 1.5, ease: 'expo.out' }, 0)
  // 500ms: Particles start
  .call(() => particleSystem.start(), null, 0.5)
  // 800ms: Light rays fade in
  .fromTo('.light-rays', { opacity: 0 }, { opacity: 1, duration: 1 }, 0.8)
  // 1000ms: Horizon glow
  .fromTo('.horizon-glow', { opacity: 0 }, { opacity: 0.4, duration: 1 }, 1)
  // 1200ms: Text entrance (staggered)
  .from('.hero-script', { y: 30, opacity: 0, duration: 0.8, ease: 'expo.out' }, 1.2)
  .from('.hero-title', { y: 40, opacity: 0, duration: 1, ease: 'expo.out' }, 1.4)
  .from('.hero-subtitle', { y: 20, opacity: 0, duration: 0.8, ease: 'expo.out' }, 1.6)
  .from('.hero-buttons', { y: 20, opacity: 0, duration: 0.6, ease: 'expo.out' }, 1.8)
  // 1800ms: Booking card slide-in
  .from('.booking-card', { x: 100, opacity: 0, duration: 1, ease: 'expo.out' }, 1.8)
  // 2000ms: Water ripples start
  .call(() => rippleSystem.start(), null, 2.0);
```

### 8.5 Accessibility

- All Font Awesome icons have `aria-hidden="true"` with visually hidden text labels where needed
- Calendar: `role="grid"`, date cells: `role="gridcell"`, proper `aria-selected` states
- Gallery popup: `role="dialog"`, `aria-modal="true"`, focus trap, Escape to close
- Color contrast: White text on dark backgrounds exceeds WCAG AA. Golden text on dark backgrounds verified.
- Reduced motion: Full support via `prefers-reduced-motion` media query
- Keyboard navigation: All interactive elements focusable, visible focus rings (golden outline)

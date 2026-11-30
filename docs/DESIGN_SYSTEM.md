# Design System & UI Specification

**Project:** Rental Accommodation and Housemate Matching System for UiTM Jasin (`uitm-rental-system`)  
**Target Platform:** Web Desktop & Mobile Responsive  
**Frontend Stack:** Laravel 12 Blade Templates, Tailwind CSS, Alpine.js, Vanilla JS  
**Typography:** Figtree (Google Sans Fallback)  

---

## 1. Brand Identity & Color Tokens

The visual identity is anchored on the official UiTM academic palette (Imperial Purple and Gold/Amber accents) blended with modern slate neutrals for maximum legibility, high contrast, and a professional institutional appearance.

### 1.1 Primary Brand Palette (UiTM Imperial Purple & Indigo)

| Token Name | Hex Code | Tailwind Utility Class | Usage Context |
| :--- | :--- | :--- | :--- |
| `uitm-purple-deep` | `#3B0764` | `text-[#3b0764]`, `from-purple-950` | Official portal title, logo branding, gradient starts |
| `uitm-purple-dark` | `#581C87` | `via-purple-900`, `bg-purple-900` | Header backgrounds, primary interactive hover states |
| `uitm-purple-vivid` | `#7C3AED` | `bg-violet-600`, `focus:ring-purple-600` | Input focus rings, loader spinner pulse, active pills |
| `uitm-purple-subtle` | `#EDE9FE` | `bg-purple-50`, `border-purple-200` | Subtle active highlights, badge backgrounds, spinner track |
| `uitm-indigo-dark` | `#1E1B4B` | `to-indigo-950` | Portal header banner gradient endpoint |

### 1.2 Accent & Call-to-Action Palette (Gold / Amber)

| Token Name | Hex Code | Tailwind Utility Class | Usage Context |
| :--- | :--- | :--- | :--- |
| `gold-accent-400` | `#FBBF24` | `from-amber-400`, `bg-amber-400` | Primary action CTA gradient start, star ratings |
| `gold-accent-500` | `#F59E0B` | `to-amber-500`, `hover:bg-amber-500` | Primary action CTA gradient end, loader accent |
| `gold-glow` | `rgba(245,158,11,0.25)` | `shadow-amber-500/20` | Primary CTA drop shadow glow |

### 1.3 Semantic & Status Palette

| State | Background | Border | Text | Badge Classes |
| :--- | :--- | :--- | :--- | :--- |
| **Success / Verified / Active** | `bg-emerald-50` | `border-emerald-500` | `text-emerald-800` | `bg-emerald-100 text-emerald-800 border-emerald-200` |
| **Pending / Under Review** | `bg-amber-50` | `border-amber-500` | `text-amber-800` | `bg-amber-100 text-amber-800 border-amber-200` |
| **Danger / Rejected / Overdue** | `bg-rose-50` | `border-rose-500` | `text-rose-800` | `bg-rose-100 text-rose-800 border-rose-200` |
| **Neutral / Archived / Concluded** | `bg-slate-100` | `border-slate-300` | `text-slate-700` | `bg-slate-100 text-slate-700 border-slate-300` |
| **Info / Notification** | `bg-blue-50` | `border-blue-500` | `text-blue-800` | `bg-blue-100 text-blue-800 border-blue-200` |
| **Gender - Male** | `bg-blue-500/10` | `border-blue-400/30` | `text-blue-700` | `bg-blue-50 text-blue-700 border border-blue-200` |
| **Gender - Female** | `bg-pink-500/10` | `border-pink-400/30` | `text-pink-700` | `bg-pink-50 text-pink-700 border border-pink-200` |

### 1.4 Neutral & Surface Palette

| Surface Role | Tailwind Utility Class | Usage Context |
| :--- | :--- | :--- |
| **Page Canvas** | `bg-slate-50` | Global background canvas for light mode |
| **Surface Card** | `bg-white border border-slate-200 shadow-sm` | Primary content cards, listings, and form panels |
| **Muted Surface** | `bg-slate-50 border border-slate-200` | Filter bars, nested summary containers |
| **Text - Primary** | `text-slate-900` | Headings, major data labels |
| **Text - Secondary** | `text-slate-600` | Body copy, descriptions, table contents |
| **Text - Muted** | `text-slate-400` / `text-slate-500` | Helper text, placeholder icons, timestamps |

---

## 2. Typography Hierarchy

The default font family is **Figtree**, extended with standard system sans-serif fallbacks.

```javascript
fontFamily: {
    sans: ['Figtree', ...defaultTheme.fontFamily.sans],
}
```

### Type Scale

| Level | Size / Line-Height | Weight | Tracking | Tailwind Classes |
| :--- | :--- | :--- | :--- | :--- |
| **Hero / Portal Title** | $24\text{px} - 30\text{px}$ (`1.5rem` - `1.875rem`) | Black (`900`) | `tracking-tight` | `text-xl sm:text-2xl font-black tracking-tight` |
| **Section Header (H2)** | $18\text{px} - 20\text{px}$ (`1.125rem` - `1.25rem`) | Extrabold (`800`) | `tracking-tight` | `text-lg sm:text-xl font-extrabold text-slate-900` |
| **Card Header (H3)** | $14\text{px} - 16\text{px}$ (`0.875rem` - `1rem`) | Bold (`700`) | Normal | `text-sm sm:text-base font-bold text-slate-900` |
| **Body Standard** | $13\text{px} - 14\text{px}$ (`0.8125rem` - `0.875rem`) | Regular / Medium | Normal | `text-xs sm:text-sm text-slate-600 leading-relaxed` |
| **Small / Meta / Help** | $12\text{px}$ (`0.75rem`) | Medium (`500`) | Normal | `text-xs text-slate-500` |
| **Micro Badge / Caps** | $10\text{px}$ (`0.625rem`) | Black (`900`) | `tracking-wider` | `text-[10px] font-black uppercase tracking-wider` |

---

## 3. Elevation & Spacing System

### 3.1 Container Layout
- **Maximum Width:** `max-w-[1250px] mx-auto px-4 sm:px-6 lg:px-8` (standard for student/landlord views) or `max-w-7xl` for wide tables.
- **Section Vertical Rhythm:** `space-y-6` between header banners, filter toolbars, and primary content grids.

### 3.2 Border Radius Standard
- **Micro Tags / Badges:** `rounded-md` ($6\text{px}$)
- **Buttons & Input Controls:** `rounded-xl` ($12\text{px}$)
- **Content Cards & Modals:** `rounded-2xl` ($16\text{px}$)
- **Pill Badges & Avatars:** `rounded-full` ($9999\text{px}$)

### 3.3 Elevation & Shadows
- **Card Default:** `shadow-sm border border-slate-200`
- **Interactive Hover:** `hover:shadow-md hover:border-slate-300 transition-all duration-200`
- **Modal Window:** `shadow-2xl border border-slate-100`
- **CTA Glow:** `shadow-md shadow-amber-500/20 hover:shadow-lg hover:shadow-amber-500/30`

---

## 4. Standard Reusable UI Components

### 4.1 Portal Banner Header

Standard header pattern used across Student, Landlord, and Admin modules:

```blade
<div class="bg-gradient-to-r from-purple-950 via-purple-900 to-indigo-950 border border-white/10 rounded-2xl shadow-md p-6 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-purple-200 text-xs font-bold backdrop-blur-sm border border-white/10 mb-2">
            <span>🏛️</span>
            <span class="tracking-wide uppercase">Institutional Portal Title</span>
            <span class="text-purple-300 font-normal">&bull; Session 2026/2027</span>
        </div>
        <h1 class="text-xl sm:text-2xl font-black tracking-tight">
            Page Title Here
        </h1>
    </div>
    
    <!-- Optional Header Action -->
    <div class="shrink-0 flex items-center space-x-3 self-start md:self-auto">
        <!-- Button or status indicator -->
    </div>
</div>
```

### 4.2 Primary Call-to-Action (Gold Accent Button)

```blade
<button type="submit"
    class="group inline-flex items-center justify-center space-x-2.5 px-5 py-2.5 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-purple-950 font-bold text-xs uppercase tracking-wider rounded-xl shadow-md shadow-amber-500/20 hover:shadow-lg hover:shadow-amber-500/30 transition-all duration-200 active:scale-95 cursor-pointer">
    <span>Submit Application</span>
    <span aria-hidden="true">&rarr;</span>
</button>
```

### 4.3 Secondary & Filter Button

```blade
<button type="button"
    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-slate-50 border border-slate-300 hover:bg-slate-100 rounded-xl text-xs font-bold text-slate-700 shadow-sm transition">
    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
    </svg>
    <span>Filter Options</span>
</button>
```

### 4.4 Standard Form Input

```blade
<div class="space-y-1.5">
    <label class="block text-xs font-bold text-slate-700">
        Start Date <span class="text-rose-500">*</span>
    </label>
    <div class="relative">
        <input type="date" name="start_date" required
            class="w-full text-xs py-2.5 px-3.5 rounded-xl border border-slate-300 focus:border-purple-600 focus:ring-purple-600 shadow-sm transition">
    </div>
    <p class="text-[11px] text-slate-500">Select your intended check-in date.</p>
</div>
```

### 4.5 Auto-Dismiss Flash Alert (Alpine.js)

```blade
@if (session('success'))
    <div x-data="{ show: true }"
        x-show="show"
        x-transition:leave="transition ease-in duration-300 transform"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 -translate-y-2 scale-98"
        x-init="setTimeout(() => show = false, 3000)"
        class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-xl shadow-xs">
        <div class="flex items-center justify-between">
            <p class="text-xs font-semibold text-emerald-800">{{ session('success') }}</p>
            <button @click="show = false" class="text-emerald-600 hover:text-emerald-800 text-xs font-bold">&times;</button>
        </div>
    </div>
@endif
```

### 4.6 Status Badges

```blade
<!-- Verified / Approved / Paid -->
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-100 text-emerald-800 border border-emerald-200">
    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
    Verified
</span>

<!-- Pending / In Review -->
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-100 text-amber-800 border border-amber-200">
    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
    Pending
</span>

<!-- Concluded / Archived -->
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-slate-100 text-slate-700 border border-slate-300">
    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
    Concluded
</span>
```

### 4.7 Standard Modal Overlay (Alpine.js)

```blade
<div x-show="modalOpen"
    x-cloak
    class="fixed inset-0 z-50 overflow-y-auto"
    aria-labelledby="modal-title" role="dialog" aria-modal="true">
    
    <!-- Backdrop Blur Overlay -->
    <div x-show="modalOpen"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity"
        @click="modalOpen = false"></div>

    <!-- Modal Card Container -->
    <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
        <div x-show="modalOpen"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-slate-100">
            
            <!-- Modal Body -->
            <div class="bg-white p-6">
                <h3 class="text-base font-bold text-slate-900" id="modal-title">Modal Title</h3>
                <div class="mt-2 text-xs text-slate-600">
                    Content goes here.
                </div>
            </div>

            <!-- Modal Action Footer -->
            <div class="bg-slate-50 px-6 py-3.5 flex justify-end gap-2 border-t border-slate-100">
                <button type="button" @click="modalOpen = false"
                    class="px-4 py-2 bg-white border border-slate-300 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-100">
                    Cancel
                </button>
                <button type="submit"
                    class="px-4 py-2 bg-purple-900 hover:bg-purple-950 text-white rounded-xl text-xs font-bold">
                    Confirm
                </button>
            </div>
        </div>
    </div>
</div>
```

---

## 5. UI Accessibility & Anti-Slop Rules

1. **Strictly English in All UI Text:** Every button, heading, error message, validation text, tooltip, and placeholder must be in standard English.
2. **High-Contrast Text Guarantee:** Never use text lighter than `text-slate-600` on white backgrounds for readable content.
3. **No Overused Emojis in Core Navigation:** Official navbar tabs and institutional data tables must use clean text or feather/heroicons SVG icons rather than playful consumer emojis.
4. **Touch Targets:** All clickable interactive elements (buttons, links, pills) must maintain minimum $36\text{px}$ touch targets.
5. **Idempotent Actions:** Action triggers that write to the database (payment verification, rental agreement acceptance) must indicate processing state and prevent duplicate submissions.

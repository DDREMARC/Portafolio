# REFACTOR + VISUAL QA: Cosmic Orange Portfolio → Liquid Glass Neo-Minimalist

## CONTEXT

This is an existing developer portfolio with these files:
- `index.html` (706 lines, ~48KB)
- `styles.css` (596 lines, ~34KB)
- `app.js` (1247 lines, ~49KB)
- `assets/` (icons, images, fable)

The current design uses a "Cosmic Orange / Obsidian Black" glassmorphism system with `#F97316` as the primary color and `#070709` as the base. It has a particle canvas, a Verlet physics lanyard, segmented tabs, DecryptedText cipher ring, a localStorage comment wall, and full a11y support.

**DO NOT** rewrite the JavaScript physics engine (Lanyard verlet simulation, lines ~308–643 in app.js), the particle system (lines ~149–300), or the comment wall logic (lines ~993–1197). These modules are battle-tested. Only touch their styling hooks if needed.

**FOCUS: DESIGN ONLY.** I will handle functionality improvements later. Your job is to make this portfolio look like a $5,000 freelance delivery — not a student project. Every pixel matters.

---

## PHASE 1: VISUAL AUDIT BEFORE TOUCHING ANY CODE

Before writing a single line of CSS, open the current portfolio in a browser and perform a full visual audit.

### AUDIT INSTRUCTIONS

1. Open `index.html` in the browser.
2. Wait for the preloader to finish (1.6 seconds).
3. Scroll through EVERY section slowly, taking screenshots of each:
   - Preloader (capture it before it slides up)
   - Hero section (full viewport)
   - About + Bento stats
   - Portfolio tabs → Projects grid
   - Portfolio tabs → Certificates (switch tab)
   - Portfolio tabs → Tech Stack pyramid (switch tab)
   - Security panel
   - Contact form + Comments wall
   - Footer
4. Click "Details →" on any project card to open the modal — screenshot it.
5. Resize the browser to 375px wide (mobile) and scroll through the full page — screenshot at least 3 mobile views.

### CRITIQUE FRAMEWORK: "STRICT BUYER" PERSPECTIVE

For each section, evaluate as if you are a **client who paid $5,000 for this portfolio** and you're deciding whether to approve or request revisions. Score each section 1–10 on:

| Criteria | What to look for |
|----------|-----------------|
| **Visual Hierarchy** | Can I instantly tell what's most important? Do my eyes flow naturally? |
| **Whitespace & Breathing** | Does every element have enough room? Or does it feel cramped/cluttered? |
| **Color Balance** | Is the orange overwhelming or well-balanced? Does it guide attention or distract? |
| **Glass/Material Quality** | Do the glass surfaces feel like a real material with depth? Or flat/fake? |
| **Typography** | Is the text readable? Is the hierarchy clear (H1 > H2 > body > caption)? |
| **Consistency** | Do all cards, buttons, borders, and spacings follow the same system? |
| **Professional Polish** | Would this look credible next to a senior developer's portfolio? |
| **Mobile Experience** | Does the layout degrade gracefully? Is anything broken or ugly on mobile? |

Write your findings as a detailed report BEFORE proceeding to Phase 2. Flag every issue you find, no matter how small. Be brutal. Things to specifically watch for:

- **Duplicate tech icons** in the pyramid (this is a known critical bug — icons repeat cyclically because there are 36 slots but only 15 unique techs)
- **Identical project thumbnails** (most cards use the same 2–3 images)
- **"Download CV" button** that goes nowhere (it links to `#contact`)
- **Social links** (LinkedIn, Instagram, YouTube) that point to `#contact` with `data-pending="true"`
- **Missing images** (portrait.jpg, security-lock.svg — do they actually load?)
- **Text contrast** on glass surfaces — is anything hard to read?
- **Orange overload** — is there too much orange competing for attention?
- **Hover states** — do cards jump too aggressively? Do they feel heavy or light?
- **The security panel** — does the full-orange background feel like it belongs, or does it break the dark theme?
- **Modal** — does the project modal feel polished or rushed?
- **Language mixing** — is the mix of Spanish and English jarring or intentional?

---

## PHASE 2: LIQUID GLASS NEO-MINIMALIST REDESIGN

After completing the audit, implement the following design system transformation. The goal: **make the orange feel like light passing through crystal, not paint on a wall.**

### Core Philosophy

- **Glass is a material, not a decoration.** Every glass surface must feel like it has physical thickness, light refraction, and environmental awareness.
- **Orange is light, not paint.** The orange (#F97316) should feel like it's being projected THROUGH the glass — glowing from within — not applied ON TOP of surfaces.
- **Silence is design.** Generous whitespace. Let every element breathe. If an element doesn't earn its pixels, remove it.
- **Less is premium.** A $200 website uses every trick. A $5,000 website uses restraint.

### Color Tokens (replace current :root variables)

```css
:root {
  /* — Liquid Glass Palette — */
  --bg-deep:        #050507;
  --bg-elevated:    #0a0a0f;
  --bg-surface:     #101018;

  /* — Glass Material — */
  --glass-clear:    rgba(255, 255, 255, 0.03);
  --glass-frost:    rgba(255, 255, 255, 0.06);
  --glass-thick:    rgba(255, 255, 255, 0.10);
  --glass-border:   rgba(255, 255, 255, 0.08);
  --glass-edge:     rgba(255, 255, 255, 0.15);

  /* — Orange as Light — */
  --accent:         #F97316;
  --accent-glow:    rgba(249, 115, 22, 0.12);
  --accent-flare:   rgba(249, 115, 22, 0.25);
  --accent-core:    rgba(249, 115, 22, 0.50);
  --accent-surface: rgba(249, 115, 22, 0.04);

  /* — Text Hierarchy — */
  --text-primary:   #F4F4F5;
  --text-secondary: #A1A1AA;
  --text-tertiary:  #52525B;
  --text-accent:    #FB923C;

  /* — Specular & Refraction — */
  --specular:       linear-gradient(
                      135deg,
                      rgba(255,255,255,0.12) 0%,
                      rgba(255,255,255,0.03) 40%,
                      rgba(255,255,255,0) 60%
                    );
  --refraction:     linear-gradient(
                      180deg,
                      rgba(249,115,22,0.06) 0%,
                      rgba(255,255,255,0.02) 50%,
                      rgba(249,115,22,0.03) 100%
                    );
}
```

### Glass Material (replace current `.glass`)

```css
.glass {
  background: var(--glass-frost);
  backdrop-filter: blur(24px) saturate(1.2);
  -webkit-backdrop-filter: blur(24px) saturate(1.2);
  border: 1px solid var(--glass-border);
  border-radius: 24px;
  position: relative;
  overflow: hidden;
  transition: border-color 0.4s ease, box-shadow 0.5s ease;
}

/* Specular highlight — simulates light hitting the glass edge */
.glass::before {
  content: "";
  position: absolute;
  inset: 0;
  border-radius: inherit;
  background: var(--specular);
  pointer-events: none;
  z-index: 1;
  opacity: 0.6;
  transition: opacity 0.4s ease;
}

.glass:hover {
  border-color: var(--glass-edge);
  box-shadow:
    0 0 0 1px var(--glass-edge),
    0 8px 32px rgba(0, 0, 0, 0.3),
    inset 0 1px 0 var(--glass-edge);
}
.glass:hover::before { opacity: 1; }
```

### Buttons (glass buttons, not solid fills)

```css
/* Primary CTA: glass button with orange inner glow */
.btn-primary {
  background: var(--glass-frost);
  backdrop-filter: blur(16px);
  color: var(--accent);
  border: 1px solid rgba(249, 115, 22, 0.25);
  box-shadow:
    inset 0 0 20px var(--accent-glow),
    0 0 20px var(--accent-glow);
  font-weight: 500;
}
.btn-primary:hover {
  background: rgba(249, 115, 22, 0.10);
  border-color: rgba(249, 115, 22, 0.50);
  box-shadow:
    inset 0 0 30px var(--accent-flare),
    0 0 40px var(--accent-glow),
    0 4px 20px rgba(0, 0, 0, 0.3);
  color: var(--text-primary);
}

/* Ghost/Glass button */
.btn-glass {
  background: transparent;
  border: 1px solid var(--glass-border);
  color: var(--text-secondary);
}
.btn-glass:hover {
  background: var(--glass-clear);
  border-color: var(--glass-edge);
  color: var(--text-primary);
}
```

### Grid Background (softer dot-grid replacing hard lines)

```css
body::before {
  content: "";
  position: fixed;
  inset: 0;
  z-index: 0;
  pointer-events: none;
  background-image: radial-gradient(
    circle,
    rgba(249, 115, 22, 0.06) 1px,
    transparent 1px
  );
  background-size: 32px 32px;
}
```

### Typography Adjustments

- Heading weight: **600** (not 700/800 — lighter is more modern).
- H1 size: reduce to `clamp(2.4rem, 5.5vw, 4.2rem)`.
- Body line-height: **1.75** (from 1.65).
- Heading letter-spacing: **-0.03em**.

### Micro-interactions

- **Reduce all hover `translateY`** from `-6px`/`-8px` to **`-3px`**. Liquid glass is heavy — it shouldn't jump.
- **Default transition:** `0.4s cubic-bezier(0.16, 1, 0.3, 1)`.
- **Remove `float` keyframe** on tech icons. Hover-only `scale(1.05)`.

---

## SECTION-BY-SECTION DESIGN CHANGES

### 1. Preloader

- Remove the circular colored icon containers with warm gradient backgrounds. Use **3 bare SVG icons** in `var(--text-tertiary)`, no background circles, no box-shadow.
- Loading bar: **1px height**, fills from `var(--accent-glow)` to `var(--accent)`.
- Keep the BlurText and slide-up behavior.

### 2. Navbar

- Remove the bottom orange gradient line `::after`. Single `1px solid var(--glass-border)`.
- Active nav link: **NO** gradient fill. Use **bottom 2px underline** in `var(--accent)` + text color `var(--text-primary)`. Remove box-shadow on active.
- Social icons: remove circular borders. Just the icon, `opacity: 0.4` default → `1.0` on hover with color shift to `var(--accent)`.

### 3. Hero

- "AVAILABLE FOR WORK" badge: `var(--glass-clear)` background, tiny **6px pulsing orange dot**, no visible border, no background tint.
- "Hola, soy": solid `color: var(--accent)`, **NOT** `background-clip: text` gradient. The name below stays `var(--text-primary)`.
- CTA buttons: use the new liquid glass button system above.
- Language pills: thinner border (`0.5px`), more transparent background, more spacing.
- **Lanyard card:** `.glass` material with specular highlight. Border is `var(--glass-border)` default, orange only on hover. Remove the `::before` top gradient bar → thin `1px` line in `rgba(249,115,22,0.3)`. Reduce strap glow `box-shadow` by 50%.

### 4. About + Bento

- **Photo frame:** Remove the `14px 14px 0` offset box-shadow (too Web 2.0). Use `border: 1px solid var(--glass-border)` with `box-shadow: 0 20px 60px rgba(0,0,0,0.4)`.
- Quote: left border `2px` (from 3px), `padding-left: 24px`.
- **Stat `.stat-hot`:** replace solid orange gradient with `.glass` material + orange inner glow. Number in `var(--accent)`, label in `var(--text-secondary)`. **Remove** the decorative `::after` circle.
- **Stat `.stat-ring`:** just `.glass` with `border-color: rgba(249,115,22,0.15)`.

### 5. Portfolio Tabs

- Tab bar: keep pill shape, use `var(--glass-clear)` background.
- Active tab: `background: var(--glass-thick)`, `color: var(--text-primary)`, `box-shadow: inset 0 0 12px var(--accent-glow)`. **NOT** full gradient fill.
- Project cards: use the new `.glass` material.
- **Tech Stack Pyramid — FIX DUPLICATES:** Reduce from 36 slots (11+9+7+5+3+1) to **15 slots** using a `7 → 5 → 3` pyramid layout. **Remove ALL duplicate `<li>` elements.** Each icon appears exactly once. The 15 unique techs are: CSS3, Docker, Git, GitHub, HTML5, Java, JavaScript, Linux, MySQL, Node.js, Oracle, PHP, Python, React, VS Code. Tech containers: `var(--glass-frost)` background replacing the warm gradient `linear-gradient(145deg, #FFF7ED, #FDBA74)`. Hover: `scale(1.08)` + orange border glow. **Remove the `float` animation entirely.**

### 6. Security Panel — BIGGEST CHANGE

- **Replace** the solid orange `var(--grad)` background with `var(--bg-elevated)` (dark surface).
- All text in normal light colors on dark background.
- Orange only appears on: shield icons `var(--accent)`, the padlock emblem glow, and the cipher ring text color.
- Reduce matrix glow intensity by 40%.
- Remove the grid overlay `::before` on the panel.
- The panel should feel like it belongs in the same dark theme as the rest of the page — NOT a jarring color block interruption.

### 7. Contact + Comments

- Form inputs: `var(--glass-clear)` background, `var(--glass-border)` border. Focus state: `border-color: var(--accent)` with `box-shadow: 0 0 0 2px var(--accent-glow)` — softer than current 3px ring.
- Social bento cards: icon color `var(--text-tertiary)` default → `var(--accent)` on hover.
- Pinned comment: `var(--glass-frost)` background + left `2px solid var(--accent)` indicator. **Remove** the gradient background.
- Like button pressed state: outlined style — `border-color: var(--accent)` + `color: var(--accent)`, **NOT** filled gradient.

### 8. Footer

- Remove top gradient `::before` bar → `1px solid var(--glass-border)`.
- Footer headings: `var(--text-tertiary)` instead of orange. More subdued.
- More compact padding.

### 9. Modals

- Backdrop blur: **20px** (from 8px) for deeper liquid glass depth.
- Modal card: `.glass` material with specular highlight.
- Border: `var(--glass-border)`, **NOT** orange.

---

## CRITICAL HTML FIXES (integrate into the refactor)

### Fix 1: "Download CV" button (line 166 in index.html)

Replace:
```html
<a class="btn btn-primary" href="#contact" id="download-cv" data-cv-pending="true">Download CV <svg class="icon"><use href="#i-download"/></svg></a>
```
With:
```html
<button class="btn btn-glass" disabled title="CV coming soon" style="opacity:0.45;cursor:default;">Download CV <svg class="icon"><use href="#i-download"/></svg></button>
```

### Fix 2: Contact form notice (before form fields, line 539)

Add this paragraph right after the `<h3 class="card-title">` inside the contact form:
```html
<p class="form-notice">⚠ This form is not connected to a mail server yet. Reach me at <a href="https://github.com/DDREMARC">github.com/DDREMARC</a>.</p>
```

Add this CSS for `.form-notice`:
```css
.form-notice {
  font-size: 0.82rem;
  color: var(--text-tertiary);
  padding: 12px 16px;
  border-radius: 12px;
  background: var(--accent-surface);
  border: 1px solid rgba(249, 115, 22, 0.1);
  margin-bottom: 8px;
  line-height: 1.5;
}
.form-notice a {
  color: var(--accent);
  text-decoration: underline;
  text-underline-offset: 3px;
}
```

### Fix 3: Social links in NAVBAR (lines 75–76 in index.html)

Remove the LinkedIn and Instagram links entirely from `.nav-social`. Only keep:
```html
<div class="nav-social">
  <a href="https://github.com/DDREMARC" target="_blank" rel="noopener noreferrer" aria-label="GitHub"><svg class="icon"><use href="#i-github"/></svg></a>
</div>
```

### Fix 4: Social bento cards with `data-pending="true"` (lines 560–568)

Add these inline styles to the pending social cards:
```css
.social-card[data-pending="true"] {
  opacity: 0.3;
  pointer-events: none;
  filter: grayscale(0.5);
}
```

---

## PHASE 3: POST-REFACTOR VISUAL QA

After implementing ALL changes above, open the refactored portfolio in the browser again and run a **second full visual audit.**

### QA CHECKLIST (must pass ALL 12 checks)

Open the page in the browser and verify each of these visually:

| # | Check | Pass Criteria |
|---|-------|---------------|
| 1 | **Glass depth** | Can you perceive at least 2 layers of depth on any glass card? (specular highlight + backdrop blur revealing content behind) |
| 2 | **Orange restraint** | Orange appears in max ~30% of the viewport at any scroll position (not 50% like before). It guides, not overwhelms. |
| 3 | **Text readability** | All body text on glass surfaces is readable WITHOUT squinting. No text below 4:1 contrast ratio. |
| 4 | **Hover consistency** | Hover over 5 different interactive elements (card, button, nav link, social icon, tab). They ALL use the same transition timing and elevation. |
| 5 | **No duplicates in pyramid** | Switch to Tech Stack tab. Count unique icons. Each icon appears EXACTLY once. Total: 15 icons in a 7-5-3 layout. |
| 6 | **Security panel harmony** | The security section feels like it belongs — same dark tone, same glass material, NOT a jarring orange color block. |
| 7 | **Modal polish** | Open a project modal. Glass backdrop, smooth entry animation, clean close button, no orange border. |
| 8 | **Mobile layout (375px)** | No horizontal overflow, no overlapping elements, no unreadable text. |
| 9 | **Button hierarchy** | The primary CTA ("Explorar Proyectos") looks MORE important than the secondary ("Contactar"). Clear visual weight difference. |
| 10 | **Preloader elegance** | Reload the page. The preloader is minimal and clean — no colorful circles, no heavy shadows. |
| 11 | **Particle subtlety** | Particles are visible but NOT distracting. Atmosphere, not a screensaver. |
| 12 | **Lanyard material** | The lanyard card uses the same glass material as the rest of the site. No solid orange border by default. |

**For any check that FAILS, fix it immediately and re-verify.**

### FINAL SCREENSHOT SUITE

Take and present final screenshots of:
1. Full hero section (desktop, ~1440px wide)
2. About + Bento section
3. Tech Stack pyramid (proving no duplicate icons)
4. Security panel (proving it's no longer a jarring orange block)
5. Project modal open
6. Full page at 375px mobile width

---

## HARD CONSTRAINTS

- **Files stay separated:** `index.html`, `styles.css`, `app.js`. No build tools, no npm, no frameworks.
- **Do NOT break a11y:** Preserve all `aria-*`, `role`, `tabindex`, skip-link, focus traps, keyboard navigation.
- **Do NOT break `prefers-reduced-motion`** support in JS or CSS.
- **Preserve ALL existing HTML comments** and code docstrings.
- **Keep `lang="es"`** and all Spanish UI text as-is.
- **WCAG AA contrast minimums:** 4.5:1 for body text, 3:1 for large text.
- **Do NOT rewrite** the JS Lanyard physics engine, particle system, or comment wall logic. Style hooks only.

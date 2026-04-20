{{-- Shared premium login page styles for all Filament panels --}}
{{-- Key Filament v4 classes confirmed: .fi-fo-field-label, .fi-input, .fi-simple-main --}}
<style>
/* ══════════════════════════════════════════
   RESET & FORCE DARK MODE ENTIRE PAGE
   ══════════════════════════════════════════ */

/* Force dark background ONLY on Simple Layout pages (auth) */
.fi-simple-layout,
.fi-simple-layout [class*="min-h-screen"],
.fi-simple-layout [class*="bg-white"],
.fi-simple-layout [class*="bg-gray"] {
    background-color: #0d111a !important;
    color: #e2e8f0 !important;
}

/* Also target the body if the simple main is present */
body:has(.fi-simple-main) {
    background-color: #0d111a !important;
    color: #e2e8f0 !important;
}

/* ══════════════════════════════════════════
   Animated gradient background
   ══════════════════════════════════════════ */
/* Only apply to body on simple layout */
.fi-simple-layout body,
body:has(.fi-simple-main) {
    background: #0d111a !important;
    background-image:
        radial-gradient(ellipse 800px 600px at 15% 20%, rgba(var(--login-accent-rgb, 245,158,11), .10) 0%, transparent 55%),
        radial-gradient(ellipse 600px 500px at 85% 80%, rgba(var(--login-accent-rgb, 245,158,11), .07) 0%, transparent 55%) !important;
    font-family: 'Inter', ui-sans-serif, system-ui, sans-serif !important;
    min-height: 100vh !important;
}

/* ══════════════════════════════════════════
   MAIN LOGIN CARD — glass dark
   ══════════════════════════════════════════ */
.fi-simple-main,
main.fi-simple-main {
    background: rgba(15, 20, 35, 0.88) !important;
    backdrop-filter: blur(28px) !important;
    -webkit-backdrop-filter: blur(28px) !important;
    border: 1px solid rgba(255, 255, 255, 0.10) !important;
    border-radius: 20px !important;
    box-shadow:
        0 0 0 1px rgba(255,255,255,.04),
        0 32px 80px rgba(0,0,0,.60),
        inset 0 1px 0 rgba(255,255,255,.06) !important;
    padding: 2rem !important;
    animation: card-in .5s cubic-bezier(.16,1,.3,1) both !important;
    color: #e2e8f0 !important;
}

@keyframes card-in {
    from { opacity: 0; transform: translateY(20px) scale(.98); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}

/* EVERYTHING inside the card must be light text */
.fi-simple-main *,
.fi-simple-main *::before,
.fi-simple-main *::after {
    border-color: rgba(255,255,255,.10) !important;
}

/* ══════════════════════════════════════════
   HEADINGS — must be white/light
   ══════════════════════════════════════════ */
.fi-simple-main h1,
.fi-simple-main h2,
.fi-simple-main h3,
.fi-simple-main [class*="fi-simple-header"],
.fi-simple-main .fi-simple-header-heading,
h1[class*="text-"],
.fi-heading {
    color: #f0f4ff !important;
    font-weight: 700 !important;
    letter-spacing: -0.025em !important;
}

/* App name / logo text — scoped to simple layout */
.fi-simple-layout .fi-logo,
.fi-simple-layout .fi-logo *,
.fi-simple-layout .fi-logo span,
.fi-simple-layout [class*="fi-logo"] {
    color: #f0f4ff !important;
}

/* ══════════════════════════════════════════
   LABELS — confirmed class: .fi-fo-field-label
   ══════════════════════════════════════════ */
.fi-simple-layout .fi-fo-field-label,
.fi-simple-layout .fi-fo-field-label label,
.fi-simple-layout .fi-fo-field-label span,
.fi-simple-main label,
.fi-simple-main [class*="fi-label"],
.fi-simple-main [class*="fi-fo-field-wrp-label"] label,
.fi-simple-layout .fi-label-wrp label,
.fi-simple-main .fi-fo-field-wrp > label,
.fi-simple-main span.text-sm.font-medium,
.fi-simple-main span[class*="text-gray"],
.fi-simple-main span[class*="text-sm"] {
    color: #94a3b8 !important;
    font-size: 0.82rem !important;
    font-weight: 500 !important;
    letter-spacing: 0.02em !important;
}

/* Required asterisk */
.fi-fo-field-label sup,
.fi-fo-field-label span[class*="text-danger"],
.fi-simple-main sup {
    color: #f87171 !important;
}


/* ══════════════════════════════════════════
   INPUT FIELDS — dark glass
   ══════════════════════════════════════════ */
.fi-simple-main input[type="text"],
.fi-simple-main input[type="email"],
.fi-simple-main input[type="password"],
.fi-simple-main input[type="search"],
.fi-simple-main input,
.fi-simple-main .fi-input {
    background-color: rgba(255,255,255,.06) !important;
    border: 1.5px solid rgba(255,255,255,.13) !important;
    border-radius: 10px !important;
    color: #e8edf5 !important;
    font-size: 0.9rem !important;
    box-shadow: none !important;
    transition: border-color .2s, box-shadow .2s, background-color .2s !important;
}

.fi-simple-main input::placeholder {
    color: rgba(148,163,184,.5) !important;
}

.fi-simple-main input:focus {
    background-color: rgba(255,255,255,.09) !important;
    border-color: rgba(var(--login-accent-rgb, 245,158,11), .55) !important;
    box-shadow: 0 0 0 3px rgba(var(--login-accent-rgb, 245,158,11), .18) !important;
    outline: none !important;
}

/* Input wrapper (Filament wraps inputs in this) */
.fi-simple-layout .fi-input-wrp,
.fi-simple-layout [class*="fi-input-wrp"] {
    background-color: rgba(255,255,255,.06) !important;
    border: 1.5px solid rgba(255,255,255,.13) !important;
    border-radius: 10px !important;
    color: #e8edf5 !important;
    box-shadow: none !important;
    transition: border-color .2s, box-shadow .2s !important;
}

.fi-input-wrp:focus-within,
[class*="fi-input-wrp"]:focus-within {
    border-color: rgba(var(--login-accent-rgb, 245,158,11), .55) !important;
    box-shadow: 0 0 0 3px rgba(var(--login-accent-rgb, 245,158,11), .18) !important;
}

/* Input inside wrapper */
.fi-input-wrp input,
[class*="fi-input-wrp"] input {
    background-color: transparent !important;
    border: none !important;
    box-shadow: none !important;
    color: #e8edf5 !important;
}

/* Password reveal icon */
.fi-input-wrp button,
.fi-input-wrp svg {
    color: #4b5563 !important;
}

.fi-input-wrp button:hover,
.fi-input-wrp button:hover svg {
    color: var(--login-accent, #f59e0b) !important;
}

/* ══════════════════════════════════════════
   SIGN IN BUTTON — accent gradient
   ══════════════════════════════════════════ */
.fi-simple-main button[type="submit"],
.fi-simple-main .fi-btn-primary,
.fi-simple-main .fi-form-actions button,
.fi-simple-main [data-slot="base"][class*="fi-btn"] {
    background: linear-gradient(
        135deg,
        rgba(var(--login-accent-rgb, 245,158,11), 1) 0%,
        rgba(var(--login-accent-rgb, 245,158,11), .82) 100%
    ) !important;
    border: none !important;
    border-radius: 12px !important;
    color: #ffffff !important;
    font-size: 0.95rem !important;
    font-weight: 600 !important;
    padding: 0.8rem 1.5rem !important;
    width: 100% !important;
    cursor: pointer !important;
    transition: transform .2s, box-shadow .2s, filter .2s !important;
    box-shadow: 0 4px 22px rgba(var(--login-accent-rgb, 245,158,11), .38) !important;
    letter-spacing: -0.01em !important;
}

.fi-simple-main button[type="submit"]:hover,
.fi-simple-main .fi-form-actions button:hover {
    transform: translateY(-2px) !important;
    filter: brightness(1.1) !important;
    box-shadow: 0 8px 30px rgba(var(--login-accent-rgb, 245,158,11), .5) !important;
}

.fi-simple-main button[type="submit"]:active {
    transform: translateY(0) !important;
}

/* Button text must be white */
.fi-simple-main button span,
.fi-simple-main .fi-form-actions button span,
.fi-simple-main [data-slot="base"] span {
    color: #ffffff !important;
}

/* ══════════════════════════════════════════
   CHECKBOX (Remember me)
   ══════════════════════════════════════════ */
.fi-simple-main input[type="checkbox"] {
    accent-color: var(--login-accent, #f59e0b) !important;
    background-color: rgba(255,255,255,.08) !important;
    border: 1pt solid rgba(255,255,255,.18) !important;
    width: 16px !important;
    height: 16px !important;
    border-radius: 4px !important;
}

.fi-simple-main [class*="fi-checkbox"] label,
.fi-simple-main .fi-fo-checkbox label {
    color: #64748b !important;
    font-size: 0.83rem !important;
}

/* ══════════════════════════════════════════
   ERROR / VALIDATION messages
   ══════════════════════════════════════════ */
.fi-simple-main [class*="fi-fo-field-wrp-error"],
.fi-simple-main p[class*="text-danger"],
.fi-simple-main [class*="fi-color-danger"],
.fi-simple-main [class*="validation"],
.fi-simple-main .text-red-600,
.fi-simple-main .text-danger-600 {
    color: #fca5a5 !important;
    font-size: 0.78rem !important;
}

/* ══════════════════════════════════════════
   SUBHEADING / small text
   ══════════════════════════════════════════ */
.fi-simple-main p,
.fi-simple-main span[class*="text-gray"],
.fi-simple-main [class*="fi-simple-header-subheading"] {
    color: #64748b !important;
}

/* ══════════════════════════════════════════
   HINT text (forgot password etc)
   ══════════════════════════════════════════ */
.fi-simple-main a,
.fi-simple-main [class*="fi-link"] {
    color: var(--login-accent, #f59e0b) !important;
    text-decoration: none !important;
    font-size: 0.82rem !important;
    transition: opacity .2s !important;
}

.fi-simple-main a:hover {
    opacity: .75 !important;
}

/* ══════════════════════════════════════════
   SECTION / form field gaps
   ══════════════════════════════════════════ */
.fi-simple-main hr,
.fi-simple-main [class*="fi-fo-field-wrp"] + [class*="fi-fo-field-wrp"] {
    border-color: rgba(255,255,255,.06) !important;
}

/* ══════════════════════════════════════════
   FOOTER area below card
   ══════════════════════════════════════════ */
.fi-simple-layout footer,
.fi-simple-layout [class*="fi-simple-footer"] {
    color: #1e293b !important;
}

/* ══════════════════════════════════════════
   BACK TO HOME BUTTON (injected via JS)
   ══════════════════════════════════════════ */
#back-to-home {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    color: #64748b;
    font-size: 0.78rem;
    font-weight: 500;
    text-decoration: none !important;
    padding: 0.38rem 0.8rem;
    border-radius: 8px;
    border: 1px solid rgba(255,255,255,.09) !important;
    background: rgba(255,255,255,.04) !important;
    transition: color .2s, background .2s, border-color .2s;
    margin-bottom: 1.25rem;
    width: fit-content;
    cursor: pointer;
}

#back-to-home:hover {
    color: #94a3b8 !important;
    background: rgba(255,255,255,.08) !important;
    border-color: rgba(255,255,255,.16) !important;
}

#back-to-home svg {
    width: 13px;
    height: 13px;
    color: inherit !important;
}

/* ══════════════════════════════════════════
   ROLE PILL (injected via JS)
   ══════════════════════════════════════════ */
.role-pill-wrap {
    display: flex;
    justify-content: center;
    margin-bottom: 1rem;
}

.role-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.28rem 0.9rem;
    border-radius: 999px;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    background: rgba(var(--login-accent-rgb, 245,158,11), .14) !important;
    color: var(--login-accent, #f59e0b) !important;
    border: 1px solid rgba(var(--login-accent-rgb, 245,158,11), .28) !important;
}

/* ══════════════════════════════════════════
   DARK SCROLLBAR
   ══════════════════════════════════════════ */
::-webkit-scrollbar { width: 5px; }
::-webkit-scrollbar-track { background: #0d111a; }
::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 3px; }

/* Google fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
</style>

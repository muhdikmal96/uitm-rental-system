---
name: hci-principles
description: Human-Computer Interaction (HCI) & UI/UX engineering skill combining Jakob Nielsen's 10 Usability Heuristics, Ben Shneiderman's 8 Golden Rules, Don Norman's Design Principles, and the Laws of UX (Fitts's, Hick's, Miller's, Jakob's). Use when designing, building, or auditing interactive flows, forms, modals, navigation, notifications, and error recovery in the UiTM NR Rental System.
---

# HCI & UI/UX Engineering Principles

Apply these foundational Human-Computer Interaction (HCI) laws before shipping any UI, form, modal, or user flow.

---

## 1. Jakob Nielsen's 10 Usability Heuristics

1. **Visibility of System Status:** Every action (submit, upload, verify, approve, reject, filter) must show immediate, clear feedback (loading state, progress, toast, or status badge) within 400ms (Doherty Threshold).
2. **Match Between System and the Real World:** Use natural domain language students and landlords understand (`Email Address`, `Monthly Rent`, `Review Listing`) — never internal dev terms (`Landing Page`, `Active Email`, `Payload`, raw URLs).
3. **User Control and Freedom:** Every modal, multi-step flow, and form needs a predictable exit (`Back` goes to the true previous step, `Cancel` closes without side effects, destructive/irreversible actions require confirmation).
4. **Consistency and Standards:** Identical actions across the app must use the exact same visual language, button placement, modal architecture (Teal Ocean `card-clay` + atmospheric top wash + 50/50 split actions), and terminology.
5. **Error Prevention:** Prevent errors before submission — disable invalid states only when obvious, keep `readonly`/auto-computed fields out of red error borders (highlight the source control like the map pin instead), and ask confirmation before high-impact actions (`Approve`, `Reject`, `Delete`, `Archive`).
6. **Recognition Rather Than Recall:** Keep labels, constraints, and previous inputs visible; preserve user-entered form values on validation errors; never force users to remember steps or copy raw URLs.
7. **Flexibility and Efficiency of Use:** Pre-fill known values (e.g., landlord bank holder name, saved DuitNow QR), provide clear shortcuts, and auto-scroll/focus the first invalid field on form errors.
8. **Aesthetic and Minimalist Design:** Remove redundant labels (`Back` text when a universal `<` icon is clear), remove boilerplate clutter (like Laravel's *"If you're having trouble clicking..."*), and keep badges/indicators from obscuring icons.
9. **Help Users Recognize, Diagnose, and Recover from Errors:** Show plain-language inline error messages directly below the offending control, keep placeholder text neutral, and clear the error immediately when the user fixes it.
10. **Help and Documentation:** Provide concise contextual micro-copy (`Recommended: ...`, format hints) right where decisions happen.

---

## 2. Ben Shneiderman's 8 Golden Rules

1. **Strive for consistency** across every page, modal, email, and notification.
2. **Enable frequent users to use shortcuts** (keyboard `Enter`/`Esc` in modals, pre-filled recurring fields).
3. **Offer informative feedback** for every action — both in-portal and via email when workflows cross roles (Landlord ↔ Admin ↔ Student).
4. **Design dialogs to yield closure** — clear start, middle, and completion confirmation (e.g., submission confirmation email + toast + redirect).
5. **Offer simple error handling** — never wipe user inputs on error; pinpoint and focus the exact issue.
6. **Permit easy reversal of actions** — confirmation modals before irreversible approvals/rejections, and clear edit/re-submit paths.
7. **Support internal locus of control** — the user drives navigation; never hijack `Back` to an unexpected page or lock submit buttons permanently on client-side validation failure.
8. **Reduce short-term memory load** — group related fields into numbered sections, show contextual summaries inside confirmation modals (e.g., property title being approved/rejected).

---

## 3. Don Norman's Principles & Laws of UX

- **Affordance & Signifiers:** Interactive elements must look clickable (`cursor-pointer`, hover elevation, clear contrast); locked `readonly` inputs must look non-editable and never mimic editable validation errors.
- **Mapping:** Controls must sit next to what they affect (inline errors under inputs, map pin errors under the map, `<` back button inside the top-left of the auth card).
- **Fitts's Law:** Primary CTAs and touch targets must be comfortably sized (`min-h-[36px]`–`44px`) with clear spacing so badges/overlays never block click targets.
- **Hick's Law:** Keep choices focused; avoid overwhelming users with ungrouped options.
- **Jakob's Law:** Match familiar web conventions (bell badge in top-right corner without covering the bell, `<` icon in top-left for back, `Esc`/backdrop click to close modals).

---

## 4. Pre-Ship HCI Audit Checklist

- [ ] **No silent actions:** High-impact actions (`Approve`, `Reject`, `Delete`, `Suspend`) have confirmation dialogs matching `card-clay` + atmospheric top wash.
- [ ] **Cross-role feedback:** Submitting, approving, or rejecting triggers both in-app notifications and branded emails.
- [ ] **Smart validation:** Errors appear only after submit, preserve all filled data, keep placeholders neutral, highlight the true actionable control (e.g., map for `distance_km`), and auto-clear on fix.
- [ ] **Clean overlays:** Notification badges, icons, and buttons never overlap or obscure each other.
- [ ] **Predictable navigation:** Every `Back` button goes to the logical previous step (or is omitted when mid-flow with a dedicated alternative like `Change email`).

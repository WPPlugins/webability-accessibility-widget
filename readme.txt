=== WebAbility Accessibility Widget ===
Contributors: subaigwebability
Tags: accessibility, WCAG, ADA, web accessibility, accessibility widget
Requires at least: 5.8
Tested up to: 6.9
Requires PHP: 7.4
Stable tag: 2.3.17
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

AI-powered accessibility widget for WCAG 2.2, ADA, Section 508, and EAA compliance. Includes accessibility profiles, text adjustments, color controls, and a built-in statement generator.

== Description ==

[WebAbility Accessibility Widget](https://www.webability.io/widget) is a powerful yet simple plugin that adds a comprehensive accessibility toolbar to your WordPress website. Our widget helps make your site compliant with [WCAG](https://www.webability.io/compliance/wcag) 2.2 AA, [ADA](https://www.webability.io/compliance/ada), [AODA](https://www.webability.io/compliance/aoda) and [EAA](https://www.webability.io/compliance/eaa) standards, ensuring equal access for all users.

* Fix compliance issues in minutes
* WebAbility.io helps you meet accessibility standards without manual coding or expensive audits.
* Auto-detect accessibility barriers across text, navigation, media, and forms
* Apply AI-powered real-time fixes to alt text, structure, and keyboard navigation
* Adapt to new standards like WCAG 2.2 with continuous updates

= Key Features =

* **Easy Setup**: One-click installation with automatic script generation
* **Customizable Position**: Choose from 6 positions (4 corners, plus center-left and center-right)
* **Pixel-Perfect Positioning**: Fine-tune widget placement with offset controls
* **Domain Verification**: Built-in verification system to ensure proper setup
* **Lightweight**: Minimal impact on your site's performance
* **Responsive Design**: Works seamlessly on all devices
* **Privacy Focused**: No visitor tracking or data collection. The plugin does send an anonymous diagnostic report to WebAbility if the Accessibility Statement fails to save, so we can fix the problem proactively — see External Services below.

= Accessibility Features =

* Webability Accessibility Widget lets users adjust text size, color contrast, and cursor settings
* Screen reader compatibility
* Keyboard navigation support
* Offer text-to-voice options for users who need auditory support
* The widget is fully customizable to match your brand while giving users the accessibility tools they need.

= Champion a more inclusive internet =

* Meet key compliance guidelines while staying welcoming to all users
* Show customers your brand values inclusivity and accessibility
* Create a safer, more respectful online space for every visitor
* Making your website accessible shouldn't be complicated--or expensive.

With WebAbility.io, you can meet global standards, protect your brand, and welcome every visitor confidently.


**Learn More**: [How to Make My WordPress Website Accessible in 2025: A Complete Guide](https://www.webability.io/blog/how-to-make-my-wordpress-website-accessible-in-2025-a-complete-guide)

== Installation ==

1. Sign up for [Webability](https://app.webability.io). If you already have an account, select **Log in**.
2. Add your domain in the **Add Domain** tab. Start your 30 or 15 day free trial.
3. In your WordPress dashboard, go to **Plugins > Add Plugins**. Search for WebAbility Accessibility Widget.
4. Select **Install Now**. Once it's installed, the **Install Now** button will change to Activate.
5. Select **Activate**.
3. Go to Settings > WebAbility to configure the widget.
4. Enable the widget and customize the position to your preference.
5. Use the verify button to ensure your domain is properly configured.

= Service Provider Information =

**Service Provider**: [WebAbility.io](https://www.webability.io/)
**Terms of Service**: https://www.webability.io/terms-of-use
**Privacy Policy**: https://www.webability.io/privacy-policy

By using this plugin, you acknowledge that your website will connect to WebAbility.io services as described above. We recommend reviewing WebAbility's terms of service and privacy policy to understand how they handle data.

**Note**: This plugin is developed to work with WebAbility.io services. You must have an active account with WebAbility.io for the widget to function properly.

== Frequently Asked Questions ==

= Do I need a WebAbility account? =

Yes, you need to register your domain at WebAbility.io to use this widget. The plugin includes a verification system to check if your domain is properly registered.

= Is the widget customizable? =

Yes! You can choose from 6 positions (4 corners plus center-left/center-right) and fine-tune the placement with pixel-perfect offset controls.

= Does this affect my site's performance? =

No, the WebAbility widget is designed to be lightweight and loads asynchronously to minimize any impact on your site's speed.

= Is it compatible with my theme? =

Yes, the WebAbility widget is designed to work with any WordPress theme as it's positioned absolutely on the page.

= Can I hide the widget for logged-in users? =

No — as of 2.3.5 the widget always shows for everyone, including logged-in users, so accessibility isn't lost for people who need it at checkout or in a members area.

= Is this GDPR compliant? =

The widget itself does not track or collect visitor data. The plugin does send one anonymous diagnostic report to WebAbility's error-tracking service if the Accessibility Statement fails to save in wp-admin (failure type, HTTP status, your site's domain, and plugin/WordPress/PHP versions — never statement content, login details, or visitor data). See External Services below; you can disable it there.

== Screenshots ==

1. Create your free WebAbility.io account.
2. Add your domain and start a free trial from the WebAbility dashboard.
3. The accessibility widget on your site: language, profiles, content and color adjustments.
4. The WebAbility widget in place on a page.
5. Widget Design tab in WordPress: position, size, language, trigger icon and the Load timing option.

== Changelog ==

= 2.3.17 =
* The widget loads from enhancer.webability.io, the host our guides publish. The older widget-v2.webability.io and widget.webability.io names keep working; nothing changes on your site.

= 2.3.16 =
* Custom trigger mode hides the launcher again, as the setting describes.
* Keyboard focus is visible on the Widget Status toggle.
* Four admin text colours now meet the WCAG AA contrast minimum.

= 2.3.15 =
* Verify Installation shows "Could not reach the verification service" when the WebAbility API fails. Before, it showed "Not detected — register" even for registered domains.
* An API failure no longer clears the stored "Domain verified" state.

= 2.3.14 =
* Widget language list now has all 42 languages the widget supports (was 15).
* Widget Design tab notes that launcher settings saved in the WebAbility dashboard take priority.
* Removed script attributes the widget ignores.

= 2.3.13 =
* Removed unused scanner code and its styles. No visible changes.

= 2.3.12 =
* Error reports now go to errors.webability.io. Shorter External Services text. No other changes.

= 2.3.11 =
* DOCS: Removed listing claims that didn't match shipped code (Accessibility Scanner / Native WordPress Fixes — that feature is not currently active), fixed the privacy/GDPR wording to match the plugin's existing diagnostic-report disclosure, fixed the position count (6, not 8) and the "hide for logged-in users" FAQ answer (that option was removed in 2.3.5). Added a top-level External Services section. No functional changes.

= 2.3.10 =
* NEW: "Load timing" option on the Widget Design tab. Choose Immediate (default, unchanged output), After the page is idle, or On first interaction. The lazy options add data-asw-init to the widget script tag and reduce the widget's share of your page load score; they delay the accessibility fixes by the same amount. Custom Trigger mode always loads immediately.
* FIX: The Widget Design tab no longer resets a saved Compact Widget or Custom Trigger icon to Full Widget when the page is opened and saved again. The icon-type check ran before its list of valid values was defined, so every stored value looked invalid.

= 2.3.9 =
* FIX: "Publish as Page" no longer gets blocked by hosting firewalls (ModSecurity/WAF). Some hosts inspected the save request, saw raw HTML in it, and rejected it with a 403 error before it ever reached WordPress. The statement is now sent in an encoded envelope (with identical WordPress-side sanitization), and if a firewall still blocks the save, the error message now names the firewall page and tells you exactly what to ask your host. Reported via fleet diagnostics (statement_save_failed: http_403).

= 2.3.8 =
* FIX: "Publish as Page" on the Accessibility Statement now recovers automatically from an expired/cached security token. Previously, sites with a caching or security plugin could serve a stale token and the save kept failing even after reloading; the plugin now fetches a fresh token and retries the save once, transparently. Reported via fleet diagnostics (statement_save_failed: bad_nonce).

= 2.3.7 =
* NEW: Anonymous error diagnostics — when the Accessibility Statement fails to save, the plugin reports the failure type (e.g. expired session, security/cache plugin blocking the request) to WebAbility so we can fix issues proactively. No statement content or personal data is sent. Disable with the WEBABILITY_ACWG_DISABLE_REPORTING constant or the webability_acwg_error_reporting_enabled filter.

= 2.3.6 =
* FIX: "Publish as Page" on the Accessibility Statement now shows the real reason a save failed (expired session, or a security/firewall plugin blocking the request) instead of a generic "Error saving"
* FIX: Expired security token on statement save now returns a clear "session expired — please reload" message
* FIX: Republishing a statement whose page was deleted/trashed now creates a fresh page instead of failing

= 2.3.5 =
* Removed the "Hide for logged-in / admin users" option — it hid the widget from ALL logged-in users (including logged-in customers on WooCommerce shops), undermining accessibility for the people who need it at checkout. The widget now always shows for everyone.

= 2.3.4 =
* Widget is now enabled by default on fresh installs — activating the plugin shows the widget immediately, no settings visit required
* Existing installs keep their saved Widget Status setting

= 2.3.3 =
* FIX: Trigger Size dropdown (small / medium / large) now actually resizes the launcher icon — was a silent no-op in 2.3.x because the size selection wasn't being projected into the widget's icon-type attribute. Reported by a customer on a German keratoconus-specialist site.

= 2.3.2 =
* Improved AI accessibility
* Bug fixes

= 2.3.1 =
* FIX: Resolve all WCAG AA violations across admin tabs (axe-core 4.9.1 clean)
* FIX: Add aria-labels to color swatches, color picker, language select
* FIX: Link offset inputs to labels on Settings tab
* FIX: Color contrast on offset units, preview URL, verify message
* FIX: Add underline to statement output links
* FIX: Extend focus-visible styles to Design and Statement tabs
* FIX: Bump touch targets to 44px minimum (WCAG 2.5.8)

= 2.3.0 =
* CHORE: Remove dead code from scanner
* CHORE: Clean up uninstall script

= 2.2.0 =
* NEW: Built-in Accessibility Scanner -- scan your site for WCAG issues directly from WP admin
* NEW: Native WordPress Fixes -- fix image alt text, heading hierarchy, empty links at the WordPress level
* NEW: Theme-level fixes -- auto-inject skip navigation, focus indicators, and lang attribute
* NEW: Tabbed admin interface -- Widget Settings and Scanner tabs
* NEW: Fix All button for batch auto-fixing
* NEW: Scan history and progress tracking

= 2.1.0 =
* NEW: Language selector -- choose widget language or auto-detect from site locale
* NEW: Icon type selector -- 7 icon styles to match your brand
* NEW: 8 widget positions -- added center-right, center-left, top-center, bottom-center
* NEW: Analyzer integration -- optional data-asw-analyzer attribute for AI-powered fix suggestions
* IMPROVED: Script loading rewritten for cleaner attribute handling and better compatibility

= 2.0.0 =
* MAJOR UPDATE: Moved plugin to top-level admin menu for better accessibility
* Updated to WebAbility Widget v2 with enhanced features
* Added accessibility icon (universal access) to admin menu
* Improved user experience with prominent menu placement
* Better integration with WordPress admin interface

= 1.0.0 =
* Initial release
* Automatic script generation
* Customizable widget positioning
* Domain verification system
* Offset controls for precise placement
* Multi-language support preparation
* WordPress 6.8 compatibility

== Upgrade Notice ==

= 2.3.17 =
The widget loads from our published host. No setting or appearance changes.

= 2.3.16 =
Fixes the custom trigger launcher, keyboard focus on the Widget Status toggle, and four low-contrast admin text colours.

= 2.3.15 =
Verify no longer reports a registered domain as not detected during an API outage.

= 2.3.14 =
Adds 27 widget languages.

= 2.3.13 =
Removes unused code. No visible changes.

= 2.3.12 =
Error reports now go to a WebAbility address. No other changes.

= 2.3.11 =
Docs-only release: corrected listing/FAQ claims to match shipped functionality. No functional changes.

= 2.3.3 =
Fix: Trigger Size dropdown (small / medium / large) now correctly resizes the launcher icon. Update to make the size setting work.

= 2.3.1 =
Fix: All admin tabs now pass WCAG AA (axe-core clean). Improved touch targets, focus indicators, color contrast, and form labels.

= 2.2.0 =
New: Built-in accessibility scanner with native WordPress fixes. Scan for WCAG issues and fix them directly in your dashboard.

= 2.1.0 =
New: Language selector, 8 widget positions, icon type selector, analyzer integration. Improved script loading.

= 2.0.0 =
Major update with improved admin interface and Widget v2. Plugin now appears as top-level menu item with accessibility icon.

= 1.0.0 =
Initial release of WebAbility Accessibility Widget. Simple setup and powerful accessibility features.

== Support ==

Contact the Webability support team at support@webability.io

== Privacy Policy ==

The WebAbility widget does not collect or track personal data from your site visitors. See External Services below for the one diagnostic report the plugin itself can send to WebAbility.

== External Services ==

This plugin connects to the following WebAbility services:

**WebAbility.io** (required) — the widget script is loaded from webability.io's CDN so it can render the accessibility toolbar and apply your configured fixes. Your site's domain is sent so WebAbility can serve the correct configuration. See [WebAbility's Terms of Service](https://www.webability.io/terms-of-use) and [Privacy Policy](https://www.webability.io/privacy-policy).

**WebAbility error reports** — if saving the Accessibility Statement fails, the plugin sends a short error report (error type, site domain, version numbers) to errors.webability.io so we can fix it. To turn it off, add `define('WEBABILITY_ACWG_DISABLE_REPORTING', true);` to wp-config.php.

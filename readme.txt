=== Imfy Image Compressor ===
Contributors: ranjan
Tags: image, compression, webp, resize, seo, google discover
Requires at least: 5.8
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 3.3.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Automatically resize, compress, and convert images to WebP. SEO-friendly with responsive picture tags.

== Description ==

**Imfy Image Compressor** is a lightweight, powerful tool inspired by premium plugins but designed for performance and simplicity.

Key Features:
*   **Smart Resizing**: Automatically limits image width to 1400px (Settings available).
*   **Compression**: Redues file size without visible quality loss.
*   **WebP Generation**: Creates next-gen WebP formats.
*   **Frontend Serving**: Automatically replaces `<img>` with seo-friendly `<picture>` tags.
*   **SEO Automation**: Renames files to `post-title.jpg` and sets Alt Text automatically.
*   **Mobile Optimized**: Serves responsive WebP images for mobile core web vitals.
*   **AMP Safe**: Automatically detects and respects AMP pages.

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/imfy-compressor` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Use the Settings->Imfy Compressor screen to configure.

== Frequently Asked Questions ==

= Does it delete my original images? =
No, it optimizes them in place. The WebP version is created alongside.

= Is it compatible with LiteSpeed? =
Yes! Just uncheck "Serve WebP" if you prefer LiteSpeed to handle the display logic.

== Changelog ==

= 3.3.0 =
*   Added AMP WebP Support (Direct Replacement).
*   Refactored for WordPress Repository Code Standards.

= 3.2.0 =
*   Refactored for commercial release structure.
*   Added AMP compatibility.
*   Added Settings View separation.

= 3.0.0 =
*   Added Frontend WebP Serving.
*   Added Responsive Srcset support.

= 2.0.0 =
*   Added WebP generation.
*   Added SEO Renaming.

= 1.0.0 =
*   Initial release.

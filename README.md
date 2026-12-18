# KMBK Page Engine

An open, calm, and fast visual page builder for WordPress — built with an airy studio interface, plain-English controls anyone can understand, zero external bloat, and a clean Free + Pro add-on architecture.

## Free Core Features (v1.2.2)

- **Open, Elegant Visual Studio:** Light-first architectural studio canvas (plus 1-click Dark Studio toggle), clean floating glass top bar, integrated **Add Blocks / Edit Selected** sidebar, slide-over **Layers** outline, Undo/Redo, **Copy / Paste Style** (`Ctrl+Shift+C` / `Ctrl+Shift+V`), **Right-Click Context Menu**, **Floating Inline Rich-Text Toolbar**, and Quick Search (`Ctrl+K`).
- **Page Layout Templates:** Switch any page between **Theme Default**, **Full-Width**, and **Blank Canvas** (ideal for landing pages without theme header/footer clutter).
- **26 Ready-to-Use Free Blocks:** Section, Group / Box, 2/3/4-Column Rows, Heading, Paragraph, Button, **Icon Box** (24 built-in inline SVGs), **Icon Checklist**, **Pricing Card** (with Monthly/Yearly toggle), **Testimonial**, **Progress Bar**, **Social & Share Buttons**, **Auto Table of Contents**, Navigation Menu, Image (with built-in Media Picker + Upload & Lightbox), **Video** (YouTube thumbnail facade, poster-based Vimeo click-to-play or lazy iframe, and MP4), **Photo Gallery** (with prev/next lightbox), Photo Slider, Tabs, FAQ / Accordion, Location Map, File Download, Divider Line, Blank Space, Shortcode, and Embed / HTML.
- **Full Responsive Design Controls:** Independent **Top / Right / Bottom / Left** Padding & Margin, complete Typography controls (font family, weight, line-height, letter-spacing, transform, max-width), Gradients, Overlays, Ambient Background Video, Custom CSS Grid tracks, Sticky positioning, Z-Index, Per-Device Visibility (Desktop / Tablet / Phone), Mobile Reverse Column Order, and rich Hover / Focus states.
- **Performance & GDPR Ready:** Conditional per-page asset loading (loads zero CSS/JS on non-builder pages) and **Self-Hosted Local Google Fonts** (automatically caches Google Fonts locally in `wp-content/uploads/kmbk-page-engine/fonts/` for zero external font requests).
- **Global Design System:** Shared brand colors and reusable CSS variables, plus editable typography and spacing tokens that can be applied to blocks as reusable styles.
- **Accessibility Check:** Editor preview checks for heading order, missing image alt attributes, untitled embedded content, unnamed links or buttons, unlabelled form controls, and measurable text contrast. It is an assistive check, not a WCAG certification.
- **12 Starter Sections & Full-Page Layouts:** Hero, 3-Col Highlights, Photo + Story Split, 3-Tier Pricing Table, Testimonials Grid, Team Cards, Contact + Map Split, FAQ, Dark CTA, plus 1-click **Full SaaS Landing Page** and **Local Business Homepage** templates.
- **Page History & Portability:** Automatic 15-version Page History snapshots, Backup / Import JSON, existing WordPress content loaded into the canvas when no Page Engine layout is saved, 1-click Import Existing WordPress Content, automatic legacy PageCraft meta migration, and automatic HTML sync for SEO.

## Optional Add-On: KMBK Page Engine Pro

Install the companion **KMBK Page Engine Pro** add-on alongside KMBK Page Engine Core to add:

- **Full-Site Theme Builder & Popups:** Sticky & Transparent Site Headers, Footers, automatic Theme Header/Footer replacement, Include/Exclude Display Conditions, Single/Archive/404/Search/WooCommerce templates, Popups (Delay / Exit Intent / Scroll Depth % / Inactivity / Click + Modal, Slide-In, Top Bar & Fullscreen styles + Cooldown days), Saved Synced Blocks, and Coming Soon / Maintenance Mode.
- **Single-Post & WooCommerce Blocks:** Dynamic **Post Content**, **Featured Image**, **Post Meta Bar**, **Post Comments**, **Breadcrumbs**, **Store Products Grid** (category/sale/featured/sort filters + AJAX Add to Cart), **WooCommerce Single Product**, and **Mini Cart Button**.
- **Dynamic Content & Advanced Visibility:** Filterable CPT & Blog Posts Grid (auto-detects CPT taxonomies), expanded Smart Tags (`{site_name}`, `{post_title}`, `{post_url}`, `{featured_image}`, `{woo_price}`, `{woo_cart_count}`, `{meta:...}`, `{acf:...}`), and Conditional Visibility Rules (user roles, date schedules, URL query params, WooCommerce cart state, post meta / ACF values).
- **Hardened Contact & Lead Forms + Inbox:** Server-verified form settings, **Form Submissions Admin Inbox** with search & **CSV Export**, Select/Radio/Checkbox/Consent/Hidden fields, custom recipient/subject/Reply-To, visitor confirmation autoresponder, post-submit redirect, optional **Cloudflare Turnstile** protection, file uploads (whitelist + size cap), webhooks, and frontend post submissions.
- **8 Pro Showcase & Motion Blocks:** Before & After Image Slider, Animated Headline, Feature Card, Scrolling Banner, Animated Number Counter, Animated Line Art, Live Clock, and **Countdown Timer** (fixed or evergreen), plus Section Decorative Edge Dividers.
- **Site & Developer Tools:** Image Health Check, Safe SVG Uploads, Site-Wide Custom Code (CSS / Head / Footer), and REST API (`kmbk-page-engine/v1/*`).

## License

KMBK Page Engine is open-source software licensed under the [GNU General Public License v2.0 or later](LICENSE) (`GPL-2.0-or-later`).

## External services

The plugin can connect to these third-party services when the corresponding feature is used:

- **Google Fonts** — If a Google Font is selected and local font caching is disabled, visitors' browsers request font stylesheets and font files from Google. With local caching enabled, the WordPress server downloads and caches those files in the site's uploads directory. Google may receive the request's IP address and technical request information. See [Google's Privacy Policy](https://policies.google.com/privacy).
- **OpenStreetMap** — Location Map blocks display an embedded map from OpenStreetMap. A visitor's browser connects to OpenStreetMap to load the map and shares standard request information such as IP address. See the [OpenStreetMap Foundation Privacy Policy](https://osmfoundation.org/wiki/Privacy_Policy).
- **YouTube and Vimeo** — YouTube thumbnails may load from YouTube before playback, and the player loads when a visitor chooses to play. Without a poster image, Vimeo's iframe is output with lazy loading and the browser may contact Vimeo when it approaches the viewport; with a poster, the player loads after a click. See [Google's Privacy Policy](https://policies.google.com/privacy) and [Vimeo's Privacy Policy](https://vimeo.com/privacy).

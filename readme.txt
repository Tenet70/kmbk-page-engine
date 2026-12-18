=== KMBK Page Engine ===
Contributors: tenet70
Tags: page builder, visual editor, drag and drop, landing pages, design
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.2.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Fast visual page builder with 26 blocks, accessibility check, design system, Blank Canvas templates, local Google Fonts, and 12 starter layouts.

== Description ==

KMBK Page Engine is an open, distraction-free visual page builder designed so anyone can build clean, fast pages without wrestling with cluttered panels or bloated scripts.

= Core Features (Free) =

* **Open, Airy Visual Studio:** Light-first design studio (with 1-click Dark Studio mode), slide-over **Layers** outline, Undo/Redo, **Copy / Paste Style** (`Ctrl+Shift+C` / `Ctrl+Shift+V`), **Right-Click Context Menu**, **Floating Inline Rich-Text Toolbar**, and Quick Search (`Ctrl+K`).
* **Blank Canvas & Full-Width Page Templates:** Switch any page between Theme Default, Full-Width, or Blank Canvas directly in the studio bar.
* **26 Ready-to-Use Free Blocks:** Section, Group / Box, 2/3/4-Column Rows, Heading, Paragraph, Button, Icon Box (24 inline SVGs), Icon Checklist, Pricing Card (with Monthly/Yearly toggle), Testimonial, Progress Bar, Social & Share Buttons, Auto Table of Contents, Navigation Menu, Image (with Media Picker & Lightbox), Video (YouTube thumbnail facade, poster-based Vimeo click-to-play or lazy iframe, and MP4), Photo Gallery (with prev/next lightbox), Photo Slider, Tabs, FAQ / Accordion, Location Map, File Download, Divider Line, Blank Space, Shortcode, and Embed / HTML.
* **Full Responsive Design & Typography:** Independent Top/Right/Bottom/Left Padding & Margin, Font Family, Weight, Line Height, Letter Spacing, Text Transform, Max Width, Gradients, Background Overlays & Ambient Video, Sticky positioning, Per-Device Visibility, Mobile Reverse Order, and Hover/Focus states.
* **Fast & GDPR-Friendly:** Conditional per-page asset loading and optional self-hosted local Google Fonts caching.
* **Global Design System:** Shared colors and CSS variables, reusable typography and spacing tokens, and style presets that can be applied to blocks.
* **Accessibility Check:** Review heading order, missing image alt attributes, untitled embedded content, unnamed links or buttons, unlabelled form controls, and measurable text contrast in the editor preview. This is a helpful check, not a complete accessibility evaluation or WCAG certification.
* **12 Starter Layouts & Full Pages:** Hero, 3-Col Highlights, Photo + Story Split, 3-Tier Pricing Table, Testimonials Grid, Team Cards, Contact + Map Split, FAQ, Dark CTA, plus 1-click Full SaaS Landing Page and Local Business Homepage kits.

= Optional Add-On: KMBK Page Engine Pro =

Install the companion **KMBK Page Engine Pro** add-on for Full-Site Theme Builder (Sticky/Transparent Headers, Footers, Theme Replacement, Display Conditions, Single/Archive/404/Search/WooCommerce templates), Popups (Scroll/Exit/Inactivity/Delay + Cooldown), Saved Synced Blocks, Single-Post & WooCommerce Blocks, Form Submissions Inbox + CSV Export + Cloudflare Turnstile, Filterable CPT & WooCommerce Grids, Smart Dynamic Tags, Advanced Visibility Rules, 8 Pro Showcase Blocks (including Countdown Timer), Image Health Check, Safe SVG Uploads, Site-Wide Code, and REST API.

== External Services ==

KMBK Page Engine can connect to third-party services when the site owner uses these features:

* **Google Fonts:** If a Google Font is selected and local font caching is disabled, visitors' browsers request font stylesheets and font files from Google. With local caching enabled, the WordPress server downloads and caches those files in the site's uploads directory. Google may receive the request's IP address and technical request information. See https://policies.google.com/privacy.
* **OpenStreetMap:** Location Map blocks display an embedded map from OpenStreetMap. A visitor's browser connects to OpenStreetMap to load the map and shares standard request information such as IP address. See https://osmfoundation.org/wiki/Privacy_Policy.
* **YouTube and Vimeo:** YouTube thumbnails may load from YouTube before playback, and the player loads when a visitor chooses to play. Without a poster image, Vimeo's iframe is output with lazy loading and the browser may contact Vimeo when it approaches the viewport; with a poster, the player loads after a click. See https://policies.google.com/privacy and https://vimeo.com/privacy.

== Installation ==

1. Upload the `kmbk-page-engine` folder to `/wp-content/plugins/` or upload `kmbk-page-engine.zip` via **Plugins -> Add New -> Upload Plugin**.
2. Activate **KMBK Page Engine** through the **Plugins** menu.
3. Open any Page or Post and click **Edit with KMBK Page Engine** to launch the studio.

== Frequently Asked Questions ==

= What happens when I open an existing WordPress page? =

If there is no saved Page Engine layout, existing WordPress page content is loaded into the studio as a starting layout. This does not change the page until you choose Save Draft or Publish. Imported content may not retain all styling from its original blocks.

= Does KMBK Page Engine lock features or limit how many pages I can build? =

No. KMBK Page Engine Free supports unlimited pages, unlimited sections, and all 26 core blocks with no usage caps.

= Will my content stay safe if I switch themes? =

Yes. KMBK Page Engine keeps a clean HTML copy synced into your standard WordPress content automatically for search engines and portability.

== Changelog ==

= 1.2.3 =
* Updated `Tested up to` header to WordPress 7.2.
* Shortened the `readme.txt` short description to stay within the 150-character limit.

= 1.2.2 =
* Added fine-grained scroll entrance animation controls: direction, speed presets, duration (ms), start delay (ms), easing/feel, travel distance (px), and section stagger interval (ms).
* Exposed additional entrance effects (Zoom Out, Wipe Left/Right/Up/Down, 3D Perspective Flip, Dynamic Skew Settle) in the Animate tab and live preview.
* Added `filemtime()` asset cache-busting for studio and frontend CSS/JS.

= 1.2.1 =
* Fixed Page Engine layouts appearing in the theme header and footer by limiting content replacement to the main post loop.

= 1.2.0 =
* Added an editor accessibility check for heading order, image alt attributes, embedded-content titles, accessible control names, form labels, and measurable text contrast.
* Extended Brand Styles with reusable typography and spacing tokens and block-level token presets.
* Grouped secondary studio actions in a responsive menu to keep Save Draft and Publish visible.
* Added validated design-system data handling for editor saves and the Pro design-system API.
* Loaded existing WordPress content into the editor when no Page Engine layout is saved; changes are not persisted until the user saves.
* Documented third-party services used by optional fonts, maps, and video blocks.

= 1.1.0 =
* Added 10 new Free blocks (26 total): Icon Box, Icon Checklist, Pricing Card with Monthly/Yearly toggle, Testimonial, Progress Bar, Social & Share, Table of Contents, Video (YouTube thumbnail facade, poster-based Vimeo click-to-play or lazy iframe, and MP4), Photo Gallery with prev/next lightbox, plus 3-Column & 4-Column Row presets.
* Added Blank Canvas & Full-Width page layout templates directly selectable inside the Studio top bar.
* Added independent Top/Right/Bottom/Left Padding & Margin, full Typography controls, Gradients, Overlays, Ambient Video backgrounds, Sticky positioning, Z-Index, Per-Device Visibility, Mobile Reverse Order, and expanded Hover/Focus states.
* Added Copy / Paste Style (`Ctrl+Shift+C` / `Ctrl+Shift+V`), Right-Click Context Menu, Floating Inline Rich-Text Formatting Toolbar, and 12 Starter Section & Full-Page Layouts.
* Added Conditional per-page asset loading and Self-Hosted GDPR Local Google Fonts caching.
* Fixed XSS HTML escaping in split-text animations, decoupled interactive JS widgets from animation toggle, renamed legacy CSS keyframes, and added automatic legacy PageCraft meta migration + row-action cleanup.

= 1.0.0 =
* Initial release of KMBK Page Engine Free with the redesigned open Light/Dark Studio UI, plain-English inspector, 16 core blocks, Brand Styles, Starter Layouts, Media Picker, Page History, and responsive breakpoint styling.

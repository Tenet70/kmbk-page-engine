<?php
/**
 * PageCraft Full-Screen Visual Studio Canvas Template.
 *
 * @package PageCraft
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo esc_html( sprintf( /* translators: %s: page title */ __( 'PageCraft Studio — %s', 'pagecraft' ), $post->post_title ? $post->post_title : __( 'Untitled Page', 'pagecraft' ) ) ); ?></title>
	<?php wp_print_styles( array( 'pagecraft-studio', 'pagecraft-frontend' ) ); ?>
</head>
<body class="pcft-studio theme-light">

	<!-- Top Studio Bar -->
	<header class="pcft-topbar">
		<div class="pcft-bar-left">
			<a href="<?php echo esc_url( get_edit_post_link( $post->ID, 'raw' ) ); ?>" class="pcft-back-btn" title="<?php esc_attr_e( 'Return to WordPress Admin', 'pagecraft' ); ?>">
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
				<span><?php esc_html_e( 'Exit', 'pagecraft' ); ?></span>
			</a>

			<div class="pcft-brand-divider" aria-hidden="true"></div>

			<span class="pcft-brand-mark" aria-hidden="true">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="8" height="8" rx="2.5" fill="#4f46e5"/><rect x="13" y="3" width="8" height="8" rx="2.5" fill="#818cf8"/><rect x="3" y="13" width="18" height="8" rx="2.5" fill="#c7d2fe"/></svg>
			</span>

			<input type="text" id="pcft-page-title" class="pcft-title-input" value="<?php echo esc_attr( $post->post_title ); ?>" placeholder="<?php esc_attr_e( 'Untitled Page', 'pagecraft' ); ?>" aria-label="<?php esc_attr_e( 'Page Title', 'pagecraft' ); ?>" />

			<button type="button" class="pcft-ghost-btn" id="pcft-toggle-layers" aria-expanded="false" title="<?php esc_attr_e( 'View Page Outline & Layers', 'pagecraft' ); ?>">
				<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
				<span><?php esc_html_e( 'Layers', 'pagecraft' ); ?></span>
			</button>

			<div class="pcft-icon-pair">
				<button type="button" class="pcft-icon-btn" id="pcft-undo-btn" title="<?php esc_attr_e( 'Undo (Ctrl+Z)', 'pagecraft' ); ?>" disabled>
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7v6h6"/><path d="M21 17a9 9 0 0 0-9-9 9 9 0 0 0-6 2.3L3 13"/></svg>
				</button>
				<button type="button" class="pcft-icon-btn" id="pcft-redo-btn" title="<?php esc_attr_e( 'Redo (Ctrl+Y)', 'pagecraft' ); ?>" disabled>
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 7v6h-6"/><path d="M3 17a9 9 0 0 1 9-9 9 9 0 0 1 6 2.3l3 2.7"/></svg>
				</button>
			</div>
		</div>

		<div class="pcft-bar-center">
			<div class="pcft-device-pill" role="group" aria-label="<?php esc_attr_e( 'Preview Screen Size', 'pagecraft' ); ?>">
				<button type="button" class="pcft-dev-btn active" data-device="desktop" title="<?php esc_attr_e( 'Desktop View (Default)', 'pagecraft' ); ?>">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
					<span><?php esc_html_e( 'Desktop', 'pagecraft' ); ?></span>
				</button>
				<button type="button" class="pcft-dev-btn" data-device="tablet" title="<?php esc_attr_e( 'Tablet View (768px)', 'pagecraft' ); ?>">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="2" width="16" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
					<span><?php esc_html_e( 'Tablet', 'pagecraft' ); ?></span>
				</button>
				<button type="button" class="pcft-dev-btn" data-device="mobile" title="<?php esc_attr_e( 'Phone View (390px)', 'pagecraft' ); ?>">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
					<span><?php esc_html_e( 'Phone', 'pagecraft' ); ?></span>
				</button>
			</div>
			<input type="number" id="pcft-custom-bp" class="pcft-bp-input" placeholder="Auto" min="320" max="2200" title="<?php esc_attr_e( 'Custom preview width in pixels', 'pagecraft' ); ?>" />
		</div>

		<div class="pcft-bar-right">
			<button type="button" class="pcft-icon-btn" id="pcft-open-cmd" title="<?php esc_attr_e( 'Quick Search (Ctrl+K)', 'pagecraft' ); ?>">
				<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
			</button>

			<button type="button" class="pcft-ghost-btn" id="pcft-open-design" title="<?php esc_attr_e( 'Brand Colors, Fonts & Saved Styles', 'pagecraft' ); ?>">
				<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="13.5" cy="6.5" r=".5" fill="currentColor"/><circle cx="17.5" cy="10.5" r=".5" fill="currentColor"/><circle cx="8.5" cy="7.5" r=".5" fill="currentColor"/><circle cx="6.5" cy="12.5" r=".5" fill="currentColor"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.9 0 1.6-.7 1.6-1.6 0-.4-.2-.8-.4-1.1-.3-.3-.4-.7-.4-1.1 0-.9.7-1.6 1.6-1.6H16c3.3 0 6-2.7 6-6 0-4.9-4.5-8.6-10-8.6Z"/></svg>
				<span><?php esc_html_e( 'Brand', 'pagecraft' ); ?></span>
			</button>

			<button type="button" class="pcft-ghost-btn" id="pcft-open-templates" title="<?php esc_attr_e( 'Insert Ready-Made Starter Sections', 'pagecraft' ); ?>">
				<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
				<span><?php esc_html_e( 'Layouts', 'pagecraft' ); ?></span>
			</button>

			<!-- Clean More Dropdown -->
			<div class="pcft-more-wrap">
				<button type="button" class="pcft-icon-btn" id="pcft-more-btn" aria-expanded="false" title="<?php esc_attr_e( 'More Studio Options', 'pagecraft' ); ?>">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/></svg>
				</button>
				<div class="pcft-more-menu" id="pcft-more-menu">
					<button type="button" class="pcft-menu-item" id="pcft-open-revisions"><?php esc_html_e( 'Page History (Revisions)', 'pagecraft' ); ?></button>
					<button type="button" class="pcft-menu-item" id="pcft-open-export"><?php esc_html_e( 'Backup / Import Page', 'pagecraft' ); ?></button>
					<button type="button" class="pcft-menu-item" id="pcft-toggle-theme"><?php esc_html_e( 'Switch Light / Dark Studio', 'pagecraft' ); ?></button>
					<div class="pcft-menu-sep"></div>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=pagecraft-settings' ) ); ?>" class="pcft-menu-item"><?php esc_html_e( 'PageCraft Settings', 'pagecraft' ); ?></a>
				</div>
			</div>

			<a href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>" target="_blank" class="pcft-ghost-btn" title="<?php esc_attr_e( 'Open Live Page in New Tab', 'pagecraft' ); ?>">
				<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
				<span><?php esc_html_e( 'Preview', 'pagecraft' ); ?></span>
			</a>

			<button type="button" class="pcft-btn-secondary" id="pcft-draft-btn"><?php esc_html_e( 'Save Draft', 'pagecraft' ); ?></button>
			<button type="button" class="pcft-btn-primary" id="pcft-save-btn"><?php esc_html_e( 'Publish', 'pagecraft' ); ?></button>
		</div>
	</header>

	<!-- Slide-Over Page Layers Panel -->
	<div class="pcft-layers-drawer" id="pcft-layers-drawer">
		<div class="pcft-drawer-head">
			<div>
				<strong><?php esc_html_e( 'Page Layers', 'pagecraft' ); ?></strong>
				<span class="pcft-subhint"><?php esc_html_e( 'Click any item to jump to it', 'pagecraft' ); ?></span>
			</div>
			<div style="display:flex;gap:6px;align-items:center;">
				<button type="button" class="pcft-mini-pill" id="pcft-add-section-nav"><?php esc_html_e( '+ Section', 'pagecraft' ); ?></button>
				<button type="button" class="pcft-close-x" id="pcft-close-layers" aria-label="<?php esc_attr_e( 'Close Layers', 'pagecraft' ); ?>">&times;</button>
			</div>
		</div>
		<div class="pcft-drawer-search">
			<input type="text" id="pcft-nav-search" placeholder="<?php esc_attr_e( 'Filter layers by name...', 'pagecraft' ); ?>" />
		</div>
		<div class="pcft-tree-view" id="pcft-tree-view"></div>
	</div>

	<!-- Main Open Studio Workspace -->
	<div class="pcft-workspace">

		<!-- Integrated Left Studio Panel (+ Add Blocks / Edit Selected) -->
		<aside class="pcft-sidebar" id="pcft-sidebar">
			<div class="pcft-sidebar-mode">
				<button type="button" class="pcft-mode-btn" data-mode="insert" id="pcft-mode-insert">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
					<?php esc_html_e( 'Add Blocks', 'pagecraft' ); ?>
				</button>
				<button type="button" class="pcft-mode-btn active" data-mode="edit" id="pcft-mode-edit">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/></svg>
					<?php esc_html_e( 'Edit Selected', 'pagecraft' ); ?>
				</button>
			</div>

			<!-- Insert Blocks View -->
			<div class="pcft-panel-view" id="pcft-view-insert" hidden>
				<div class="pcft-search-box">
					<input type="text" id="pcft-element-filter" placeholder="<?php esc_attr_e( 'Search blocks (heading, photo, button, FAQ...)', 'pagecraft' ); ?>" />
				</div>
				<div class="pcft-cat-pills" id="pcft-cat-pills">
					<button type="button" class="pcft-cat-tab active" data-cat="all"><?php esc_html_e( 'All', 'pagecraft' ); ?></button>
					<button type="button" class="pcft-cat-tab" data-cat="layout"><?php esc_html_e( 'Layout', 'pagecraft' ); ?></button>
					<button type="button" class="pcft-cat-tab" data-cat="content"><?php esc_html_e( 'Content', 'pagecraft' ); ?></button>
					<button type="button" class="pcft-cat-tab" data-cat="media"><?php esc_html_e( 'Media', 'pagecraft' ); ?></button>
					<button type="button" class="pcft-cat-tab" data-cat="embed"><?php esc_html_e( 'WordPress', 'pagecraft' ); ?></button>
					<?php if ( pagecraft()->is_pro() ) : ?>
						<button type="button" class="pcft-cat-tab" data-cat="dynamic"><?php esc_html_e( 'Dynamic', 'pagecraft' ); ?></button>
						<button type="button" class="pcft-cat-tab" data-cat="effects"><?php esc_html_e( 'Showcase', 'pagecraft' ); ?></button>
					<?php endif; ?>
				</div>
				<div class="pcft-blocks-grid" id="pcft-blocks-grid"></div>
			</div>

			<!-- Edit Selected Inspector View -->
			<div class="pcft-panel-view" id="pcft-view-edit">
				<div class="pcft-inspector-head">
					<div>
						<h3 id="pcft-inspect-title"><?php esc_html_e( 'Nothing Selected', 'pagecraft' ); ?></h3>
						<span class="pcft-bp-indicator" id="pcft-bp-badge"><?php esc_html_e( 'Editing Desktop', 'pagecraft' ); ?></span>
					</div>
					<div class="pcft-inspect-actions" id="pcft-inspect-actions">
						<?php if ( pagecraft()->has_feature( 'theme_builder' ) ) : ?>
							<button type="button" class="pcft-tool-btn" id="pcft-save-as-comp" title="<?php esc_attr_e( 'Save as Reusable Synced Block', 'pagecraft' ); ?>">
								<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/></svg>
							</button>
						<?php endif; ?>
						<button type="button" class="pcft-tool-btn" id="pcft-duplicate-selected" title="<?php esc_attr_e( 'Make a Copy', 'pagecraft' ); ?>">
							<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
						</button>
						<button type="button" class="pcft-tool-btn is-danger" id="pcft-delete-selected" title="<?php esc_attr_e( 'Delete Selected', 'pagecraft' ); ?>">
							<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
						</button>
					</div>
				</div>

				<div class="pcft-inspector-tabs" id="pcft-inspector-tabs">
					<button type="button" class="pcft-insp-tab active" data-itab="content"><?php esc_html_e( 'Content', 'pagecraft' ); ?></button>
					<button type="button" class="pcft-insp-tab" data-itab="design"><?php esc_html_e( 'Design', 'pagecraft' ); ?></button>
					<button type="button" class="pcft-insp-tab" data-itab="animate"><?php esc_html_e( 'Animate', 'pagecraft' ); ?></button>
					<button type="button" class="pcft-insp-tab" data-itab="more"><?php esc_html_e( 'More', 'pagecraft' ); ?></button>
				</div>

				<div class="pcft-inspector-body" id="pcft-inspector-fields">
					<div class="pcft-empty-state">
						<h4><?php esc_html_e( 'Click anything on the page', 'pagecraft' ); ?></h4>
						<p><?php esc_html_e( 'Select any section, heading, button, or photo on the right to customize it. Double-click text to type directly on the page.', 'pagecraft' ); ?></p>
						<button type="button" class="pcft-btn-secondary" id="pcft-empty-add-btn"><?php esc_html_e( '+ Browse Blocks to Add', 'pagecraft' ); ?></button>
					</div>
				</div>
			</div>
		</aside>

		<!-- Open Floating Artboard Viewport -->
		<main class="pcft-canvas-viewport">
			<div class="pcft-canvas-scaler device-desktop" id="pcft-canvas-scaler">
				<div class="pcft-artboard" id="pcft-artboard"></div>
				<div class="pcft-add-section-zone">
					<button type="button" class="pcft-btn-primary" id="pcft-quick-add-section">
						+ <?php esc_html_e( 'Add Section', 'pagecraft' ); ?>
					</button>
					<button type="button" class="pcft-btn-secondary" id="pcft-quick-layouts-btn">
						<?php esc_html_e( 'Browse Starter Layouts', 'pagecraft' ); ?>
					</button>
					<button type="button" class="pcft-btn-ghost-light" id="pcft-import-blocks-btn">
						<?php esc_html_e( 'Import Existing Page Content', 'pagecraft' ); ?>
					</button>
				</div>
			</div>
		</main>
	</div>

	<!-- Floating Toast Notification -->
	<div id="pcft-toast" class="pcft-toast" role="status" aria-live="polite" hidden></div>

	<!-- Built-in Media Library Picker Modal -->
	<div class="pcft-modal-overlay" id="pcft-media-modal">
		<div class="pcft-modal-dialog" style="width:760px;">
			<div class="pcft-modal-head">
				<div>
					<h3><?php esc_html_e( 'Choose an Image', 'pagecraft' ); ?></h3>
					<p class="pcft-subhint"><?php esc_html_e( 'Pick from your WordPress Media Library or upload a new photo', 'pagecraft' ); ?></p>
				</div>
				<button type="button" class="pcft-close-x" id="pcft-close-media">&times;</button>
			</div>
			<div class="pcft-media-toolbar">
				<input type="text" id="pcft-media-search" placeholder="<?php esc_attr_e( 'Search your images...', 'pagecraft' ); ?>" />
				<label class="pcft-btn-primary" style="cursor:pointer;">
					<?php esc_html_e( 'Upload Image', 'pagecraft' ); ?>
					<input type="file" id="pcft-media-upload-input" accept="image/*" style="display:none;" />
				</label>
			</div>
			<div class="pcft-media-grid" id="pcft-media-grid"></div>
		</div>
	</div>

	<!-- Brand Styles Modal -->
	<div class="pcft-modal-overlay" id="pcft-design-modal">
		<div class="pcft-modal-dialog" style="width:760px;">
			<div class="pcft-modal-head">
				<div>
					<h3><?php esc_html_e( 'Brand Styles', 'pagecraft' ); ?></h3>
					<p class="pcft-subhint"><?php esc_html_e( 'Set your site colors, Google Fonts, and reusable style presets once', 'pagecraft' ); ?></p>
				</div>
				<button type="button" class="pcft-close-x" id="pcft-close-design">&times;</button>
			</div>
			<div class="pcft-modal-scroll" id="pcft-design-visual-body"></div>
			<div class="pcft-modal-foot">
				<button type="button" class="pcft-btn-primary" id="pcft-save-design-btn"><?php esc_html_e( 'Save Brand Styles', 'pagecraft' ); ?></button>
			</div>
		</div>
	</div>

	<!-- Page History Modal -->
	<div class="pcft-modal-overlay" id="pcft-revisions-modal">
		<div class="pcft-modal-dialog" style="width:540px;">
			<div class="pcft-modal-head">
				<div>
					<h3><?php esc_html_e( 'Page History', 'pagecraft' ); ?></h3>
					<p class="pcft-subhint"><?php esc_html_e( 'Restore any previous saved version of this page', 'pagecraft' ); ?></p>
				</div>
				<button type="button" class="pcft-close-x" id="pcft-close-revisions">&times;</button>
			</div>
			<div id="pcft-revisions-list" class="pcft-modal-scroll"></div>
		</div>
	</div>

	<!-- Backup / Import Page Modal -->
	<div class="pcft-modal-overlay" id="pcft-export-modal">
		<div class="pcft-modal-dialog" style="width:620px;">
			<div class="pcft-modal-head">
				<div>
					<h3><?php esc_html_e( 'Backup or Import Page', 'pagecraft' ); ?></h3>
					<p class="pcft-subhint"><?php esc_html_e( 'Copy this layout to another site, or paste a saved backup to restore it', 'pagecraft' ); ?></p>
				</div>
				<button type="button" class="pcft-close-x" id="pcft-close-export">&times;</button>
			</div>
			<div class="pcft-modal-scroll">
				<textarea id="pcft-export-textarea" class="pcft-code-area" rows="11"></textarea>
				<div style="display:flex;gap:10px;margin-top:14px;justify-content:flex-end;">
					<button type="button" class="pcft-btn-secondary" id="pcft-copy-export"><?php esc_html_e( 'Copy Backup', 'pagecraft' ); ?></button>
					<button type="button" class="pcft-btn-primary" id="pcft-apply-import"><?php esc_html_e( 'Import & Replace Page', 'pagecraft' ); ?></button>
				</div>
			</div>
		</div>
	</div>

	<!-- Quick Search Palette (Ctrl+K) -->
	<div class="pcft-modal-overlay" id="pcft-cmd-modal">
		<div class="pcft-modal-dialog" style="width:520px;">
			<div class="pcft-cmd-head">
				<input type="text" id="pcft-cmd-input" placeholder="<?php esc_attr_e( 'Search actions or blocks to add... (Esc to close)', 'pagecraft' ); ?>" />
			</div>
			<div id="pcft-cmd-list" class="pcft-cmd-list"></div>
		</div>
	</div>

	<!-- Starter Layouts Modal -->
	<div class="pcft-modal-overlay" id="pcft-templates-modal">
		<div class="pcft-modal-dialog" style="width:760px;">
			<div class="pcft-modal-head">
				<div>
					<h3><?php esc_html_e( 'Starter Section Layouts', 'pagecraft' ); ?></h3>
					<p class="pcft-subhint"><?php esc_html_e( 'Drop in a clean, ready-made section and customize the text and photos', 'pagecraft' ); ?></p>
				</div>
				<button type="button" class="pcft-close-x" id="pcft-close-modal">&times;</button>
			</div>
			<div class="pcft-tpl-grid">
				<div class="pcft-tpl-card">
					<div>
						<span class="pcft-tpl-tag"><?php esc_html_e( 'Hero', 'pagecraft' ); ?></span>
						<h4><?php esc_html_e( 'Clean Studio Hero', 'pagecraft' ); ?></h4>
						<p><?php esc_html_e( 'Centered headline, crisp subtitle, and a clear call-to-action button with generous whitespace.', 'pagecraft' ); ?></p>
					</div>
					<button type="button" class="pcft-btn-primary pcft-btn-insert" data-tpl="hero"><?php esc_html_e( 'Add Hero Section', 'pagecraft' ); ?></button>
				</div>
				<div class="pcft-tpl-card">
					<div>
						<span class="pcft-tpl-tag"><?php esc_html_e( 'Features', 'pagecraft' ); ?></span>
						<h4><?php esc_html_e( '3-Column Highlights', 'pagecraft' ); ?></h4>
						<p><?php esc_html_e( 'Three balanced cards to showcase your main benefits, services, or product features.', 'pagecraft' ); ?></p>
					</div>
					<button type="button" class="pcft-btn-primary pcft-btn-insert" data-tpl="features"><?php esc_html_e( 'Add Feature Grid', 'pagecraft' ); ?></button>
				</div>
				<div class="pcft-tpl-card">
					<div>
						<span class="pcft-tpl-tag"><?php esc_html_e( 'Split', 'pagecraft' ); ?></span>
						<h4><?php esc_html_e( 'Photo + Story Split', 'pagecraft' ); ?></h4>
						<p><?php esc_html_e( 'Side-by-side image and story block with a button — great for About or Product sections.', 'pagecraft' ); ?></p>
					</div>
					<button type="button" class="pcft-btn-primary pcft-btn-insert" data-tpl="split"><?php esc_html_e( 'Add Split Section', 'pagecraft' ); ?></button>
				</div>
				<div class="pcft-tpl-card">
					<div>
						<span class="pcft-tpl-tag"><?php esc_html_e( 'Questions', 'pagecraft' ); ?></span>
						<h4><?php esc_html_e( 'Clean FAQ Section', 'pagecraft' ); ?></h4>
						<p><?php esc_html_e( 'Heading paired with a smooth expandable accordion to answer common visitor questions.', 'pagecraft' ); ?></p>
					</div>
					<button type="button" class="pcft-btn-primary pcft-btn-insert" data-tpl="faq"><?php esc_html_e( 'Add FAQ Section', 'pagecraft' ); ?></button>
				</div>
				<div class="pcft-tpl-card">
					<div>
						<span class="pcft-tpl-tag"><?php esc_html_e( 'CTA', 'pagecraft' ); ?></span>
						<h4><?php esc_html_e( 'Dark Call-to-Action Banner', 'pagecraft' ); ?></h4>
						<p><?php esc_html_e( 'High-contrast rounded banner with bold headline and action button for the bottom of any page.', 'pagecraft' ); ?></p>
					</div>
					<button type="button" class="pcft-btn-primary pcft-btn-insert" data-tpl="cta"><?php esc_html_e( 'Add CTA Banner', 'pagecraft' ); ?></button>
				</div>
				<?php if ( pagecraft()->has_feature( 'dynamic_data' ) ) : ?>
					<div class="pcft-tpl-card">
						<div>
							<span class="pcft-tpl-tag"><?php esc_html_e( 'Pro · Dynamic', 'pagecraft' ); ?></span>
							<h4><?php esc_html_e( 'Filterable Blog Grid', 'pagecraft' ); ?></h4>
							<p><?php esc_html_e( '3-column live blog posts grid with search, category filters, and Load More.', 'pagecraft' ); ?></p>
						</div>
						<button type="button" class="pcft-btn-primary pcft-btn-insert" data-tpl="query"><?php esc_html_e( 'Add Blog Grid', 'pagecraft' ); ?></button>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<?php wp_print_scripts( array( 'jquery', 'pagecraft-studio' ) ); ?>
	<?php do_action( 'pagecraft_studio_footer_scripts' ); ?>
</body>
</html>

<?php
/**
 * KMBK Page Engine Full-Screen Visual Studio Canvas Template.
 *
 * @package KMBKPageEngine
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
	<title><?php echo esc_html( sprintf( /* translators: %s: page title */ __( 'KMBK Page Engine Studio — %s', 'kmbk-page-engine' ), $post->post_title ? $post->post_title : __( 'Untitled Page', 'kmbk-page-engine' ) ) ); ?></title>
	<?php wp_print_styles( array( 'kmbk-page-engine-studio', 'kmbk-page-engine-frontend' ) ); ?>
</head>
<body class="kmbkpe-studio theme-light">

	<!-- Top Studio Bar -->
	<header class="kmbkpe-topbar">
		<div class="kmbkpe-bar-left">
			<a href="<?php echo esc_url( get_edit_post_link( $post->ID, 'raw' ) ); ?>" class="kmbkpe-back-btn" title="<?php esc_attr_e( 'Return to WordPress Admin', 'kmbk-page-engine' ); ?>">
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
				<span><?php esc_html_e( 'Exit', 'kmbk-page-engine' ); ?></span>
			</a>

			<div class="kmbkpe-brand-divider" aria-hidden="true"></div>

			<span class="kmbkpe-brand-mark" aria-hidden="true">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="8" height="8" rx="2.5" fill="#4f46e5"/><rect x="13" y="3" width="8" height="8" rx="2.5" fill="#818cf8"/><rect x="3" y="13" width="18" height="8" rx="2.5" fill="#c7d2fe"/></svg>
			</span>

			<input type="text" id="kmbkpe-page-title" class="kmbkpe-title-input" value="<?php echo esc_attr( $post->post_title ); ?>" placeholder="<?php esc_attr_e( 'Untitled Page', 'kmbk-page-engine' ); ?>" aria-label="<?php esc_attr_e( 'Page Title', 'kmbk-page-engine' ); ?>" />

			<button type="button" class="kmbkpe-ghost-btn" id="kmbkpe-toggle-layers" aria-expanded="false" title="<?php esc_attr_e( 'View Page Outline & Layers', 'kmbk-page-engine' ); ?>">
				<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
				<span><?php esc_html_e( 'Layers', 'kmbk-page-engine' ); ?></span>
			</button>

			<div class="kmbkpe-icon-pair">
				<button type="button" class="kmbkpe-icon-btn" id="kmbkpe-undo-btn" title="<?php esc_attr_e( 'Undo (Ctrl+Z)', 'kmbk-page-engine' ); ?>" disabled>
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7v6h6"/><path d="M21 17a9 9 0 0 0-9-9 9 9 0 0 0-6 2.3L3 13"/></svg>
				</button>
				<button type="button" class="kmbkpe-icon-btn" id="kmbkpe-redo-btn" title="<?php esc_attr_e( 'Redo (Ctrl+Y)', 'kmbk-page-engine' ); ?>" disabled>
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 7v6h-6"/><path d="M3 17a9 9 0 0 1 9-9 9 9 0 0 1 6 2.3l3 2.7"/></svg>
				</button>
			</div>
		</div>

		<div class="kmbkpe-bar-center">
			<div class="kmbkpe-device-pill" role="group" aria-label="<?php esc_attr_e( 'Preview Screen Size', 'kmbk-page-engine' ); ?>">
				<button type="button" class="kmbkpe-dev-btn active" data-device="desktop" title="<?php esc_attr_e( 'Desktop View (Default)', 'kmbk-page-engine' ); ?>">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
					<span><?php esc_html_e( 'Desktop', 'kmbk-page-engine' ); ?></span>
				</button>
				<button type="button" class="kmbkpe-dev-btn" data-device="tablet" title="<?php esc_attr_e( 'Tablet View (768px)', 'kmbk-page-engine' ); ?>">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="2" width="16" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
					<span><?php esc_html_e( 'Tablet', 'kmbk-page-engine' ); ?></span>
				</button>
				<button type="button" class="kmbkpe-dev-btn" data-device="mobile" title="<?php esc_attr_e( 'Phone View (390px)', 'kmbk-page-engine' ); ?>">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
					<span><?php esc_html_e( 'Phone', 'kmbk-page-engine' ); ?></span>
				</button>
			</div>
			<input type="number" id="kmbkpe-custom-bp" class="kmbkpe-bp-input" placeholder="Auto" min="320" max="2200" title="<?php esc_attr_e( 'Custom preview width in pixels', 'kmbk-page-engine' ); ?>" />
		</div>

		<div class="kmbkpe-bar-right">
			<div class="kmbkpe-more-wrap">
				<button type="button" class="kmbkpe-ghost-btn kmbkpe-more-trigger" id="kmbkpe-more-btn" aria-expanded="false" aria-haspopup="true" aria-controls="kmbkpe-more-menu" title="<?php esc_attr_e( 'More Studio Options', 'kmbk-page-engine' ); ?>">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/></svg>
					<span><?php esc_html_e( 'More', 'kmbk-page-engine' ); ?></span>
				</button>
				<div class="kmbkpe-more-menu" id="kmbkpe-more-menu">
					<div class="kmbkpe-menu-heading"><?php esc_html_e( 'Studio', 'kmbk-page-engine' ); ?></div>
					<button type="button" class="kmbkpe-menu-item" id="kmbkpe-open-cmd" title="<?php esc_attr_e( 'Quick Search (Ctrl+K)', 'kmbk-page-engine' ); ?>"><?php esc_html_e( 'Quick Search', 'kmbk-page-engine' ); ?></button>
					<button type="button" class="kmbkpe-menu-item" id="kmbkpe-open-revisions"><?php esc_html_e( 'Page History (Revisions)', 'kmbk-page-engine' ); ?></button>
					<button type="button" class="kmbkpe-menu-item" id="kmbkpe-open-export"><?php esc_html_e( 'Backup / Import Page', 'kmbk-page-engine' ); ?></button>
					<button type="button" class="kmbkpe-menu-item" id="kmbkpe-toggle-theme"><?php esc_html_e( 'Switch Light / Dark Studio', 'kmbk-page-engine' ); ?></button>
					<div class="kmbkpe-menu-sep"></div>
					<div class="kmbkpe-menu-heading"><?php esc_html_e( 'Design & Layout', 'kmbk-page-engine' ); ?></div>
					<button type="button" class="kmbkpe-menu-item" id="kmbkpe-open-design" title="<?php esc_attr_e( 'Brand Colors, Fonts & Saved Styles', 'kmbk-page-engine' ); ?>"><?php esc_html_e( 'Brand Styles', 'kmbk-page-engine' ); ?></button>
					<button type="button" class="kmbkpe-menu-item" id="kmbkpe-open-accessibility" title="<?php esc_attr_e( 'Check accessibility in the page preview', 'kmbk-page-engine' ); ?>"><?php esc_html_e( 'Accessibility Check', 'kmbk-page-engine' ); ?></button>
					<label class="kmbkpe-menu-label" for="kmbkpe-page-template"><?php esc_html_e( 'Page Layout', 'kmbk-page-engine' ); ?></label>
					<select id="kmbkpe-page-template" class="kmbkpe-tpl-select kmbkpe-menu-select" title="<?php esc_attr_e( 'Page Layout Template', 'kmbk-page-engine' ); ?>">
						<option value="default"><?php esc_html_e( 'Theme Default', 'kmbk-page-engine' ); ?></option>
						<option value="kmbkpe-fullwidth"><?php esc_html_e( 'Full-Width', 'kmbk-page-engine' ); ?></option>
						<option value="kmbkpe-canvas"><?php esc_html_e( 'Blank Canvas', 'kmbk-page-engine' ); ?></option>
					</select>
					<button type="button" class="kmbkpe-menu-item" id="kmbkpe-open-templates" title="<?php esc_attr_e( 'Insert Ready-Made Starter Sections', 'kmbk-page-engine' ); ?>"><?php esc_html_e( 'Browse Layouts', 'kmbk-page-engine' ); ?></button>
					<a href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>" target="_blank" rel="noopener" class="kmbkpe-menu-item"><?php esc_html_e( 'Preview Live Page', 'kmbk-page-engine' ); ?></a>
					<?php do_action( 'kmbk_page_engine_studio_toolbar_actions', $post ); ?>
					<div class="kmbkpe-menu-sep"></div>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=kmbk-page-engine-settings' ) ); ?>" class="kmbkpe-menu-item"><?php esc_html_e( 'KMBK Page Engine Settings', 'kmbk-page-engine' ); ?></a>
				</div>
			</div>

			<button type="button" class="kmbkpe-btn-secondary" id="kmbkpe-draft-btn"><?php esc_html_e( 'Save Draft', 'kmbk-page-engine' ); ?></button>
			<button type="button" class="kmbkpe-btn-primary" id="kmbkpe-save-btn"><?php esc_html_e( 'Publish', 'kmbk-page-engine' ); ?></button>
		</div>
	</header>

	<!-- Slide-Over Page Layers Panel -->
	<div class="kmbkpe-layers-drawer" id="kmbkpe-layers-drawer">
		<div class="kmbkpe-drawer-head">
			<div>
				<strong><?php esc_html_e( 'Page Layers', 'kmbk-page-engine' ); ?></strong>
				<span class="kmbkpe-subhint"><?php esc_html_e( 'Click any item to jump to it', 'kmbk-page-engine' ); ?></span>
			</div>
			<div style="display:flex;gap:6px;align-items:center;">
				<button type="button" class="kmbkpe-mini-pill" id="kmbkpe-add-section-nav"><?php esc_html_e( '+ Section', 'kmbk-page-engine' ); ?></button>
				<button type="button" class="kmbkpe-close-x" id="kmbkpe-close-layers" aria-label="<?php esc_attr_e( 'Close Layers', 'kmbk-page-engine' ); ?>">&times;</button>
			</div>
		</div>
		<div class="kmbkpe-drawer-search">
			<input type="text" id="kmbkpe-nav-search" placeholder="<?php esc_attr_e( 'Filter layers by name...', 'kmbk-page-engine' ); ?>" />
		</div>
		<div class="kmbkpe-tree-view" id="kmbkpe-tree-view"></div>
	</div>

	<!-- Main Open Studio Workspace -->
	<div class="kmbkpe-workspace">

		<!-- Integrated Left Studio Panel (+ Add Blocks / Edit Selected) -->
		<aside class="kmbkpe-sidebar" id="kmbkpe-sidebar">
			<div class="kmbkpe-sidebar-mode">
				<button type="button" class="kmbkpe-mode-btn" data-mode="insert" id="kmbkpe-mode-insert">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
					<?php esc_html_e( 'Add Blocks', 'kmbk-page-engine' ); ?>
				</button>
				<button type="button" class="kmbkpe-mode-btn active" data-mode="edit" id="kmbkpe-mode-edit">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/></svg>
					<?php esc_html_e( 'Edit Selected', 'kmbk-page-engine' ); ?>
				</button>
			</div>

			<!-- Insert Blocks View -->
			<div class="kmbkpe-panel-view" id="kmbkpe-view-insert" hidden>
				<div class="kmbkpe-search-box">
					<input type="text" id="kmbkpe-element-filter" placeholder="<?php esc_attr_e( 'Search blocks (heading, photo, button, FAQ...)', 'kmbk-page-engine' ); ?>" />
				</div>
				<div class="kmbkpe-cat-pills" id="kmbkpe-cat-pills">
					<button type="button" class="kmbkpe-cat-tab active" data-cat="all"><?php esc_html_e( 'All', 'kmbk-page-engine' ); ?></button>
					<button type="button" class="kmbkpe-cat-tab" data-cat="layout"><?php esc_html_e( 'Layout', 'kmbk-page-engine' ); ?></button>
					<button type="button" class="kmbkpe-cat-tab" data-cat="content"><?php esc_html_e( 'Content', 'kmbk-page-engine' ); ?></button>
					<button type="button" class="kmbkpe-cat-tab" data-cat="media"><?php esc_html_e( 'Media', 'kmbk-page-engine' ); ?></button>
					<button type="button" class="kmbkpe-cat-tab" data-cat="embed"><?php esc_html_e( 'WordPress', 'kmbk-page-engine' ); ?></button>
					<?php if ( kmbk_page_engine()->is_pro() ) : ?>
						<button type="button" class="kmbkpe-cat-tab" data-cat="dynamic"><?php esc_html_e( 'Dynamic', 'kmbk-page-engine' ); ?></button>
						<button type="button" class="kmbkpe-cat-tab" data-cat="effects"><?php esc_html_e( 'Showcase', 'kmbk-page-engine' ); ?></button>
					<?php endif; ?>
				</div>
				<div class="kmbkpe-blocks-grid" id="kmbkpe-blocks-grid"></div>
			</div>

			<!-- Edit Selected Inspector View -->
			<div class="kmbkpe-panel-view" id="kmbkpe-view-edit">
				<div class="kmbkpe-inspector-head">
					<div>
						<h3 id="kmbkpe-inspect-title"><?php esc_html_e( 'Nothing Selected', 'kmbk-page-engine' ); ?></h3>
						<span class="kmbkpe-bp-indicator" id="kmbkpe-bp-badge"><?php esc_html_e( 'Editing Desktop', 'kmbk-page-engine' ); ?></span>
					</div>
					<div class="kmbkpe-inspect-actions" id="kmbkpe-inspect-actions">
						<button type="button" class="kmbkpe-tool-btn" id="kmbkpe-copy-style" title="<?php esc_attr_e( 'Copy Style (Ctrl+Shift+C)', 'kmbk-page-engine' ); ?>">
							<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
						</button>
						<button type="button" class="kmbkpe-tool-btn" id="kmbkpe-paste-style" title="<?php esc_attr_e( 'Paste Style (Ctrl+Shift+V)', 'kmbk-page-engine' ); ?>" disabled>
							<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1"/></svg>
						</button>
						<?php if ( kmbk_page_engine()->has_feature( 'theme_builder' ) ) : ?>
							<button type="button" class="kmbkpe-tool-btn" id="kmbkpe-save-as-comp" title="<?php esc_attr_e( 'Save as Reusable Synced Block', 'kmbk-page-engine' ); ?>">
								<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/></svg>
							</button>
						<?php endif; ?>
						<button type="button" class="kmbkpe-tool-btn" id="kmbkpe-duplicate-selected" title="<?php esc_attr_e( 'Make a Copy', 'kmbk-page-engine' ); ?>">
							<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
						</button>
						<button type="button" class="kmbkpe-tool-btn is-danger" id="kmbkpe-delete-selected" title="<?php esc_attr_e( 'Delete Selected', 'kmbk-page-engine' ); ?>">
							<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
						</button>
					</div>
				</div>

				<div class="kmbkpe-inspector-tabs" id="kmbkpe-inspector-tabs">
					<button type="button" class="kmbkpe-insp-tab active" data-itab="content"><?php esc_html_e( 'Content', 'kmbk-page-engine' ); ?></button>
					<button type="button" class="kmbkpe-insp-tab" data-itab="design"><?php esc_html_e( 'Design', 'kmbk-page-engine' ); ?></button>
					<button type="button" class="kmbkpe-insp-tab" data-itab="animate"><?php esc_html_e( 'Animate', 'kmbk-page-engine' ); ?></button>
					<button type="button" class="kmbkpe-insp-tab" data-itab="more"><?php esc_html_e( 'More', 'kmbk-page-engine' ); ?></button>
				</div>

				<div class="kmbkpe-inspector-body" id="kmbkpe-inspector-fields">
					<div class="kmbkpe-empty-state">
						<h4><?php esc_html_e( 'Click anything on the page', 'kmbk-page-engine' ); ?></h4>
						<p><?php esc_html_e( 'Select any section, heading, button, or photo on the right to customize it. Double-click text to type directly on the page.', 'kmbk-page-engine' ); ?></p>
						<button type="button" class="kmbkpe-btn-secondary" id="kmbkpe-empty-add-btn"><?php esc_html_e( '+ Browse Blocks to Add', 'kmbk-page-engine' ); ?></button>
					</div>
				</div>
			</div>
		</aside>

		<!-- Open Floating Artboard Viewport -->
		<main class="kmbkpe-canvas-viewport">
			<div class="kmbkpe-canvas-scaler device-desktop" id="kmbkpe-canvas-scaler">
				<div class="kmbkpe-artboard" id="kmbkpe-artboard"></div>
				<div class="kmbkpe-add-section-zone">
					<button type="button" class="kmbkpe-btn-primary" id="kmbkpe-quick-add-section">
						+ <?php esc_html_e( 'Add Section', 'kmbk-page-engine' ); ?>
					</button>
					<button type="button" class="kmbkpe-btn-secondary" id="kmbkpe-quick-layouts-btn">
						<?php esc_html_e( 'Browse Starter Layouts', 'kmbk-page-engine' ); ?>
					</button>
					<button type="button" class="kmbkpe-btn-ghost-light" id="kmbkpe-import-blocks-btn">
						<?php esc_html_e( 'Import Existing Page Content', 'kmbk-page-engine' ); ?>
					</button>
				</div>
			</div>
		</main>
	</div>

	<!-- Floating Toast Notification -->
	<div id="kmbkpe-toast" class="kmbkpe-toast" role="status" aria-live="polite" hidden></div>

	<!-- Floating Inline Rich-Text Formatting Toolbar -->
	<div id="kmbkpe-inline-toolbar" class="kmbkpe-inline-toolbar" role="toolbar" aria-label="<?php esc_attr_e( 'Text Formatting', 'kmbk-page-engine' ); ?>" hidden>
		<button type="button" data-cmd="bold" title="<?php esc_attr_e( 'Bold', 'kmbk-page-engine' ); ?>"><strong>B</strong></button>
		<button type="button" data-cmd="italic" title="<?php esc_attr_e( 'Italic', 'kmbk-page-engine' ); ?>"><em>I</em></button>
		<button type="button" data-cmd="underline" title="<?php esc_attr_e( 'Underline', 'kmbk-page-engine' ); ?>"><u>U</u></button>
		<button type="button" data-cmd="strikeThrough" title="<?php esc_attr_e( 'Strikethrough', 'kmbk-page-engine' ); ?>"><s>S</s></button>
		<button type="button" data-cmd="createLink" title="<?php esc_attr_e( 'Insert Link', 'kmbk-page-engine' ); ?>">🔗</button>
		<button type="button" data-cmd="removeFormat" title="<?php esc_attr_e( 'Clear Formatting', 'kmbk-page-engine' ); ?>">✕</button>
	</div>

	<!-- Right-Click Context Menu -->
	<div id="kmbkpe-ctx-menu" class="kmbkpe-ctx-menu" role="menu" hidden>
		<button type="button" class="kmbkpe-ctx-item" data-act="edit"><?php esc_html_e( 'Edit Block', 'kmbk-page-engine' ); ?></button>
		<button type="button" class="kmbkpe-ctx-item" data-act="duplicate"><?php esc_html_e( 'Duplicate', 'kmbk-page-engine' ); ?></button>
		<div class="kmbkpe-menu-sep"></div>
		<button type="button" class="kmbkpe-ctx-item" data-act="copy-style"><?php esc_html_e( 'Copy Style', 'kmbk-page-engine' ); ?></button>
		<button type="button" class="kmbkpe-ctx-item" data-act="paste-style"><?php esc_html_e( 'Paste Style', 'kmbk-page-engine' ); ?></button>
		<div class="kmbkpe-menu-sep"></div>
		<button type="button" class="kmbkpe-ctx-item" data-act="move-up"><?php esc_html_e( 'Move Up', 'kmbk-page-engine' ); ?></button>
		<button type="button" class="kmbkpe-ctx-item" data-act="move-down"><?php esc_html_e( 'Move Down', 'kmbk-page-engine' ); ?></button>
		<div class="kmbkpe-menu-sep"></div>
		<button type="button" class="kmbkpe-ctx-item is-danger" data-act="delete"><?php esc_html_e( 'Delete', 'kmbk-page-engine' ); ?></button>
	</div>

	<!-- Built-in Media Library Picker Modal -->
	<div class="kmbkpe-modal-overlay" id="kmbkpe-media-modal">
		<div class="kmbkpe-modal-dialog" style="width:760px;">
			<div class="kmbkpe-modal-head">
				<div>
					<h3><?php esc_html_e( 'Choose an Image', 'kmbk-page-engine' ); ?></h3>
					<p class="kmbkpe-subhint"><?php esc_html_e( 'Pick from your WordPress Media Library or upload a new photo', 'kmbk-page-engine' ); ?></p>
				</div>
				<button type="button" class="kmbkpe-close-x" id="kmbkpe-close-media">&times;</button>
			</div>
			<div class="kmbkpe-media-toolbar">
				<input type="text" id="kmbkpe-media-search" placeholder="<?php esc_attr_e( 'Search your images...', 'kmbk-page-engine' ); ?>" />
				<label class="kmbkpe-btn-primary" style="cursor:pointer;">
					<?php esc_html_e( 'Upload Image', 'kmbk-page-engine' ); ?>
					<input type="file" id="kmbkpe-media-upload-input" accept="image/*" style="display:none;" />
				</label>
			</div>
			<div class="kmbkpe-media-grid" id="kmbkpe-media-grid"></div>
		</div>
	</div>

	<!-- Brand Styles Modal -->
	<div class="kmbkpe-modal-overlay" id="kmbkpe-design-modal">
		<div class="kmbkpe-modal-dialog" style="width:760px;">
			<div class="kmbkpe-modal-head">
				<div>
					<h3><?php esc_html_e( 'Brand Styles', 'kmbk-page-engine' ); ?></h3>
					<p class="kmbkpe-subhint"><?php esc_html_e( 'Set your site colors, Google Fonts, and reusable style presets once', 'kmbk-page-engine' ); ?></p>
				</div>
				<button type="button" class="kmbkpe-close-x" id="kmbkpe-close-design">&times;</button>
			</div>
			<div class="kmbkpe-modal-scroll" id="kmbkpe-design-visual-body"></div>
			<div class="kmbkpe-modal-foot">
				<button type="button" class="kmbkpe-btn-primary" id="kmbkpe-save-design-btn"><?php esc_html_e( 'Save Brand Styles', 'kmbk-page-engine' ); ?></button>
			</div>
		</div>
	</div>

	<div class="kmbkpe-modal-overlay" id="kmbkpe-accessibility-modal">
		<div class="kmbkpe-modal-dialog" style="width:640px;" role="dialog" aria-modal="true" aria-labelledby="kmbkpe-accessibility-title">
			<div class="kmbkpe-modal-head">
				<div>
					<h3 id="kmbkpe-accessibility-title"><?php esc_html_e( 'Accessibility Check', 'kmbk-page-engine' ); ?></h3>
					<p class="kmbkpe-subhint"><?php esc_html_e( 'Review common issues in this editor preview. This is a helpful check, not a complete accessibility evaluation.', 'kmbk-page-engine' ); ?></p>
				</div>
				<button type="button" class="kmbkpe-close-x" id="kmbkpe-close-accessibility" aria-label="<?php esc_attr_e( 'Close accessibility check', 'kmbk-page-engine' ); ?>">&times;</button>
			</div>
			<div class="kmbkpe-modal-scroll" id="kmbkpe-accessibility-results" aria-live="polite">
				<p><?php esc_html_e( 'Run the check to review headings, image text alternatives, control labels, link names, and measurable text contrast.', 'kmbk-page-engine' ); ?></p>
			</div>
			<div class="kmbkpe-modal-foot">
				<button type="button" class="kmbkpe-btn-secondary" id="kmbkpe-run-accessibility"><?php esc_html_e( 'Run Check Again', 'kmbk-page-engine' ); ?></button>
			</div>
		</div>
	</div>

	<!-- Page History Modal -->
	<div class="kmbkpe-modal-overlay" id="kmbkpe-revisions-modal">
		<div class="kmbkpe-modal-dialog" style="width:540px;">
			<div class="kmbkpe-modal-head">
				<div>
					<h3><?php esc_html_e( 'Page History', 'kmbk-page-engine' ); ?></h3>
					<p class="kmbkpe-subhint"><?php esc_html_e( 'Restore any previous saved version of this page', 'kmbk-page-engine' ); ?></p>
				</div>
				<button type="button" class="kmbkpe-close-x" id="kmbkpe-close-revisions">&times;</button>
			</div>
			<div id="kmbkpe-revisions-list" class="kmbkpe-modal-scroll"></div>
		</div>
	</div>

	<!-- Backup / Import Page Modal -->
	<div class="kmbkpe-modal-overlay" id="kmbkpe-export-modal">
		<div class="kmbkpe-modal-dialog" style="width:620px;">
			<div class="kmbkpe-modal-head">
				<div>
					<h3><?php esc_html_e( 'Backup or Import Page', 'kmbk-page-engine' ); ?></h3>
					<p class="kmbkpe-subhint"><?php esc_html_e( 'Copy this layout to another site, or paste a saved backup to restore it', 'kmbk-page-engine' ); ?></p>
				</div>
				<button type="button" class="kmbkpe-close-x" id="kmbkpe-close-export">&times;</button>
			</div>
			<div class="kmbkpe-modal-scroll">
				<textarea id="kmbkpe-export-textarea" class="kmbkpe-code-area" rows="11"></textarea>
				<div style="display:flex;gap:10px;margin-top:14px;justify-content:flex-end;">
					<button type="button" class="kmbkpe-btn-secondary" id="kmbkpe-copy-export"><?php esc_html_e( 'Copy Backup', 'kmbk-page-engine' ); ?></button>
					<button type="button" class="kmbkpe-btn-primary" id="kmbkpe-apply-import"><?php esc_html_e( 'Import & Replace Page', 'kmbk-page-engine' ); ?></button>
				</div>
			</div>
		</div>
	</div>

	<!-- Quick Search Palette (Ctrl+K) -->
	<div class="kmbkpe-modal-overlay" id="kmbkpe-cmd-modal">
		<div class="kmbkpe-modal-dialog" style="width:520px;">
			<div class="kmbkpe-cmd-head">
				<input type="text" id="kmbkpe-cmd-input" placeholder="<?php esc_attr_e( 'Search actions or blocks to add... (Esc to close)', 'kmbk-page-engine' ); ?>" />
			</div>
			<div id="kmbkpe-cmd-list" class="kmbkpe-cmd-list"></div>
		</div>
	</div>

	<!-- Starter Layouts Modal -->
	<div class="kmbkpe-modal-overlay" id="kmbkpe-templates-modal">
		<div class="kmbkpe-modal-dialog" style="width:760px;">
			<div class="kmbkpe-modal-head">
				<div>
					<h3><?php esc_html_e( 'Starter Section Layouts', 'kmbk-page-engine' ); ?></h3>
					<p class="kmbkpe-subhint"><?php esc_html_e( 'Drop in a clean, ready-made section and customize the text and photos', 'kmbk-page-engine' ); ?></p>
				</div>
				<button type="button" class="kmbkpe-close-x" id="kmbkpe-close-modal">&times;</button>
			</div>
			<div class="kmbkpe-tpl-grid">
				<div class="kmbkpe-tpl-card">
					<div>
						<span class="kmbkpe-tpl-tag"><?php esc_html_e( 'Hero', 'kmbk-page-engine' ); ?></span>
						<h4><?php esc_html_e( 'Clean Studio Hero', 'kmbk-page-engine' ); ?></h4>
						<p><?php esc_html_e( 'Centered headline, crisp subtitle, and a clear call-to-action button with generous whitespace.', 'kmbk-page-engine' ); ?></p>
					</div>
					<button type="button" class="kmbkpe-btn-primary kmbkpe-btn-insert" data-tpl="hero"><?php esc_html_e( 'Add Hero Section', 'kmbk-page-engine' ); ?></button>
				</div>
				<div class="kmbkpe-tpl-card">
					<div>
						<span class="kmbkpe-tpl-tag"><?php esc_html_e( 'Features', 'kmbk-page-engine' ); ?></span>
						<h4><?php esc_html_e( '3-Column Highlights', 'kmbk-page-engine' ); ?></h4>
						<p><?php esc_html_e( 'Three balanced cards to showcase your main benefits, services, or product features.', 'kmbk-page-engine' ); ?></p>
					</div>
					<button type="button" class="kmbkpe-btn-primary kmbkpe-btn-insert" data-tpl="features"><?php esc_html_e( 'Add Feature Grid', 'kmbk-page-engine' ); ?></button>
				</div>
				<div class="kmbkpe-tpl-card">
					<div>
						<span class="kmbkpe-tpl-tag"><?php esc_html_e( 'Split', 'kmbk-page-engine' ); ?></span>
						<h4><?php esc_html_e( 'Photo + Story Split', 'kmbk-page-engine' ); ?></h4>
						<p><?php esc_html_e( 'Side-by-side image and story block with a button — great for About or Product sections.', 'kmbk-page-engine' ); ?></p>
					</div>
					<button type="button" class="kmbkpe-btn-primary kmbkpe-btn-insert" data-tpl="split"><?php esc_html_e( 'Add Split Section', 'kmbk-page-engine' ); ?></button>
				</div>
				<div class="kmbkpe-tpl-card">
					<div>
						<span class="kmbkpe-tpl-tag"><?php esc_html_e( 'Pricing', 'kmbk-page-engine' ); ?></span>
						<h4><?php esc_html_e( '3-Tier Pricing Table', 'kmbk-page-engine' ); ?></h4>
						<p><?php esc_html_e( 'Starter, Popular Pro, and Enterprise cards with monthly/yearly toggle and feature checklists.', 'kmbk-page-engine' ); ?></p>
					</div>
					<button type="button" class="kmbkpe-btn-primary kmbkpe-btn-insert" data-tpl="pricing"><?php esc_html_e( 'Add Pricing Table', 'kmbk-page-engine' ); ?></button>
				</div>
				<div class="kmbkpe-tpl-card">
					<div>
						<span class="kmbkpe-tpl-tag"><?php esc_html_e( 'Social Proof', 'kmbk-page-engine' ); ?></span>
						<h4><?php esc_html_e( 'Customer Testimonials Grid', 'kmbk-page-engine' ); ?></h4>
						<p><?php esc_html_e( 'Three 5-star customer review cards with quotes, names, and roles.', 'kmbk-page-engine' ); ?></p>
					</div>
					<button type="button" class="kmbkpe-btn-primary kmbkpe-btn-insert" data-tpl="testimonials"><?php esc_html_e( 'Add Testimonials', 'kmbk-page-engine' ); ?></button>
				</div>
				<div class="kmbkpe-tpl-card">
					<div>
						<span class="kmbkpe-tpl-tag"><?php esc_html_e( 'Team', 'kmbk-page-engine' ); ?></span>
						<h4><?php esc_html_e( 'Team & About Cards', 'kmbk-page-engine' ); ?></h4>
						<p><?php esc_html_e( 'Three clean member bio cards with circular avatars, titles, and social links.', 'kmbk-page-engine' ); ?></p>
					</div>
					<button type="button" class="kmbkpe-btn-primary kmbkpe-btn-insert" data-tpl="team"><?php esc_html_e( 'Add Team Section', 'kmbk-page-engine' ); ?></button>
				</div>
				<div class="kmbkpe-tpl-card">
					<div>
						<span class="kmbkpe-tpl-tag"><?php esc_html_e( 'Contact', 'kmbk-page-engine' ); ?></span>
						<h4><?php esc_html_e( 'Contact Details + Map Split', 'kmbk-page-engine' ); ?></h4>
						<p><?php esc_html_e( 'Two-column contact info checklist paired with an embedded interactive location map.', 'kmbk-page-engine' ); ?></p>
					</div>
					<button type="button" class="kmbkpe-btn-primary kmbkpe-btn-insert" data-tpl="contact"><?php esc_html_e( 'Add Contact Split', 'kmbk-page-engine' ); ?></button>
				</div>
				<div class="kmbkpe-tpl-card">
					<div>
						<span class="kmbkpe-tpl-tag"><?php esc_html_e( 'Full Page', 'kmbk-page-engine' ); ?></span>
						<h4><?php esc_html_e( 'SaaS Product Landing Page', 'kmbk-page-engine' ); ?></h4>
						<p><?php esc_html_e( 'Complete multi-section page: Hero, 3-Col Highlights, Pricing Table, Testimonials, FAQ, and Dark CTA.', 'kmbk-page-engine' ); ?></p>
					</div>
					<button type="button" class="kmbkpe-btn-primary kmbkpe-btn-insert" data-tpl="full-saas"><?php esc_html_e( 'Insert Full SaaS Page', 'kmbk-page-engine' ); ?></button>
				</div>
				<div class="kmbkpe-tpl-card">
					<div>
						<span class="kmbkpe-tpl-tag"><?php esc_html_e( 'Full Page', 'kmbk-page-engine' ); ?></span>
						<h4><?php esc_html_e( 'Local Business Homepage', 'kmbk-page-engine' ); ?></h4>
						<p><?php esc_html_e( 'Complete local service homepage: Hero, Story Split, Services Grid, Testimonials, and Contact Map.', 'kmbk-page-engine' ); ?></p>
					</div>
					<button type="button" class="kmbkpe-btn-primary kmbkpe-btn-insert" data-tpl="full-local"><?php esc_html_e( 'Insert Business Page', 'kmbk-page-engine' ); ?></button>
				</div>
				<div class="kmbkpe-tpl-card">
					<div>
						<span class="kmbkpe-tpl-tag"><?php esc_html_e( 'Questions', 'kmbk-page-engine' ); ?></span>
						<h4><?php esc_html_e( 'Clean FAQ Section', 'kmbk-page-engine' ); ?></h4>
						<p><?php esc_html_e( 'Heading paired with a smooth expandable accordion to answer common visitor questions.', 'kmbk-page-engine' ); ?></p>
					</div>
					<button type="button" class="kmbkpe-btn-primary kmbkpe-btn-insert" data-tpl="faq"><?php esc_html_e( 'Add FAQ Section', 'kmbk-page-engine' ); ?></button>
				</div>
				<div class="kmbkpe-tpl-card">
					<div>
						<span class="kmbkpe-tpl-tag"><?php esc_html_e( 'CTA', 'kmbk-page-engine' ); ?></span>
						<h4><?php esc_html_e( 'Dark Call-to-Action Banner', 'kmbk-page-engine' ); ?></h4>
						<p><?php esc_html_e( 'High-contrast rounded banner with bold headline and action button for the bottom of any page.', 'kmbk-page-engine' ); ?></p>
					</div>
					<button type="button" class="kmbkpe-btn-primary kmbkpe-btn-insert" data-tpl="cta"><?php esc_html_e( 'Add CTA Banner', 'kmbk-page-engine' ); ?></button>
				</div>
				<?php if ( kmbk_page_engine()->has_feature( 'dynamic_data' ) ) : ?>
					<div class="kmbkpe-tpl-card">
						<div>
							<span class="kmbkpe-tpl-tag"><?php esc_html_e( 'Pro · Dynamic', 'kmbk-page-engine' ); ?></span>
							<h4><?php esc_html_e( 'Filterable Blog Grid', 'kmbk-page-engine' ); ?></h4>
							<p><?php esc_html_e( '3-column live blog posts grid with search, category filters, and Load More.', 'kmbk-page-engine' ); ?></p>
						</div>
						<button type="button" class="kmbkpe-btn-primary kmbkpe-btn-insert" data-tpl="query"><?php esc_html_e( 'Add Blog Grid', 'kmbk-page-engine' ); ?></button>
					</div>
					<div class="kmbkpe-tpl-card">
						<div>
							<span class="kmbkpe-tpl-tag"><?php esc_html_e( 'Pro · WooCommerce', 'kmbk-page-engine' ); ?></span>
							<h4><?php esc_html_e( 'Featured Store Showcase', 'kmbk-page-engine' ); ?></h4>
							<p><?php esc_html_e( 'Heading + live WooCommerce product grid ready for instant shopping.', 'kmbk-page-engine' ); ?></p>
						</div>
						<button type="button" class="kmbkpe-btn-primary kmbkpe-btn-insert" data-tpl="store"><?php esc_html_e( 'Add Store Grid', 'kmbk-page-engine' ); ?></button>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<?php do_action( 'kmbk_page_engine_studio_modals', $post ); ?>

	<?php wp_print_scripts( array( 'jquery', 'kmbk-page-engine-studio' ) ); ?>
	<?php do_action( 'kmbk_page_engine_studio_footer_scripts' ); ?>
</body>
</html>

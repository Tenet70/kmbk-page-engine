<?php
/**
 * KMBK Page Engine — Blank Canvas Page Template (No Theme Header, Footer, or Sidebar).
 *
 * @package KMBKPageEngine
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'kmbkpe-canvas-template' ); ?> style="margin:0;padding:0;">
<?php wp_body_open(); ?>
<main id="kmbkpe-canvas-main" class="kmbkpe-canvas-main">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
</main>
<?php wp_footer(); ?>
</body>
</html>

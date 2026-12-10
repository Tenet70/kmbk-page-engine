<?php
/**
 * KMBK Page Engine — Full-Width Page Template (Keeps Theme Header & Footer, Removes Sidebars/Container Caps).
 *
 * @package KMBKPageEngine
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="kmbkpe-fullwidth-main" class="kmbkpe-fullwidth-main" style="width:100%;max-width:none;margin:0;padding:0;">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
</main>
<?php
get_footer();

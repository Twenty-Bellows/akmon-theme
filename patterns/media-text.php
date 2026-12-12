<?php
/**
 * Title: Media and Text
 * Slug: akmon/media-text
 * Description: Two image-and-text rows that alternate sides, each with a heading, a paragraph and a button, for explaining a process or what is included.
 * Categories: services, media
 * Keywords: content, split, image, services
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|80"},"@tablet":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"@mobile":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:media-text {"align":"wide","mediaPosition":"right","mediaType":"image","verticalAlignment":"center"} -->
	<div class="wp-block-media-text alignwide has-media-on-the-right is-stacked-on-mobile is-vertically-aligned-center"><div class="wp-block-media-text__content">
	<!-- wp:heading -->
	<h2 class="wp-block-heading">Velit esse cillum eu fugiat nulla</h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph -->
	<p>Pariatur excepteur sint occaecat cupidatat non proident sunt culpa qui officia deserunt mollit anim. Id est laborum lorem ipsum dolor sit amet consectetur adipiscing.</p>
	<!-- /wp:paragraph -->
	<!-- wp:buttons -->
	<div class="wp-block-buttons">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">Elit sed do</a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
	</div><figure class="wp-block-media-text__media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.png' ) ); ?>" alt=""/></figure></div>
	<!-- /wp:media-text -->
	<!-- wp:media-text {"align":"wide","mediaType":"image","verticalAlignment":"center"} -->
	<div class="wp-block-media-text alignwide is-stacked-on-mobile is-vertically-aligned-center"><figure class="wp-block-media-text__media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.png' ) ); ?>" alt=""/></figure><div class="wp-block-media-text__content">
	<!-- wp:heading -->
	<h2 class="wp-block-heading">Eiusmod tempor incididunt ut labore</h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph -->
	<p>Et dolore magna aliqua enim ad minim veniam quis nostrud exercitation ullamco laboris nisi aliquip ex ea. Commodo consequat duis aute irure in.</p>
	<!-- /wp:paragraph -->
	<!-- wp:buttons -->
	<div class="wp-block-buttons">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">Reprehenderit voluptate velit esse</a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
	</div></div>
	<!-- /wp:media-text -->
</div>
<!-- /wp:group -->

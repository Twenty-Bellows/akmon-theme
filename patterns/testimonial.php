<?php
/**
 * Title: Testimonial
 * Slug: akmon/testimonial
 * Description: Testimonial card with a star rating, a client quote and the client's photo, name and role.
 * Categories: akmon_elements, testimonials
 * Keywords: testimonials, card
 * Viewport Width: 480
 * Synced: yes
 */
?>
<!-- wp:group {"backgroundColor":"base","style":{"border":{"color":"var:preset|color|hairline","width":"1px"},"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--hairline);border-width:1px;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)">
	<!-- wp:paragraph {"textColor":"accent"} -->
	<p class="has-accent-color has-text-color">★★★★★</p>
	<!-- /wp:paragraph -->
	<!-- wp:paragraph {"metadata":{"name":"quote","bindings":{"__default":{"source":"core/pattern-overrides"}}}} -->
	<p>Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod. Tempor incididunt, ut labore et dolore magna aliqua enim ad minim veniam quis.</p>
	<!-- /wp:paragraph -->
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
	<div class="wp-block-group">
		<!-- wp:image {"width":"48px","aspectRatio":"1","scale":"cover","className":"is-style-rounded","metadata":{"name":"avatar","bindings":{"__default":{"source":"core/pattern-overrides"}}}} -->
		<figure class="wp-block-image is-resized is-style-rounded"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.png' ) ); ?>" alt="" style="aspect-ratio:1;object-fit:cover;width:48px;height:auto"/><figcaption class="wp-element-caption"></figcaption></figure>
		<!-- /wp:image -->
		<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"metadata":{"name":"name","bindings":{"__default":{"source":"core/pattern-overrides"}}}} -->
			<p style="font-weight:600">Nostrud Exercitation</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"textColor":"text-muted","fontSize":"small","metadata":{"name":"role","bindings":{"__default":{"source":"core/pattern-overrides"}}}} -->
			<p class="has-text-muted-color has-text-color has-small-font-size">Ullamco Laboris, Nisi</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<?php
/**
 * Title: Feature Card
 * Slug: akmon/feature-card
 * Description: Card for a feature, service or way to get in touch, with an icon, a short title, a sentence of description and a link button.
 * Categories: akmon_elements
 * Keywords: features, services, contact, card
 * Viewport Width: 480
 * Synced: yes
 */
?>
<!-- wp:group {"backgroundColor":"base","style":{"border":{"color":"var:preset|color|hairline","width":"1px"},"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--hairline);border-width:1px;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)">
	<!-- wp:icon {"icon":"core/styles","textColor":"primary","metadata":{"name":"icon","bindings":{"__default":{"source":"core/pattern-overrides"}}}} /-->
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group">
		<!-- wp:heading {"level":3,"fontSize":"medium","metadata":{"name":"title","bindings":{"__default":{"source":"core/pattern-overrides"}}}} -->
		<h3 class="wp-block-heading has-medium-font-size">Laboris nisi aliquip</h3>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"metadata":{"name":"text","bindings":{"__default":{"source":"core/pattern-overrides"}}}} -->
		<p>Ex ea commodo consequat duis aute irure in, reprehenderit voluptate velit esse cillum eu fugiat nulla pariatur excepteur.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:buttons -->
	<div class="wp-block-buttons">
		<!-- wp:button {"className":"is-style-outline","metadata":{"name":"cta","bindings":{"__default":{"source":"core/pattern-overrides"}}}} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#">Sint occaecat</a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->

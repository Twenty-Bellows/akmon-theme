<?php
/**
 * Title: Section Heading
 * Slug: akmon/section-heading
 * Description: Section heading for the top of a page section, with a large headline on one side and a short introductory paragraph on the other.
 * Categories: akmon_elements
 * Keywords: content, heading, split
 * Viewport Width: 1200
 * Synced: yes
 */
?>
<!-- wp:columns {"verticalAlignment":"bottom","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-bottom">
	<!-- wp:column {"verticalAlignment":"bottom"} -->
	<div class="wp-block-column is-vertically-aligned-bottom">
		<!-- wp:heading {"metadata":{"name":"heading","bindings":{"__default":{"source":"core/pattern-overrides"}}}} -->
		<h2 class="wp-block-heading">Lorem ipsum dolor sit amet consectetur adipiscing elit sed</h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:column -->
	<!-- wp:column {"verticalAlignment":"bottom"} -->
	<div class="wp-block-column is-vertically-aligned-bottom">
		<!-- wp:paragraph {"metadata":{"name":"lede","bindings":{"__default":{"source":"core/pattern-overrides"}}}} -->
		<p>Do eiusmod tempor incididunt ut labore et dolore magna aliqua enim ad minim veniam quis nostrud exercitation ullamco.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->

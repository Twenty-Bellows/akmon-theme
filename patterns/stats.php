<?php
/**
 * Title: Stats
 * Slug: akmon/stats
 * Description: Results band on a dark background with a heading and button above three large statistics, each with a sentence explaining it.
 * Categories: about
 * Keywords: stats, results, numbers, full-width
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"backgroundColor":"contrast","textColor":"base","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|70"},"@tablet":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"@mobile":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|60"}},"elements":{"link":{"color":{"text":"var:preset|color|base"}}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-color has-contrast-background-color has-text-color has-background has-link-color" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:heading -->
		<h2 class="wp-block-heading">Cillum eu fugiat nulla pariatur</h2>
		<!-- /wp:heading -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"is-style-outline"} -->
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#">Excepteur sint occaecat</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"12rem"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:pattern {"slug":"akmon/stat","content":{
			"number":{"content":"150+"},
			"label":{"content":"Cupidatat non, proident sunt culpa qui officia deserunt mollit anim id est laborum."}
		}} /-->
		<!-- wp:pattern {"slug":"akmon/stat","content":{
			"number":{"content":"3x"},
			"label":{"content":"Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor."}
		}} /-->
		<!-- wp:pattern {"slug":"akmon/stat","content":{
			"number":{"content":"98%"},
			"label":{"content":"Incididunt ut labore et dolore magna aliqua enim ad minim veniam quis nostrud exercitation."}
		}} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

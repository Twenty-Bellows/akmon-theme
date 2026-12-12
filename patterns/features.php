<?php
/**
 * Title: Features
 * Slug: akmon/features
 * Description: Services or features section with a section heading above a grid of three cards, each with an icon, a title, a sentence and a link.
 * Categories: services
 * Keywords: features, services, card, grid, full-width
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"backgroundColor":"surface","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|70"},"@tablet":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"@mobile":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:pattern {"slug":"akmon/section-heading","content":{
		"heading":{"content":"Quis nostrud exercitation ullamco laboris nisi aliquip ex"},
		"lede":{"content":"Ea commodo consequat duis aute, irure in reprehenderit voluptate velit esse cillum eu fugiat nulla pariatur excepteur sint occaecat."}
	}} /-->
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:pattern {"slug":"akmon/feature-card","content":{
			"icon":{"icon":"core/styles"},
			"title":{"content":"Cupidatat non proident"},
			"text":{"content":"Sunt, culpa qui officia deserunt mollit anim id est laborum lorem ipsum dolor."},
			"cta":{"text":"Sit amet","url":"#"}
		}} /-->
		<!-- wp:pattern {"slug":"akmon/feature-card","content":{
			"icon":{"icon":"core/desktop"},
			"title":{"content":"Consectetur adipiscing"},
			"text":{"content":"Elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua."},
			"cta":{"text":"Enim ad","url":"#"}
		}} /-->
		<!-- wp:pattern {"slug":"akmon/feature-card","content":{
			"icon":{"icon":"core/chart-bar"},
			"title":{"content":"Minim veniam quis"},
			"text":{"content":"Nostrud exercitation, ullamco laboris nisi aliquip ex ea commodo consequat duis aute irure in."},
			"cta":{"text":"Reprehenderit voluptate","url":"#"}
		}} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

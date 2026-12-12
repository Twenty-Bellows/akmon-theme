<?php
/**
 * Title: Testimonials
 * Slug: akmon/testimonials
 * Description: Testimonials section with a section heading above a grid of three client quote cards, each with a rating, photo, name and role.
 * Categories: testimonials
 * Keywords: testimonials, reviews, card, grid, full-width
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"backgroundColor":"surface","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|70"},"@tablet":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"@mobile":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:pattern {"slug":"akmon/section-heading","content":{
		"heading":{"content":"Ullamco laboris nisi aliquip"},
		"lede":{"content":"Ex ea commodo consequat duis aute irure in reprehenderit voluptate velit esse cillum. Eu fugiat nulla pariatur excepteur sint occaecat cupidatat non proident."}
	}} /-->
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:pattern {"slug":"akmon/testimonial","content":{
			"quote":{"content":"Sunt culpa qui officia deserunt mollit anim id est laborum lorem. Ipsum dolor, sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut."},
			"name":{"content":"Labore Et"},
			"role":{"content":"Dolore Magna, Aliqua"}
		}} /-->
		<!-- wp:pattern {"slug":"akmon/testimonial","content":{
			"quote":{"content":"Enim ad minim veniam quis nostrud exercitation ullamco laboris. Nisi aliquip ex ea commodo consequat duis aute irure in reprehenderit voluptate velit esse."},
			"name":{"content":"Cillum Eu"},
			"role":{"content":"Fugiat, Nulla Pariatur"}
		}} /-->
		<!-- wp:pattern {"slug":"akmon/testimonial","content":{
			"quote":{"content":"Excepteur sint occaecat cupidatat non proident sunt culpa qui officia deserunt mollit anim. Id est laborum lorem ipsum dolor sit."},
			"name":{"content":"Amet Consectetur"},
			"role":{"content":"Adipiscing Elit, Sed"}
		}} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

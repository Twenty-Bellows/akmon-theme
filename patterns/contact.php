<?php
/**
 * Title: Contact
 * Slug: akmon/contact
 * Description: Contact section with a section heading above three cards for email, booking a call and visiting in person, each with an icon and a link.
 * Categories: contact
 * Keywords: contact, card, grid
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|70"},"@tablet":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"@mobile":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:pattern {"slug":"akmon/section-heading","content":{
		"heading":{"content":"Dolore magna aliqua"},
		"lede":{"content":"Enim ad minim veniam quis nostrud exercitation ullamco laboris nisi aliquip? Ex ea commodo consequat duis aute irure."}
	}} /-->
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:pattern {"slug":"akmon/feature-card","content":{
			"icon":{"icon":"core/envelope"},
			"title":{"content":"In reprehenderit"},
			"text":{"content":"Voluptate velit esse cillum eu fugiat nulla pariatur excepteur sint occaecat cupidatat non proident sunt culpa qui."},
			"cta":{"text":"Officia deserunt mollit","url":"mailto:hello@example.com"}
		}} /-->
		<!-- wp:pattern {"slug":"akmon/feature-card","content":{
			"icon":{"icon":"core/comment"},
			"title":{"content":"Anim id est"},
			"text":{"content":"Laborum lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor, incididunt ut labore."},
			"cta":{"text":"Et dolore magna","url":"#"}
		}} /-->
		<!-- wp:pattern {"slug":"akmon/feature-card","content":{
			"icon":{"icon":"core/map-marker"},
			"title":{"content":"Aliqua enim ad"},
			"text":{"content":"Minim veniam quis, nostrud. Exercitation ullamco laboris nisi aliquip ex ea commodo, consequat duis aute."},
			"cta":{"text":"Irure in","url":"#"}
		}} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

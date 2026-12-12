<?php
/**
 * Title: Pricing
 * Slug: akmon/pricing
 * Description: Pricing section with a section heading above three plan cards, each with a price, short summary, four included features and a button.
 * Categories: services, call-to-action
 * Keywords: pricing, plans, card, grid
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|70"},"@tablet":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"@mobile":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:pattern {"slug":"akmon/section-heading","content":{
		"heading":{"content":"Nulla, pariatur excepteur"},
		"lede":{"content":"Sint occaecat cupidatat non proident sunt culpa. Qui officia deserunt mollit anim, id est laborum lorem ipsum dolor sit amet consectetur."}
	}} /-->
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:pattern {"slug":"akmon/price-tier","content":{
			"plan":{"content":"Adipiscing"},
			"price":{"content":"$2,500"},
			"period":{"content":"Elit sed"},
			"summary":{"content":"Do eiusmod tempor incididunt ut labore et dolore magna aliqua enim ad minim veniam quis."},
			"feature-1":{"content":"Nostrud exercitation ullamco laboris"},
			"feature-2":{"content":"Nisi aliquip"},
			"feature-3":{"content":"Ex ea commodo consequat"},
			"feature-4":{"content":"Duis aute irure in"},
			"cta":{"text":"Reprehenderit voluptate","url":"#"}
		}} /-->
		<!-- wp:pattern {"slug":"akmon/price-tier","content":{
			"plan":{"content":"Velit"},
			"price":{"content":"$6,000"},
			"period":{"content":"Esse cillum"},
			"summary":{"content":"Eu fugiat nulla pariatur excepteur sint occaecat cupidatat non proident sunt culpa qui."},
			"feature-1":{"content":"Officia deserunt mollit anim"},
			"feature-2":{"content":"Id est laborum"},
			"feature-3":{"content":"Lorem ipsum dolor sit"},
			"feature-4":{"content":"Amet consectetur"},
			"cta":{"text":"Adipiscing elit","url":"#"}
		}} /-->
		<!-- wp:pattern {"slug":"akmon/price-tier","content":{
			"plan":{"content":"Sed"},
			"price":{"content":"$900"},
			"period":{"content":"Do eiusmod"},
			"summary":{"content":"Tempor incididunt, ut labore et dolore magna aliqua enim ad."},
			"feature-1":{"content":"Minim veniam"},
			"feature-2":{"content":"Quis nostrud"},
			"feature-3":{"content":"Exercitation ullamco"},
			"feature-4":{"content":"Laboris nisi aliquip"},
			"cta":{"text":"Ex ea commodo","url":"#"}
		}} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

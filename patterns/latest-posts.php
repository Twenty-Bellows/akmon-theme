<?php
/**
 * Title: Latest Posts
 * Slug: akmon/latest-posts
 * Description: Blog section with a section heading above the three most recent posts in a grid, each with a featured image, date, title and excerpt.
 * Categories: query, posts
 * Keywords: content, query, blog, grid
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|70"},"@tablet":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"@mobile":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:pattern {"slug":"akmon/section-heading","content":{
		"heading":{"content":"Reprehenderit voluptate velit"},
		"lede":{"content":"Esse cillum eu fugiat, nulla pariatur excepteur sint occaecat cupidatat non proident."}
	}} /-->
	<!-- wp:query {"queryId":1,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide"} -->
	<div class="wp-block-query alignwide">
		<!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
			<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2"} /-->
			<!-- wp:post-date {"textColor":"text-muted","fontSize":"small"} /-->
			<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"medium"} /-->
			<!-- wp:post-excerpt {"excerptLength":20} /-->
		<!-- /wp:post-template -->
		<!-- wp:query-no-results -->
			<!-- wp:paragraph -->
			<p>Sunt culpa qui. Officia deserunt mollit anim id est.</p>
			<!-- /wp:paragraph -->
		<!-- /wp:query-no-results -->
	</div>
	<!-- /wp:query -->
</div>
<!-- /wp:group -->

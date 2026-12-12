<?php
/**
 * Title: Team
 * Slug: akmon/team
 * Description: Team section with a section heading above a grid of four people, each with a portrait photo, name and role.
 * Categories: team, about
 * Keywords: team, people, staff, grid
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|70"},"@tablet":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"@mobile":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:pattern {"slug":"akmon/section-heading","content":{
		"heading":{"content":"Do eiusmod tempor"},
		"lede":{"content":"Incididunt ut labore et dolore, magna aliqua enim ad minim veniam quis nostrud exercitation ullamco."}
	}} /-->
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"12rem"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:pattern {"slug":"akmon/team-member","content":{
			"name":{"content":"Laboris Nisi"},
			"role":{"content":"Aliquip ex ea commodo"}
		}} /-->
		<!-- wp:pattern {"slug":"akmon/team-member","content":{
			"name":{"content":"Consequat Duis"},
			"role":{"content":"Aute Irure"}
		}} /-->
		<!-- wp:pattern {"slug":"akmon/team-member","content":{
			"name":{"content":"In Reprehenderit"},
			"role":{"content":"Voluptate Velit"}
		}} /-->
		<!-- wp:pattern {"slug":"akmon/team-member","content":{
			"name":{"content":"Esse Cillum"},
			"role":{"content":"Eu Fugiat"}
		}} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

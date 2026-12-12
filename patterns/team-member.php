<?php
/**
 * Title: Team Member
 * Slug: akmon/team-member
 * Description: Team member profile with a portrait photo above the person's name and role, for building a team grid.
 * Categories: akmon_elements, team
 * Keywords: team, card
 * Viewport Width: 400
 * Synced: yes
 */
?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
	<!-- wp:image {"aspectRatio":"4/5","scale":"cover","metadata":{"name":"photo","bindings":{"__default":{"source":"core/pattern-overrides"}}}} -->
	<figure class="wp-block-image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.png' ) ); ?>" alt="" style="aspect-ratio:4/5;object-fit:cover"/><figcaption class="wp-element-caption"></figcaption></figure>
	<!-- /wp:image -->
	<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group">
		<!-- wp:heading {"level":3,"fontSize":"medium","metadata":{"name":"name","bindings":{"__default":{"source":"core/pattern-overrides"}}}} -->
		<h3 class="wp-block-heading has-medium-font-size">Aliquip Ex</h3>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"textColor":"text-muted","metadata":{"name":"role","bindings":{"__default":{"source":"core/pattern-overrides"}}}} -->
		<p class="has-text-muted-color has-text-color">Ea commodo consequat duis</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

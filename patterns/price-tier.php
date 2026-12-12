<?php
/**
 * Title: Price Tier
 * Slug: akmon/price-tier
 * Description: Pricing card for one plan, with the plan name, price and billing period, a short summary, four included features and a full-width button.
 * Categories: akmon_elements
 * Keywords: pricing, card
 * Viewport Width: 480
 * Synced: yes
 */
?>
<!-- wp:group {"backgroundColor":"base","style":{"border":{"color":"var:preset|color|hairline","width":"1px"},"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--hairline);border-width:1px;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)">
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group">
		<!-- wp:heading {"level":3,"fontSize":"medium","metadata":{"name":"plan","bindings":{"__default":{"source":"core/pattern-overrides"}}}} -->
		<h3 class="wp-block-heading has-medium-font-size">Aute</h3>
		<!-- /wp:heading -->
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"bottom"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"fontSize":"x-large","metadata":{"name":"price","bindings":{"__default":{"source":"core/pattern-overrides"}}}} -->
			<p class="has-x-large-font-size">$2,500</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"textColor":"text-muted","metadata":{"name":"period","bindings":{"__default":{"source":"core/pattern-overrides"}}}} -->
			<p class="has-text-muted-color has-text-color">Irure in</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:paragraph {"metadata":{"name":"summary","bindings":{"__default":{"source":"core/pattern-overrides"}}}} -->
		<p>Reprehenderit voluptate velit esse cillum eu fugiat nulla pariatur excepteur sint occaecat cupidatat non proident.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:separator -->
	<hr class="wp-block-separator has-alpha-channel-opacity"/>
		<!-- /wp:separator -->
		<!-- wp:list -->
		<ul class="wp-block-list">
			<!-- wp:list-item {"metadata":{"name":"feature-1","bindings":{"__default":{"source":"core/pattern-overrides"}}}} -->
			<li>Sunt culpa qui officia</li>
			<!-- /wp:list-item -->
			<!-- wp:list-item {"metadata":{"name":"feature-2","bindings":{"__default":{"source":"core/pattern-overrides"}}}} -->
			<li>Deserunt mollit</li>
			<!-- /wp:list-item -->
			<!-- wp:list-item {"metadata":{"name":"feature-3","bindings":{"__default":{"source":"core/pattern-overrides"}}}} -->
			<li>Anim id est laborum</li>
			<!-- /wp:list-item -->
			<!-- wp:list-item {"metadata":{"name":"feature-4","bindings":{"__default":{"source":"core/pattern-overrides"}}}} -->
			<li>Lorem ipsum dolor sit</li>
			<!-- /wp:list-item -->
		</ul>
		<!-- /wp:list -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"style":{"dimensions":{"width":"100%"}},"metadata":{"name":"cta","bindings":{"__default":{"source":"core/pattern-overrides"}}}} -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">Amet consectetur</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->

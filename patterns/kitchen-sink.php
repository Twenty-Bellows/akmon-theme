<?php
/**
 * Title: Kitchen Sink
 * Slug: akmon/kitchen-sink
 * Description: A comprehensive pattern showcasing all core blocks, colors, spacing, and typography options.
 * Categories: featured
 */
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)">
	<!-- wp:heading {"level":1} -->
	<h1 class="wp-block-heading">Kitchen Sink Pattern</h1>
	<!-- /wp:heading -->
	<!-- wp:paragraph -->
	<p>This pattern demonstrates all the core WordPress blocks, theme colors, spacing presets, and typography settings available in this theme.</p>
	<!-- /wp:paragraph -->
	<!-- wp:separator -->
	<hr class="wp-block-separator has-alpha-channel-opacity"/>
		<!-- /wp:separator -->
		<!-- wp:heading -->
		<h2 class="wp-block-heading">Typography</h2>
		<!-- /wp:heading -->
		<!-- wp:heading {"level":1} -->
		<h1 class="wp-block-heading">Heading 1</h1>
		<!-- /wp:heading -->
		<!-- wp:heading -->
		<h2 class="wp-block-heading">Heading 2</h2>
		<!-- /wp:heading -->
		<!-- wp:heading {"level":3} -->
		<h3 class="wp-block-heading">Heading 3</h3>
		<!-- /wp:heading -->
		<!-- wp:heading {"level":4} -->
		<h4 class="wp-block-heading">Heading 4</h4>
		<!-- /wp:heading -->
		<!-- wp:heading {"level":5} -->
		<h5 class="wp-block-heading">Heading 5</h5>
		<!-- /wp:heading -->
		<!-- wp:heading {"level":6} -->
		<h6 class="wp-block-heading">Heading 6</h6>
		<!-- /wp:heading -->
		<!-- wp:heading {"level":4} -->
		<h4 class="wp-block-heading">Paragraph Font Sizes</h4>
		<!-- /wp:heading -->
		<!-- wp:paragraph -->
		<p><strong>Default:</strong> This is paragraph text with no font size set (1rem). It inherits the site's body size, which is what the editor's "Default" option gives you.</p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"fontSize":"x-small"} -->
		<p class="has-x-small-font-size"><strong>Extra Small:</strong> This is paragraph text at the extra small font size (0.75rem). Often used for captions, footnotes, or secondary information.</p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"fontSize":"small"} -->
		<p class="has-small-font-size"><strong>Small:</strong> This is paragraph text at the small font size (0.8125rem). Used for secondary text, with <strong>bold text</strong>, <em>italic text</em>, and <a href="#">a link</a>.</p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"fontSize":"medium"} -->
		<p class="has-medium-font-size"><strong>Medium:</strong> This is paragraph text at the medium font size (1.125-1.25rem fluid). Slightly larger for emphasis or readability.</p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"fontSize":"large"} -->
		<p class="has-large-font-size"><strong>Large:</strong> This is paragraph text at the large font size (1.75-2.25rem fluid). Great for introductory paragraphs or callouts.</p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"fontSize":"x-large"} -->
		<p class="has-x-large-font-size"><strong>Extra Large:</strong> This is paragraph text at the extra large font size (2-2.625rem fluid). Used for major statements or hero text.</p>
		<!-- /wp:paragraph -->
		<!-- wp:separator {"className":"is-style-wide"} -->
		<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
			<!-- /wp:separator -->
			<!-- wp:heading -->
			<h2 class="wp-block-heading">Colors</h2>
			<!-- /wp:heading -->
			<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|30"}}}} -->
			<div class="wp-block-columns">
				<!-- wp:column -->
				<div class="wp-block-column">
					<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
					<div class="wp-block-group has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
						<!-- wp:heading {"level":5} -->
						<h5 class="wp-block-heading">Base</h5>
						<!-- /wp:heading -->
						<!-- wp:paragraph {"fontSize":"x-small"} -->
						<p class="has-x-small-font-size">base</p>
						<!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:column -->
				<!-- wp:column -->
				<div class="wp-block-column">
					<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
					<div class="wp-block-group has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
						<!-- wp:heading {"level":5} -->
						<h5 class="wp-block-heading">Surface</h5>
						<!-- /wp:heading -->
						<!-- wp:paragraph {"fontSize":"x-small"} -->
						<p class="has-x-small-font-size">surface</p>
						<!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:column -->
				<!-- wp:column -->
				<div class="wp-block-column">
					<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"backgroundColor":"surface-muted","layout":{"type":"constrained"}} -->
					<div class="wp-block-group has-surface-muted-background-color has-background" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
						<!-- wp:heading {"level":5} -->
						<h5 class="wp-block-heading">Surface Muted</h5>
						<!-- /wp:heading -->
						<!-- wp:paragraph {"fontSize":"x-small"} -->
						<p class="has-x-small-font-size">surface-muted</p>
						<!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:column -->
			</div>
			<!-- /wp:columns -->
			<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|30"},"margin":{"top":"var:preset|spacing|30"}}}} -->
			<div class="wp-block-columns" style="margin-top:var(--wp--preset--spacing--30)">
				<!-- wp:column -->
				<div class="wp-block-column">
					<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"backgroundColor":"primary","textColor":"base","layout":{"type":"constrained"}} -->
					<div class="wp-block-group has-base-color has-primary-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
						<!-- wp:heading {"level":5,"textColor":"base"} -->
						<h5 class="wp-block-heading has-base-color has-text-color">Primary</h5>
						<!-- /wp:heading -->
						<!-- wp:paragraph {"textColor":"base","fontSize":"x-small"} -->
						<p class="has-base-color has-text-color has-x-small-font-size">primary</p>
						<!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:column -->
				<!-- wp:column -->
				<div class="wp-block-column">
					<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"backgroundColor":"primary-hover","textColor":"base","layout":{"type":"constrained"}} -->
					<div class="wp-block-group has-base-color has-primary-hover-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
						<!-- wp:heading {"level":5,"textColor":"base"} -->
						<h5 class="wp-block-heading has-base-color has-text-color">Primary Hover</h5>
						<!-- /wp:heading -->
						<!-- wp:paragraph {"textColor":"base","fontSize":"x-small"} -->
						<p class="has-base-color has-text-color has-x-small-font-size">primary-hover</p>
						<!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:column -->
				<!-- wp:column -->
				<div class="wp-block-column">
					<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"backgroundColor":"accent","textColor":"base","layout":{"type":"constrained"}} -->
					<div class="wp-block-group has-base-color has-accent-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
						<!-- wp:heading {"level":5,"textColor":"base"} -->
						<h5 class="wp-block-heading has-base-color has-text-color">Accent</h5>
						<!-- /wp:heading -->
						<!-- wp:paragraph {"textColor":"base","fontSize":"x-small"} -->
						<p class="has-base-color has-text-color has-x-small-font-size">accent</p>
						<!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:column -->
			</div>
			<!-- /wp:columns -->
			<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|30"},"margin":{"top":"var:preset|spacing|30"}}}} -->
			<div class="wp-block-columns" style="margin-top:var(--wp--preset--spacing--30)">
				<!-- wp:column -->
				<div class="wp-block-column">
					<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
					<div class="wp-block-group has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
						<!-- wp:heading {"level":5,"textColor":"contrast"} -->
						<h5 class="wp-block-heading has-contrast-color has-text-color">Contrast</h5>
						<!-- /wp:heading -->
						<!-- wp:paragraph {"textColor":"contrast","fontSize":"x-small"} -->
						<p class="has-contrast-color has-text-color has-x-small-font-size">contrast</p>
						<!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:column -->
				<!-- wp:column -->
				<div class="wp-block-column">
					<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
					<div class="wp-block-group has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
						<!-- wp:heading {"level":5,"textColor":"text-muted"} -->
						<h5 class="wp-block-heading has-text-muted-color has-text-color">Text Muted</h5>
						<!-- /wp:heading -->
						<!-- wp:paragraph {"textColor":"text-muted","fontSize":"x-small"} -->
						<p class="has-text-muted-color has-text-color has-x-small-font-size">text-muted</p>
						<!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:column -->
				<!-- wp:column -->
				<div class="wp-block-column">
					<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}},"border":{"color":"var:preset|color|hairline","width":"1px"}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
					<div class="wp-block-group has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--hairline);border-width:1px;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
						<!-- wp:heading {"level":5} -->
						<h5 class="wp-block-heading">Hairline</h5>
						<!-- /wp:heading -->
						<!-- wp:paragraph {"fontSize":"x-small"} -->
						<p class="has-x-small-font-size">hairline</p>
						<!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:column -->
			</div>
			<!-- /wp:columns -->
			<!-- wp:separator -->
			<hr class="wp-block-separator has-alpha-channel-opacity"/>
				<!-- /wp:separator -->
				<!-- wp:heading -->
				<h2 class="wp-block-heading">Spacing</h2>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p>The theme provides 7 spacing presets for consistent margins and padding:</p>
				<!-- /wp:paragraph -->
				<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"margin":{"bottom":"var:preset|spacing|20"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
				<div class="wp-block-group has-surface-background-color has-background" style="margin-bottom:var(--wp--preset--spacing--20);padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--30)">
					<!-- wp:paragraph {"fontSize":"x-small"} -->
					<p class="has-x-small-font-size"><strong>2X-Small (20)</strong>: 0.44rem padding</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"margin":{"bottom":"var:preset|spacing|20"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
				<div class="wp-block-group has-surface-background-color has-background" style="margin-bottom:var(--wp--preset--spacing--20);padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
					<!-- wp:paragraph {"fontSize":"x-small"} -->
					<p class="has-x-small-font-size"><strong>X-Small (30)</strong>: 0.67rem padding</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"margin":{"bottom":"var:preset|spacing|20"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
				<div class="wp-block-group has-surface-background-color has-background" style="margin-bottom:var(--wp--preset--spacing--20);padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--30)">
					<!-- wp:paragraph {"fontSize":"x-small"} -->
					<p class="has-x-small-font-size"><strong>Small (40)</strong>: 1rem padding</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"margin":{"bottom":"var:preset|spacing|20"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
				<div class="wp-block-group has-surface-background-color has-background" style="margin-bottom:var(--wp--preset--spacing--20);padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--30)">
					<!-- wp:paragraph {"fontSize":"x-small"} -->
					<p class="has-x-small-font-size"><strong>Medium (50)</strong>: 1.5rem padding</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"margin":{"bottom":"var:preset|spacing|20"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
				<div class="wp-block-group has-surface-background-color has-background" style="margin-bottom:var(--wp--preset--spacing--20);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--30)">
					<!-- wp:paragraph {"fontSize":"x-small"} -->
					<p class="has-x-small-font-size"><strong>Large (60)</strong>: 2.25rem padding</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"margin":{"bottom":"var:preset|spacing|20"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
				<div class="wp-block-group has-surface-background-color has-background" style="margin-bottom:var(--wp--preset--spacing--20);padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--30)">
					<!-- wp:paragraph {"fontSize":"x-small"} -->
					<p class="has-x-small-font-size"><strong>X-Large (70)</strong>: 3.38rem padding</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
				<div class="wp-block-group has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--30)">
					<!-- wp:paragraph {"fontSize":"x-small"} -->
					<p class="has-x-small-font-size"><strong>2X-Large (80)</strong>: 5.06rem padding</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:separator -->
				<hr class="wp-block-separator has-alpha-channel-opacity"/>
					<!-- /wp:separator -->
					<!-- wp:group {"align":"wide","layout":{"type":"constrained"}} -->
					<div class="wp-block-group alignwide">
						<!-- wp:heading -->
						<h2 class="wp-block-heading">Wide Width</h2>
						<!-- /wp:heading -->
						<!-- wp:paragraph -->
						<p>Sometimes content is set to have a wide width.  This is an example of that width.</p>
						<!-- /wp:paragraph -->
						<!-- wp:paragraph -->
						<p>lorem ipsum dolor sit amet consectetur adipiscing elit consequat ad libero repellendus ut qui ut quidem vel ut accusamus placeat aut est autem soluta qui occaecat consectetur ut qui blanditiis quo aliquip dolor cupiditate cum voluptas nobis occaecat similique pariatur est similique dolore in distinctio deserunt mollitia nisi lorem occaecat esse quo ut lorem reprehenderit maxime illum odio eos id dolore excepteur pariatur praesentium excepturi nostrud quo imperdiet non dolor distinctio dolores placeat dolorum temporibus magna dolorum fuga est quibusdam et non nulla nulla ut fugiat omnis adipiscing voluptate officia possimus incididunt in est cum quo proident qui ea quo consequatur expedita qui ea culpa incididunt nihil temporibus adipiscing deserunt</p>
						<!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->
					<!-- wp:separator -->
					<hr class="wp-block-separator has-alpha-channel-opacity"/>
						<!-- /wp:separator -->
						<!-- wp:heading -->
						<h2 class="wp-block-heading">Buttons</h2>
						<!-- /wp:heading -->
						<!-- wp:buttons -->
						<div class="wp-block-buttons">
							<!-- wp:button -->
							<div class="wp-block-button"><a class="wp-block-button__link wp-element-button">Primary Button</a></div>
							<!-- /wp:button -->
							<!-- wp:button {"className":"is-style-outline"} -->
							<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button">Outline Button</a></div>
							<!-- /wp:button -->
						</div>
						<!-- /wp:buttons -->
						<!-- wp:separator -->
						<hr class="wp-block-separator has-alpha-channel-opacity"/>
							<!-- /wp:separator -->
							<!-- wp:heading -->
							<h2 class="wp-block-heading">Lists</h2>
							<!-- /wp:heading -->
							<!-- wp:columns -->
							<div class="wp-block-columns">
								<!-- wp:column -->
								<div class="wp-block-column">
									<!-- wp:heading {"level":3} -->
									<h3 class="wp-block-heading">Unordered List</h3>
									<!-- /wp:heading -->
									<!-- wp:list {"className":"wp-block-list"} -->
									<ul class="wp-block-list">
										<!-- wp:list-item -->
										<li>First item</li>
										<!-- /wp:list-item -->
										<!-- wp:list-item -->
										<li>Second item</li>
										<!-- /wp:list-item -->
										<!-- wp:list-item -->
										<li>Third item with nested items:
										<!-- wp:list -->
										<ul class="wp-block-list">
											<!-- wp:list-item -->
											<li>Nested item 1</li>
											<!-- /wp:list-item -->
											<!-- wp:list-item -->
											<li>Nested item 2</li>
											<!-- /wp:list-item -->
										</ul>
										<!-- /wp:list -->
									</li>
									<!-- /wp:list-item -->
								</ul>
								<!-- /wp:list -->
							</div>
							<!-- /wp:column -->
							<!-- wp:column -->
							<div class="wp-block-column">
								<!-- wp:heading {"level":3} -->
								<h3 class="wp-block-heading">Ordered List</h3>
								<!-- /wp:heading -->
								<!-- wp:list {"ordered":true,"className":"wp-block-list"} -->
								<ol class="wp-block-list">
									<!-- wp:list-item -->
									<li>First step</li>
									<!-- /wp:list-item -->
									<!-- wp:list-item -->
									<li>Second step</li>
									<!-- /wp:list-item -->
									<!-- wp:list-item -->
									<li>Third step with sub-steps:
									<!-- wp:list {"ordered":true} -->
									<ol class="wp-block-list">
										<!-- wp:list-item -->
										<li>Sub-step A</li>
										<!-- /wp:list-item -->
										<!-- wp:list-item -->
										<li>Sub-step B</li>
										<!-- /wp:list-item -->
									</ol>
									<!-- /wp:list -->
								</li>
								<!-- /wp:list-item -->
							</ol>
							<!-- /wp:list -->
						</div>
						<!-- /wp:column -->
					</div>
					<!-- /wp:columns -->
					<!-- wp:separator -->
					<hr class="wp-block-separator has-alpha-channel-opacity"/>
						<!-- /wp:separator -->
						<!-- wp:heading -->
						<h2 class="wp-block-heading">Quotes</h2>
						<!-- /wp:heading -->
						<!-- wp:quote -->
						<blockquote class="wp-block-quote">
							<!-- wp:paragraph -->
							<p>This is a standard quote block. It's perfect for highlighting important statements or testimonials.</p>
							<!-- /wp:paragraph -->
							<cite>— Citation Author</cite></blockquote>
							<!-- /wp:quote -->
							<!-- wp:pullquote -->
							<figure class="wp-block-pullquote"><blockquote><p>This is a pullquote, designed to stand out and draw attention to key content within your text.</p><cite>Notable Source</cite></blockquote></figure>
							<!-- /wp:pullquote -->
							<!-- wp:separator -->
							<hr class="wp-block-separator has-alpha-channel-opacity"/>
								<!-- /wp:separator -->
								<!-- wp:heading -->
								<h2 class="wp-block-heading">Code &amp; Preformatted</h2>
								<!-- /wp:heading -->
								<!-- wp:paragraph -->
								<p>Inline code can be shown like this: <code>const example = 'Hello World';</code></p>
								<!-- /wp:paragraph -->
								<!-- wp:code -->
								<pre class="wp-block-code"><code>function greet(name) {
								return `Hello, ${name}!`;
								}
								console.log(greet('World'));</code></pre>
							<!-- /wp:code -->
							<!-- wp:preformatted -->
							<pre class="wp-block-preformatted">This is preformatted text.
							It preserves    spacing    and
							line breaks exactly as typed.</pre>
						<!-- /wp:preformatted -->
						<!-- wp:separator -->
						<hr class="wp-block-separator has-alpha-channel-opacity"/>
							<!-- /wp:separator -->
							<!-- wp:heading -->
							<h2 class="wp-block-heading">Table</h2>
							<!-- /wp:heading -->
							<!-- wp:table {"hasFixedLayout":false} -->
							<figure class="wp-block-table"><table><thead><tr><th>Column 1</th><th>Column 2</th><th>Column 3</th></tr></thead><tbody><tr><td>Row 1, Cell 1</td><td>Row 1, Cell 2</td><td>Row 1, Cell 3</td></tr><tr><td>Row 2, Cell 1</td><td>Row 2, Cell 2</td><td>Row 2, Cell 3</td></tr><tr><td>Row 3, Cell 1</td><td>Row 3, Cell 2</td><td>Row 3, Cell 3</td></tr></tbody></table></figure>
							<!-- /wp:table -->
							<!-- wp:separator -->
							<hr class="wp-block-separator has-alpha-channel-opacity"/>
								<!-- /wp:separator -->
								<!-- wp:heading -->
								<h2 class="wp-block-heading">Shadows</h2>
								<!-- /wp:heading -->
								<!-- wp:group {"style":{"shadow":"var:preset|shadow|natural","spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
								<div class="wp-block-group has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40);box-shadow:var(--wp--preset--shadow--natural)">
									<!-- wp:paragraph {"fontSize":"x-small"} -->
									<p class="has-x-small-font-size"><strong>Shadow: Natural</strong></p>
									<!-- /wp:paragraph -->
								</div>
								<!-- /wp:group -->
								<!-- wp:group {"style":{"shadow":"var:preset|shadow|sharp","spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
								<div class="wp-block-group has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40);box-shadow:var(--wp--preset--shadow--sharp)">
									<!-- wp:paragraph {"fontSize":"x-small"} -->
									<p class="has-x-small-font-size"><strong>Shadow: Sharp</strong></p>
									<!-- /wp:paragraph -->
								</div>
								<!-- /wp:group -->
								<!-- wp:group {"style":{"shadow":"var:preset|shadow|crisp","spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
								<div class="wp-block-group has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40);box-shadow:var(--wp--preset--shadow--crisp)">
									<!-- wp:paragraph {"fontSize":"x-small"} -->
									<p class="has-x-small-font-size"><strong>Shadow: Crisp</strong></p>
									<!-- /wp:paragraph -->
								</div>
								<!-- /wp:group -->
								<!-- wp:group {"style":{"shadow":"var:preset|shadow|deep","spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
								<div class="wp-block-group has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40);box-shadow:var(--wp--preset--shadow--deep)">
									<!-- wp:paragraph {"fontSize":"x-small"} -->
									<p class="has-x-small-font-size"><strong>Shadow: Deep</strong></p>
									<!-- /wp:paragraph -->
								</div>
								<!-- /wp:group -->
								<!-- wp:group {"style":{"shadow":"var:preset|shadow|outlined","spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
								<div class="wp-block-group has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40);box-shadow:var(--wp--preset--shadow--outlined)">
									<!-- wp:paragraph {"fontSize":"x-small"} -->
									<p class="has-x-small-font-size"><strong>Shadow: Outlined</strong></p>
									<!-- /wp:paragraph -->
								</div>
								<!-- /wp:group -->
								<!-- wp:heading -->
								<h2 class="wp-block-heading">Gradients</h2>
								<!-- /wp:heading -->
								<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"textColor":"base","gradient":"primary","layout":{"type":"constrained"}} -->
								<div class="wp-block-group has-base-color has-primary-gradient-background has-text-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
									<!-- wp:paragraph -->
									<p><strong>Gradient: Primary</strong></p>
									<!-- /wp:paragraph -->
								</div>
								<!-- /wp:group -->
								<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"textColor":"contrast","gradient":"surface-fade","layout":{"type":"constrained"}} -->
								<div class="wp-block-group has-contrast-color has-surface-fade-gradient-background has-text-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
									<!-- wp:paragraph -->
									<p><strong>Gradient: Surface Fade</strong></p>
									<!-- /wp:paragraph -->
								</div>
								<!-- /wp:group -->
								<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"textColor":"base","gradient":"inverse","layout":{"type":"constrained"}} -->
								<div class="wp-block-group has-base-color has-inverse-gradient-background has-text-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
									<!-- wp:paragraph -->
									<p><strong>Gradient: Inverse</strong></p>
									<!-- /wp:paragraph -->
								</div>
								<!-- /wp:group -->
								<!-- wp:heading -->
								<h2 class="wp-block-heading">Per-viewport settings</h2>
								<!-- /wp:heading -->
								<!-- wp:paragraph -->
								<p>The block below has generous padding on desktop and tight padding at the theme's tablet (782px) and mobile (480px) breakpoints, set under the block's own <code>@tablet</code> and <code>@mobile</code> styles.</p>
								<!-- /wp:paragraph -->
								<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}},"@tablet":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"@mobile":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}}},"backgroundColor":"surface-muted","layout":{"type":"constrained"}} -->
								<div class="wp-block-group has-surface-muted-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
									<!-- wp:paragraph -->
									<p>Resize the window to watch this block's vertical padding step down.</p>
									<!-- /wp:paragraph -->
								</div>
								<!-- /wp:group -->
							</div>
							<!-- /wp:group -->

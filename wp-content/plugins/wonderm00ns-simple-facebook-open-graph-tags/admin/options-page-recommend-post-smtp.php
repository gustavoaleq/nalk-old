<?php

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

// Include the post-smtp-notice functionality
require_once( plugin_dir_path( __FILE__ ) . '../includes/post-smtp-notice/recommend-post-smtp-base.php' );

// Initialize the Post SMTP recommendation system
$post_smtp_recommendation = new \RecommendPostSMTP\Base\Recommend_Post_SMTP_Base( 'wonderm00ns-simple-facebook-open-graph-tags', false, false, 'gif' );
$post_smtp_recommendation->admin_enqueue_scripts();
$post_smtp_recommendation->admin_head();
?>
<div id="tabs-8" class="tab-content">
	<div class="postbox">
		<div class="inside">
			<?php
			// Display the Post SMTP recommendation content
			$post_smtp_recommendation->recommend_post_smtp_submenu();
			?>
		</div>
	</div>
</div>

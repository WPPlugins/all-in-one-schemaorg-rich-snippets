<?php
//enqueues the scripts and styles in admin dashboard
function bsf_admin_styles() {
//	wp_enqueue_style( 'ui_style' );
	wp_enqueue_style( 'star_style' );	
	wp_enqueue_style( 'meta_style' );		
	wp_enqueue_script( 'bsf_jquery' );
	wp_enqueue_script( 'bsf_jquery_ui' );
	wp_enqueue_script( 'bsf_jquery_star' );

}
//The Main Admin Dashboard for Rich Snippets Plugin
function rich_snippet_dashboard() {
	$plugins_url = plugins_url();
	$args = get_option('rdfa_options');
	echo '<div class="wrap">';
	echo '<div id="star-icons-32" class="icon32"></div><h2>'.__("All in One Rich Snippets Dashboard","rich-snippets").'</h2>';
	echo '<div class="clear"></div><div id="tabs">';
	echo '<ul class="subsubsub">
			<li class="active"><a id="t1" class="current" href="#tab-1">'.__(" Add Snippets in Posts & Pages ","rich-snippets").'</a> |</li>
			<li class="active"><a id="t2" class="" href="#tab-2">'.__("FAQs","rich-snippets").'</a> |</li>
			<li class="active"><a id="t3" class="" href="#tab-3">'.__("Need Support? Get in Touch","rich-snippets").'</a></li>
		 </ul>
		 <div class="clear"></div>
		 <div id="tab-1">
		 <table class="wp-list-table widefat fixed">
		 	<thead> <tr><th>'.__("<span>Usage Instructions</span>","rich-snippets").'</th></tr></thead>
			<tbody><tr><td><p><strong>'.__("Notice that you have a new meta box below the field where you enter content for your post or page.","rich-snippets").'</strong></p>
			<img src="'.plugins_url("/all-in-one-schemaorg-rich-snippets/screenshot-1.png").'"/>
			<p><strong>'.__("Select type of your content.","rich-snippets").'</strong></p>
			<img src="'.plugins_url("/all-in-one-schemaorg-rich-snippets/screenshot-2.png").'"/>
			<p><strong>'.__("Fill in as much data as you can","rich-snippets").'</strong></p>
			<img src="'.plugins_url("/all-in-one-schemaorg-rich-snippets/screenshot-3.png").'"/>
			<p><strong>'.__("And publish! Isn't that simple?").'</strong></p>
 			</td></tr></tbody>
		 </table>
		 </div>
		 <div id="tab-2">
		 <table class="wp-list-table widefat fixed">
		 	<thead> <tr><th>'.__("<span>Plugins FAQs</span>","rich-snippets").'</th></tr></thead>
			<tbody> <tr><td><ol><li><strong>'.__("How much time would it take to show up rich snippets for my posts?","rich-snippets").'</strong></li>
				<p>'.__("Most probably as soon as Google Crawls it.","rich-snippets").'</p>
				<li><strong>'.__("Where I can see preview of my search results?","rich-snippets").'</strong></li>
				<p>'.__("Here: <a href='http://www.google.com/webmasters/tools/richsnippets'>http://www.google.com/webmasters/tools/richsnippets</a>","rich-snippets").'</p>
				<li><strong>'.__("Do I have to fill in all the details?","rich-snippets").'</strong></li>
				<p>'.__("No. Though some fields are mandatory and required to by Google in order to display rich snippet.","rich-snippets").'</p>
				<li><strong>'.__("Can I edit CSS?","rich-snippets").'</strong></li>
				<p>'.__("Of course. CSS file is in the plugin directory which you can edit easily.","rich-snippets").'</p>
			</ol></td></tr></tbody>
		</table>
		 </div>
		 <div id="tab-3">
		 <table class="wp-list-table widefat fixed">
		 	<thead> <tr><th>'.__("<span>Get in touch with us</span>","rich-snippets").'</th></tr></thead>
			<tbody> <tr><td>'.__("<p>For any support regarding our plugin, you can give a support request on the pulic forum provided by Wordpress.</p>","rich-snippets").'
			'.__("<p>Click the following button to access the Support Forum.</p>","rich-snippets").'
			'.__("<p><a class='button-primary' href='#'>Support Forum</a></p>","rich-snippets").'
			'.__("<p>Optionally, you can mail us on : </p><p><a class='button-primary' href='mailto:contact@brainstormforce.com'>contact@brainstormforce.com</a></p>").'</td></tr></tbody>
		</table>
		 </div>
		</div> ';
	echo '<div id="sidebar"></div></div>';
	echo '
<script language="javascript">
	jQuery(function() {
 		jQuery( "#tabs" ).tabs();
		jQuery( "#t1" ).click(function() {
			jQuery(this).toggleClass("current");
			jQuery("#t2").removeClass("current");
			jQuery("#t3").removeClass("current");
		});
		jQuery( "#t2" ).click(function() {
			jQuery(this).toggleClass("current");
			jQuery("#t1").removeClass("current");
			jQuery("#t3").removeClass("current");
		});
		jQuery( "#t3" ).click(function() {
			jQuery(this).toggleClass("current");
			jQuery("#t2").removeClass("current");
			jQuery("#t1").removeClass("current");
		});		
	 });
</script>';
}

?>

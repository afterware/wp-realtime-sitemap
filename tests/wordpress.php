<?php
wp_set_current_user( 1 );
$GLOBALS['wpRealtimeSitemap']->installSettings();
$id = wp_insert_post( array( 'post_title' => 'Sitemap fixture page', 'post_type' => 'page', 'post_status' => 'publish' ) );
$output = do_shortcode( '[wp-realtime-sitemap show="pages"]' );
if ( ! str_contains( $output, 'Sitemap fixture page' ) ) throw new RuntimeException( 'Published page missing from sitemap' );
echo "PASS sitemap includes published page\n";

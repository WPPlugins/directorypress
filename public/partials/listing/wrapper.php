<?php	
	global $DIRECTORYPRESS_ADIMN_SETTINGS, $directorypress_object;
	$listing_style_to_show = $public_handler->listing_view;
	
	$grid_padding = (isset($public_handler->args['grid_padding']))? $public_handler->args['grid_padding'] : $DIRECTORYPRESS_ADIMN_SETTINGS['directorypress_grid_padding'];
	$directorypress_grid_margin_bottom = $DIRECTORYPRESS_ADIMN_SETTINGS['directorypress_grid_margin_bottom'];
			
	
	$carousel = ($public_handler->args['scroll'] == 1)? 'carousel-active' : 'no-carousel';
	
	$bookmark_page_class = '';
	$bookmark_page_class = (directorypress_is_bookmark_page())? 'infavourites' : '';

	if($listing_style_to_show == 'show_grid_style'){
		$listing_block_classes = 'directorypress-listings-grid '.$bookmark_page_class.' directorypress-listings-grid-'.$public_handler->args['listings_view_grid_columns'];
	}else{
		$listing_block_classes = 'cz-listview';
	}
	$masonry_attr = 'data-masonry-false';
	$masonry_wrapper = '';
	$data_masonry = '';
	if ($listing_style_to_show == 'show_grid_style' && !$public_handler->args['scroll']){
		$masonry_attr = 'data-masonry';
		$masonry_wrapper = 'm-grid';
	}
	
	$grid_padding_safe = absint( $grid_padding );
	$grid_margin_bottom_safe = absint( $directorypress_grid_margin_bottom );
	$grid_wrapper_margin = ($listing_style_to_show == 'show_grid_style') ? sprintf('style="margin-left:-%dpx;margin-right:-%dpx;"', $grid_padding_safe, $grid_padding_safe) : '';
	$data_unique_id = ($DIRECTORYPRESS_ADIMN_SETTINGS['directorypress_grid_masonry_display']) ? 'data-uniqid="'. esc_attr( $public_handler->hash ) .'"' : '';
	$slick_attrs = '';
	if ( $public_handler->args['scroll'] ) {
		// Sanitize slider config — wp_kses_post() passes bare data-* attr fragments through unchanged
		$slider_arrow_position = ( isset( $public_handler->args['slider_arrow_position'] ) ) ? preg_replace( '/[^a-z\-]/i', '', $public_handler->args['slider_arrow_position'] ) : 'absolute';
		$slider_arrow_icon_pre   = ( ! empty( $public_handler->args['slider_arrow_icon_pre'] ) ) ? trim( $public_handler->args['slider_arrow_icon_pre'] ) : 'fas fa-angle-left';
		$slider_arrow_icon_next  = ( ! empty( $public_handler->args['slider_arrow_icon_next'] ) ) ? trim( $public_handler->args['slider_arrow_icon_next'] ) : 'fas fa-angle-right';
		$desktop_items    = absint( $public_handler->args['desktop_items'] );
		$tab_items        = absint( $public_handler->args['tab_items'] );
		$mobile_items     = absint( $public_handler->args['mobile_items'] );
		$autoplay_speed   = absint( $public_handler->args['autoplay_speed'] );
		$loop             = (bool) $public_handler->args['loop'];
		$owl_nav          = (bool) $public_handler->args['owl_nav'];
		$autoplay         = (bool) $public_handler->args['autoplay'];

		$slick_attrs  = 'data-items="'. $desktop_items .'"';
		$slick_attrs .= 'data-items-tablet="'. $tab_items .'"';
		$slick_attrs .= 'data-items-mobile="'. $mobile_items .'"';
		$slick_attrs .= 'data-slide-to-scroll="1"';
		$slick_attrs .= 'data-slide-speed="1000"';
		$slick_attrs .= $autoplay ? 'data-autoplay="true"' : 'data-autoplay="false"';
		$slick_attrs .= 'data-center-padding=""';
		$slick_attrs .= 'data-center="false"';
		$slick_attrs .= 'data-autoplay-speed="'. $autoplay_speed .'"';
		$slick_attrs .= $loop ? 'data-loop="true"' : 'data-loop="false"';
		$slick_attrs .= 'data-list-margin="'. $grid_padding_safe .'"';
		$slick_attrs .= $owl_nav ? 'data-arrow="true"' : 'data-arrow="false"';
		$slick_attrs .= 'data-prev-arrow="'. esc_attr( $slider_arrow_icon_pre ) .'"';
		$slick_attrs .= 'data-next-arrow="'. esc_attr( $slider_arrow_icon_next ) .'"';
		$slick_attrs .= 'data-arrow-position="'. esc_attr( $slider_arrow_position ) .'"';
	}

	echo '<div class="listing-parent" id="directorypress-handler-'. esc_attr($public_handler->hash) .'" data-handler-hash="'. esc_attr($public_handler->hash) .'">';
		
		echo '<script>
			directorypress_handler_args_array["'. esc_attr($public_handler->hash) .'"] = '. json_encode(array_merge(array('handler' => $public_handler->directorypress_client, 'base_url' => $public_handler->base_url), $public_handler->args)) .';	
		</script>';
		if ($public_handler->do_initial_load){
			echo '<div class="directorypress-container-fluid directorypress-listings-block '. esc_attr($listing_block_classes) .'">';
				do_action('directorypress_listing_sorting_panel', $public_handler, $listing_style_to_show);
				
				if ($public_handler->listings){
					echo '<div id="listing-block-'. esc_attr($public_handler->hash) .'" class="directorypress-listings-block-content '. esc_attr($carousel) .'  '. esc_attr($masonry_wrapper) .' clearfix" '. esc_attr($grid_wrapper_margin) .' '. esc_attr($data_unique_id) .' '. esc_attr($data_masonry) .'>';
						if(!empty($public_handler->args['custom_category_link'])){
							echo '<div class="custom-category-link">';
								echo '<a href="'. esc_url($public_handler->args['custom_category_link']) .'">'. esc_html($public_handler->args['custom_category_link_text']) .'</a>';
							echo '</div>';
						}
						if ($public_handler->args['scroll']){
							echo '<div class="dp-slick-carousel owl-on-grid" '. esc_attr($slick_attrs) .'>';
						}
						if($listing_style_to_show == 'show_list_style'){
							echo '<div class="listing-list-view-inner-wrap '. esc_attr($DIRECTORYPRESS_ADIMN_SETTINGS['directorypress_listing_listview_post_style']) .'">';
						}
							while ($public_handler->query->have_posts()):
								$public_handler->query->the_post();
								if($public_handler->args['scroll']){
									echo '<div class="listing-box">';
								}
									$listing_classes = $public_handler->get_listing_location_class();
									$listing_classes .= ($public_handler->args['scroll'] == 1)? ' listing-scroll': '';
									$listing_classes .= ($public_handler->args['2col_responsive'] && $listing_style_to_show == 'show_grid_style')? ' responsive-2col' : '';
									$listing_classes .= ($listing_style_to_show == 'show_grid_style' && !$public_handler->args['scroll'])? ' m-grid-item': '';
									$listing_classes .= ($listing_style_to_show == 'show_grid_style')? ' listing-post-style-'. $public_handler->args['listing_post_style'] : ' listing-post-style-'. $DIRECTORYPRESS_ADIMN_SETTINGS['directorypress_listing_listview_post_style'];
									$listing_classes .= ($listing_style_to_show == 'show_grid_style')? ' listing-grid-item' : '';
									$listing_classes .= ($public_handler->listings[get_the_ID()]->package->has_featured)? ' directorypress-has_featured': '';
									$listing_classes .= ($public_handler->listings[get_the_ID()]->package->has_sticky)? ' directorypress-has_sticky': '';
										
									$listing_inline_css = ($listing_style_to_show == 'show_grid_style') ? sprintf('style="padding-left:%dpx;padding-right:%dpx;margin-bottom:%dpx;"', $grid_padding_safe, $grid_padding_safe, $grid_margin_bottom_safe) : '';
										
									echo '<article id="post-'. esc_attr(get_the_ID()) .'" class="row directorypress-listing clearfix '. esc_attr($listing_classes) .'" '. wp_kses_post($listing_inline_css) .'>';
										echo '<div class="directorypress-listing-item-holder clearfix">';
											$public_handler->listings[get_the_ID()]->display($public_handler);
										echo '</div>';
									echo '</article>';
								if($public_handler->args['scroll']){
									echo '</div>';
								}
							endwhile;
						if($listing_style_to_show == 'show_list_style'){
							echo '</div>';
						}
						if ($public_handler->args['scroll']){
							echo '</div>';
						}
					echo '</div>';
					if (!$public_handler->args['hide_paginator']){
						directorypress_pagination_display($public_handler->query, $public_handler->hash, $DIRECTORYPRESS_ADIMN_SETTINGS['directorypress_show_more_button'], $public_handler);
					}
				}else{
					printf(esc_html__('Found %s %s', "DIRECTORYPRESS"), '<span class="badge text-bg-secondary">'. esc_attr($public_handler->query->found_posts) .'</span>', esc_attr(_n($public_handler->directorypress_get_directoytype_of_listing()->single, $public_handler->directorypress_get_directoytype_of_listing()->plural, $public_handler->query->found_posts)));
				}
			echo '</div>';
		}
	echo '</div>';
<?php 

/**
 * @package    DirectoryPress
 * @subpackage DirectoryPress/public/single-listing
 * @author     Designinvento <developers@designinvento.net>
*/
global $DIRECTORYPRESS_ADIMN_SETTINGS;
$add_string = ($button_text)? esc_html__('Bookmark', 'DIRECTORYPRESS'): '';
$remove_string = ($button_text)? esc_html__('Remove Bookmark', 'DIRECTORYPRESS'): '';
$tooltip_add = (!$button_text)? 'data-toggle="tooltip" title="'.esc_attr__('Bookmark', 'DIRECTORYPRESS').'"':'';
$tooltip_remove = (!$button_text)? 'data-toggle="tooltip" title="'.esc_attr__('Remove Bookmark', 'DIRECTORYPRESS').'"':'';
?>
<?php if ($DIRECTORYPRESS_ADIMN_SETTINGS['directorypress_favourites_list']): ?>
	<?php if (directorypress_bookmark_list($listing->post->ID)): ?>
		<a href="javascript:void(0);" class="add_to_favourites btn button-style-<?php echo esc_attr($button_style); ?>" data-listingid="<?php echo esc_attr($listing->post->ID); ?>" <?php echo esc_attr($remove_string); ?>><i class="style1 checked fas fa-heart"></i><?php echo esc_html($remove_string); ?></a>
	<?php else: ?>
		<a href="javascript:void(0);" class="add_to_favourites btn button-style-<?php echo esc_attr($button_style); ?>" data-listingid="<?php echo esc_attr($listing->post->ID); ?>" <?php echo wp_kses_post($tooltip_remove); ?>><i class="style1 unchecked far fa-heart"></i><?php echo esc_html($add_string); ?></a>
	<?php endif; ?>
<?php endif; ?>



 
<?php 

/**
 * @package    DirectoryPress
 * @subpackage DirectoryPress/public/single-listing
 * @author     Designinvento <developers@designinvento.net>
*/
global $DIRECTORYPRESS_ADIMN_SETTINGS;
$text_string = ($button_text)? esc_html__('Download', 'DIRECTORYPRESS'): '';
$tooltip = (!$button_text)? 'data-toggle="tooltip" title="'.esc_attr__('Save listing in PDF', 'DIRECTORYPRESS').'"':'';
?>
<?php if($DIRECTORYPRESS_ADIMN_SETTINGS['directorypress_pdf_button']): ?>
	<a href="javascript:void(0);" class="directorypress-pdf-listing-link btn button-style-<?php echo esc_attr($button_style); ?>" onClick="window.open('http://pdfmyurl.com/?url=<?php echo add_query_arg('directorypress_action', 'pdflisting', get_permalink($listing->post->ID)); ?>');" <?php echo wp_kses_post($tooltip); ?>><i class="far fa-file-pdf"></i><?php echo esc_html($text_string); ?></a>
<?php endif; ?>
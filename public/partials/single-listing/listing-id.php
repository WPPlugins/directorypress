<?php 

/**
 * @package    DirectoryPress
 * @subpackage DirectoryPress/public/single-listing
 * @author     Designinvento <developers@designinvento.net>
*/
global $DIRECTORYPRESS_ADIMN_SETTINGS;
?>
<?php if(isset($DIRECTORYPRESS_ADIMN_SETTINGS['directorypress_single_listing_id']) && $DIRECTORYPRESS_ADIMN_SETTINGS['directorypress_single_listing_id']): ?>
	<div class="listing-id"><i class="far fa-bookmark"></i><?php echo sprintf(__('Id: %d', 'DIRECTORYPRESS'), $listing->post->ID); ?></div>
<?php endif; ?>
 
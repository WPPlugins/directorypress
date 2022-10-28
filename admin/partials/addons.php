<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit( 'Direct script access denied.' );
}
$DirectoryPress_Admin_Panel = new DirectoryPress_Admin_Panel();

?>
<div class="wrap about-wrap directorypress-admin-wrap">
	<?php DirectoryPress_Admin_Panel::listing_dashboard_header(); ?>
	<div class="directorypress-extensions directorypress-theme-browser-wrap">
		<div class="theme-browser rendered">
			<div id="directorypress-extensions" class="directorypress-box">
				<div class="directorypress-box-head">
					<?php esc_html_e('Extensions','foodirectory'); ?>
				</div>
				<div class="directorypress-box-content clearfix">
					<div class="col-md-12 col-sm-12 col-xs-12">
						<div class="directorypress-extensions-content">
							<?php DirectoryPress_Admin_Panel::dicode_products('category=directorypress-addons&number=-1'); ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
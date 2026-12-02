<?php
// Assign field group
if( !function_exists('directorypress_fields_assign_group') ){
	function directorypress_fields_assign_group(){
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'No permission!', 'DIRECTORYPRESS' ), '', array( 'response' => 403 ) );
		}
		global $directorypress_object;            	
        $result = array();
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'directorypress-ajax-nonce' ) ) {
			wp_die( esc_html__( 'No kiddies please!', 'DIRECTORYPRESS' ), '', array( 'response' => 403 ) );
		}
		$id = sanitize_text_field($_POST['id']);
		$group_id = sanitize_text_field($_POST['group_id']);
		$action = 'submit';
		if($response = $directorypress_object->fields_handler_property->assign_field_group($id, esc_attr($group_id))){
			$result['type'] = $response[1];
			$result['message'] = $response[0];
		}
		wp_send_json($result);
	}
	add_action('wp_ajax_directorypress_fields_assign_group', 'directorypress_fields_assign_group');
}
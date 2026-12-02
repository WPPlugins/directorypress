<?php
// field search settings form
if( !function_exists('directorypress_fields_search_settings_form') ){
	function directorypress_fields_search_settings_form(){
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'No permission!', 'DIRECTORYPRESS' ), '', array( 'response' => 403 ) );
		}
		global $directorypress_object;             	
        $response 	= '';
		if ( ! wp_verify_nonce( $_POST['nonce'], 'directorypress-ajax-nonce' ) ) {
           die( esc_html__('No kiddies please!', 'DIRECTORYPRESS'));        
        }
		$id = sanitize_text_field($_POST['id']);
		$action = '';
		$response .= $directorypress_object->search_fields->search_field_settings($id, $action);
		
		echo wp_kses_post($response);
		die();
		
	}
	add_action('wp_ajax_directorypress_fields_search_settings_form', 'directorypress_fields_search_settings_form');
}

// field search settings
if( !function_exists('directorypress_fields_search_settings_callback') ){
	function directorypress_fields_search_settings_callback(){
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'No permission!', 'DIRECTORYPRESS' ), '', array( 'response' => 403 ) );
		}
		global $directorypress_object;            	
        $response 	= array(); 
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'directorypress-ajax-nonce' ) ) {
			wp_die( esc_html__( 'No kiddies please!', 'DIRECTORYPRESS' ), '', array( 'response' => 403 ) );
		}
		$id = sanitize_text_field($_POST['id']);
		$action = 'search_config';
		$directorypress_object->search_fields->search_field_settings($id, $action);
		$response = directorypress_renderMessages();
		echo wp_kses_post($response); 
		die();
		
	}
	add_action('wp_ajax_directorypress_fields_search_settings_callback', 'directorypress_fields_search_settings_callback');
}
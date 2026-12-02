<?php

// group edit form
if( !function_exists('directorypress_fields_group_edit_form') ){
	function directorypress_fields_group_edit_form(){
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
		$response .= $directorypress_object->fields_handler_property->add_or_edit_field_groups(esc_attr($id), $action);
		
		echo wp_kses_post($response); 
		die();
		
	}
	add_action('wp_ajax_directorypress_fields_group_edit_form', 'directorypress_fields_group_edit_form');
}

// group edit
if( !function_exists('directorypress_fields_group_edit_callback') ){
	function directorypress_fields_group_edit_callback(){
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'No permission!', 'DIRECTORYPRESS' ), '', array( 'response' => 403 ) );
		}
		global $directorypress_object;            	
        $response 	= array(); 
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'directorypress-ajax-nonce' ) ) {
			wp_die( esc_html__( 'No kiddies please!', 'DIRECTORYPRESS' ), '', array( 'response' => 403 ) );
		}
		$id = sanitize_text_field($_POST['id']);
		$action = 'submit';
		$response = $directorypress_object->fields_handler_property->add_or_edit_field_groups($id, $action);
		//$response = directorypress_renderMessages();
		echo wp_kses_post($response); 
		die();
		
	}
	add_action('wp_ajax_directorypress_fields_group_edit_callback', 'directorypress_fields_group_edit_callback');
}
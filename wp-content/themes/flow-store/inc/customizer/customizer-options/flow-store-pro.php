<?php
function flow_store_upsale_setting( $wp_customize ) {
	
	$wp_customize->add_section(
        'flossy_upsale',
        array(
            'title' 		=> __('More Features in Flow Store Pro','flow-store'),
			'priority'      => 1,
		)
    );
	
	/*=========================================
	 Buttons
	=========================================*/
	
	class Flow_Store_Button_Customize_Control extends WP_Customize_Control {
	public $type = 'flossy_upsale';

	   function render_content() {
		?>
			<div class="upsale_info">
				<ul>
					<li><a href="https://preview.sellerthemes.com/pro/flowstore/" class="btn-secondary" target="_blank"><i class="dashicons dashicons-desktop"></i><?php _e( 'Pro Demo','flow-store' ); ?> </a></li>
					
					<li><a href="https://sellerthemes.com/flowstore-premium/" class="btn-primary" target="_blank"><i class="dashicons dashicons-cart"></i><?php _e( 'Purchase Now','flow-store' ); ?> </a></li>
					
					<li><a href="https://sellerthemes.ticksy.com/" class="btn-secondary" target="_blank"><i class="dashicons dashicons-sos"></i><?php _e( 'Ask for Support','flow-store' ); ?> </a></li>
					
					<li><a href="https://wordpress.org/support/theme/flowstore/reviews/#new-post" class="btn-green" target="_blank"><i class="dashicons dashicons-heart"></i><?php _e( 'Give us Rating','flow-store' ); ?> </a></li>
				</ul>
			</div>
		<?php
	   }
	}
	
	$wp_customize->add_setting(
		'flossy_upsale_btns',
		array(
		   'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'flossy_sanitize_text',
		)	
	);
	
	$wp_customize->add_control( new Flow_Store_Button_Customize_Control( $wp_customize, 'flossy_upsale_btns', array(
		'section' => 'flossy_upsale',
    ))
);
}
add_action( 'customize_register', 'flow_store_upsale_setting',9999 );
<?php require get_template_directory() . '/theme-wizard/tgm/class-tgm-plugin-activation.php';

function graphic_design_portfolio_register_recommended_plugins() {
	$plugins = array(
		array(
			'name'             => __( 'Classic Widgets', 'graphic-design-portfolio' ),
			'slug'             => 'classic-widgets',
			'source'           => '',
			'required'         => false,
			'force_activation' => false,
		),
	);
	$config = array();
	tgmpa( $plugins, $config );
}
add_action( 'tgmpa_register', 'graphic_design_portfolio_register_recommended_plugins' );
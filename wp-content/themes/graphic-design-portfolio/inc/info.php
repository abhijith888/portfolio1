<?php
/**
 * Graphic Design Portfolio Theme Info
 *
 * @package graphic_design_portfolio
 */

if( class_exists( 'WP_Customize_control' ) ){

	class Graphic_Design_Portfolio_Theme_Info extends WP_Customize_Control{
    	/**
       	* Render the content on the theme customizer page
       	*/
       	public function render_content()
       	{
       		?>
       		<label>
       			<strong class="customize-text_editor"><?php echo esc_html( $this->label ); ?></strong>
       			<br />
       			<span class="customize-text_editor_desc">
       				<?php echo wp_kses_post( $this->description ); ?>
       			</span>
       		</label>
       		<?php
       	}
    }
    
}

if( class_exists( 'WP_Customize_Section' ) ) :


/**
 * Adding Go to Pro Section in Customizer
 * https://github.com/justintadlock/trt-customizer-pro
 */
class Graphic_Design_Portfolio_Customize_Section_Pro extends WP_Customize_Section {

	/**
	 * The type of customize section being rendered.
	 *
	 * @since  1.0.0
	 * @access public
	 * @var    string
	 */
	public $type = 'pro-section';

	/**
	 * Custom button text to output.
	 *
	 * @since  1.0.0
	 * @access public
	 * @var    string
	 */
	public $pro_text = '';

	/**
	 * Custom pro button URL.
	 *
	 * @since  1.0.0
	 * @access public
	 * @var    string
	 */
	public $pro_url = '';

	/**
	 * Add custom parameters to pass to the JS via JSON.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function json() {
		$json = parent::json();

		$json['pro_text'] = $this->pro_text;
		$json['pro_url']  = esc_url( $this->pro_url );

		return $json;
	}

	/**
	 * Outputs the Underscore.js template.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	protected function render_template() { ?>

		<li id="accordion-section-{{ data.id }}" class="accordion-section control-section control-section-{{ data.type }} cannot-expand">

			<h3 class="accordion-section-title">
				{{ data.title }}

				<# if ( data.pro_text && data.pro_url ) { #>
					<a href="{{ data.pro_url }}" class="button button-secondary alignright" target="_blank">{{ data.pro_text }}</a>
				<# } #>
			</h3>
		</li>
	<?php }
}
endif;

if ( ! defined( 'GRAPHIC_DESIGN_PORTFOLIO_TEXT' ) ) {
    define( 'GRAPHIC_DESIGN_PORTFOLIO_TEXT', __( 'Graphic Design PRO','graphic-design-portfolio' ));
}
if ( ! defined( 'GRAPHIC_DESIGN_PORTFOLIO_DOC_URL' ) ) {
    define( 'GRAPHIC_DESIGN_PORTFOLIO_DOC_URL', esc_url( 'https://demo.themeignite.com/documentation/graphic-design-portfolio-free/', 'graphic-design-portfolio') );
}
if ( ! defined( 'GRAPHIC_DESIGN_PORTFOLIO_DOC_TEXT' ) ) {
    define( 'GRAPHIC_DESIGN_PORTFOLIO_DOC_TEXT', __( 'Lite Documentation','graphic-design-portfolio' ));
}

add_action( 'customize_register', 'graphic_design_portfolio_sections_pro' );
function graphic_design_portfolio_sections_pro( $manager ) {
	// Register custom section types.
	$manager->register_section_type( 'Graphic_Design_Portfolio_Customize_Section_Pro' );

	// Register sections.
	$manager->add_section(
		new Graphic_Design_Portfolio_Customize_Section_Pro(
			$manager,
			'graphic_design_portfolio_view_pro',
			array(
				'title'    => esc_html__( 'Pro Available', 'graphic-design-portfolio' ),
                'priority' => 5, 
				'pro_text' => esc_html( GRAPHIC_DESIGN_PORTFOLIO_TEXT, 'graphic-design-portfolio' ),
				'pro_url'  => esc_url( GRAPHIC_DESIGN_PORTFOLIO_URL)
			)
		)
	);

	// Register sections.
	$manager->add_section(
		new Graphic_Design_Portfolio_Customize_Section_Pro(
			$manager,
			'graphic_design_portfolio_view_lite_doc',
			array(
				'title'    => esc_html__( 'For Reference', 'graphic-design-portfolio' ),
                'priority' => 5, 
				'pro_text' => esc_html( GRAPHIC_DESIGN_PORTFOLIO_DOC_TEXT, 'graphic-design-portfolio' ),
				'pro_url'  => esc_url( GRAPHIC_DESIGN_PORTFOLIO_DOC_URL)
			)
		)
	);
}
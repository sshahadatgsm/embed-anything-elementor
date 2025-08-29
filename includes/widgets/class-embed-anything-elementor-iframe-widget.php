<?php
/**
 * Elementor widget for embedding iframes.
 *
 * @package Embed_Anything_Elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class Embed_Anything_Elementor_Iframe_Widget extends Widget_Base {

	public function get_name() {
		return 'embed_anything_elementor_iframe';
	}

	public function get_title() {
		return esc_html__( 'Embed Anything Iframe', 'embed-anything-elementor' );
	}

	public function get_icon() {
		return 'eicon-code';
	}

	public function get_categories() {
		return array( 'general' );
	}

	public function get_keywords() {
		return array( 'iframe', 'embed', 'video', 'map', 'pdf' );
	}

	public function get_script_depends() {
		return array( 'embed-anything-elementor-frontend' );
	}

	public function get_style_depends() {
		return array( 'embed-anything-elementor' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			array( 'label' => esc_html__( 'Content', 'embed-anything-elementor' ) )
		);

		$this->add_control(
			'source_url',
			array(
				'label'       => esc_html__( 'Source URL', 'embed-anything-elementor' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://example.com', 'embed-anything-elementor' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

   // Auto height toggle - when enabled, height control is hidden and defaults are applied
        $this->add_control(
            'auto_height',
            [
                'label'        => esc_html__( 'Auto Height', 'embed-anything-elementor' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => '', // empty means off
                'description'  => sprintf(
                    // Translators: %1$spx is the desktop height, %2$spx is the tablet height, %3$spx is the mobile height
                    esc_html__( 'When Auto Height is enabled, default responsive heights will apply automatically (Desktop: %1$spx, Tablet: %2$spx, Mobile: %3$spx). ', 'embed-anything-elementor' ),
                    500,
                    400,
                    300
                ),
            ]
        );

		$this->add_responsive_control(
			'height',
			array(
				'label'      => esc_html__( 'Height', 'embed-anything-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'vh' ),
				'range'      => array(
					'px' => array( 'min' => 100, 'max' => 2000 ),
					'%'  => array( 'min' => 10,  'max' => 100 ),
					'vh' => array( 'min' => 10,  'max' => 100 ),
				),
				'default'    => array( 'unit' => 'px', 'size' => 500 ),
				'condition'  => array( 'auto_height' => '' ),
				'selectors'  => array(
					'{{WRAPPER}} .embed-anything-elementor-iframe' => 'height: {{SIZE}}{{UNIT}} !important;',
				),
			)
		);

		$this->add_control(
			'scrollbars',
			array(
				'label'   => esc_html__( 'Show Scrollbars', 'embed-anything-elementor' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			)
		);

		$this->add_control(
			'lazy_load',
			array(
				'label'   => esc_html__( 'Lazy Load', 'embed-anything-elementor' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'no',
			)
		);

		$this->add_control(
			'custom_id',
			array(
				'label'       => esc_html__( 'Custom ID', 'embed-anything-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'my-custom-iframe', 'embed-anything-elementor' ),
			)
		);

		$this->add_control(
			'custom_attributes',
			array(
				'label'       => esc_html__( 'Custom Attributes', 'embed-anything-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'key1=value1 | key2=value2', 'embed-anything-elementor' ),
				'description' => esc_html__( 'Separate attributes with the | character.', 'embed-anything-elementor' ),
			)
		);

		$this->add_control(
			'refresh_interval',
			array(
				'label'       => esc_html__( 'Refresh Interval (seconds)', 'embed-anything-elementor' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 0,
				'description' => esc_html__( 'Set 0 to disable auto-refresh.', 'embed-anything-elementor' ),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$url      = ! empty( $settings['source_url']['url'] ) ? esc_url( $settings['source_url']['url'] ) : '';
		if ( empty( $url ) ) {
			return;
		}

		$id_attr = ! empty( $settings['custom_id'] )
			? sanitize_html_class( $settings['custom_id'] )
			: 'eae-iframe-' . esc_attr( $this->get_id() );

		$scrolling   = ( 'yes' === $settings['scrollbars'] ) ? 'yes' : 'no';
		$lazy_attr   = ( 'yes' === $settings['lazy_load'] ) ? ' loading="lazy"' : '';
		$auto_height = ( 'yes' === $settings['auto_height'] ) ? 'yes' : 'no';
		$refresh     = isset( $settings['refresh_interval'] ) ? (int) $settings['refresh_interval'] : 0;

		$custom_attrs = $this->build_custom_attributes( $settings['custom_attributes'] ?? '' );

		$wrapper_classes = 'embed-anything-elementor-wrapper';
		$iframe_classes  = 'embed-anything-elementor-iframe';
		if ( 'yes' === $auto_height ) {
			$wrapper_classes .= ' eae-auto-height';
		} else {
			$iframe_classes .= ' eae-fixed-height';
		}

		?>
		<div class="<?php echo esc_attr( $wrapper_classes ); ?>">
			<iframe
				id="<?php echo esc_attr( $id_attr ); ?>"
				class="<?php echo esc_attr( $iframe_classes ); ?>"
				src="<?php echo esc_url( $url ); ?>"
				frameborder="0"
				scrolling="<?php echo esc_attr( $scrolling ); ?>"
				data-auto-height="<?php echo esc_attr( $auto_height ); ?>"
				data-refresh-interval="<?php echo esc_attr( $refresh ); ?>"
				<?php echo wp_kses_data( $lazy_attr ); ?>
				<?php echo wp_kses_data( $custom_attrs ); ?>
			></iframe>
		</div>
		<?php
	}

	protected function content_template() {
		?>
		<div class="embed-anything-elementor-wrapper <# if ( settings.auto_height === 'yes' ) { #> eae-auto-height <# } else { #> eae-fixed-height <# } #>">
			<iframe
				id="{{ settings.custom_id ? settings.custom_id : 'eae-iframe-' + view.getID() }}"
				class="embed-anything-elementor-iframe"
				src="{{ settings.source_url.url }}"
				frameborder="0"
				scrolling="{{ settings.scrollbars === 'yes' ? 'yes' : 'no' }}"
				data-auto-height="{{ settings.auto_height }}"
				data-refresh-interval="{{ settings.refresh_interval }}"
				<# if ( settings.lazy_load === 'yes' ) { #> loading="lazy" <# } #>
			></iframe>
		</div>
		<?php
	}

	private function build_custom_attributes( $raw ) {
		$out = '';
		if ( empty( $raw ) ) {
			return $out;
		}
		$pairs = explode( '|', $raw );
		foreach ( $pairs as $pair ) {
			$kv = array_map( 'trim', explode( '=', $pair, 2 ) );
			if ( count( $kv ) === 2 && $kv[0] !== '' ) {
				$out .= sprintf( '%s="%s" ',
					esc_attr( $kv[0] ),
					esc_attr( $kv[1] )
				);
			}
		}
		return $out;
	}
}

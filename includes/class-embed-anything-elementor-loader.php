<?php
/**
 * Main loader class for Embed Anything for Elementor plugin.
 *
 * @package Embed_Anything_Elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Embed_Anything_Elementor_Loader {

    public function __construct() {
        $this->register_hooks();
    }

    private function register_hooks() {
        add_action( 'elementor/widgets/register', array( $this, 'register_elementor_widgets' ) );
        add_action( 'elementor/frontend/after_enqueue_styles', array( $this, 'enqueue_frontend_styles' ) );
        add_action( 'elementor/frontend/after_register_scripts', array( $this, 'enqueue_frontend_scripts' ) );
        add_action( 'elementor/editor/after_enqueue_styles', array( $this, 'enqueue_editor_styles' ) );
        add_action( 'elementor/editor/after_enqueue_scripts', array( $this, 'enqueue_editor_scripts' ) );
    }

    public function register_elementor_widgets( $widgets_manager ) {
        if ( class_exists( 'Elementor\Widget_Base' ) ) {
            require_once EMBED_ANYTHING_ELEMENTOR_PATH . 'includes/widgets/class-embed-anything-elementor-iframe-widget.php';
            require_once EMBED_ANYTHING_ELEMENTOR_PATH . 'includes/functions/embed-anything-elementor-helpers.php';
            $widgets_manager->register( new Embed_Anything_Elementor_Iframe_Widget() );
        }
    }

    public function enqueue_frontend_styles() {
        wp_enqueue_style(
            'embed-anything-elementor-frontend',
            EMBED_ANYTHING_ELEMENTOR_URL . 'assets/css/embed-anything-elementor-frontend.css',
            array(),
            EMBED_ANYTHING_ELEMENTOR_VERSION
        );
    }

    public function enqueue_frontend_scripts() {
        wp_enqueue_script(
            'embed-anything-elementor-frontend',
            EMBED_ANYTHING_ELEMENTOR_URL . 'assets/js/embed-anything-elementor-frontend.js',
            array( 'jquery' ),
            EMBED_ANYTHING_ELEMENTOR_VERSION,
            true
        );
        wp_localize_script( 'embed-anything-elementor-frontend', 'embed_anything_elementor_params', array( 'ajax_url' => admin_url( 'admin-ajax.php' ) ) );
    }

    public function enqueue_editor_styles() {
        wp_enqueue_style(
            'embed-anything-elementor-editor',
            EMBED_ANYTHING_ELEMENTOR_URL . 'assets/css/embed-anything-elementor-editor.css',
            array(),
            EMBED_ANYTHING_ELEMENTOR_VERSION
        );
    }

    public function enqueue_editor_scripts() {
        wp_enqueue_script(
            'embed-anything-elementor-editor',
            EMBED_ANYTHING_ELEMENTOR_URL . 'assets/js/embed-anything-elementor-editor.js',
            array( 'jquery' ),
            EMBED_ANYTHING_ELEMENTOR_VERSION,
            true
        );
    }
}
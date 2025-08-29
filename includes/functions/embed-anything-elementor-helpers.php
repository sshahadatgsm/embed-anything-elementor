<?php
/**
 * Helper functions for Embed Anything for Elementor.
 *
 * @package Embed_Anything_Elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function embed_anything_elementor_modify_url_for_type( string $url, array $settings ): string {
    $parsed_url = wp_parse_url( $url );

    if ( strpos( $url, 'youtube.com' ) !== false || strpos( $url, 'youtu.be' ) !== false ) {
        if ( defined( 'EMBED_ANYTHING_ELEMENTOR_PRO' ) ) {
            $url = add_query_arg( 'autoplay', 1, $url );
        }
    } elseif ( strpos( $url, 'vimeo.com' ) !== false ) {
        // Similar for Vimeo.
    } elseif ( strpos( $url, 'google.com/maps' ) !== false ) {
        // Add zoom params if set.
    } elseif ( strpos( $url, '.pdf' ) !== false ) {
        $url = 'https://docs.google.com/gview?url=' . urlencode( $url ) . '&embedded=true';
    }

    return esc_url( $url );
}

function embed_anything_elementor_sanitize_settings( array $input ): array {
    return $input; // Add sanitization as needed (e.g., wp_kses, sanitize_text_field).
}
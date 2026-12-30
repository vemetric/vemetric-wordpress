<?php
namespace Vemetric\Frontend;

class ScriptTagBuilder {
    /**
     * Builds the script tag attributes based on configuration options.
     *
     * @param string $token The tracking token
     * @param string $host The host URL
     * @param bool $track_pageviews Whether to track pageviews
     * @param bool $track_outbound Whether to track outbound links
     * @param bool $track_data_attributes Whether to track data attributes
     * @param string $mask_paths Comma-separated list of paths to mask
     * @return string The concatenated attributes string
     */
    public static function buildAttributes($token, $host, $track_pageviews, $track_outbound, $track_data_attributes, $mask_paths) {
        $attr  = ' data-token="' . esc_attr( $token ) . '"';

        if ( !empty( $host ) ) {
            $attr .= ' data-host="' . esc_attr( $host ) . '"';
        }

        if ( $track_pageviews === false ) {
            $attr .= ' data-track-page-views="false"';
        }

        // Add outbound flag only when explicitly disabled
        if ( $track_outbound === false ) {
            $attr .= ' data-track-outbound-links="false"';
        }

        if ( $track_data_attributes === false ) {
            $attr .= ' data-track-data-attributes="false"';
        }

        if ( !empty( $mask_paths ) ) {
            $maskPaths = explode( ',', $mask_paths );
            $maskPaths = array_map( 'trim', $maskPaths );
            $maskPaths = '["' . implode( '","', $maskPaths ) . '"]';
            $attr .= ' data-mask-paths="' . esc_attr( $maskPaths ) . '"';
        }

        return $attr;
    }

    public static function buildOptions( $token, $host, $track_pageviews, $track_outbound, $track_data_attributes, $mask_paths ) {
        $options = [
            'sdk' => 'wordpress',
            'token' => $token,
        ];

        if ( !empty( $host ) ) {
            $options['host'] = $host;
        }

        if ( $track_pageviews === false ) {
            $options['trackPageViews'] = false;
        }

        if ( $track_outbound === false ) {
            $options['trackOutboundLinks'] = false;
        }

        if ( $track_data_attributes === false ) {
            $options['trackDataAttributes'] = false;
        }

        if ( !empty( $mask_paths ) ) {
            $maskPaths = explode( ',', $mask_paths );
            $maskPaths = array_map( 'trim', $maskPaths );
            $options['maskPaths'] = $maskPaths;
        }

        return $options;
    }

    /**
     * Injects defer and custom data attributes into an external <script> tag,
     * regardless of attribute ordering (e.g. WordPress 7.2 places id before src).
     */
    public static function addAttributesToTag( string $tag, string $attributes ): string {
        return (string) preg_replace_callback(
            '/<script\b([^>]*\bsrc=[^>]*)>/i',
            static function ( array $matches ) use ( $attributes ): string {
                $defer = preg_match( '/\bdefer\b/i', $matches[1] ) ? '' : ' defer';

                return '<script' . $defer . $attributes . $matches[1] . '>';
            },
            $tag,
            1
        );
    }
}
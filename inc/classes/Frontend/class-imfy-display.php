<?php
/**
 * Class handles Frontend WebP serving via Image Tag Replacement.
 */
class Imfy_Display {

	/**
	 * Init hooks.
	 */
	public function init() {
		if ( ! get_option( 'imfy_serve_webp', true ) ) {
			return;
		}

		// Hook into content to replace images
		add_filter( 'the_content', [ $this, 'replace_images' ], 99 );
		add_filter( 'post_thumbnail_html', [ $this, 'replace_images' ], 99 );
		// We could also hook into 'wp_get_attachment_image' for wider coverage.
		add_filter( 'wp_get_attachment_image', [ $this, 'replace_images' ], 99 );
	}

	/**
	 * Replace img tags with picture tags containing WebP source.
	 *
	 * @param string $content HTML content.
	 * @return string Modified content.
	 */
	public function replace_images( $content ) {
		// AMP Compatibility: Check endpoint.
		if ( function_exists( 'is_amp_endpoint' ) && is_amp_endpoint() ) {
			// Start direct replacement for AMP
			return preg_replace_callback( '/<img[^>]+>/i', [ $this, 'replace_callback_amp' ], $content );
		}

		// Use preg_replace_callback to find <img> tags
		return preg_replace_callback( '/<img[^>]+>/i', [ $this, 'replace_callback' ], $content );
	}

	/**
	 * Callback for standard pages (Picture tag).
	 *
	 * @param array $matches.
	 * @return string Replaced HTML.
	 */
	public function replace_callback( $matches ) {
		$img_tag = $matches[0];
		$img_data = $this->get_webp_data( $img_tag );
		
		if ( ! $img_data ) {
			return $img_tag;
		}

		// Build Picture Tag
		$source = '<source type="image/webp"';
		if ( $img_data['webp_srcset'] ) {
			$source .= ' srcset="' . esc_attr( $img_data['webp_srcset'] ) . '"';
		} else {
			$source .= ' srcset="' . esc_url( $img_data['webp_url'] ) . '"';
		}
		
		if ( preg_match( '/sizes=["\']([^"\']+)["\']/i', $img_tag, $sizes_match ) ) {
			$source .= ' sizes="' . $sizes_match[1] . '"';
		}
		$source .= '>';

		return '<picture>' . $source . $img_tag . '</picture>';
	}

	/**
	 * Callback for AMP pages (Direct WebP replacement).
	 * 
	 * @param array $matches.
	 * @return string Replaced HTML.
	 */
	public function replace_callback_amp( $matches ) {
		$img_tag = $matches[0];
		$img_data = $this->get_webp_data( $img_tag );

		if ( ! $img_data ) {
			return $img_tag;
		}

		// Directly replace src and srcset in the img tag
		// 1. Replace src
		$img_tag = str_replace( $img_data['src'], $img_data['webp_url'], $img_tag );
		
		// 2. Replace srcset
		if ( $img_data['webp_srcset'] ) {
			// Find original srcset
			if ( preg_match( '/srcset=["\']([^"\']+)["\']/i', $img_tag, $srcset_match ) ) {
				$img_tag = str_replace( $srcset_match[1], $img_data['webp_srcset'], $img_tag );
			} else {
				// If no srcset existed but we have one (rare), we could add it, but safer to skip adding new logic to AMP.
			}
		}

		return $img_tag;
	}

	/**
	 * Helper: Get WebP data for an image tag.
	 * 
	 * @param string $img_tag The full img tag.
	 * @return array|false Data array (src, webp_url, webp_srcset) or false if not found.
	 */
	private function get_webp_data( $img_tag ) {
		// 1. Extract Source
		if ( ! preg_match( '/src=["\']([^"\']+)["\']/i', $img_tag, $src_match ) ) {
			return false;
		}
		$src = $src_match[1];

		// 2. Check if it's already a WebP or external
		if ( strpos( $src, '.webp' ) !== false ) {
			return false;
		}
		
		// 3. Check for Local File existence
		$uploads = wp_upload_dir();
		$base_url = $uploads['baseurl'];
		$base_dir = $uploads['basedir'];

		if ( strpos( $src, $base_url ) === false ) {
			return false;
		}

		$rel_path = str_replace( $base_url, '', $src );
		$local_path = $base_dir . $rel_path;
		$webp_path = pathinfo( $local_path, PATHINFO_DIRNAME ) . '/' . pathinfo( $local_path, PATHINFO_FILENAME ) . '.webp';
		$webp_url = pathinfo( $src, PATHINFO_DIRNAME ) . '/' . pathinfo( $src, PATHINFO_FILENAME ) . '.webp';

		if ( ! file_exists( $webp_path ) ) {
			return false;
		}

		// 4. Handle Responsive Srcset
		$webp_srcset = '';
		if ( preg_match( '/srcset=["\']([^"\']+)["\']/i', $img_tag, $srcset_match ) ) {
			$srcset = $srcset_match[1];
			$webp_srcset = str_replace( 
				[ '.jpg', '.jpeg', '.png' ], 
				'.webp', 
				$srcset 
			);
		}

		return [
			'src'         => $src,
			'webp_url'    => $webp_url,
			'webp_srcset' => $webp_srcset,
		];
	}
}

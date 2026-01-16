<?php
/**
 * Class that handles the actual image manipulation (Resize & Compress).
 */
class Imfy_Engine {

	/**
	 * Process the image: Resize, Compress, and optionally Convert to WebP.
	 *
	 * @param string $file_path Absolute path to the file.
	 * @return bool|WP_Error True on success, WP_Error on failure.
	 */
	public static function optimize( $file_path ) {
		if ( ! file_exists( $file_path ) ) {
			return new WP_Error( 'file_not_found', 'File does not exist.' );
		}

		// Get Image Editor
		$editor = wp_get_image_editor( $file_path );
		if ( is_wp_error( $editor ) ) {
			return $editor;
		}

		$dirty = false;
		
		// 1. Resize if needed AND enabled
		if ( get_option( 'imfy_enable_resize', false ) ) {
			$max_width = get_option( 'imfy_max_width', 1400 );
			$size = $editor->get_size();
			if ( ! is_wp_error( $size ) && $size['width'] > $max_width ) {
				// Resize to max width, maintaining aspect ratio (null height)
				$resized = $editor->resize( $max_width, null, false );
				if ( ! is_wp_error( $resized ) ) {
					$dirty = true;
				}
			}
		}

		// 2. Compress
		$quality = get_option( 'imfy_quality', 82 );
		$editor->set_quality( $quality );
		
		// Save to the same path, overwriting the original (JPEG/PNG)
		$saved = $editor->save( $file_path );

		if ( is_wp_error( $saved ) ) {
			return $saved;
		}

		// 3. WebP Conversion
		if ( get_option( 'imfy_convert_webp', true ) ) {
			self::generate_webp( $editor, $file_path );
		}

		return true;
	}

	/**
	 * Generate WebP version of the image.
	 * 
	 * @param WP_Image_Editor $editor The editor instance.
	 * @param string $original_path Path to the original file.
	 */
	private static function generate_webp( $editor, $original_path ) {
		$info = pathinfo( $original_path );
		$webp_filename = $info['filename'] . '.webp';
		$webp_path = $info['dirname'] . '/' . $webp_filename;
		
		// Save creates a new file.
		$result = $editor->save( $webp_path, 'image/webp' );
		
		if ( is_wp_error( $result ) ) {
			return;
		}

		// Check if it's already registered to prevent duplicates (rudimentary check)
		// Since this runs on upload, it's likely new.

		// Get file type info
		$filetype = wp_check_filetype( $webp_filename, null );

		// Prepare attachment data
		$attachment = [
			'guid'           => $info['dirname'] . '/' . $webp_filename, 
			'post_mime_type' => $filetype['type'],
			'post_title'     => preg_replace( '/\.[^.]+$/', '', $webp_filename ),
			'post_content'   => '',
			'post_status'    => 'inherit'
		];

		// We don't have the parent post ID easily here in wp_handle_upload context 
		// without checking $_REQUEST, but it's fine as a standalone or we can try to link.
		$parent_post_id = 0;
		if ( isset( $_REQUEST['post_id'] ) ) {
			$parent_post_id = absint( $_REQUEST['post_id'] );
		}

		// Insert the attachment
		$attach_id = wp_insert_attachment( $attachment, $webp_path, $parent_post_id );

		if ( ! is_wp_error( $attach_id ) ) {
			// Generate metadata
			require_once( ABSPATH . 'wp-admin/includes/image.php' );
			$attach_data = wp_generate_attachment_metadata( $attach_id, $webp_path );
			wp_update_attachment_metadata( $attach_id, $attach_data );
		}
	}
}

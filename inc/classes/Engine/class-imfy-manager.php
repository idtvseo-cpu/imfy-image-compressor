<?php
/**
 * Class that handles the auto-optimization process via hooks.
 */
class Imfy_Manager {

	/**
	 * Init hooks.
	 */
	public function init() {
		// We hook into wp_handle_upload to process the file immediately after it is saved 
		// but before WordPress generates metadata/thumbnails.
		// This ensures the "original" stored is already optimized/resized.
		add_filter( 'wp_handle_upload', [ $this, 'process_upload' ], 10 );
	}

	/**
	 * Process the uploaded file.
	 *
	 * @param array $upload Upload data provided by wp_handle_upload.
	 * @return array Modified upload data.
	 */
	public function process_upload( $upload ) {
		// If there was an error, bail
		if ( ! empty( $upload['error'] ) ) {
			return $upload;
		}

		// Check mime type (we only want images)
		$type = $upload['type'];
		if ( ! in_array( $type, [ 'image/jpeg', 'image/png', 'image/jpg' ] ) ) {
			return $upload;
		}

		$file_path = $upload['file'];

		// Perform Optimization
		if ( class_exists( 'Imfy_Engine' ) ) {
			$result = Imfy_Engine::optimize( $file_path );
			
			// If error, we just log it or ignore? 
			// For a simple plugin, let's just proceed. The user gets the file, maybe not optimized.
			if ( is_wp_error( $result ) ) {
				// error_log( 'Imfy Error: ' . $result->get_error_message() );
			}
		}

		return $upload;
	}
}

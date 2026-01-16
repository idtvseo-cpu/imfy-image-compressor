<?php
/**
 * Class handles SEO features: Renaming and Alt Text.
 */
class Imfy_SEO {

	/**
	 * Init hooks.
	 */
	public function init() {
		// Renaming: Run before the file is actually moved to uploads directory
		add_filter( 'wp_handle_upload_prefilter', [ $this, 'rename_file' ] );

		// Alt Text: Run after attachment is created
		add_action( 'add_attachment', [ $this, 'set_alt_text' ] );
	}

	/**
	 * Rename file to match Post Title.
	 *
	 * @param array $file File info from $_FILES.
	 * @return array Modified file info.
	 */
	public function rename_file( $file ) {
		// Check if we are in a post context
		$post_id = 0;

		// Block Editor (Gutenberg) sends post_id in $_REQUEST
		if ( isset( $_REQUEST['post_id'] ) ) {
			$post_id = absint( $_REQUEST['post_id'] );
		} 
		// Classic Editor might send post_ID
		elseif ( isset( $_REQUEST['post_ID'] ) ) {
			$post_id = absint( $_REQUEST['post_ID'] );
		}

		if ( ! $post_id ) {
			return $file;
		}

		$post = get_post( $post_id );
		if ( ! $post ) {
			return $file;
		}

		$title = $post->post_title;
		if ( ! $title ) {
			return $file;
		}

		// Sanitize title to be filename safe
		$new_filename = sanitize_title( $title );
		
		// Keep extension
		$info = pathinfo( $file['name'] );
		$ext = isset( $info['extension'] ) ? '.' . $info['extension'] : '';

		// Update name
		$file['name'] = $new_filename . $ext;

		return $file;
	}

	/**
	 * Automatically set Alt Text from Post Title.
	 *
	 * @param int $post_ID Attachment ID.
	 */
	public function set_alt_text( $post_ID ) {
		// Get parent post if possible. 
		// Note: 'add_attachment' fires when the attachment is created.
		// If uploaded from proper context, post_parent might work, or we check $_REQUEST again.
		
		$parent_id = 0;
		if ( isset( $_REQUEST['post_id'] ) ) {
			$parent_id = absint( $_REQUEST['post_id'] );
		} elseif ( isset( $_REQUEST['post_ID'] ) ) {
			$parent_id = absint( $_REQUEST['post_ID'] );
		}

		if ( ! $parent_id ) {
			return;
		}

		$parent = get_post( $parent_id );
		if ( ! $parent ) {
			return;
		}

		$alt_text = $parent->post_title;
		
		if ( $alt_text ) {
			update_post_meta( $post_ID, '_wp_attachment_image_alt', $alt_text );
		}
	}
}

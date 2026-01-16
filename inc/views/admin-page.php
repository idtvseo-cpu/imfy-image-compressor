<?php
/**
 * Settings Page View.
 */
?>
<div class="wrap imfy-wrap">
	<div class="imfy-header">
		<h1>Imfy Image Compressor</h1>
	</div>
	
	<form method="post" action="options.php">
		<?php
		settings_fields( 'imfy_options_group' );
		do_settings_sections( 'imfy_options_group' );
		?>
		<table class="form-table">
			<!-- Resizing Section -->
			<tr valign="top">
				<th scope="row">Enable Resizing</th>
				<td>
					<label>
						<input type="checkbox" name="imfy_enable_resize" value="1" <?php checked( 1, get_option( 'imfy_enable_resize', false ) ); ?> />
						Scale images down to Max Width
					</label>
					<p class="description">Uncheck this if you want to keep original resolution (Recommended for Google Discover).</p>
				</td>
			</tr>
			<tr valign="top">
				<th scope="row">Max Width (px)</th>
				<td>
					<input type="number" name="imfy_max_width" value="<?php echo esc_attr( get_option( 'imfy_max_width', 1400 ) ); ?>" />
					<p class="description">If resizing is enabled, images wider than this will be scaled down.</p>
				</td>
			</tr>

			<!-- Compression Section -->
			<tr valign="top">
				<th scope="row">Compression Quality (0-100)</th>
				<td>
					<input type="number" name="imfy_quality" min="0" max="100" value="<?php echo esc_attr( get_option( 'imfy_quality', 82 ) ); ?>" />
					<p class="description">82 is the sweet spot. Lower = Smaller size + Lower quality.</p>
				</td>
			</tr>

			<!-- WebP Section -->
			<tr valign="top">
				<th scope="row">WebP Generation</th>
				<td>
					<label>
						<input type="checkbox" name="imfy_convert_webp" value="1" <?php checked( 1, get_option( 'imfy_convert_webp', true ) ); ?> />
						Create WebP version
					</label>
					<p class="description">Automatically generates a .webp file for every upload.</p>
				</td>
			</tr>
			<tr valign="top">
				<th scope="row">Frontend Serving</th>
				<td>
					<label>
						<input type="checkbox" name="imfy_serve_webp" value="1" <?php checked( 1, get_option( 'imfy_serve_webp', true ) ); ?> />
						Serve WebP on Frontend
					</label>
					<p class="description">
						Automatically replaces <code>&lt;img&gt;</code> with <code>&lt;picture&gt;</code> tags.
						<br><em>Uncheck if you use LiteSpeed Cache's WebP replacement.</em>
					</p>
				</td>
			</tr>
		</table>
		
		<hr>
		
		<?php submit_button( 'Save Settings', 'primary large' ); ?>
	</form>
</div>

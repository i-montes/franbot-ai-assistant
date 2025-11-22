<?php
/**
 * Plugin Name: Franbot
 * Description: Plugin de Corrección de Texto para WordPress
 * Version: 1.0.0
 * Author: Equipo Franbot
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function franbot_enqueue_assets() {
	error_log( 'Franbot: Enqueuing assets...' );
	wp_enqueue_script(
		'franbot-script',
		plugins_url( 'dist/main.js', __FILE__ ),
		array( 'wp-plugins', 'wp-edit-post', 'wp-element', 'wp-components', 'wp-data', 'wp-editor', 'wp-api-fetch' ),
		'1.0.0',
		true
	);
}
add_action( 'enqueue_block_editor_assets', 'franbot_enqueue_assets' );

/**
 * Registrar endpoint de la API REST
 */
function franbot_register_rest_routes() {
	register_rest_route( 'franbot/v1', '/analyze', array(
		'methods'             => 'POST',
		'callback'            => 'franbot_analyze_endpoint',
		'permission_callback' => function () {
			return current_user_can( 'edit_posts' );
		},
		'args'                => array(
			'text' => array(
				'required'          => true,
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
			),
		),
	) );
}
add_action( 'rest_api_init', 'franbot_register_rest_routes' );

/**
 * Manejador del endpoint para análisis de texto
 */
function franbot_analyze_endpoint( $request ) {
	$text = $request->get_param( 'text' );
	
	// Esperar 8 segundos como se solicitó
	sleep( 8 );
	
	// Retornar sugerencias de ejemplo
	$response = array(
		'sugerencias' => array(
			array(
				'error'       => 'correccion',
				'correct'     => 'corrección',
				'description' => 'Correccion termina con una tilde en la letra o',
			),
		),
	);
	
	return rest_ensure_response( $response );
}

/**
 * Registrar menú de administración
 */
function franbot_add_admin_menu() {
	add_menu_page(
		'Configuración de Franbot',
		'Franbot',
		'manage_options',
		'franbot-settings',
		'franbot_settings_page',
		'dashicons-admin-tools',
		100
	);
}
add_action( 'admin_menu', 'franbot_add_admin_menu' );

/**
 * Registrar configuraciones
 */
function franbot_register_settings() {
	// Configuración de API
	register_setting( 'franbot_settings', 'franbot_api_key', array( 'show_in_rest' => true ) );
	register_setting( 'franbot_settings', 'franbot_api_url', array( 'show_in_rest' => true ) );
	register_setting( 'franbot_settings', 'franbot_api_timeout', array( 'default' => 30, 'show_in_rest' => true ) );
	
	// Parámetros del Modelo
	register_setting( 'franbot_settings', 'franbot_model', array( 'default' => 'gpt-4-edit', 'show_in_rest' => true ) );
	register_setting( 'franbot_settings', 'franbot_effort', array( 'default' => 'medium', 'show_in_rest' => true ) );
	register_setting( 'franbot_settings', 'franbot_verbosity', array( 'default' => 'medium', 'show_in_rest' => true ) );	
	// Guías de Contenido
	register_setting( 'franbot_settings', 'franbot_style_guide', array( 'show_in_rest' => true ) );
	register_setting( 'franbot_settings', 'franbot_instructions', array( 'show_in_rest' => true ) );
	
	// Configuración de Sugerencias
	register_setting( 'franbot_settings', 'franbot_max_suggestions', array( 'default' => 3, 'show_in_rest' => true ) );
	register_setting( 'franbot_settings', 'franbot_confidence_threshold', array( 'default' => 0.7, 'show_in_rest' => true ) );
	
	// Tipos de Operación
	register_setting( 'franbot_settings', 'franbot_allow_replace', array( 'default' => true, 'show_in_rest' => true ) );
	register_setting( 'franbot_settings', 'franbot_allow_insert', array( 'default' => true, 'show_in_rest' => true ) );
	register_setting( 'franbot_settings', 'franbot_allow_delete', array( 'default' => true, 'show_in_rest' => true ) );
	
	// Filtrado de Bloques
	register_setting( 'franbot_settings', 'franbot_analyze_paragraphs', array( 'default' => true, 'show_in_rest' => true ) );
	register_setting( 'franbot_settings', 'franbot_analyze_headings', array( 'default' => true, 'show_in_rest' => true ) );
	register_setting( 'franbot_settings', 'franbot_analyze_lists', array( 'default' => true, 'show_in_rest' => true ) );
	register_setting( 'franbot_settings', 'franbot_exclude_code', array( 'default' => true, 'show_in_rest' => true ) );
	register_setting( 'franbot_settings', 'franbot_exclude_shortcodes', array( 'default' => true, 'show_in_rest' => true ) );
	
	// Requisitos de Análisis
	register_setting( 'franbot_settings', 'franbot_require_analysis', array( 'default' => false, 'show_in_rest' => true ) );
}
add_action( 'admin_init', 'franbot_register_settings' );

/**
 * Página de configuración HTML
 */
function franbot_settings_page() {
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<form method="post" action="options.php">
			<?php
			settings_fields( 'franbot_settings' );
			?>
			
			<table class="form-table" role="presentation">
				<!-- Configuración de API -->
				<tr>
					<th colspan="2"><h2>Configuración de API</h2></th>
				</tr>
				<tr>
					<th scope="row"><label for="franbot_api_key">Clave de API</label></th>
					<td>
						<input type="password" id="franbot_api_key" name="franbot_api_key" value="<?php echo esc_attr( get_option( 'franbot_api_key' ) ); ?>" class="regular-text" />
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="franbot_api_url">Endpoint URL</label></th>
					<td>
						<input type="url" id="franbot_api_url" name="franbot_api_url" value="<?php echo esc_attr( get_option( 'franbot_api_url' ) ); ?>" class="regular-text" />
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="franbot_api_timeout">Tiempo de Espera (segundos)</label></th>
					<td>
						<input type="number" id="franbot_api_timeout" name="franbot_api_timeout" value="<?php echo esc_attr( get_option( 'franbot_api_timeout', 30 ) ); ?>" min="5" max="300" />
					</td>
				</tr>
				
				<!-- Parámetros del Modelo -->
				<tr>
					<th colspan="2"><h2>Parámetros del Modelo</h2></th>
				</tr>
				<tr>
					<th scope="row"><label for="franbot_model">Modelo</label></th>
					<td>
						<input type="text" id="franbot_model" name="franbot_model" value="<?php echo esc_attr( get_option( 'franbot_model', 'gpt-4-edit' ) ); ?>" class="regular-text" />
						<p class="description">Ejemplo: gpt-4-edit, gpt-3.5-edit</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="franbot_effort">Effort</label></th>
					<td>
						<select id="franbot_effort" name="franbot_effort">
							<option value="low" <?php selected( get_option( 'franbot_effort', 'medium' ), 'low' ); ?>>Bajo</option>
							<option value="medium" <?php selected( get_option( 'franbot_effort', 'medium' ), 'medium' ); ?>>Medio</option>
							<option value="high" <?php selected( get_option( 'franbot_effort', 'medium' ), 'high' ); ?>>Alto</option>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="franbot_verbosity">Verbosity</label></th>
					<td>
						<select id="franbot_verbosity" name="franbot_verbosity">
							<option value="low" <?php selected( get_option( 'franbot_verbosity', 'medium' ), 'low' ); ?>>Baja</option>
							<option value="medium" <?php selected( get_option( 'franbot_verbosity', 'medium' ), 'medium' ); ?>>Media</option>
							<option value="high" <?php selected( get_option( 'franbot_verbosity', 'medium' ), 'high' ); ?>>Alta</option>
						</select>
					</td>
				</tr>
				
				<!-- Guías de Contenido -->
				<tr>
					<th colspan="2"><h2>Guías de Contenido</h2></th>
				</tr>
				<tr>
					<th scope="row"><label for="franbot_style_guide">Guía de Estilo</label></th>
					<td>
						<textarea id="franbot_style_guide" name="franbot_style_guide" rows="8" class="large-text"><?php echo esc_textarea( get_option( 'franbot_style_guide' ) ); ?></textarea>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="franbot_instructions">Instrucciones</label></th>
					<td>
						<textarea id="franbot_instructions" name="franbot_instructions" rows="8" class="large-text"><?php echo esc_textarea( get_option( 'franbot_instructions' ) ); ?></textarea>
					</td>
				</tr>
				
				<!-- Configuración de Sugerencias -->
				<tr>
					<th colspan="2"><h2>Configuración de Sugerencias</h2></th>
				</tr>
				<tr>
					<th scope="row"><label for="franbot_max_suggestions">Máx. Sugerencias por Bloque</label></th>
					<td>
						<input type="number" id="franbot_max_suggestions" name="franbot_max_suggestions" value="<?php echo esc_attr( get_option( 'franbot_max_suggestions', 3 ) ); ?>" min="1" max="10" />
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="franbot_confidence_threshold">Umbral de Confianza</label></th>
					<td>
						<input type="number" id="franbot_confidence_threshold" name="franbot_confidence_threshold" value="<?php echo esc_attr( get_option( 'franbot_confidence_threshold', 0.7 ) ); ?>" min="0" max="1" step="0.1" />
						<p class="description">Solo mostrar sugerencias con confianza superior a este valor (0.0 - 1.0)</p>
					</td>
				</tr>
				
				<!-- Tipos de Operación -->
				<tr>
					<th colspan="2"><h2>Tipos de Operación Permitidos</h2></th>
				</tr>
				<tr>
					<th scope="row">Operaciones</th>
					<td>
						<fieldset>
							<label>
								<input type="checkbox" name="franbot_allow_replace" value="1" <?php checked( get_option( 'franbot_allow_replace', true ), 1 ); ?> />
								Reemplazar
							</label><br>
							<label>
								<input type="checkbox" name="franbot_allow_insert" value="1" <?php checked( get_option( 'franbot_allow_insert', true ), 1 ); ?> />
								Insertar
							</label><br>
							<label>
								<input type="checkbox" name="franbot_allow_delete" value="1" <?php checked( get_option( 'franbot_allow_delete', true ), 1 ); ?> />
								Eliminar
							</label><br>
						</fieldset>
					</td>
				</tr>
				
				<!-- Filtrado de Bloques -->
				<tr>
					<th colspan="2"><h2>Filtrado de Bloques</h2></th>
				</tr>
				<tr>
					<th scope="row">Analizar</th>
					<td>
						<fieldset>
							<label>
								<input type="checkbox" name="franbot_analyze_paragraphs" value="1" <?php checked( get_option( 'franbot_analyze_paragraphs', true ), 1 ); ?> />
								Párrafos
							</label><br>
							<label>
								<input type="checkbox" name="franbot_analyze_headings" value="1" <?php checked( get_option( 'franbot_analyze_headings', true ), 1 ); ?> />
								Encabezados
							</label><br>
							<label>
								<input type="checkbox" name="franbot_analyze_lists" value="1" <?php checked( get_option( 'franbot_analyze_lists', true ), 1 ); ?> />
								Listas
							</label>
						</fieldset>
					</td>
				</tr>
				<tr>
					<th scope="row">Excluir</th>
					<td>
						<fieldset>
							<label>
								<input type="checkbox" name="franbot_exclude_code" value="1" <?php checked( get_option( 'franbot_exclude_code', true ), 1 ); ?> />
								Bloques de Código
							</label><br>
							<label>
								<input type="checkbox" name="franbot_exclude_shortcodes" value="1" <?php checked( get_option( 'franbot_exclude_shortcodes', true ), 1 ); ?> />
								Shortcodes
							</label>
						</fieldset>
					</td>
				</tr>
				
				<!-- Requisitos -->
				<tr>
					<th colspan="2"><h2>Requisitos</h2></th>
				</tr>
				<tr>
					<th scope="row"><label for="franbot_require_analysis">Requerir Análisis</label></th>
					<td>
						<input type="checkbox" id="franbot_require_analysis" name="franbot_require_analysis" value="1" <?php checked( get_option( 'franbot_require_analysis' ), 1 ); ?> />
						<p class="description">Bloquear publicación si el contenido no ha sido analizado</p>
					</td>
				</tr>
			</table>
			
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

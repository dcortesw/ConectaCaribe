<?php
/**
 * Customer new account email (custom vendor-friendly)
 * Copia este archivo a: yourtheme/woocommerce/emails/customer-new-account.php
 *
 * @package WooCommerce\Templates\Emails
 * @version 10.0.0
 */

use Automattic\WooCommerce\Utilities\FeaturesUtil;

defined( 'ABSPATH' ) || exit;

$email_improvements_enabled = FeaturesUtil::feature_is_enabled( 'email_improvements' );

/**
 * Detectar si el usuario es vendedor (Dokan) para personalizar el contenido.
 */
$is_vendor     = false;
$user          = get_user_by( 'login', isset( $user_login ) ? $user_login : '' );
$vendor_roles  = array( 'seller', 'vendor', 'dokandar' );

if ( $user && array_intersect( (array) $user->roles, $vendor_roles ) ) {
	$is_vendor = true;
}

/**
 * Si es vendedor, ajustamos el heading antes de imprimir el header.
 * (El asunto puedes personalizarlo desde filtros, pero aquí controlamos el título visual.)
 */
if ( $is_vendor ) {
	$email_heading = __( '¡Bienvenido como vendedor!', 'woocommerce' );
}

/**
 * Header del email.
 */
do_action( 'woocommerce_email_header', $email_heading, $email );

/**
 * Generar URLs útiles de Dokan (con fallback por si no existe la función).
 */
$dashboard_url = function_exists( 'dokan_get_navigation_url' ) ? dokan_get_navigation_url( 'dashboard' ) : site_url( '/dashboard/' );
$settings_url  = function_exists( 'dokan_get_navigation_url' ) ? dokan_get_navigation_url( 'settings' )  : site_url( '/dashboard/settings/' );
$products_url  = function_exists( 'dokan_get_navigation_url' ) ? dokan_get_navigation_url( 'products' )  : site_url( '/dashboard/products/' );
$withdraw_url  = function_exists( 'dokan_get_navigation_url' ) ? dokan_get_navigation_url( 'withdraw' )  : site_url( '/dashboard/withdraw/' );

$blogname_dec  = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );

?>
<?php echo $email_improvements_enabled ? '<div class="email-introduction">' : ''; ?>

<?php if ( $is_vendor ) : ?>

	<p><?php printf( esc_html__( 'Hola %s,', 'woocommerce' ), esc_html( $user && $user->display_name ? $user->display_name : $user_login ) ); ?></p>

	<?php if ( $email_improvements_enabled ) : ?>
		<p><?php printf(
			esc_html__( '¡Gracias por registrarte como vendedor en %s! Aquí tienes tus primeros pasos para poner tu tienda a producir:', 'woocommerce' ),
			esc_html( $blogname_dec )
		); ?></p>

		<div class="hr hr-top"></div>

		<p><?php echo wp_kses( sprintf(
			__( 'Usuario: <b>%s</b>', 'woocommerce' ),
			esc_html( $user_login )
		), array( 'b' => array() ) ); ?></p>

		<?php if ( ! empty( $password_generated ) && ! empty( $set_password_url ) ) : ?>
			<p><a href="<?php echo esc_url( $set_password_url ); ?>"><?php esc_html_e( 'Crea tu contraseña.', 'woocommerce' ); ?></a></p>
		<?php endif; ?>

		<div class="hr hr-bottom"></div>

		<?php // Bloque de onboarding para vendedor. ?>
		<ol>
			<li>
				<a href="<?php echo esc_url( $settings_url ); ?>"><?php esc_html_e( 'Completa el perfil de tu tienda', 'woocommerce' ); ?></a>
				<?php esc_html_e( '(logo, portada, dirección, políticas).', 'woocommerce' ); ?>
			</li>
			<li>
				<a href="<?php echo esc_url( $products_url ); ?>"><?php esc_html_e( 'Publica tu primer producto/servicio', 'woocommerce' ); ?></a>
				<?php esc_html_e( '(buenas fotos, precio y stock).', 'woocommerce' ); ?>
			</li>
			<li>
				<a href="<?php echo esc_url( $withdraw_url ); ?>"><?php esc_html_e( 'Configura métodos de pago y retiros', 'woocommerce' ); ?></a>.
			</li>
			<li>
				<?php esc_html_e( 'Gestiona pedidos y mensajes desde tu', 'woocommerce' ); ?>
				<a href="<?php echo esc_url( $dashboard_url ); ?>"><?php esc_html_e( 'Panel de Vendedor', 'woocommerce' ); ?></a>.
			</li>
		</ol>

		<p><?php esc_html_e( 'Accede también al área de tu cuenta desde el enlace:', 'woocommerce' ); ?></p>
		<p><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'Mi cuenta', 'woocommerce' ); ?></a></p>

	<?php else : // Sin email improvements, output compacto. ?>

		<p><?php printf(
			esc_html__( '¡Gracias por registrarte como vendedor en %s! Tu usuario es %s.', 'woocommerce' ),
			esc_html( $blogname_dec ),
			'<strong>' . esc_html( $user_login ) . '</strong>'
		); ?></p>

		<?php if ( ! empty( $password_generated ) && ! empty( $set_password_url ) ) : ?>
			<p><a href="<?php echo esc_url( $set_password_url ); ?>"><?php esc_html_e( 'Haz clic aquí para crear tu contraseña.', 'woocommerce' ); ?></a></p>
		<?php endif; ?>

		<p>
			<?php echo wp_kses_post( sprintf(
				/* translators: 1: settings url, 2: products url, 3: withdraw url, 4: dashboard url */
				__( 'Primeros pasos: <a href="%1$s">Completa tu perfil</a>, <a href="%2$s">publica tu primer producto</a>, revisa <a href="%3$s">pagos y retiros</a> y gestiona todo en tu <a href="%4$s">Panel de Vendedor</a>.', 'woocommerce' ),
				esc_url( $settings_url ),
				esc_url( $products_url ),
				esc_url( $withdraw_url ),
				esc_url( $dashboard_url )
			) ); ?>
		</p>

		<p><?php esc_html_e( 'También puedes acceder al área de tu cuenta:', 'woocommerce' ); ?> <?php echo make_clickable( esc_url( wc_get_page_permalink( 'myaccount' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>

	<?php endif; ?>

<?php else : // === CLIENTE NORMAL: mensaje nativo de WooCommerce === ?>

	<?php /* translators: %s: Customer username */ ?>
	<p><?php printf( esc_html__( 'Hola %s,', 'woocommerce' ), esc_html( $user_login ) ); ?></p>

	<?php if ( $email_improvements_enabled ) : ?>
		<?php /* translators: %s: Site title */ ?>
		<p><?php printf( esc_html__( 'Gracias por crear una cuenta en %s. Aquí tienes una copia de tus datos de usuario.', 'woocommerce' ), esc_html( $blogname ) ); ?></p>
		<div class="hr hr-top"></div>
		<?php /* translators: %s: Username */ ?>
		<p><?php echo wp_kses( sprintf( __( 'Usuario: <b>%s</b>', 'woocommerce' ), esc_html( $user_login ) ), array( 'b' => array() ) ); ?></p>
		<?php if ( $password_generated && $set_password_url ) : ?>
			<p><a href="<?php echo esc_url( $set_password_url ); ?>"><?php esc_html_e( 'Crea tu contraseña.', 'woocommerce' ); ?></a></p>
		<?php endif; ?>
		<div class="hr hr-bottom"></div>
		<p><?php esc_html_e( 'Puedes acceder al área de tu cuenta para ver pedidos, cambiar tu contraseña y más, en el siguiente enlace:', 'woocommerce' ); ?></p>
		<p><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'Mi cuenta', 'woocommerce' ); ?></a></p>
	<?php else : ?>
		<?php /* translators: %1$s: Site title, %2$s: Username, %3$s: My account link */ ?>
		<p><?php printf(
			esc_html__( 'Gracias por crear una cuenta en %1$s. Tu usuario es %2$s. Puedes acceder a tu cuenta para ver pedidos, cambiar tu contraseña y más en: %3$s', 'woocommerce' ),
			esc_html( $blogname ),
			'<strong>' . esc_html( $user_login ) . '</strong>',
			make_clickable( esc_url( wc_get_page_permalink( 'myaccount' ) ) ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		); ?></p>
		<?php if ( $password_generated && $set_password_url ) : ?>
			<p><a href="<?php echo esc_url( $set_password_url ); ?>"><?php esc_html_e( 'Haz clic aquí para crear tu nueva contraseña.', 'woocommerce' ); ?></a></p>
		<?php endif; ?>
	<?php endif; ?>

<?php endif; // cierre $is_vendor ?>

<?php echo $email_improvements_enabled ? '</div>' : ''; ?>

<?php
/**
 * Contenido adicional definido en ajustes del email.
 * Se mantiene para ambos casos (cliente y vendedor).
 */
if ( ! empty( $additional_content ) ) {
	echo $email_improvements_enabled ? '<table border="0" cellpadding="0" cellspacing="0" width="100%"><tr><td class="email-additional-content email-additional-content-aligned">' : '';
	echo wp_kses_post( wpautop( wptexturize( $additional_content ) ) );
	echo $email_improvements_enabled ? '</td></tr></table>' : '';
}

/**
 * Footer del email.
 */
do_action( 'woocommerce_email_footer', $email );
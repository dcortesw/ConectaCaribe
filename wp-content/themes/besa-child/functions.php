<?php
/**
 * @version    1.0
 * @package    besa
 * @author     Thembay Team <support@thembay.com>
 * @copyright  Copyright (C) 2024 Thembay.com. All Rights Reserved.
 * @license    GNU/GPL v2 or later http://www.gnu.org/licenses/gpl-2.0.html
 *
 * Websites: https://thembay.com
 */
  function besa_child_enqueue_styles() {
    wp_enqueue_style( 'besa-style', get_template_directory_uri() . '/style.css' );
    wp_enqueue_style( 'besa-child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array( 'besa-style' ),
        wp_get_theme()->get('Version')
    );
  }

/**
 * Quitar el botón "</> Code" y el plugin 'code' de TinyMCE.
 * Pega esto en functions.php del tema hijo o en un MU-plugin.
 */
add_filter('tiny_mce_plugins', function($plugins){
  if (is_array($plugins)) {
    $plugins = array_diff($plugins, ['code']);
  }
  return $plugins;
});

add_filter('mce_external_plugins', function($ext){
  // Por si algún plugin lo reinyecta, lo eliminamos.
  if (isset($ext['code'])) unset($ext['code']);
  return $ext;
});

add_filter('mce_buttons', function($buttons){
  // Quita el botón de la barra principal
  return array_diff($buttons, ['code']);
});

add_filter('mce_buttons_2', function($buttons){
  // Por si lo ponen en la segunda línea
  return array_diff($buttons, ['code']);
});

/* Soporte si usas el editor "teeny" (TinyMCE reducido) en formularios como Dokan */
add_filter('teeny_mce_plugins', function($plugins){
  if (is_array($plugins)) {
    $plugins = array_diff($plugins, ['code']);
  }
  return $plugins;
});

add_filter('teeny_mce_buttons', function($buttons){
  return is_array($buttons) ? array_diff($buttons, ['code']) : $buttons;
});


add_filter( 'dokan_get_dashboard_nav', function ( $urls ) {

    // Obtener la URL real de la página Dashboard
    $dashboard_url = get_permalink( dokan_get_option( 'dashboard', 'dokan_pages' ) );

    $urls['perfiles_sociales'] = array(
        'title' => 'Perfiles Sociales',
        'icon'  => '<i class="fa fa-share-alt"></i>',
        'url'   => trailingslashit( $dashboard_url ) . 'settings/social/#profile-form',
        'pos'   => 15
    );

    return $urls;
});

add_action( 'pre_get_users', function ( $query ) {

    if ( is_admin() ) {
        return;
    }

    if (
        isset( $query->query_vars['role__in'] ) &&
        in_array( 'seller', (array) $query->query_vars['role__in'], true )
    ) {
        $query->set( 'meta_key', 'dokan_real_product_count' );
        $query->set( 'orderby', 'meta_value_num' );
        $query->set( 'order', 'DESC' );
    }
}, 20 );

add_filter( 'dokan_profile_completion_values', 'dokan_quitar_pago_progreso', 99 );

function dokan_quitar_pago_progreso( $values ) {
    // Esto elimina el método de pago de la lista de requisitos
    if ( isset( $values['payment_method_val'] ) ) {
        unset( $values['payment_method_val'] );
    }
    return $values;
}




<?php
/**
 * Plugin Name: DC – Virtual/Reserva Rules (Woo + Dokan) v1.3
 * Description: Booking: mostrar y marcar "Reserva de alojamiento", ocultar "Virtual" y el bloque "Gastos de envío e Impuestos". Producto normal: marcar y mostrar "Virtual", ocultar "Descargable" y "Alojamiento". Incluye lógica de servidor.
 * Author: Diego Córdoba
 * Version: 1.3.0
 */

if ( ! defined('ABSPATH') ) exit;

/** ======== SERVER-SIDE ======== */
add_action('woocommerce_admin_process_product_object', function( $product ){
    if ( ! $product || ! is_a($product, 'WC_Product') ) return;

    $type = method_exists($product, 'get_type') ? $product->get_type() : '';

    if ( $type === 'booking' ) {
        $product_id = $product->get_id();
        if ( $product_id ) {
            update_post_meta( $product_id, '_wc_accommodation_booking', 'yes' );
        }
        if ( method_exists($product, 'set_downloadable') ) $product->set_downloadable(false);
        if ( method_exists($product, 'set_weight') )        $product->set_weight('');
        if ( method_exists($product, 'set_length') )        $product->set_length('');
        if ( method_exists($product, 'set_width') )         $product->set_width('');
        if ( method_exists($product, 'set_height') )        $product->set_height('');
        if ( method_exists($product, 'set_shipping_class_id') ) $product->set_shipping_class_id(0);
    } else {
        if ( method_exists($product, 'set_virtual') ) $product->set_virtual(true);
        if ( method_exists($product, 'set_downloadable') ) $product->set_downloadable(false);
        if ( method_exists($product, 'set_weight') )        $product->set_weight('');
        if ( method_exists($product, 'set_length') )        $product->set_length('');
        if ( method_exists($product, 'set_width') )         $product->set_width('');
        if ( method_exists($product, 'set_height') )        $product->set_height('');
        if ( method_exists($product, 'set_shipping_class_id') ) $product->set_shipping_class_id(0);
    }
}, 20);

add_action('save_post_product', function( $post_id, $post, $update ){
    if ( wp_is_post_revision($post_id) ) return;
    $product = wc_get_product($post_id);
    if ( ! $product ) return;
    $type = method_exists($product, 'get_type') ? $product->get_type() : '';

    if ( $type === 'booking' ) {
        update_post_meta( $post_id, '_wc_accommodation_booking', 'yes' );
        if ( method_exists($product, 'set_downloadable') ) $product->set_downloadable(false);
        if ( method_exists($product, 'set_shipping_class_id') ) $product->set_shipping_class_id(0);
        $product->save();
    } else {
        if ( method_exists($product, 'get_virtual') && ! $product->get_virtual() ) {
            if ( method_exists($product, 'set_virtual') ) $product->set_virtual(true);
        }
        if ( method_exists($product, 'set_downloadable') ) $product->set_downloadable(false);
        if ( method_exists($product, 'set_shipping_class_id') ) $product->set_shipping_class_id(0);
        $product->save();
    }
}, 10, 3);

/** ======== FRONTEND: DOKAN VENDOR UI ======== */
add_action('wp_head', function(){
    if ( function_exists('dokan_is_seller_dashboard') && dokan_is_seller_dashboard() ) {
        ?>
        <style>
            /* Oculta siempre la fila de 'Descargable' */
            .dokan-form-group.downloadable-checkbox { display:none !important; }
        </style>
        <script>
        (function($){
            function wrapOf(input){ return input.length ? input.closest('.dokan-form-group') : $(); }

            function isBookingContext(){
                // Detecta booking en Dokan por presencia de campos o layout
                if ($('input[name="_wc_accommodation_booking"]').length) return true;
                if ($('.dokan-booking-product-content, .booking_form, .dokan-booking').length) return true;
                var $pt = $('#product_type, select[name="product_type"], input[name="product_type"]');
                if ($pt.length && $pt.val() === 'booking') return true;
                // Fallback por URL (pestaña de reservas de Dokan)
                if (window.location.href.indexOf('booking') !== -1) return true;
                return false;
            }

            function applyRules(){
                var booking = isBookingContext();

                var $inVirtual   = $('input#_virtual, input[name="_virtual"]');
                var $inDown      = $('input#_downloadable, input[name="_downloadable"]');
                var $inAccom     = $('input#_wc_accommodation_booking, input[name="_wc_accommodation_booking"]');

                var $wrapVirtual = wrapOf($inVirtual);
                var $wrapDown    = wrapOf($inDown);
                var $wrapAccom   = wrapOf($inAccom);

                // Bloque "Gastos de envío e Impuestos" en Dokan
                var $shipTaxBlock = $('.dokan-product-shipping-tax.dokan-edit-row, .dokan-product-shipping-tax');

                // Descargable: siempre off + oculto
                if ($inDown.length){ $inDown.prop('checked', false).trigger('change'); }
                if ($wrapDown.length){ $wrapDown.hide(); }

                if (booking){
                    // Booking: Accommodation on + visible, Virtual oculto, Shipping/Tax oculto
                    if ($inAccom.length){ $inAccom.prop('checked', true).trigger('change'); }
                    if ($wrapAccom.length){ $wrapAccom.show(); }

                    if ($inVirtual.length){ $inVirtual.prop('checked', false).trigger('change'); }
                    if ($wrapVirtual.length){ $wrapVirtual.hide(); }

                    if ($shipTaxBlock.length){ $shipTaxBlock.hide(); }
                } else {
                    // Producto normal: Virtual on + visible, Accommodation oculto, Shipping/Tax sigue visible
                    if ($inVirtual.length){ $inVirtual.prop('checked', true).trigger('change'); }
                    if ($wrapVirtual.length){ $wrapVirtual.show(); }

                    if ($inAccom.length){ $inAccom.prop('checked', false).trigger('change'); }
                    if ($wrapAccom.length){ $wrapAccom.hide(); }

                    if ($shipTaxBlock.length){ $shipTaxBlock.show(); }
                }
            }

            function boot(){
                applyRules();
                $(document).on('change', '#product_type, select[name="product_type"]', applyRules);
                $(document).on('dokan:loaded dokan:product-type-changed', applyRules);
                setTimeout(applyRules, 150);
                setTimeout(applyRules, 400);
                setTimeout(applyRules, 1000);
            }

            if (document.readyState !== 'loading') { boot(); }
            else { document.addEventListener('DOMContentLoaded', boot); }
        })(jQuery);
        </script>
        <?php
    }
});

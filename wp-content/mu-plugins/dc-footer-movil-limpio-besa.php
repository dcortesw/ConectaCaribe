<?php
/**
 * Plugin Name: DC – Footer móvil limpio (sin Wishlist ni Carro)
 * Description: Elimina por completo los slots de Wishlist y Carro en el footer móvil de Besa y reajusta el layout para que los 3 ítems restantes ocupen todo el ancho (sin huecos).
 * Author: Diego Córdoba
 * Version: 1.2.0
 */

if ( ! defined('ABSPATH') ) exit;

/* ===================== Parte 1: Menús (por si el footer viene de wp_nav_menu) ===================== */
if ( ! defined('DC_BESA_MOBILE_MENU_LOCS') ) {
  define('DC_BESA_MOBILE_MENU_LOCS', serialize([
    'mobile-footer',
    'mobile-menu',
    'tbay_mobile_menu',
    'tbay_mobile_footer',
    'tbay_bottom_menu',
  ]));
}

function dc_besa_should_filter_menu($args){
  $locs = @unserialize(DC_BESA_MOBILE_MENU_LOCS) ?: [];
  if ( ! empty($args->theme_location) && in_array($args->theme_location, $locs, true) ) return true;
  $haystack = strtolower(trim(($args->menu_class ?? '').' '.($args->container_class ?? '').' '.($args->menu_id ?? '').' '.($args->container_id ?? '')));
  return (bool) preg_match('/tbay-(mobile|bottom)|mobile[-_ ]footer|mobile[-_ ]menu/', $haystack);
}

function dc_besa_kill_keywords(){ return ['wishlist','lista-de-deseos','wish','carro','carrito','cart','yith-wishlist']; }

add_filter('wp_nav_menu_objects', function($items, $args){
  if ( ! is_array($items) || empty($items) ) return $items;
  if ( ! dc_besa_should_filter_menu($args) ) return $items;
  $kill = dc_besa_kill_keywords(); $out = [];
  foreach ($items as $it){
    $title = strtolower($it->title ?? ''); $url = strtolower($it->url ?? ''); $class = strtolower(implode(' ', $it->classes ?? []));
    $match=false; foreach($kill as $kw){ if($kw!=='' && (strpos($title,$kw)!==false || strpos($url,$kw)!==false || strpos($class,$kw)!==false)){ $match=true; break; } }
    if(!$match) $out[]=$it;
  }
  $i=1; foreach($out as $obj){ $obj->menu_order=$i++; }
  return $out;
}, 10, 2);

add_filter('wp_nav_menu_items', function($items_html, $args){
  if ( ! dc_besa_should_filter_menu($args) ) return $items_html;
  $kill = dc_besa_kill_keywords(); if ( empty($kill) ) return $items_html;
  $html = $items_html;
  foreach ($kill as $kw){
    $kw = preg_quote($kw, '/');
    $html = preg_replace('/<li\b[^>]*>\s*<a\b[^>]*href=["\'][^"\']*'.$kw.'[^"\']*["\'][\s\S]*?<\/a>\s*<\/li>/i','',$html);
  }
  foreach ($kill as $kw){
    $kw = preg_quote($kw, '/');
    $html = preg_replace('/<li\b[^>]*>[\s\S]*?'.$kw.'[\s\S]*?<\/li>/i','',$html);
  }
  return $html;
}, 12, 2);

/* ===================== Parte 2: Footer con markup propio (footer-device-mobile) ===================== */
/* Quitamos el SLOT completo que contiene wishlist o carrito (el hijo directo del contenedor). */
/* Además inyectamos CSS para que los items restantes se repartan el ancho sin huecos. */

add_action('wp_footer', function(){
  ?>
  <style>
  /* Reflow: los hijos del footer ocupan el ancho por igual */
  .footer-device-mobile{ display:flex !important; }
  .footer-device-mobile > *{ flex:1 1 0 !important; min-width:0; }
  </style>
  <script>
  (function(){
    function closestChildOfContainer(node, container){
      var cur = node;
      while (cur && cur.parentElement && cur.parentElement !== container){
        cur = cur.parentElement;
      }
      return (cur && cur.parentElement === container) ? cur : (node.closest('[class*="footer-device"] > *') || node);
    }
    function cleanFooter(){
      var cont = document.querySelector('.footer-device-mobile') || document.querySelector('.footer-device-mobile.d-xl-none.clearfix');
      if(!cont) return;
      var killers = [
        'a.text-skin.wishlist-icon',
        'a.dropdown-toggle.mini-cart',
        'a.dropdown-toggle.mini-cart.v2',
        'a[href*="wishlist"]',
        'a[href*="lista-de-deseos"]',
        'a[href*="cart"]',
        'a[href*="carro"]',
        'a[href*="carrito"]'
      ];
      cont.querySelectorAll(killers.join(',')).forEach(function(a){
        var slot = closestChildOfContainer(a, cont);
        if (slot) { slot.remove(); }
        else { a.remove(); }
      });
      // Limpieza de nodos vacíos o solo con whitespace
      Array.from(cont.children).forEach(function(ch){
        if (!ch) return;
        var txt = (ch.textContent || '').replace(/\s+/g,'').trim();
        if (!txt && ch.querySelectorAll('img,svg,canvas,video,a,button,i,span').length === 0){
          ch.remove();
        }
      });
    }
    document.addEventListener('DOMContentLoaded', cleanFooter);
    new MutationObserver(cleanFooter).observe(document.documentElement, {subtree:true, childList:true});
  })();
  </script>
  <?php
}, 99);

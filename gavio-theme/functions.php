<?php
/**
 * Gavio Theme - Astra Child Theme
 * Branding Apple-like, design system minimaliste
 */

if (!defined('ABSPATH')) exit;

/**
 * Enqueue parent + child styles
 */
function gavio_enqueue_styles() {
    wp_enqueue_style('astra-parent', get_template_directory_uri() . '/style.css');
    wp_enqueue_style(
        'gavio-child',
        get_stylesheet_directory_uri() . '/style.css',
        ['astra-parent'],
        wp_get_theme()->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'gavio_enqueue_styles');

/**
 * Force HTTPS
 */
add_filter('option_siteurl', function ($url) {
    return str_replace('http://', 'https://', $url);
});
add_filter('option_home', function ($url) {
    return str_replace('http://', 'https://', $url);
});

/**
 * Disable comments globally (e-commerce)
 */
add_filter('comments_open', '__return_false');
add_filter('pings_open', '__return_false');

/**
 * Custom WooCommerce settings
 */
add_action('after_setup_theme', function () {
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
});

/**
 * Replace "Add to Cart" labels in French
 */
add_filter('woocommerce_product_single_add_to_cart_text', function () {
    return 'Acheter';
});
add_filter('woocommerce_product_add_to_cart_text', function () {
    return 'Acheter';
});

/**
 * Currency formatting
 */
add_filter('woocommerce_price_format', function () {
    return '%2$s %1$s';
}, 10);

/**
 * Remove default WooCommerce sidebar on shop
 */
add_action('init', function () {
    remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10);
});

/**
 * Increase products per row in shop
 */
add_filter('loop_shop_columns', function () { return 3; }, 999);
add_filter('loop_shop_per_page', function () { return 12; }, 999);

/**
 * Custom logo size
 */
add_action('after_setup_theme', function () {
    add_theme_support('custom-logo', [
        'height'      => 32,
        'width'       => 120,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
});

/**
 * Disable admin bar on frontend for non-admins
 */
add_action('after_setup_theme', function () {
    if (!current_user_can('administrator') && !is_admin()) {
        show_admin_bar(false);
    }
});

/**
 * Inject GA4 + TikTok Pixel
 */
add_action('wp_head', function () {
    ?>
    <!-- Google Analytics 4 -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-X5Q4DR22EL"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-X5Q4DR22EL');
    </script>
    <!-- TikTok Pixel -->
    <script>
    !function (w, d, t) {
      w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];ttq.methods=["page","track","identify","instances","debug","on","off","once","ready","alias","group","enableCookie","disableCookie","holdConsent","revokeConsent","grantConsent"],ttq.setAndDefer=function(t,e){t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}};for(var i=0;i<ttq.methods.length;i++)ttq.setAndDefer(ttq,ttq.methods[i]);ttq.instance=function(t){for(var e=ttq._i[t]||[],n=0;n<ttq.methods.length;n++)ttq.setAndDefer(e,ttq.methods[n]);return e},ttq.load=function(e,n){var r="https://analytics.tiktok.com/i18n/pixel/events.js",o=n&&n.partner;ttq._i=ttq._i||{},ttq._i[e]=[],ttq._i[e]._u=r,ttq._t=ttq._t||{},ttq._t[e]=+new Date,ttq._o=ttq._o||{},ttq._o[e]=n||{};n=document.createElement("script");n.type="text/javascript",n.async=!0,n.src=r+"?sdkid="+e+"&lib="+t;e=document.getElementsByTagName("script")[0];e.parentNode.insertBefore(n,e)};
      ttq.load('D7C2A43C77UFT36K5COG');
      ttq.page();
    }(window, document, 'ttq');
    </script>
    <?php
}, 1);

/**
 * Track WooCommerce purchase event
 */
add_action('woocommerce_thankyou', function ($order_id) {
    if (!$order_id) return;
    $order = wc_get_order($order_id);
    if (!$order) return;
    $items = [];
    foreach ($order->get_items() as $item) {
        $product = $item->get_product();
        $items[] = [
            'item_id' => $product ? $product->get_sku() : '',
            'item_name' => $item->get_name(),
            'price' => floatval($item->get_total()),
            'quantity' => intval($item->get_quantity()),
        ];
    }
    $value = floatval($order->get_total());
    $currency = $order->get_currency();
    ?>
    <script>
      if (typeof gtag === 'function') {
        gtag('event', 'purchase', {
          transaction_id: '<?php echo esc_js($order->get_order_number()); ?>',
          value: <?php echo $value; ?>,
          currency: '<?php echo esc_js($currency); ?>',
          items: <?php echo wp_json_encode($items); ?>
        });
      }
      if (typeof ttq !== 'undefined') {
        ttq.track('CompletePayment', {
          contents: <?php echo wp_json_encode($items); ?>,
          currency: '<?php echo esc_js($currency); ?>',
          value: <?php echo $value; ?>
        });
      }
    </script>
    <?php
});

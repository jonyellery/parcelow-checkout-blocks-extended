<?php
/**
 * Plugin Name: Parcelow
 * Plugin URI: https://wordpress.org/plugins/parcelow/
 * Description: Take credit card payments on your store using Parcelow.
 * Author: Parcelow
 * Author URI: https://parcelow.com/
 * Version: 3.3.8
 * Requires at least: 5.9
 * Tested up to: 6.8.1
 * WC requires at least: 6.3.1
 * WC tested up to: 6.8.1
 * Text Domain: parcelow
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) {
    exit;
}

/////////////////////////////////////////////////////////////////////////////////////////////////
// HPOS + BLOCKS COMPATIBILITY
add_action('before_woocommerce_init', function () {
    if (class_exists(\Automattic\WooCommerce\Utilities\FeaturesUtil::class)) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables', __FILE__, true);
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('cart_checkout_blocks', __FILE__, true);
    }
});

/////////////////////////////////////////////////////////////////////////////////////////////////
// CUSTOM ORDER STATUSES (mantidos do original)

function wcppa_register_post_statuses() {
    register_post_status('wc-open', array(
        'label' => _x('Open', 'WooCommerce Order status', 'text_domain'),
        'public' => true, 'exclude_from_search' => false,
        'show_in_admin_all_list' => true, 'show_in_admin_status_list' => true,
        'label_count' => _n_noop('Open (%s)', 'Open (%s)', 'text_domain')
    ));
}
add_filter('init', 'wcppa_register_post_statuses');
function wcppa_add_order_statuses($s) { $s['wc-open'] = _x('Open', 'WooCommerce Order status', 'text_domain'); return $s; }
add_filter('wc_order_statuses', 'wcppa_add_order_statuses');

function wcppa_register_post_statuses_1() {
    register_post_status('wc-confirmed', array(
        'label' => _x('Confirmed', 'WooCommerce Order status', 'text_domain'),
        'public' => true, 'exclude_from_search' => false,
        'show_in_admin_all_list' => true, 'show_in_admin_status_list' => true,
        'label_count' => _n_noop('Confirmed (%s)', 'Confirmed (%s)', 'text_domain')
    ));
}
add_filter('init', 'wcppa_register_post_statuses_1');
function wcppa_add_order_statuses_1($s) { $s['wc-confirmed'] = _x('Confirmed', 'WooCommerce Order status', 'text_domain'); return $s; }
add_filter('wc_order_statuses', 'wcppa_add_order_statuses_1');

function wcppa_register_post_statuses_2() {
    register_post_status('wc-paid', array(
        'label' => _x('Paid', 'WooCommerce Order status', 'text_domain'),
        'public' => true, 'exclude_from_search' => false,
        'show_in_admin_all_list' => true, 'show_in_admin_status_list' => true,
        'label_count' => _n_noop('Paid (%s)', 'Paid (%s)', 'text_domain')
    ));
}
add_filter('init', 'wcppa_register_post_statuses_2');
function wcppa_add_order_statuses_2($s) { $s['wc-paid'] = _x('Paid', 'WooCommerce Order status', 'text_domain'); return $s; }
add_filter('wc_order_statuses', 'wcppa_add_order_statuses_2');

function wcppa_register_post_statuses_5() {
    register_post_status('wc-waitingrec', array(
        'label' => _x('Awaiting Receipt', 'WooCommerce Order status', 'text_domain'),
        'public' => true, 'exclude_from_search' => false,
        'show_in_admin_all_list' => true, 'show_in_admin_status_list' => true,
        'label_count' => _n_noop('Awaiting Receipt (%s)', 'Awaiting Receipt (%s)', 'text_domain')
    ));
}
add_filter('init', 'wcppa_register_post_statuses_5');
function wcppa_add_order_statuses_5($s) { $s['wc-waitingrec'] = _x('Awaiting Receipt', 'WooCommerce Order status', 'text_domain'); return $s; }
add_filter('wc_order_statuses', 'wcppa_add_order_statuses_5');

function wcppa_register_post_statuses_6() {
    register_post_status('wc-waitingdocs', array(
        'label' => _x('Awaiting Docs', 'WooCommerce Order status', 'text_domain'),
        'public' => true, 'exclude_from_search' => false,
        'show_in_admin_all_list' => true, 'show_in_admin_status_list' => true,
        'label_count' => _n_noop('Awaiting Docs (%s)', 'Awaiting Docs (%s)', 'text_domain')
    ));
}
add_filter('init', 'wcppa_register_post_statuses_6');
function wcppa_add_order_statuses_6($s) { $s['wc-waitingdocs'] = _x('Awaiting Docs', 'WooCommerce Order status', 'text_domain'); return $s; }
add_filter('wc_order_statuses', 'wcppa_add_order_statuses_6');

function wcppa_register_post_statuses_7() {
    register_post_status('wc-inreview', array(
        'label' => _x('In Review', 'WooCommerce Order status', 'text_domain'),
        'public' => true, 'exclude_from_search' => false,
        'show_in_admin_all_list' => true, 'show_in_admin_status_list' => true,
        'label_count' => _n_noop('In Review (%s)', 'In Review (%s)', 'text_domain')
    ));
}
add_filter('init', 'wcppa_register_post_statuses_7');
function wcppa_add_order_statuses_7($s) { $s['wc-inreview'] = _x('In Review', 'WooCommerce Order status', 'text_domain'); return $s; }
add_filter('wc_order_statuses', 'wcppa_add_order_statuses_7');

function wcppa_register_post_statuses_8() {
    register_post_status('wc-inantifrau', array(
        'label' => _x('In Antifraund', 'WooCommerce Order status', 'text_domain'),
        'public' => true, 'exclude_from_search' => false,
        'show_in_admin_all_list' => true, 'show_in_admin_status_list' => true,
        'label_count' => _n_noop('In Antifraund (%s)', 'In Antifraund (%s)', 'text_domain')
    ));
}
add_filter('init', 'wcppa_register_post_statuses_8');
function wcppa_add_order_statuses_8($s) { $s['wc-inantifrau'] = _x('In Antifraund', 'WooCommerce Order status', 'text_domain'); return $s; }
add_filter('wc_order_statuses', 'wcppa_add_order_statuses_8');

function wcppa_register_post_statuses_9() {
    register_post_status('wc-waitingpay', array(
        'label' => _x('Awaiting Payment', 'WooCommerce Order status', 'text_domain'),
        'public' => true, 'exclude_from_search' => false,
        'show_in_admin_all_list' => true, 'show_in_admin_status_list' => true,
        'label_count' => _n_noop('Awaiting Payment (%s)', 'Awaiting Payment (%s)', 'text_domain')
    ));
}
add_filter('init', 'wcppa_register_post_statuses_9');
function wcppa_add_order_statuses_9($s) { $s['wc-waitingpay'] = _x('Awaiting Payment', 'WooCommerce Order status', 'text_domain'); return $s; }
add_filter('wc_order_statuses', 'wcppa_add_order_statuses_9');

function wcppa_register_post_statuses_10() {
    register_post_status('wc-pixpayrev', array(
        'label' => _x('PIX Payment Review', 'WooCommerce Order status', 'text_domain'),
        'public' => true, 'exclude_from_search' => false,
        'show_in_admin_all_list' => true, 'show_in_admin_status_list' => true,
        'label_count' => _n_noop('PIX Payment Review(%s)', 'PIX Payment Review (%s)', 'text_domain')
    ));
}
add_filter('init', 'wcppa_register_post_statuses_10');
function wcppa_add_order_statuses_10($s) { $s['wc-pixpayrev'] = _x('PIX Payment Review', 'WooCommerce Order status', 'text_domain'); return $s; }
add_filter('wc_order_statuses', 'wcppa_add_order_statuses_10');

function wcppa_register_post_statuses_12() {
    register_post_status('wc-expired', array(
        'label' => _x('Expired Payment', 'WooCommerce Order status', 'text_domain'),
        'public' => true, 'exclude_from_search' => false,
        'show_in_admin_all_list' => true, 'show_in_admin_status_list' => true,
        'label_count' => _n_noop('Expired Payment (%s)', 'Expired Payment (%s)', 'text_domain')
    ));
}
add_filter('init', 'wcppa_register_post_statuses_12');
function wcppa_add_order_statuses_12($s) { $s['wc-expired'] = _x('Expired Payment', 'WooCommerce Order status', 'text_domain'); return $s; }
add_filter('wc_order_statuses', 'wcppa_add_order_statuses_12');

function wcppa_register_paid_by_customer() {
    register_post_status('wc-by-customer', array(
        'label' => _x('Payment Received', 'Order Status', 'woo-parcelow'),
        'public' => true, 'exclude_from_search' => false,
        'show_in_all_admin_list' => true, 'show_in_admin_status_list' => true,
        'label_count' => _n_noop('Invoiced <span class="count">(%s)</span>', 'Invoiced <span class="count">(%s)</span>', 'woo-parcelow')
    ));
}
add_action('init', 'wcppa_register_paid_by_customer');
function wcppa_paid_by_customer_status($s) { $s['wc-by-customer'] = _x('Payment Received', 'Order Status', 'woo-parcelow'); return $s; }
add_filter('wc_order_statuses', 'wcppa_paid_by_customer_status');

/////////////////////////////////////////////////////////////////////////////////////////////////
// CHECKOUT CLASSIC FIELDS

add_filter('woocommerce_checkout_fields', 'wcppa_custom_override_checkout_fields');
function wcppa_custom_override_checkout_fields($fields) {
    unset($fields['billing']['billing_address_2']);
    $fields['billing']['billing_company']['placeholder'] = 'Business Name';
    $fields['billing']['billing_company']['label'] = 'Business Name';
    $fields['billing']['billing_first_name']['placeholder'] = 'First Name';
    $fields['shipping']['shipping_first_name']['placeholder'] = 'First Name';
    $fields['shipping']['shipping_last_name']['placeholder'] = 'Last Name';
    $fields['shipping']['shipping_company']['placeholder'] = 'Company Name';
    $fields['billing']['billing_last_name']['placeholder'] = 'Last Name';
    $fields['billing']['billing_email']['placeholder'] = 'Email Address ';
    $fields['billing']['billing_phone']['placeholder'] = 'Phone ';
    return $fields;
}

add_filter('woocommerce_billing_fields', 'wcppa_custom_woocommerce_billing_fields');
function wcppa_custom_woocommerce_billing_fields($fields) {
    $fields['billing_cpf'] = array(
        'label' => __('CPF/CNPJ (Brazil) - only number', 'woocommerce'),
        'placeholder' => _x('Your CPF/CNPJ here', 'placeholder', 'woocommerce'),
        'required' => true, 'clear' => false, 'type' => 'text',
        'class' => array('my-css'), 'input_class' => array('cnpjecpf'),
    );
    return $fields;
}

/////////////////////////////////////////////////////////////////////////////////////////////////
// CONSTANTS

define('WCPPA_PARCELOW_GATEWAY_PLUGIN_URL', plugin_dir_url(__FILE__));
define('PARCELOW_PLUGIN_URL', plugin_dir_url(__FILE__));
define('PARCELOW_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('PARCELOW_VERSION', '3.3.8');

error_log('[PARCELOW] Plugin carregado, WC version: ' . (defined('WC_VERSION') ? WC_VERSION : 'unknown'));

add_filter('woocommerce_payment_gateways', 'wcppa_parcelow_add_gateway_class');
function wcppa_parcelow_add_gateway_class($gateways) {
    $gateways[] = 'WCPPA_WC_Parcelow_Gateway';
    return $gateways;
}

add_action('plugins_loaded', 'wcppa_woocommerce_gateway_parcelow_init');

/////////////////////////////////////////////////////////////////////////////////////////////////
// ENQUEUE SCRIPTS

function wcppa_carrega_scripts() {
    wp_enqueue_style('fontawesome', WCPPA_PARCELOW_GATEWAY_PLUGIN_URL . 'assets/css/fontawesome.css');
    wp_enqueue_style('css', WCPPA_PARCELOW_GATEWAY_PLUGIN_URL . 'assets/css/estilo.css');
    wp_enqueue_style('bootstrap', WCPPA_PARCELOW_GATEWAY_PLUGIN_URL . 'assets/css/bootstrap.min.css');
    wp_enqueue_style('bootstrap_icones', WCPPA_PARCELOW_GATEWAY_PLUGIN_URL . 'assets/css/bootstrap-icons.min.css');
    wp_enqueue_script('bootstrap.bundle', WCPPA_PARCELOW_GATEWAY_PLUGIN_URL . 'assets/js/bootstrap.bundle.min.js');
    wp_enqueue_script('scriptajax', WCPPA_PARCELOW_GATEWAY_PLUGIN_URL . 'assets/js/ajax.js', ['jquery'], '1.0', true);
    wp_enqueue_script('jquery.mask', WCPPA_PARCELOW_GATEWAY_PLUGIN_URL . 'assets/js/jquery.mask.min.js');

    wp_localize_script('scriptajax', 'script_ajax', array('ajax_url' => admin_url('admin-ajax.php')));
}
add_action('wp_enqueue_scripts', 'wcppa_carrega_scripts');

/////////////////////////////////////////////////////////////////////////////////////////////////
// BLOCKS CHECKOUT REGISTRATION

add_action('woocommerce_blocks_loaded', 'wcppa_blocks_loaded', 1);
add_action('woocommerce_blocks_payment_method_type_registration', 'wcppa_blocks_type_registration', 20);

function wcppa_blocks_loaded() {
    error_log('[PARCELOW] Blocks loaded');
}

function wcppa_blocks_type_registration($payment_method_registry) {
    if (!class_exists('Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType')) {
        return;
    }
    $plugin_file = PARCELOW_PLUGIN_PATH . 'includes/class-wc-parcelow-blocks-support.php';
    if (file_exists($plugin_file)) {
        require_once $plugin_file;
        if (class_exists('WCPPA_Parcelow_Blocks_Support')) {
            $payment_method = new WCPPA_Parcelow_Blocks_Support();
            $payment_method->initialize();
            $payment_method_registry->register($payment_method);
            error_log('[PARCELOW] Block payment method registered');
        }
    }
}

add_action('wp_enqueue_scripts', 'wcppa_add_blocks_data');
function wcppa_add_blocks_data() {
    if (!wp_script_is('wc-blocks-registry')) return;

    $settings = get_option('woocommerce_parcelow_settings', array());
    $title = !empty($settings['metodo_pagto_parcelow']) ? $settings['metodo_pagto_parcelow'] : 'Parcelow';

    $data = array(
        'id' => 'parcelow',
        'title' => $title,
        'description' => !empty($settings['method_description']) ? $settings['method_description'] : 'Pagamento via Parcelow',
        'supports' => array('products'),
        'nonce' => wp_create_nonce('parcelow_blocks_nonce'),
    );

    wp_add_inline_script('wc-blocks-registry', 'wc.wcSettings.setSetting("parcelow_data", ' . wp_json_encode($data) . ');', 'before');
}

/////////////////////////////////////////////////////////////////////////////////////////////////
// ===== CPF HANDLING FOR BLOCKS CHECKOUT (STORE API) =====

/**
 * Helper: extrai CPF do array payment_data do Store API
 * O Store API pode enviar como array [{key, value}] ou como objeto associativo.
 */
function wcppa_extract_cpf_from_payment_data($payment_data) {
    if (empty($payment_data)) return '';

    // Formato 1: array de objetos [{key, value}, ...]
    if (is_array($payment_data) && isset($payment_data[0])) {
        foreach ($payment_data as $item) {
            if (is_array($item) && isset($item['key'])) {
                if (in_array($item['key'], array('parcelow_cpf', 'billing_cpf', 'cpf'), true)) {
                    return sanitize_text_field($item['value']);
                }
            } elseif (is_object($item) && isset($item->key)) {
                if (in_array($item->key, array('parcelow_cpf', 'billing_cpf', 'cpf'), true)) {
                    return sanitize_text_field($item->value);
                }
            }
        }
    }

    // Formato 2: objeto associativo direto
    if (is_array($payment_data)) {
        foreach (array('parcelow_cpf', 'billing_cpf', 'cpf') as $k) {
            if (!empty($payment_data[$k])) {
                return sanitize_text_field($payment_data[$k]);
            }
        }
    }

    return '';
}

/**
 * Helper: busca CPF em todas as fontes possíveis
 */
function wcppa_find_cpf_for_order($order = null) {
    $cpf = '';
    $sources = array();

    // 1. Corpo JSON bruto (Store API moderno)
    $raw_input = file_get_contents('php://input');
    if (!empty($raw_input)) {
        $json_data = json_decode($raw_input, true);
        if (!empty($json_data)) {
            // payment_data
            if (!empty($json_data['payment_data'])) {
                $cpf = wcppa_extract_cpf_from_payment_data($json_data['payment_data']);
                if ($cpf) $sources[] = 'json.payment_data';
            }
            // billing_cpf direto
            if (empty($cpf) && !empty($json_data['billing_cpf'])) {
                $cpf = sanitize_text_field($json_data['billing_cpf']);
                $sources[] = 'json.billing_cpf';
            }
            // extensions
            if (empty($cpf) && !empty($json_data['extensions']['parcelow']['cpf'])) {
                $cpf = sanitize_text_field($json_data['extensions']['parcelow']['cpf']);
                $sources[] = 'json.extensions';
            }
        }
    }

    // 2. $_POST['payment_method_data'] (string JSON)
    if (empty($cpf) && !empty($_POST['payment_method_data'])) {
        $pm_data = is_string($_POST['payment_method_data'])
            ? json_decode(stripslashes($_POST['payment_method_data']), true)
            : $_POST['payment_method_data'];
        if (!empty($pm_data)) {
            $cpf = wcppa_extract_cpf_from_payment_data($pm_data);
            if ($cpf) $sources[] = 'POST.payment_method_data';
        }
    }

    // 3. $_POST simples
    if (empty($cpf)) {
        foreach (array('billing_cpf', 'parcelow_cpf', 'cpf') as $k) {
            if (!empty($_POST[$k])) {
                $cpf = sanitize_text_field($_POST[$k]);
                $sources[] = 'POST.' . $k;
                break;
            }
        }
    }

    // 4. WC Session (gravada via AJAX parcelow_save_checkout_cpf)
    if (empty($cpf) && isset(WC()->session)) {
        $wc_cpf = WC()->session->get('parcelow_checkout_cpf');
        if (!empty($wc_cpf)) {
            $cpf = $wc_cpf;
            $sources[] = 'wc_session';
        }
    }

    // 5. PHP session
    if (empty($cpf)) {
        if (session_status() === PHP_SESSION_NONE) @session_start();
        if (!empty($_SESSION['parcelow_checkout_cpf'])) {
            $cpf = $_SESSION['parcelow_checkout_cpf'];
            $sources[] = 'php_session';
        }
    }

    // 6. Order meta existente
    if (empty($cpf) && $order) {
        $cpf = $order->get_meta('_billing_cpf', true);
        if ($cpf) $sources[] = 'order_meta._billing_cpf';
        if (empty($cpf)) {
            $cpf = $order->get_meta('_billing_cnpj', true);
            if ($cpf) $sources[] = 'order_meta._billing_cnpj';
        }
    }

    error_log('[PARCELOW DEBUG] CPF sources tried: ' . implode(', ', $sources) . ' | found: ' . ($cpf ?: 'NONE'));
    return $cpf;
}

/**
 * Helper: salva o CPF no pedido (decide entre _billing_cpf ou _billing_cnpj)
 */
function wcppa_save_cpf_to_order($order, $cpf) {
    if (empty($cpf) || !$order) return;
    $clean = preg_replace('/[^0-9]/', '', $cpf);

    // Salva nos dois meta para máxima compatibilidade
    if (strlen($clean) > 11) {
        $order->update_meta_data('_billing_cnpj', $cpf);
    }
    $order->update_meta_data('_billing_cpf', $cpf);
    $order->save();
    error_log('[PARCELOW DEBUG] ✓ CPF salvo no pedido ' . $order->get_id() . ': ' . $cpf);
}

/**
 * Hook PRIMÁRIO do Store API (WC Blocks 7.2+)
 * Dispara cedo no processamento do checkout, antes do pagamento ser processado.
 */
add_action('woocommerce_store_api_checkout_update_order_from_request', 'wcppa_store_api_update_order_from_request', 10, 2);
function wcppa_store_api_update_order_from_request($order, $request) {
    if (!$order) return;
    error_log('[PARCELOW DEBUG] ===== update_order_from_request | Order: ' . $order->get_id() . ' =====');

    // Tenta pegar do request object do Store API (forma oficial)
    $cpf = '';
    if (is_object($request) && method_exists($request, 'get_param')) {
        $payment_data = $request->get_param('payment_data');
        if (!empty($payment_data)) {
            $cpf = wcppa_extract_cpf_from_payment_data($payment_data);
            if ($cpf) error_log('[PARCELOW DEBUG] CPF via $request->get_param: ' . $cpf);
        }
    }

    // Fallback para os outros métodos
    if (empty($cpf)) {
        $cpf = wcppa_find_cpf_for_order($order);
    }

    if ($cpf) {
        wcppa_save_cpf_to_order($order, $cpf);
    }
}
/**
 * Depois que process_payment() executou, grava os dados Parcelow
 * (API host, bearer, order_id remoto) como meta do pedido.
 * Isso garante que o INICIAFRONTPARCELOW consiga recuperar esses dados
 * mesmo que a WC session tenha sido descartada entre requests (caso do Blocks).
 */
add_action('woocommerce_checkout_order_processed', 'wcppa_persist_parcelow_session_to_meta', 99, 2);
add_action('woocommerce_store_api_checkout_order_processed', 'wcppa_persist_parcelow_session_to_meta_store_api', 99);

function wcppa_persist_parcelow_session_to_meta($order_id, $posted_data = null) {
    $order = wc_get_order($order_id);
    if (!$order || $order->get_payment_method() !== 'parcelow') return;
    wcppa_copy_session_to_order_meta($order);
}

function wcppa_persist_parcelow_session_to_meta_store_api($order) {
    if (!$order || $order->get_payment_method() !== 'parcelow') return;
    wcppa_copy_session_to_order_meta($order);
}

function wcppa_copy_session_to_order_meta($order) {
    if (!isset(WC()->session)) return;

    $keys = array(
        'WC_PARCELOW_API_HOST',
        'WC_COD_AUT_PARCELOW',
        'WC_COD_PEDIDO_NA_PARCELOW',
        'WC_COD_PEDIDO_LOCAL',
        'WC_TOTAL_EM_DOLAR_PARCELOW',
        'WC_JSON_PARCELAS_PARCELOW',
    );

    $saved_any = false;
    foreach ($keys as $k) {
        $val = WC()->session->get($k);
        if (!empty($val)) {
            $order->update_meta_data('_' . strtolower($k), $val);
            $saved_any = true;
            error_log('[PARCELOW DEBUG] Meta saved: _' . strtolower($k) . ' = ' . substr($val, 0, 50));
        }
    }
    if ($saved_any) $order->save();
}

/**
 * Hook SECUNDÁRIO do Store API (fallback - dispara no update de meta)
 */
add_action('woocommerce_store_api_checkout_update_order_meta', 'wcppa_store_api_save_cpf_field', 20);
function wcppa_store_api_save_cpf_field($order) {
    if (!$order) return;
    error_log('[PARCELOW DEBUG] ===== update_order_meta | Order: ' . $order->get_id() . ' =====');

    // Se já salvou no hook anterior, pula
    $existing = $order->get_meta('_billing_cpf', true);
    if (!empty($existing)) {
        error_log('[PARCELOW DEBUG] CPF já salvo anteriormente: ' . $existing);
        return;
    }

    $cpf = wcppa_find_cpf_for_order($order);
    if ($cpf) {
        wcppa_save_cpf_to_order($order, $cpf);
    }
}

/**
 * Fluxo classic: salva CPF ao criar o pedido
 */
add_action('woocommerce_checkout_create_order', 'wcppa_checkout_create_order', 20, 2);
function wcppa_checkout_create_order($order, $data) {
    error_log('[PARCELOW DEBUG] checkout_create_order - keys: ' . implode(', ', array_keys($data)));

    $cpf = '';
    if (!empty($data['billing_cpf'])) {
        $cpf = $data['billing_cpf'];
    } elseif (!empty($data['payment_data']['cpf'])) {
        $cpf = $data['payment_data']['cpf'];
    } elseif (!empty($data['extensions']['parcelow']['cpf'])) {
        $cpf = $data['extensions']['parcelow']['cpf'];
    } elseif (WC()->session && ($s = WC()->session->get('parcelow_checkout_cpf'))) {
        $cpf = $s;
    }

    if ($cpf) {
        $order->update_meta_data('_billing_cpf', $cpf);
        error_log('[PARCELOW DEBUG] checkout_create_order salvou CPF: ' . $cpf);
    }
}

/////////////////////////////////////////////////////////////////////////////////////////////////
// ===== REDIRECT TO ?show_parcelow AFTER CHECKOUT =====

/**
 * Redirect do Store API (Blocks) - ÚNICO filtro, sem duplicatas
 */
add_filter('woocommerce_store_api_checkout_redirect_url', 'wcppa_store_api_checkout_redirect_url', 20, 2);
function wcppa_store_api_checkout_redirect_url($redirect_url, $order = null) {
    error_log('[PARCELOW DEBUG] store_api_checkout_redirect_url original: ' . $redirect_url);

    // Se o WC não passou o order, tenta extrair da URL
    if (!$order && !empty($redirect_url)) {
        if (preg_match('#/order-received/(\d+)#', $redirect_url, $m)) {
            $order = wc_get_order(absint($m[1]));
        }
    }

    if ($order && is_a($order, 'WC_Order') && $order->get_payment_method() === 'parcelow') {
        // Salva order_id na sessão para o modal recuperar
        if (isset(WC()->session)) {
            WC()->session->set('WC_COD_PEDIDO_LOCAL', $order->get_id());
        }

        $cpf = $order->get_meta('_billing_cpf', true);
        if (empty($cpf)) $cpf = $order->get_meta('_billing_cnpj', true);

        if (!empty($cpf)) {
            $new_url = add_query_arg('show_parcelow', '1', wc_get_checkout_url());
            error_log('[PARCELOW DEBUG] Redirecionando para: ' . $new_url);
            return $new_url;
        } else {
            error_log('[PARCELOW DEBUG] Pedido parcelow SEM CPF - não redirecionando');
        }
    }

    return $redirect_url;
}

/**
 * Fluxo classic: order-received -> show_parcelow
 */
add_filter('woocommerce_get_checkout_order_received_url', 'wcppa_checkout_order_received_url', 10, 2);
function wcppa_checkout_order_received_url($url, $order) {
    if ($order && $order->get_payment_method() === 'parcelow') {
        $cpf = $order->get_meta('_billing_cpf', true);
        if (empty($cpf)) $cpf = $order->get_meta('_billing_cnpj', true);

        if (!empty($cpf)) {
            if (isset(WC()->session)) {
                WC()->session->set('WC_COD_PEDIDO_LOCAL', $order->get_id());
            }
            return add_query_arg('show_parcelow', '1', wc_get_checkout_url());
        }
    }
    return $url;
}

/**
 * Fallback final: template_redirect captura /order-received se os outros filtros falharem
 */
add_action('template_redirect', 'wcppa_blocks_redirect_handler');
function wcppa_blocks_redirect_handler() {
    if (!is_wc_endpoint_url('order-received')) return;
    if (isset($_GET['show_parcelow'])) return; // evita loop

    $order_id = absint(get_query_var('order-received'));
    if (empty($order_id)) return;

    $order = wc_get_order($order_id);
    if (!$order || $order->get_payment_method() !== 'parcelow') return;

    $cpf = $order->get_meta('_billing_cpf', true);
    if (empty($cpf)) $cpf = $order->get_meta('_billing_cnpj', true);

    if (!empty($cpf)) {
        if (isset(WC()->session)) {
            WC()->session->set('WC_COD_PEDIDO_LOCAL', $order_id);
        }
        error_log('[PARCELOW DEBUG] template_redirect -> show_parcelow');
        wp_safe_redirect(add_query_arg('show_parcelow', '1', wc_get_checkout_url()));
        exit;
    }
}

/**
 * Validação (apenas log - bloco bugado com $order indefinido foi removido)
 */
add_action('woocommerce_after_checkout_validation', 'wcppa_validate_checkout_cpf', 10, 2);
function wcppa_validate_checkout_cpf($data, $errors) {
    error_log('[PARCELOW DEBUG] after_checkout_validation - keys: ' . implode(', ', array_keys($data)));
}

/////////////////////////////////////////////////////////////////////////////////////////////////
// AJAX ENDPOINTS

add_action('wp_ajax_wcppa_carrega_ajax', 'wcppa_carrega_ajax');
add_action('wp_ajax_nopriv_wcppa_carrega_ajax', 'wcppa_carrega_ajax');
add_action('wp_ajax_parcelow_get_simulate_data', 'parcelow_get_simulate_data');
add_action('wp_ajax_nopriv_parcelow_get_simulate_data', 'parcelow_get_simulate_data');
add_action('wp_ajax_parcelow_save_checkout_cpf', 'parcelow_save_checkout_cpf');
add_action('wp_ajax_nopriv_parcelow_save_checkout_cpf', 'parcelow_save_checkout_cpf');

function parcelow_save_checkout_cpf() {
    check_ajax_referer('parcelow_blocks_nonce', 'nonce');

    $cpf = isset($_POST['cpf']) ? sanitize_text_field($_POST['cpf']) : '';
    if (empty($cpf)) {
        wp_send_json_error('No CPF provided');
        return;
    }

    error_log('[PARCELOW] AJAX save CPF: ' . $cpf);

    // PHP session
    if (session_status() === PHP_SESSION_NONE) @session_start();
    $_SESSION['parcelow_checkout_cpf'] = $cpf;

    // WC session (usado pelo Store API como fallback)
    if (isset(WC()->session)) {
        WC()->session->set('parcelow_checkout_cpf', $cpf);
    }

    wp_send_json_success(array('saved' => true, 'cpf' => $cpf));
}

function parcelow_get_simulate_data() {
    check_ajax_referer('parcelow_blocks_nonce', 'nonce');

    $settings = get_option('woocommerce_parcelow_settings', array());
    $ambiente = isset($settings['ambiente']) ? $settings['ambiente'] : '0';
    $host_api = ($ambiente == '0')
        ? (isset($settings['host_sandbox']) ? $settings['host_sandbox'] : 'https://sandbox-2.parcelow.com')
        : (isset($settings['host_producao']) ? $settings['host_producao'] : 'https://app.parcelow.com');

    $access_token = isset($_COOKIE['WCPPA_OPT_ACC_TOK']) ? 'Bearer ' . $_COOKIE['WCPPA_OPT_ACC_TOK'] : '';
    if (empty($access_token)) {
        wp_send_json_error('No access token');
    }

    $total = WC()->cart->get_total('edit');
    $currency = get_woocommerce_currency();

    $payload = array(
        'method' => 'GET',
        'headers' => array(
            'Authorization' => $access_token,
            'Content-Type' => 'application/x-www-form-urlencoded',
            'Accept' => 'application/json'
        ),
        'timeout' => 90
    );

    $urlapi = $host_api . '/api/simulate?currency=' . $currency . '&amount=' . $total;
    $response = wp_remote_get($urlapi, $payload);

    if (is_wp_error($response)) {
        wp_send_json_error('API error: ' . $response->get_error_message());
    }

    $o = json_decode(wp_remote_retrieve_body($response), true);
    if (isset($o['data'])) {
        wp_send_json_success($o['data']);
    } else {
        wp_send_json_error('No data from API');
    }
}

function wcppa_carrega_ajax()
{
    if (sanitize_text_field($_POST["acao"]) == 'FINALIZAPAGTOCARTAO') {
        $order_id = sanitize_text_field($_POST["order_id"]);
        $access_token = sanitize_text_field($_POST["acc"]);
        $apihost = sanitize_text_field($_POST["apihost"]);

        $card_name = sanitize_text_field($_POST["card_name"]);
        $card_numero = sanitize_text_field($_POST["card_numero"]);
        $card_numero = str_replace(".","", $card_numero);
        $card_cvv = sanitize_text_field($_POST["card_cvv"]);
        $card_mes = sanitize_text_field($_POST["card_data_mes"]);
        $card_ano = sanitize_text_field($_POST["card_data_ano"]);
        $card_parcela = sanitize_text_field($_POST["card_parcelas"]);
        $card_cep = sanitize_text_field($_POST["card_cep"]);
        $card_street = sanitize_text_field($_POST["card_street"]);
        $card_street_number = sanitize_text_field($_POST["card_street_number"]);
        $card_street_supplement = sanitize_text_field($_POST["card_street_supplement"]);
        $card_street_bairro = sanitize_text_field($_POST["card_street_bairro"]);
        $card_street_city = sanitize_text_field($_POST["card_street_city"]);
        $card_street_state = sanitize_text_field($_POST["card_street_state"]);
       
        $prefixo = substr($card_numero, 0, 1);
   
		if($prefixo==6) {
			$bandeira = 'discover';
		} else if($prefixo==5) {
			$bandeira = 'mastercard';
		} else if($prefixo==4) {
			$bandeira = 'visa';
		} else if($prefixo==3) {
	    	$prefixo = substr($card_numero, 0, 2);
    		if($prefixo==34 OR $prefixo==37) {
    			$bandeira = 'amex';
    		}
    		if($prefixo==36 OR $prefixo==38) {
    			$bandeira = 'diners club';
    		}
		} else {
			$bandeira = 'visa';
		}        
        
        $data = array("method" => "credit-card", "installment" => $card_parcela, "card" => array(
            "number" => $card_numero,
            "holder" => $card_name,
            "exp_month" => $card_mes,
            "exp_year" => $card_ano,
            "cvv" => $card_cvv,
            "brand" => $bandeira,
            "address_cep" => $card_cep,
            "address_street" => $card_street,
            "address_number" => $card_street_number,
            "address_complement" => $card_street_supplement,
            "address_neighborhood" => $card_street_bairro,
            "address_city" => $card_street_city,
            "address_state" => $card_street_state
        ));
     
        $access_token = openssl_decrypt(base64_decode($access_token), "AES-128-ECB", "e4X412AfCJv247");
        $apihost = openssl_decrypt(base64_decode($apihost), "AES-128-ECB", "e4X412AfCJv247");

        $payload = array(
            'method' => 'POST',
            'headers' => array(
                'Authorization' => $access_token,
                'Content-Type' => "application/x-www-form-urlencoded",
                'Accept' => "application/json"
            ),
            'timeout' => 90,
            'body' => $data
        );

        $urlapi = $apihost . "/api/order/" . $order_id . "/payment";

        $response = wp_remote_post($urlapi, $payload);
       
        if (is_wp_error($response)) {
            throw new Exception(__('Há um problema para o gateway de pagamento connection. Desculpe pela inconveniência.', 'wc-gateway-nequi'));
        }

        if (empty($response['body'])) {
            throw new Exception(__('A resposta de Parcelow.com não obteve nenhum dado.', 'wc-gateway-nequi'));
        }

        $json = wp_remote_retrieve_body($response);
        $json = json_decode($json);
        $status_code = wp_remote_retrieve_response_code($response);
        $result = "";
 
        if(isset($json->success) && ($json->success == true)){
            $result = $status_code . ";" . $json->message . ";1";
        }
        else if(isset($json->errors) && ($json->errors != '')){
             foreach($json->errors as $ky => $vl){
                 foreach($vl as $ch => $va){
                  $msg_error = $vl[0];
                 }
            }
            $result = $status_code . ";" . $msg_error . ";2";
        }
        else{
            $result = $status_code . ";" . $json->message . ";2";
        }
        $retorno = [
            "result" => $result
        ];
   
        echo wp_send_json($retorno);
    } else if (sanitize_text_field($_POST["acao"]) == 'GERARPIX') {
        $order_id = sanitize_text_field($_POST["order_id"]);
        $access_token = sanitize_text_field($_POST["acc"]);
        $apihost = sanitize_text_field($_POST["apihost"]);

        $data = array("method" => "pix");

        $access_token = openssl_decrypt(base64_decode($access_token), "AES-128-ECB", "e4X412AfCJv247");
        $apihost = openssl_decrypt(base64_decode($apihost), "AES-128-ECB", "e4X412AfCJv247");

        $payload = array(
            'method' => 'POST',
            'headers' => array(
                'Authorization' => $access_token,
                'Content-Type' => "application/x-www-form-urlencoded",
                'Accept' => "application/json"
            ),
            'timeout' => 90,
            'body' => $data

        );

        $urlapi = $apihost . "/api/order/" . $order_id . "/payment";

        $response = wp_remote_post($urlapi, $payload);
        if (is_wp_error($response)) {
            throw new Exception(__('Há um problema para o gateway de pagamento connectin. Desculpe pela inconveniência.', 'wc-gateway-nequi'));
        }

        if (empty($response['body'])) {
            throw new Exception(__('A resposta de Parcelow.com não obteve nenhum dado.', 'wc-gateway-nequi'));
        }

        $json = wp_remote_retrieve_body($response);

        $json = json_decode($json);        

        $retorno = [
            "link" => $json->qrcode,
            "copiaecola" => $json->brCode,
            "val_tot" => number_format($json->order->total_brl/100, 2, ",", ".")
        ];

        echo wp_send_json($retorno);
    } else if (sanitize_text_field($_POST["acao"]) == 'STATUSPIX') {
        $order_id = sanitize_text_field($_POST["order_id"]);
        $access_token = sanitize_text_field($_POST["acc"]);
        $apihost = sanitize_text_field($_POST["apihost"]);

        $access_token = openssl_decrypt(base64_decode($access_token), "AES-128-ECB", "e4X412AfCJv247");
        $apihost = openssl_decrypt(base64_decode($apihost), "AES-128-ECB", "e4X412AfCJv247");

        $payload = array(
            'method' => 'GET',
            'headers' => array(
                'Authorization' => $access_token,
                'Content-Type' => "application/x-www-form-urlencoded",
                'Accept' => "application/json"
            ),
            'timeout' => 90,
            'body' => $data
        );

        $urlapi = $apihost . "/api/order/" . $order_id;

        $response = wp_remote_post($urlapi, $payload);
        $json = wp_remote_retrieve_body($response);

        $json = json_decode($json);
        
        $ret_status = [
            "status" => $json->data->status,
	        "status_text" => $json->data->status_text
        ];

        echo wp_send_json($ret_status );
        
    }else if (sanitize_text_field($_POST["acao"]) == 'RESPONSEQUESTION') {

        $order_id = sanitize_text_field($_POST["order_id"]);
        $access_token = sanitize_text_field($_POST["acc"]);
        $apihost = sanitize_text_field($_POST["apihost"]);

        $p1 = sanitize_text_field($_POST["p1"]);
        $r1 = sanitize_text_field($_POST["r1"]);

        $p2 = sanitize_text_field($_POST["p2"]);
        $r2 = sanitize_text_field($_POST["r2"]);

        $data = array('questions' => array(
            array(
                'id' => $p1,
                'answer' => $r1
            ),
            array(
                'id' => $p2,
                'answer' => $r2
            )
        ));

        $access_token = openssl_decrypt(base64_decode($access_token), "AES-128-ECB", "e4X412AfCJv247");
        $apihost = openssl_decrypt(base64_decode($apihost), "AES-128-ECB", "e4X412AfCJv247");

        $payload = array(
            'method' => 'POST',
            'headers' => array(
                'Authorization' => $access_token,
                'Content-Type' => "application/x-www-form-urlencoded",
                'Accept' => "application/json"
            ),
            'timeout' => 90,
            'body' => $data

        );

        $urlapi = $apihost . "/api/order/" . $order_id . "/questions/answers";

        $response = wp_remote_post($urlapi, $payload);
        if (is_wp_error($response)) {
            throw new Exception(__('Há um problema para o gateway de pagamento connectin. Desculpe pela inconveniência.', 'wc-gateway-nequi'));
        }

        if (empty($response['body'])) {
            throw new Exception(__('A resposta de Parcelow.com não obteve nenhum dado.', 'wc-gateway-nequi'));
        }

        $json = wp_remote_retrieve_body($response);
        $json = json_decode($json);
     
        $status = 0;
        if ($json->success == true) {
            $status = 1;
        }

        $retorno = [
            "status" => $status
        ];

        echo wp_send_json($retorno);
    } else if (sanitize_text_field($_POST["acao"]) == 'WC_PARCELOW_TOTAL') {
        $moeda = get_option('woocommerce_currency');
        $order_id = sanitize_text_field($_POST["order_id"]);
        $access_token = sanitize_text_field($_POST["acc"]);
        $apihost = sanitize_text_field($_POST["apihost"]);
        $total = sanitize_text_field($_POST["total"]);

        $access_token = openssl_decrypt(base64_decode($access_token), "AES-128-ECB", "e4X412AfCJv247");
        $apihost = openssl_decrypt(base64_decode($apihost), "AES-128-ECB", "e4X412AfCJv247");

        $dolar = 0;

        $payload2 = array(
            'method' => 'GET',
            'headers' => array(
                'Authorization' => $access_token,
                'Content-Type' => "application/x-www-form-urlencoded",
                'Accept' => "application/json"
            ),
            'timeout' => 90
        );
        $urlapi2 = $apihost . "/api/simulate?amount=" . $total . "&currency=" . $moeda;

        $response2 = wp_remote_get($urlapi2, $payload2);
        if (is_wp_error($response2)) {
            throw new Exception(__('Há um problema para o gateway de pagamento connectin. Desculpe pela inconveniência.', 'wc-gateway-nequi'));
        }

        if (empty($response2['body'])) {
            throw new Exception(__('A resposta de Parcelow.com não obteve nenhum dado.', 'wc-gateway-nequi'));
        }

        $json = json_decode(wp_remote_retrieve_body($response2));
        $dolar = $json->data->dolar;
        $ted = $json->data->ted->amount;
        $json = $json->data->creditcard->installments;

        $retorno = [
            "status" => 1,
            "json" => json_encode($json),
            "moeda" => json_encode($moeda),
            "dolar" => $dolar,
            "total_geral" => $ted
        ];
        echo wp_send_json($retorno);
    } else if (sanitize_text_field($_POST["acao"]) == 'WC_PARCELOW_SIMULATE_PARCELAS_DOLAR') {

        $moeda = get_option('woocommerce_currency');
        $order_id = sanitize_text_field($_POST["order_id"]);
        $access_token = sanitize_text_field($_POST["acc"]);
        $apihost = sanitize_text_field($_POST["apihost"]);
        $total = sanitize_text_field($_POST["total"]);

        $access_token = openssl_decrypt(base64_decode($access_token), "AES-128-ECB", "e4X412AfCJv247");
        $apihost = openssl_decrypt(base64_decode($apihost), "AES-128-ECB", "e4X412AfCJv247");

        $dolar = 0;

        $payload2 = array(
            'method' => 'GET',
            'headers' => array(
                'Authorization' => $access_token,
                'Content-Type' => "application/x-www-form-urlencoded",
                'Accept' => "application/json"
            ),
            'timeout' => 90
        );
        $urlapi2 = $apihost . "/api/simulate?amount=" . $total . "&currency=" . $moeda;

        $response2 = wp_remote_get($urlapi2, $payload2);
        if (is_wp_error($response2)) {
            throw new Exception(__('Há um problema para o gateway de pagamento connectin. Desculpe pela inconveniência.', 'wc-gateway-nequi'));
        }

        if (empty($response2['body'])) {
            throw new Exception(__('A resposta de Parcelow.com não obteve nenhum dado.', 'wc-gateway-nequi'));
        }

        $json = json_decode(wp_remote_retrieve_body($response2));
        echo wp_send_json($json);
    } else if (sanitize_text_field($_POST["acao"]) == 'WC_PARCELOW_BUSCA_CEP') {

        $moeda = get_option('woocommerce_currency');
        if ($moeda != 'BRL' || $moeda != 'USD') {
            $moeda = 'USD';
        }

        $cep = sanitize_text_field($_POST["cep"]);
        $access_token = sanitize_text_field($_POST["acc"]);
        $apihost = sanitize_text_field($_POST["apihost"]);

        $access_token = openssl_decrypt(base64_decode($access_token), "AES-128-ECB", "e4X412AfCJv247");
        $apihost = openssl_decrypt(base64_decode($apihost), "AES-128-ECB", "e4X412AfCJv247");

        $dolar = 0;

        $payload2 = array(
            'method' => 'POST',
            'headers' => array(
                'Content-Type' => "application/x-www-form-urlencoded",
                'Accept' => "application/json"
            ),
            'timeout' => 90
        );
        $urlapi2 = "https://agedi3.com/cep/index.php?acao=CEP&cep=" . $cep;

        $response2 = wp_remote_post($urlapi2, $payload2);
        if (is_wp_error($response2)) {
            throw new Exception(__('Há um problema para o gateway de pagamento connectin. Desculpe pela inconveniência.', 'wc-gateway-nequi'));
        }

        if (empty($response2['body'])) {
            throw new Exception(__('A resposta de Parcelow.com não obteve nenhum dado.', 'wc-gateway-nequi'));
        }

        $json = json_decode(wp_remote_retrieve_body($response2), true);
        foreach ($json as $o) {
            $arr = [
                'bairro' => $o["bairro"],
                'cep' => $o["cep"],
                'cidade' => $o["cidade"],
                'logradouro' => $o["logradouro"],
                'uf' => $o["uf"]
            ];
        }
        echo wp_send_json($arr);
    } else if (sanitize_text_field($_POST["acao"]) == 'SHOWQUETIONS') { //MOSTRA AS PERGUNTAS

        $order_id = sanitize_text_field($_POST["order_id"]);
        $access_token = sanitize_text_field($_POST["acc"]);
        $apihost = sanitize_text_field($_POST["apihost"]);

        error_log('[PARCELOW DEBUG] SHOWQUETIONS - order_id: ' . $order_id);
        
        // If order_id is empty, return error message without crashing
        if (empty($order_id)) {
            $html = '<div class="alert alert-danger"><h5>Erro</h5><p>Pedido Parcelow não encontrado. Por favor, tente novamente.</p></div>';
            $retorno = [
                "status" => 0,
                "texto" => $html
            ];
            echo wp_send_json($retorno);
            exit;
        }
        
        $access_token = openssl_decrypt(base64_decode($access_token), "AES-128-ECB", "e4X412AfCJv247");
        $apihost = openssl_decrypt(base64_decode($apihost), "AES-128-ECB", "e4X412AfCJv247");

        $payload = array(
            'method' => 'GET',
            'headers' => array(
                'Authorization' => $access_token,
                'Content-Type' => "application/x-www-form-urlencoded",
                'Accept' => "application/json"
            ),
            'timeout' => 90
        );
        $urlapi = $apihost . "/api/order/" . $order_id . "/questions";

        error_log('[PARCELOW DEBUG] SHOWQUETIONS - urlapi: ' . $urlapi);

        $response = wp_remote_get($urlapi, $payload);
        
        // Don't throw exception - just show error message
        if (is_wp_error($response)) {
            error_log('[PARCELOW DEBUG] SHOWQUETIONS - wp_remote_get ERROR: ' . $response->get_error_message());
            $html = '<div class="alert alert-danger"><h5>Erro de conexão</h5><p>Houve um problema ao conectar com o gateway. Tente novamente.</p></div>';
            $retorno = [
                "status" => 0,
                "texto" => $html
            ];
            echo wp_send_json($retorno);
            exit;
        }

        $response_body = wp_remote_retrieve_body($response);
        error_log('[PARCELOW DEBUG] SHOWQUETIONS - response body: ' . $response_body);

        if (empty($response_body)) {
            throw new Exception(__('A resposta de Parcelow.com não obteve nenhum dado.', 'wc-gateway-nequi'));
        }

        $json = json_decode($response_body);
        error_log('[PARCELOW DEBUG] SHOWQUETIONS - json success: ' . (isset($json->success) ? $json->success : 'NOT SET'));
        error_log('[PARCELOW DEBUG] SHOWQUETIONS - json error: ' . (isset($json->error) ? $json->error : 'NOT SET'));

        if(isset($json->success) && $json->success == 1){
            $html = '<div class="alert alert-warning"><h5>Importante</h5><p>Obrigado por confiar na Parcelow, Aqui nós prezamos pela transparência, e por isso, informamos que nossa cotação do Dólar é atualizada a cada 15 minutos. Siga até o último passo para conferir o valor atualizado antes de fazer o pagamento.</p></div>';
            $html .= '<h4>Confirmação dados pessoais</h4><br>';
            $id = 0;
            $ant = '';
            $quest = 0;
            foreach ($json->questions as $r) {
    
                if ($r->id != $ant) {
                    $html .= '<h6>' . $r->question . '</h6>';
                    $html .= '<ul class="list-group list-group-flush">';
                    $quest++;
                }
    
                foreach ($r->answers as $a) {
                    $html .= '<label class="list-group-item">
                    <input class="form-check-input me-1 " type="radio" name="quest_' . $quest . '" value="' . $r->id . ";" . $a->id . '">
                    ' . $a->answer . '
                    </label>';
                }
    
                if ($r->id != $ant) {
                    $html .= '</ul>';
                }
    
                $ant = $r->id;
            }
            $html .= '<br><a class="btn btn-warning" id="btn_response_question">Prosseguir</a>';
            $html .= '<div id="boxRespQuests"></div><br><br>';
            $retorno = [
                "status" => 1,
                "texto" => $html
            ];
        }
        else{
             $html = '<div class="alert alert-danger"><h5>Atenção! </h5><p>Não foi possível gerar as perguntas de validação, entre em contato com o administrador do site</p></div>';
             $retorno = [
                "status" => 0,
                "texto" => $html
            ];
        }
        echo wp_send_json($retorno);



    } else if (sanitize_text_field($_POST["acao"]) == 'INICIAFRONTPARCELOW') {
        global $wp;
        $urlstual = home_url($wp->request);
        $order_total_emdolar = 0;
        $json_parc_dolas = "";
    
        // Primeiro tenta ler da sessão (funciona no classic)
        if (isset(WC()->session)) {
            $apihost           = sanitize_text_field(WC()->session->get('WC_PARCELOW_API_HOST'));
            $bearer            = sanitize_text_field(WC()->session->get('WC_COD_AUT_PARCELOW'));
            $order_id_parcelow = sanitize_text_field(WC()->session->get('WC_COD_PEDIDO_NA_PARCELOW'));
            $order_id          = sanitize_text_field(WC()->session->get('WC_COD_PEDIDO_LOCAL'));
            $order_total_emdolar = sanitize_text_field(WC()->session->get('WC_TOTAL_EM_DOLAR_PARCELOW'));
            $json_parc_dolas   = sanitize_text_field(WC()->session->get('WC_JSON_PARCELAS_PARCELOW'));
            $order_key = "";
        } else {
            $apihost = $bearer = $order_id_parcelow = $order_id = $order_key = "";
        }
    
        // ===== FALLBACK PARA BLOCKS: se sessão vazia, recupera da meta do pedido =====
        if (empty($order_id_parcelow) || empty($bearer) || empty($apihost)) {
            error_log('[PARCELOW DEBUG] INICIAFRONTPARCELOW - sessão vazia, tentando meta do pedido');
    
            // Tenta achar o pedido mais recente do cliente com payment_method=parcelow
            $candidate_order_id = $order_id;
            if (empty($candidate_order_id)) {
                $customer_id = get_current_user_id();
                if ($customer_id) {
                    $recent = wc_get_orders(array(
                        'customer_id' => $customer_id,
                        'payment_method' => 'parcelow',
                        'limit' => 1,
                        'orderby' => 'date',
                        'order' => 'DESC',
                    ));
                    if (!empty($recent)) {
                        $candidate_order_id = $recent[0]->get_id();
                        error_log('[PARCELOW DEBUG] Pedido recente encontrado: ' . $candidate_order_id);
                    }
                }
            }
    
            if ($candidate_order_id) {
                $ord = wc_get_order($candidate_order_id);
                if ($ord) {
                    if (empty($apihost))           $apihost           = $ord->get_meta('_wc_parcelow_api_host', true);
                    if (empty($bearer))            $bearer            = $ord->get_meta('_wc_cod_aut_parcelow', true);
                    if (empty($order_id_parcelow)) $order_id_parcelow = $ord->get_meta('_wc_cod_pedido_na_parcelow', true);
                    if (empty($order_id))          $order_id          = $ord->get_meta('_wc_cod_pedido_local', true);
                    if (empty($order_id))          $order_id          = $candidate_order_id;
                    if (empty($order_total_emdolar)) $order_total_emdolar = $ord->get_meta('_wc_total_em_dolar_parcelow', true);
                    if (empty($json_parc_dolas))   $json_parc_dolas   = $ord->get_meta('_wc_json_parcelas_parcelow', true);
    
                    error_log('[PARCELOW DEBUG] Meta recuperada - apihost: ' . (!empty($apihost) ? 'OK' : 'VAZIO') .
                              ', bearer: ' . (!empty($bearer) ? 'OK' : 'VAZIO') .
                              ', order_id_parcelow: ' . $order_id_parcelow);
                }
            }
        }
    
        error_log('[PARCELOW DEBUG] INICIAFRONTPARCELOW - START');
        error_log('[PARCELOW DEBUG] INICIAFRONTPARCELOW - order_id local: ' . $order_id . ', order_id_parcelow: ' . $order_id_parcelow);
    
        $order = wc_get_order($order_id);
        if (!$order || ($order && $order->get_payment_method() !== 'parcelow')) {
            error_log('[PARCELOW DEBUG] Session order not found or not a parcelow order, trying to find recent parcelow order');
            
            // Try to get the most recent parcelow order for the current user
            $args = array(
                'payment_method' => 'parcelow',
                'limit' => 1,
                'orderby' => 'date',
                'order' => 'DESC',
                'status' => array('pending', 'processing', 'on-hold', 'wc-open')
            );
            $orders = wc_get_orders($args);
            if (!empty($orders)) {
                foreach ($orders as $o) {
                    // Make sure it's from the last few minutes (to avoid picking old orders)
                    $order_time = $o->get_date_created();
                    if ($order_time) {
                        $now = current_time('timestamp');
                        $order_ts = $order_time->getTimestamp();
                        if ($now - $order_ts < 600) { // Within last 10 minutes
                            $order_id = $o->get_id();
                            $order = $o;
                            error_log('[PARCELOW DEBUG] Found recent parcelow order: ' . $order_id);
                            // Update session with correct order ID
                            if (isset(WC()->session)) {
                                WC()->session->set('WC_COD_PEDIDO_LOCAL', $order_id);
                            }
                            break;
                        }
                    }
                }
            }
        }

        error_log('[PARCELOW DEBUG] INICIAFRONTPARCELOW - order_id from session: ' . $order_id . ', order found: ' . ($order ? 'yes' : 'no'));

        if ($order) {
            $data = $order->get_data();
            $order_status = $data['status'];
            $total = $order->get_total();
            $total = (string) $total;
            $order_key = $order->get_order_key();
            if(!empty($order->get_meta('_billing_cpf', true ))){
                $cpf_cnpj = $order->get_meta('_billing_cpf', true);
            }
            if(!empty($order->get_meta('_billing_cnpj', true ))){
                $cpf_cnpj = $order->get_meta('_billing_cnpj', true);
            }
            
            if(empty($cpf_cnpj) && !empty($data['billing']['cpf'])){
                $cpf_cnpj = $data['billing']['cpf'];
            }
            if(empty($cpf_cnpj) && !empty($data['billing']['cnpj'])){
                $cpf_cnpj = $data['billing']['cnpj'];
            }

            error_log('[PARCELOW DEBUG] INICIAFRONTPARCELOW - order_id: ' . $order_id . ', cpf_cnpj from meta: ' . $cpf_cnpj);
        } else {
            $order_status = '';
            $total = 0;
        }

        $descrip_method = '<input type="hidden" name="WCPPA_PARCELOW_GATEWAY_PLUGIN_URL" id="WCPPA_PARCELOW_GATEWAY_PLUGIN_URL" value="' . WCPPA_PARCELOW_GATEWAY_PLUGIN_URL . '">';
        $descrip_method .= '<input type="hidden" name="PARCELOW_URL_ATUAL" id="PARCELOW_URL_ATUAL" value="' . $urlstual . '">';
        $descrip_method .= '<input type="hidden" name="PARCELOW_COD_PED_LOCAL" id="PARCELOW_COD_PED_LOCAL" value="' . $order_id . '">';
        $descrip_method .= '<input type="hidden" name="PARCELOW_COD_PED" id="PARCELOW_COD_PED" value="' . $order_id_parcelow . '">';
        $descrip_method .= '<input type="hidden" name="PARCELOW_STATUS_PED_LOCAL" id="PARCELOW_STATUS_PED_LOCAL" value="' . $order_status . '">';
        $descrip_method .= '<input type="hidden" name="PARCELOW_ACC" id="PARCELOW_ACC" value="' . $bearer . '">';
        $descrip_method .= '<input type="hidden" name="PARCELOW_API_HOST" id="PARCELOW_API_HOST" value="' . $apihost . '">';
        $descrip_method .= '<input type="hidden" name="WC_PARCELOW_TOTAL" id="WC_PARCELOW_TOTAL" value="' . $total . '">';
        $descrip_method .= '<input type="hidden" name="WC_PARCELOW_ORDER_KEY" id="WC_PARCELOW_ORDER_KEY" value="' . $order_key . '">';
        $descrip_method .= '<input type="hidden" name="WC_PARCELOW_ORDER_TOTAL_EMDOLAR" id="WC_PARCELOW_ORDER_TOTAL_EMDOLAR" value="' . $order_total_emdolar . '">';
        $descrip_method .= '<input type="hidden" name="WC_PARCELOW_JSON_PARCELAS" id="WC_PARCELOW_JSON_PARCELAS" value="' . $json_parc_dolas . '">';
        $descrip_method .= '<input type="hidden" name="WC_PARCELOW_CNPJ_CPF" id="WC_PARCELOW_CNPJ_CPF" value="' . $cpf_cnpj . '">';

        $namecli = get_user_meta(get_current_user_id(), 'billing_first_name', true) . ' ' . get_user_meta(get_current_user_id(), 'billing_last_name', true);
        $ufcli = get_user_meta(get_current_user_id(), 'billing_state', true);
        $logra = get_user_meta(get_current_user_id(), 'billing_address_1', true);
        $numruacli = "";
        if (strpos($logra, ",") !== false) {
            $logra = explode(",", $logra);
            $numruacli = trim($logra[1]);
            $logra = $logra[0];
        }
        $descrip_method .= '
        <div class="modal fade" id="mod_gatway_parcelow" data-bs-backdrop="static" data-bs-keyboard="false" modal-xl tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
        <div class="modal-content">
        <div class="modal-header" style="border: none;">
            <h5 class="modal-title" id="exampleModalLabel"><img src="' . WCPPA_PARCELOW_GATEWAY_PLUGIN_URL . 'assets/imgs/parcelow.png"><img src="' . WCPPA_PARCELOW_GATEWAY_PLUGIN_URL . 'assets/imgs/compra_segura.png" style="width:43%; margin-left:20px;"></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div style="width:100%;height:auto;">

                <div id="wcppa_boxValidaTotal" style="display:none">
                    <div class="alert alert-warning"><h5>Importante</h5>
                    <p>
                    Informamos que, em conformidade com o Novo Marco Legal do Câmbio (Lei nº 14.286/2021), passaremos a exigir documentação adicional nos seguintes casos:<br>
                    Compras individuais acima de US$ 10.000,00 mil;<br> 
                    Compras com valores acumulados nos últimos 3 dias somando acima de US$ 10.000,00 mil;<br>
                    Compras com valores acumulados nos últimos 30 dias superiores a US$ 20.000,00 mil;<br>
                    Compras com valores acumulados no ano superiores a US$ 100.000,00 mil.<br>
                    Essa medida visa atender às exigências legais de prevenção à lavagem de dinheiro e garantir maior segurança e transparência nas operações de câmbio e pagamentos internacionais.<br><br>
                    <strong>PESSOA FÍSICA</strong><br>
                    RG ou CNH<br>
                    Comprovante de Endereço<br>
                    Declaração de Imposto de Renda<br>
                    GGIR-FR01 - Ficha Cadastral Preenchida e Assinada - PF<br><br>
                    <strong>PESSOA JURÍDICA</strong><br>
                    Contrato Social<br>
                    Cartão do CNPJ<br>
                    Balanço do último ano<br>
                    Relação de faturamento dos últimos 12 meses<br>
                    GGIR-FR01 - Ficha Cadastral Preenchida e Assinada - PJ
                    </p>
                    <p>
                    <button class="btn btn-danger" id="wcppa_btn_nconcordo">Não concordo</button>
                    <button class="btn btn-success" id="wcppa_btn_concordo">Concordo</button>
                    <p>
                    </div>
                </div>

                <div id="wcppa_boxValidaTotal2" style="display:none">
                    <div class="alert alert-warning"><h5>Importante</h5>
                    <p>
                    De acordo com a CIRCULAR Nº 3.691, DE 16 DE DEZEMBRO DE 2013, para pedidos com valor maior que $10,000,00, são exigidos os documentos abaixo para comprovação e segurança da transação:<br>
                    <strong>PESSOA FÍSICA</strong><br>
                    RG ou CNH<br>
                    Comprovante de Endereço<br>
                    Declaração de Imposto de Renda<br><br>
                    <strong>PESSOA JURÍDICA</strong><br>
                    Contrato Social<br>
                    Cartão do CNPJ<br>
                    Balanço do último ano<br>
                    Relação de faturamento dos últimos 12 meses
                    </p>
                    <p>
                    <button class="btn btn-danger" id="wcppa_btn_nconcordo2">Não concordo</button>
                    <button class="btn btn-success" id="wcppa_btn_concordo2">Concordo</button>
                    <p>
                    </div>
                </div>

                <div id="boxMsgOrder"></div>

                <div id="boxQuestions"></div>

                <div id="boxMeioPagto" style="display:none">

                    <div class="row">
                        <div class="col-md-12 text-center">
                            <h4>Escolha um meio de pagamento</h4><br>
                        </div>
                     
                        <div class="col-md-6 text-center" style="margin-top:10px;">
                            <img src="' . WCPPA_PARCELOW_GATEWAY_PLUGIN_URL . 'assets/imgs/cartao.png" style="cursor:pointer;width:43%;" id="btn_show_form_card">
                        </div>

                        <div class="col-md-6 text-center" style="margin-top:10px;">
                            <img src="' . WCPPA_PARCELOW_GATEWAY_PLUGIN_URL . 'assets/imgs/pix.png" style="cursor:pointer;width:43%;" id="btn_show_pix">
                        </div>
                    </div>

                </div>

                <div id="boxPix" class="w-100" style="display:none">
                   
                </div>

                <div id="boxCartao" class="w-100" style="display:none">
                    <div class="col-md-12 mt-2">
                        <div class="mb-3">
                            <a class="btn btn-info otherpayment" href="javascript:;"><i class="fa-solid fa-arrow-left"></i> Alterar forma de pagamento</a>
                        </div>
                   </div>
                    <form onsubmit="return false;" class="w-100">
                        <div class="row align-items-start">
                        
                            <div class="col-md-12 mb-3">
                                <h5>Digite os dados de seu cartão</h5>
                                <p style="color: #f7ac08;"><i class="fa-solid fa-circle-info"></i> <span style="font-style:italic;">Não é aceito cartão de terceiro. Utilize um cartão da mesma propriedade do cadastro informado na etapa anterior.</span></p>
                                <input type="hidden" id="card_parcelas">
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="card_name" class="form-label">Nome do portador<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control form-control-lg" placeholder="" name="card_name" id="card_name" value="' . $namecli . '" style="width:100%;" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="card_numero" class="form-label">Número do cartão <span style="color:red;">*</span></label>
                                    <input type="text" class="form-control form-control-lg nrCard" placeholder="" name="card_numero" id="card_numero" maxlength="16" value=""  style="width:100%;" required>
                                    <div id="boxMsgCard"></div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="card_cvv" class="form-label">CVV <span style="color:red;">*</span></label>
                                    <input type="text" class="form-control form-control-lg cvv" placeholder="" name="card_cvv" id="card_cvv" maxlength="4" value=""  style="width:100%;" required>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="card_data_mes" class="form-label">Mês de vencimento <span style="color:red;">*</span></label>
                                      <select class="form-control form-select" id="card_data_mes" name="card_data_mes" style="font-size: 1.25rem;">';
                                      for($i=1;$i<=12;$i++){
                                        $descrip_method .= '<option>'.$i.'</option>';
                                      }                                                                    
                                     $descrip_method .='</select>
                                    <div id="boxMsgDataExp"></div>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="card_data_ano" class="form-label">Ano de vencimento <span style="color:red;">*</span></label>
                                    <select class="form-control form-select" id="card_data_ano" name="card_data_ano" style="font-size: 1.25rem;">';
                                       for($i=date("Y");$i<=date("Y")+17;$i++){
                                            $descrip_method .= '<option>'.$i.'</option>';
                                        } 
                                     $descrip_method .='</select>
                                    <div id="boxMsgDataExp"></div>
                                </div>
                            </div>

                            <div class="col-sm-12 mt-5 mb-3">
                                <h5>Escolha em quantas vezes quer pagar</h5>
                                <p class="msgparcelas"> * Arredondamentos calculados pela administradora do cartão podem causar diferenças de centavos no valor das parcelas e/ou valor total.</p>
                            </div>
                            
                            

                            <div class="col-sm-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div id="bxParcParcelow1"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div id="bxParcParcelow2"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-12 mt-5 mb-3">
                                <h5>Digite o endereço de cobrança do seu cartão</h5>
                            </div>


                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="card_cep" class="form-label">CEP / ZIP <span style="color:red;">*</span> <span id="boxCepCard"></span></label>
                                    <input type="text" class="form-control cep" placeholder="" name="card_cep" id="card_cep" value="' . get_user_meta(get_current_user_id(), 'billing_postcode', true) . '" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="card_street" class="form-label">Endereço <span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" placeholder="" name="card_street" id="card_street" value="' . $logra . '" required>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="card_street_number" class="form-label">Número <span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" placeholder="" name="card_street_number" id="card_street_number" value="' . $numruacli . '" required>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="card_street_supplement" class="form-label">Complemento </label>
                                    <input type="text" class="form-control" placeholder="" name="card_street_supplement" id="card_street_supplement">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="card_street_bairro" class="form-label">Bairro <span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" placeholder="" name="card_street_bairro" id="card_street_bairro" required>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="card_street_city" class="form-label">Cidade <span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" placeholder="" name="card_street_city" id="card_street_city" value="' . get_user_meta(get_current_user_id(), 'billing_city', true) . '" required>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="card_street_state" class="form-label">Estado <span style="color:red;">*</span></label>
                                    <select class="form-control form-select" id="card_street_state" name="card_street_state">
                                        <option value="AC" ' . ($ufcli == 'AC' ? 'selected' : '') . '>AC</option>
                                        <option value="AL" ' . ($ufcli == 'AL' ? 'selected' : '') . '>AL</option>
                                        <option value="AM" ' . ($ufcli == 'AM' ? 'selected' : '') . '>AM</option>
                                        <option value="AP" ' . ($ufcli == 'AP' ? 'selected' : '') . '>AP</option>
                                        <option value="BA" ' . ($ufcli == 'BA' ? 'selected' : '') . '>BA</option>
                                        <option value="CE" ' . ($ufcli == 'CE' ? 'selected' : '') . '>CE</option>
                                        <option value="DF" ' . ($ufcli == 'DF' ? 'selected' : '') . '>DF</option>
                                        <option value="ES" ' . ($ufcli == 'ES' ? 'selected' : '') . '>ES</option>
                                        <option value="GO" ' . ($ufcli == 'GO' ? 'selected' : '') . '>GO</option>
                                        <option value="MA" ' . ($ufcli == 'MA' ? 'selected' : '') . '>MA</option>
                                        <option value="MG" ' . ($ufcli == 'MG' ? 'selected' : '') . '>MG</option>
                                        <option value="MS" ' . ($ufcli == 'MS' ? 'selected' : '') . '>MS</option>
                                        <option value="MT" ' . ($ufcli == 'MT' ? 'selected' : '') . '>MT</option>
                                        <option value="PA" ' . ($ufcli == 'PA' ? 'selected' : '') . '>PA</option>
                                        <option value="PB" ' . ($ufcli == 'PB' ? 'selected' : '') . '>PB</option>
                                        <option value="PE" ' . ($ufcli == 'PE' ? 'selected' : '') . '>PE</option>
                                        <option value="PI" ' . ($ufcli == 'PI' ? 'selected' : '') . '>PI</option>
                                        <option value="PR" ' . ($ufcli == 'PR' ? 'selected' : '') . '>PR</option>
                                        <option value="RJ" ' . ($ufcli == 'RJ' ? 'selected' : '') . '>RJ</option>
                                        <option value="RN" ' . ($ufcli == 'RN' ? 'selected' : '') . '>RN</option>
                                        <option value="RO" ' . ($ufcli == 'RO' ? 'selected' : '') . '>RO</option>
                                        <option value="RR" ' . ($ufcli == 'RR' ? 'selected' : '') . '>RR</option>
                                        <option value="RS" ' . ($ufcli == 'RS' ? 'selected' : '') . '>RS</option>
                                        <option value="SC" ' . ($ufcli == 'SC' ? 'selected' : '') . '>SC</option>
                                        <option value="SE" ' . ($ufcli == 'SE' ? 'selected' : '') . '>SE</option>
                                        <option value="SP" ' . ($ufcli == 'SP' ? 'selected' : '') . '>SP</option>
                                        <option value="TO" ' . ($ufcli == 'TO' ? 'selected' : '') . '>TO</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" name="li_termo" id="li_termo" required>
                                    <label class="form-check-label" for="li_termo">
                                        <span>Li e aceito os <a href="https://app.parcelow.com/terms-of-use-and-privacy" target="_blank" class="color-primary">termos de uso</a> e 
                                        <a href="https://app.parcelow.com/privacy-policies" target="_blank" class="color-primary">política de privacidade</a> da plataforma Parcelow.</span>
                                    </label>
                                </div>

                            </div>

                            <div class="col-md-12 mt-4">
                                <div class="mb-3">
                                    <a class="btn btn-warning" type="submit" id="btn_finaliza_com_cartao" style="padding:15px;">FINALIZAR PAGAMENTO</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <br style="clear:both;">
                <div id="boxMsgFinalizaCard"></div>
                <br style="clear:both;">
            </div>
        </div>

        </div>
        </div>
        </div>';

        $urlcheck = wc_get_checkout_url();
        $uri_atual = wc_get_page_permalink(get_the_ID());
        $uripag = sanitize_text_field($_POST["uripag"]);
        $status = 0;

        if (strpos($uripag, "show_parcelow")) {
            $status = 1;
        }

        $retorno = [
            "status" => $status,
            "texto" => $descrip_method,
            "uri_atual" => $uripag,
            "urlcheck" => $urlcheck
        ];
        echo wp_send_json($retorno);
    }
}

//wc-checkout 	
function wcppa_woocommerce_gateway_parcelow_init()
{

    if (!class_exists('WooCommerce')) {
        //	add_action( 'admin_notices', 'woocommerce_stripe_missing_wc_notice' );
        return;
    }

    class WCPPA_WC_Parcelow_Gateway extends WC_Payment_Gateway
    {
        public $ambiente;
        public $parc_dolar_atual;
        public $secret_key;
        public $client_id;
        public $host;
        public $enableMultiCurrency = false;
        public $moedaSelecionada = 'USD';
        public $valorReais = 1;

        /**
         * Class constructor, more about it in Step 3
         */
        public function __construct()
        {
            $this->id = 'parcelow'; // payment gateway plugin ID
            if (!is_checkout()) { // tela admin detalhes do pedido
                $this->title = 'Parcelow';
            } else { // tela de checkout pagamento
                $this->title = $this->get_option('metodo_pagto_parcelow');
            }

            $this->has_fields = false; // in case you need a custom credit card form
            $this->method_title = 'Parcelow Transparent Gateway';
            $this->method_description = 'Before publishing your site. Run all tests in the sandbox. Communicate to Parcelow to carry out the necessary validations.'; // will be displayed on the options page

            $this->supports = array(
                'products'
            );

            /*
            WEBHOOK
            */
add_action('woocommerce_api_parcelow_webhook', array($this, 'webhook'));

            // Method with all the options fields
            $this->init_form_fields();

            // Load the settings.
            $this->init_settings();

            $this->enabled = $this->get_option('enabled');
            $ambiente = $this->get_option('ambiente');
            $this->ambiente = $ambiente;

            // Initialize multi-currency properties with defaults to avoid PHP warnings
            $this->enableMultiCurrency = false;
            $this->moedaSelecionada = 'USD';
            $this->valorReais = 1;

            $secret_key_sandbox = $this->get_option('secret_key_sandbox');
            $client_id_sandbox = $this->get_option('client_id_sandbox');

            $secret_key_producao = $this->get_option('secret_key_producao');
            $client_id_producao = $this->get_option('client_id_producao');

            if ($ambiente == '0') {
                $this->secret_key = $secret_key_sandbox;
                $this->client_id = $client_id_sandbox;
                $this->host = $this->get_option('host_sandbox');
            } else {
                $this->secret_key = $secret_key_producao;
                $this->client_id = $client_id_producao;
                $this->host = $this->get_option('host_producao');
            }

            $this->parc_dolar_atual = $this->get_option('parc_dolar_atual');

            $this->enabled = $this->get_option('enabled');
            $ambiente = $this->get_option('ambiente');
$this->ambiente = $ambiente;
        }

        public function calcMultiCurrencyBRLtoUSD($vlr)
        {
            if ($this->enableMultiCurrency  && 'BRL' == $this->moedaSelecionada) {
                return $vlr / $this->valorReais;
            }
            return $vlr;
        }

        function init_form_fields()
        {
            global $wp;

            $this->form_fields = array(

                'enabled' => array(
                    'title'       => 'Enable/Disable',
                    'label'       => 'Enable Parcelow Gateway',
                    'type'        => 'checkbox',
                    'description' => '',
                    'default'     => 'yes'
                ),

                'ambiente' =>  array(
                    'title'       => 'Current active environment',
                    'label'       => __('Environment types', 'woocommerce'),
                    'placeholder' => _x('', 'placeholder', 'woocommerce'),
                    'required'    => false,
                    'clear'       => false,
                    'type'        => 'select',
                    'options'     => array(
                        0 => __('SANDBOX', 'woocommerce'),
                        1 => __('PRODUCTION', 'woocommerce')
                    )
                ),

                'host_sandbox' => array(
                    'title'       => 'Santbox Host (test)',
                    'type'        => 'text',
                    'default'     => 'https://sandbox.parcelow.com',
                    'description' => 'URL of tests',
                ),

                'partner_reference' => array(
                    'title'       => 'Partner Reference',
                    'type'        => 'text',
                    'default'     => '',
                    'description' => 'Reference of system or site. Example: SYSTEM-CENTRAL',
                ),

                'client_id_sandbox' => array(
                    'title'       => 'Client id sandbox',
                    'type'        => 'text',
                    'description' => 'Unique identifier in the system.',
                ),

                'secret_key_sandbox' => array(
                    'title'       => 'Secret key sandbox',
                    'type'        => 'text',
                    'description' => 'Sandbox key provided by Parcelow for testing.',
                ),

                'host_producao' => array(
                    'title'       => 'Production Host',
                    'type'        => 'text',
                    'default'     => 'https://app.parcelow.com',
                    'description' => 'URL of production',
                ),

                'client_id_producao' => array(
                    'title'       => 'Client id production',
                    'type'        => 'text',
                    'description' => 'Unique identifier in the system.',
                ),
                'secret_key_producao' => array(
                    'title'       => 'Secret key production',
                    'type'        => 'text',
                    'description' => 'Production key provided by Parcelow for testing.',
                ),

                'metodo_pagto_parcelow' => array(
                    'title'       => 'Description form of payment',
                    'type'        => 'textarea',
                    'description' => 'This description will be the name of the payment method at checkout',
                    'default'     => 'Parcelow - Pague em reais.',
                ),

                'webHook' => array(
                    'title'       => 'WebHook',
                    'type'        => 'textarea',
                    'description' => 'Link that will receive the status of API requests',
                    'default'     => home_url($wp->request) . '/wc-api/parcelow_webhook',
                ),

                'parc_val_aprox' =>  array(
                    'title'       => 'Simulator',
                    'description' => 'Add text on prices, for example - Or 12 payments of R$ 500,12 by Parcelow',
                    'label'       => __('Real Simulator', 'woocommerce'),
                    'placeholder' => _x('', 'placeholder', 'woocommerce'),
                    'required'    => false,
                    'clear'       => false,
                    'type'        => 'select',
                    'options'     => array(
                        0 => __('YES', 'woocommerce'),
                        1 => __('NO', 'woocommerce')
                    )
                )

            );
        }

        public function wcppa_secured_encrypt($plaintext)
        {
            $password = "e4X412AfCJv247";
            return base64_encode(openssl_encrypt($plaintext, "AES-128-ECB", $password));
        }

        function oauthAccesssToken()
        {
            // Method with all the options fields
            $this->init_form_fields();

            // Load the settings.
            $this->init_settings();

            $this->enabled = $this->get_option('enabled');
            $ambiente = $this->get_option('ambiente');
            $this->ambiente = $ambiente;

            $secret_key_sandbox = $this->get_option('secret_key_sandbox');
            $client_id_sandbox = $this->get_option('client_id_sandbox');

            $secret_key_producao = $this->get_option('secret_key_producao');
            $client_id_producao = $this->get_option('client_id_producao');

            if ($ambiente == '0') {
                $this->secret_key = $secret_key_sandbox;
                $this->client_id = $client_id_sandbox;
                $this->host = $this->get_option('host_sandbox');
            } else {
                $this->secret_key = $secret_key_producao;
                $this->client_id = $client_id_producao;
                $this->host = $this->get_option('host_producao');
            }

            $reqJson = array(
                'client_id' => $this->client_id,
                'client_secret' => $this->secret_key,
                'grant_type' => "client_credentials"
            );
            $payload = array(
                'method' => 'POST',
                'headers' => array(
                    'Content-Type' => "application/x-www-form-urlencoded",
                    'Accept' => "application/json",
                    'X-Requested-With' => "XMLHttpRequest"
                ),
                'body' =>  $reqJson,
                'timeout' => 90
            );
            $response = wp_remote_post($this->host . '/oauth/token', $payload);
            $body = json_decode(wp_remote_retrieve_body($response), true);
            return $body['access_token'];
        }

        /*
		 * We're processing the payments here, everything about it is in Step 5
		 */
        public function process_payment($order_id)
        {

            global $wp;
            $token = $this->oauthAccesssToken();

            $partner_reference = "";
            if (!is_admin()) {
                $obj = WC_Admin_Settings::get_option('woocommerce_parcelow_settings');
                $partner_reference = $obj["partner_reference"];
            }

            // we need it to get any order detailes
            $order = wc_get_order($order_id);
            
            // Handle case where order is not found
            if (!$order) {
                wc_add_notice(__('Order not found. Please try again.', 'wc-gateway-parcelow'), 'error');
                return [
                    'result' => 'fail',
                    'redirect' => ''
                ];
            }
            
            // For Blocks checkout: save the order ID to session so modal can find it
            if (isset(WC()->session)) {
                WC()->session->set('WC_COD_PEDIDO_LOCAL', $order_id);
                error_log('[PARCELOW DEBUG] Saved order to session: WC_COD_PEDIDO_LOCAL = ' . $order_id);
            }
            
            $moeda = get_option('woocommerce_currency');

            $REFERENCE = $this->wcppa_geraCODRandNumber(6) . "_" . $order_id . "_" .$moeda;
            
$doc_cpfcnpj = "";
            /* First try from order meta (if already saved) */
            if(!empty($order->get_meta('_billing_cpf', true ))){
                $doc_cpfcnpj = $order->get_meta('_billing_cpf', true);
            }
            if(!empty($order->get_meta('_billing_cnpj', true ))){
                $doc_cpfcnpj = $order->get_meta('_billing_cnpj', true);
            }
            /* Then try from order's get_billing_cpf/cnpj methods if they exist */
            if(empty($doc_cpfcnpj) && is_callable([$order, 'get_billing_cpf']) && method_exists($order, 'get_billing_cpf')){
                $cpf_val = $order->get_billing_cpf();
                if(!empty($cpf_val)){
                    $doc_cpfcnpj = $cpf_val;
                }
            }
            if(empty($doc_cpfcnpj) && is_callable([$order, 'get_billing_cnpj']) && method_exists($order, 'get_billing_cnpj')){
                $cnpj_val = $order->get_billing_cnpj();
                if(!empty($cnpj_val)){
                    $doc_cpfcnpj = $cnpj_val;
                }
            }
            /* Fall back to POST data */
            if(empty($doc_cpfcnpj) && isset($_POST['billing_cpf'])){
                $doc_cpfcnpj = sanitize_text_field($_POST['billing_cpf']);
            }
            if(empty($doc_cpfcnpj) && isset($_POST['billing_cnpj'])){
                $doc_cpfcnpj = sanitize_text_field($_POST['billing_cnpj']);
            }
            /* Fall back to WC session (set by AJAX from Checkout Blocks) */
            if(empty($doc_cpfcnpj) && isset(WC()->session)) {
                $doc_cpfcnpj = WC()->session->get('parcelow_checkout_cpf');
                if(!empty($doc_cpfcnpj)){
                    error_log('[PARCELOW DEBUG] Got CPF from WC session: ' . $doc_cpfcnpj);
                }
            }
            /* Fall back to PHP session (set by AJAX from Checkout Blocks) */
            if(empty($doc_cpfcnpj) && session_status() === PHP_SESSION_ACTIVE && !empty($_SESSION['parcelow_checkout_cpf'])){
                $doc_cpfcnpj = sanitize_text_field($_SESSION['parcelow_checkout_cpf']);
                error_log('[PARCELOW DEBUG] Got CPF from PHP session: ' . $doc_cpfcnpj);
            }
            
            error_log('[PARCELOW DEBUG] process_payment - order_id: ' . $order_id . ', cpf_cnpj found: ' . $doc_cpfcnpj);
            
            /* Save CPF/CNPJ to order meta for later retrieval */
            if(!empty($doc_cpfcnpj)){
                if(strlen($doc_cpfcnpj) > 14){
                    $order->update_meta_data('_billing_cnpj', $doc_cpfcnpj);
                } else {
                    $order->update_meta_data('_billing_cpf', $doc_cpfcnpj);
                }
                $order->save();
                error_log('[PARCELOW DEBUG] process_payment - saved cpf/cnpj to order meta: ' . $doc_cpfcnpj);
            }
            if(!empty($order->get_meta('_billing_cnpj', true ))){
                $doc_cpfcnpj = $order->get_meta('_billing_cnpj', true);
            }
            
            if(empty($doc_cpfcnpj) && isset($_POST['billing_cpf'])){
                $doc_cpfcnpj = sanitize_text_field($_POST['billing_cpf']);
            }
            if(empty($doc_cpfcnpj) && isset($_POST['billing_cnpj'])){
                $doc_cpfcnpj = sanitize_text_field($_POST['billing_cnpj']);
            }
            
            /* Save CPF/CNPJ to order meta for later retrieval */
            if(!empty($doc_cpfcnpj)){
                if(strlen($doc_cpfcnpj) > 14){
                    $order->update_meta_data('_billing_cnpj', $doc_cpfcnpj);
                } else {
                    $order->update_meta_data('_billing_cpf', $doc_cpfcnpj);
                }
                $order->save();
            }
            
if($moeda == 'BRL'){
                    /* Get billing data from order object (works with both Classic and Blocks checkout) */
                    $billing_email = $order->get_billing_email();
                    $billing_first_name = $order->get_billing_first_name();
                    $billing_last_name = $order->get_billing_last_name();
                    $billing_postcode = $order->get_billing_postcode();
                    $billing_phone = $order->get_billing_phone();
                    $billing_address_1 = $order->get_billing_address_1();
                    $billing_address_2 = $order->get_billing_address_2();
                    $billing_city = $order->get_billing_city();
                    $billing_state = $order->get_billing_state();
                    
                    /* Get additional fields from meta */
                    $billing_number = $order->get_meta('_billing_number');
                    $billing_neighborhood = $order->get_meta('_billing_neighborhood');
                    $billing_complement = $order->get_meta('_billing_complement');
                    
                    /* Fall back to $_POST if order data is empty */
                    if(empty($billing_email) && isset($_POST['billing_email'])){
                        $billing_email = sanitize_text_field($_POST['billing_email']);
                    }
                    if(empty($billing_first_name) && isset($_POST['billing_first_name'])){
                        $billing_first_name = sanitize_text_field($_POST['billing_first_name']);
                    }
                    if(empty($billing_last_name) && isset($_POST['billing_last_name'])){
                        $billing_last_name = sanitize_text_field($_POST['billing_last_name']);
                    }
                    if(empty($billing_postcode) && isset($_POST['billing_postcode'])){
                        $billing_postcode = sanitize_text_field($_POST['billing_postcode']);
                    }
                    if(empty($billing_phone) && isset($_POST['billing_phone'])){
                        $billing_phone = sanitize_text_field($_POST['billing_phone']);
                    }
                    if(empty($billing_address_1) && isset($_POST['billing_address_1'])){
                        $billing_address_1 = sanitize_text_field($_POST['billing_address_1']);
                    }
                    if(empty($billing_address_2) && isset($_POST['billing_address_2'])){
                        $billing_address_2 = sanitize_text_field($_POST['billing_address_2']);
                    }
                    if(empty($billing_city) && isset($_POST['billing_city'])){
                        $billing_city = sanitize_text_field($_POST['billing_city']);
                    }
                    if(empty($billing_state) && isset($_POST['billing_state'])){
                        $billing_state = sanitize_text_field($_POST['billing_state']);
                    }
                    if(empty($billing_number) && isset($_POST['billing_number'])){
                        $billing_number = sanitize_text_field($_POST['billing_number']);
                    }
                    if(empty($billing_neighborhood) && isset($_POST['billing_neighborhood'])){
                        $billing_neighborhood = sanitize_text_field($_POST['billing_neighborhood']);
                    }
                    if(empty($billing_complement) && isset($_POST['billing_complement'])){
                        $billing_complement = sanitize_text_field($_POST['billing_complement']);
                    }

                    $args = array(
                        'redirect[success]' => $this->get_return_url($order),
                        'redirect[failed]'  => home_url($wp->request) . '/carrinho',
                        'client[email]' => sanitize_email($billing_email),
                        'client[name]'  => sanitize_text_field($billing_first_name) . ' ' . sanitize_text_field($billing_last_name),
                        'client[cep]'   => sanitize_text_field($billing_postcode),
                        'client[phone]' => sanitize_text_field($billing_phone),
                        'client[address_street]' => sanitize_text_field($billing_address_1),
                        'client[address_complement]' => sanitize_text_field($billing_complement),
                        'client[address_number]' => sanitize_text_field($billing_number),
                        'client[address_neighborhood]' => sanitize_text_field($billing_neighborhood),
                        'client[address_city]' => sanitize_text_field($billing_city),
                        'client[address_state]' => sanitize_text_field($billing_state),
                        'client[cpf]' => $doc_cpfcnpj,
                        //'shipping[amount]' => $order->get_total_shipping() * 100,
                        'reference' => $REFERENCE,
                        'partner_reference' => $partner_reference
                    );
         
         
                    if (!is_admin()) {
                        WC()->session->set('WCPPA_NAME', sanitize_text_field($billing_first_name) . ' ' . sanitize_text_field($billing_last_name));
                    }
        
                    $tot_sim_tax = 0;
                    $total_woo = 0;
                    $total_woo = $order->get_total();
                    $total_woo = str_replace(",", "", $total_woo);
                    $total_woo = str_replace(".", "", $total_woo);
                    
                    $paysimvalorderreal = array(
                        'method' => 'GET',
                        'headers' => array(
                            'Authorization' => "Bearer ". $token,
                            'Content-Type' => "application/x-www-form-urlencoded",
                                'Accept' => "application/json"
                            ),
                        'timeout' => 90
                    );
                    
                    $urlsiml = $this->host . "/api/simulate?amount=" . $order->get_total() . "&currency=BRL";
                    $res_simul = wp_remote_get($urlsiml , $paysimvalorderreal);
                    $cal_com_tax = json_decode(wp_remote_retrieve_body($res_simul), true);
                 
                    $tot_sim_tax = $cal_com_tax["data"]["creditcard"]["installments"][0]["monthly"];
                    $tot_sim_tax = str_replace(",", "", $tot_sim_tax);
                    $tot_sim_tax = str_replace(".", "", $tot_sim_tax);
        
                    $reference_ = $this->wcppa_geraCODRandNumber(6) . "_" . $order_id;
                    $args = array_merge($args, array(
                            'items[0][description]' => "VENDA ONLINE",
                            'items[0][quantity]' =>1,
                            'items[0][amount]' =>  $tot_sim_tax
                    ));
}else{
                  /* Get billing data from order object (works with both Classic and Blocks checkout) */
                    $billing_email = $order->get_billing_email();
                    $billing_first_name = $order->get_billing_first_name();
                    $billing_last_name = $order->get_billing_last_name();
                    $billing_postcode = $order->get_billing_postcode();
                    $billing_phone = $order->get_billing_phone();
                    $billing_address_1 = $order->get_billing_address_1();
                    $billing_address_2 = $order->get_billing_address_2();
                    $billing_city = $order->get_billing_city();
                    $billing_state = $order->get_billing_state();
                    
                    /* Get additional fields from meta */
                    $billing_number = $order->get_meta('_billing_number');
                    $billing_neighborhood = $order->get_meta('_billing_neighborhood');
                    $billing_complement = $order->get_meta('_billing_complement');
                    
                    /* Fall back to $_POST if order data is empty */
                    if(empty($billing_email) && isset($_POST['billing_email'])){
                        $billing_email = sanitize_text_field($_POST['billing_email']);
                    }
                    if(empty($billing_first_name) && isset($_POST['billing_first_name'])){
                        $billing_first_name = sanitize_text_field($_POST['billing_first_name']);
                    }
                    if(empty($billing_last_name) && isset($_POST['billing_last_name'])){
                        $billing_last_name = sanitize_text_field($_POST['billing_last_name']);
                    }
                    if(empty($billing_postcode) && isset($_POST['billing_postcode'])){
                        $billing_postcode = sanitize_text_field($_POST['billing_postcode']);
                    }
                    if(empty($billing_phone) && isset($_POST['billing_phone'])){
                        $billing_phone = sanitize_text_field($_POST['billing_phone']);
                    }
                    if(empty($billing_address_1) && isset($_POST['billing_address_1'])){
                        $billing_address_1 = sanitize_text_field($_POST['billing_address_1']);
                    }
                    if(empty($billing_address_2) && isset($_POST['billing_address_2'])){
                        $billing_address_2 = sanitize_text_field($_POST['billing_address_2']);
                    }
                    if(empty($billing_city) && isset($_POST['billing_city'])){
                        $billing_city = sanitize_text_field($_POST['billing_city']);
                    }
                    if(empty($billing_state) && isset($_POST['billing_state'])){
                        $billing_state = sanitize_text_field($_POST['billing_state']);
                    }
                    if(empty($billing_number) && isset($_POST['billing_number'])){
                        $billing_number = sanitize_text_field($_POST['billing_number']);
                    }
                    if(empty($billing_neighborhood) && isset($_POST['billing_neighborhood'])){
                        $billing_neighborhood = sanitize_text_field($_POST['billing_neighborhood']);
                    }
                    if(empty($billing_complement) && isset($_POST['billing_complement'])){
                        $billing_complement = sanitize_text_field($_POST['billing_complement']);
                    }
                    
                    $args = array(
                        'redirect[success]' => $this->get_return_url($order),
                        'redirect[failed]'  => home_url($wp->request) . '/carrinho',
                        'client[email]' => sanitize_email($billing_email),
                        'client[name]'  => sanitize_text_field($billing_first_name) . ' ' . sanitize_text_field($billing_last_name),
                        'client[cep]'   => sanitize_text_field($billing_postcode),
                        'client[phone]' => sanitize_text_field($billing_phone),
                        'client[address_street]' => sanitize_text_field($billing_address_1),
                        'client[address_complement]' => sanitize_text_field($billing_complement),
                        'client[address_number]' => sanitize_text_field($billing_number),
                        'client[address_neighborhood]' => sanitize_text_field($billing_neighborhood),
                        'client[address_city]' => sanitize_text_field($billing_city),
                        'client[address_state]' => sanitize_text_field($billing_state),
                        'client[cpf]' => $doc_cpfcnpj,
                        'shipping[amount]' => $order->get_total_shipping() * 100,
                        'reference' => $REFERENCE,
                        'partner_reference' => $partner_reference
                    );
         
         
                    if (!is_admin()) {
                        WC()->session->set('WCPPA_NAME', sanitize_text_field($billing_first_name) . ' ' . sanitize_text_field($billing_last_name));
                    }
        
                    $i = 0;
        
                    // Get and Loop Over Order Items
                    foreach ($order->get_items() as $item_id => $item) {
        
                        $product_id = $item->get_product_id();
                        $variation_id = $item->get_variation_id();
                        $product = $item->get_product();
                        $name = $item->get_name();
                        $quantity = $item->get_quantity();
        
                        $price = ($order->get_item_subtotal($item, false)) * 100;
                        $price = $this->calcMultiCurrencyBRLtoUSD($price); // BRL change to USD
                        $item_name = $name;
        
                        $args = array_merge($args, array(
                            'items[' . $i . '][description]' => $item_name,
                            'items[' . $i . '][quantity]' => $quantity,
                            'items[' . $i . '][amount]' => $price
                        ));
                        $i++;           
                    }
        
                    $item_name = "TAXES";
                    $quantity = 1;
                    $taxesAmount = (0 + $order->get_total_tax()) * 100;
                    $taxesAmount = $this->calcMultiCurrencyBRLtoUSD($taxesAmount); //BRL change to USD
        
                    if ($taxesAmount > 0) {        
                        $args = array_merge($args, array(
                            'items[' . $i . '][description]' => $item_name,
                            'items[' . $i . '][quantity]' => $quantity,
                            'items[' . $i . '][amount]' =>  $this->calcMultiCurrencyBRLtoUSD(($order->get_total_tax() * 100))
                        )); //BRL change to USD        
                    }
        
                    $couponCode = "COUPON";
                    $discount = (0 + WC()->cart->get_discount_total()) * 100;
                    $discount = $this->calcMultiCurrencyBRLtoUSD($discount); // BRL change to USD
        
                    if ($discount > 0) {
                        $args = array_merge($args, array(
                            'coupon[code]' => $couponCode,
                            'coupon[value]' => $discount,
                            'coupon[issuer]' => "merchant_api"
                        ));
                    }
            }
         

            $existOrder = $this->wcppa_checkExistOrderNaParcelow($order_id, $token, $REFERENCE);

            if ($existOrder == false) {
                /*  Your API interaction could be built with wp_remote_post() */
                $payload = array(
                    'method' => 'POST',
                    'headers' => array(
                        'Authorization' => "Bearer " . $token,
                        'Content-Type' => "application/x-www-form-urlencoded",
                        'Accept' => "application/json"
                    ),
                    'body' =>  $args,
                    'timeout' => 90
                );

                $moeda = get_option('woocommerce_currency');

                $urlapi = $this->host . '/api/orders';

                if ($moeda == 'BRL') {
                    $urlapi .= '/brl';
                }

                $response = wp_remote_post($urlapi, $payload);
           
                if (is_wp_error($response)) {
                    throw new Exception(__(
                        'There is issue for connectin payment gateway. Sorry for the inconvenience.',
                        'wc-gateway-nequi'
                    ));
                }

                if (empty($response['body'])) {
                    throw new Exception(__('Parcelow.com\'s Response was not get any data.', 'wc-gateway-nequi'));
                }

                $body = json_decode(wp_remote_retrieve_body($response), true);
                //var_dump($body);
                
                error_log('[PARCELOW DEBUG] BRL API response: ' . wp_remote_retrieve_body($response));

                if (!empty($body['success']) && $body['success'] == true) {
                    $order->update_status('wc-pending', __('Awaiting  payment', 'woocommerce'));
                    
                    if(!empty($doc_cpfcnpj)){
                        $order->update_meta_data('_billing_cpf', $doc_cpfcnpj);
                    }
                    
                    $data = $body['data'];
                    $total = (string) number_format($data['total'], 2, ",", ".");
                    $total = str_replace(",", "", $total);
                    $total = str_replace(".", "", $total);
                    $bearer = $this->wcppa_secured_encrypt("Bearer " . $token);
                    $host = $this->wcppa_secured_encrypt($this->host);
                    WC()->session->set('WC_COD_PEDIDO_NA_PARCELOW', $data['order_id']);
                    WC()->session->set('WC_COD_PEDIDO_LOCAL', $order_id);
                    WC()->session->set('WC_COD_AUT_PARCELOW', $bearer);
                    WC()->session->set('WC_PARCELOW_API_HOST', $host);
                    
                    // Also save to order meta for Blocks checkout fallback
                    $order->update_meta_data('_wc_cod_pedido_na_parcelow', $data['order_id']);
                    $order->update_meta_data('_wc_cod_pedido_local', $order_id);
                    $order->update_meta_data('_wc_cod_aut_parcelow', $bearer);
                    $order->update_meta_data('_wc_parcelow_api_host', $host);
                    $order->save();

                    //GRAVA TOTAL DO DOLAR NA SESSAO
                    $this->wcppa_getInfoOrder($data['order_id'], $token);

                    //echo $data['order_id'];
                    // $data['order_id'];
                    // $data['url_checkout'];

                    //echo $data;
                    /*return [
                        'result' => 'success',
                        'redirect' => urldecode( $data['url_checkout'] ),
                    ];*/
                    error_log('[PARCELOW DEBUG] process_payment - BRL path, returning success with redirect');
                    $blocks_redirect = add_query_arg('show_parcelow', '1', wc_get_checkout_url());
                    error_log('[PARCELOW DEBUG] process_payment redirect URL: ' . $blocks_redirect);
                    return [
                        'result' => 'success',
                        'redirect' => $blocks_redirect
                    ];
                } else {
                    // API call failed - for Blocks we need to retry creating the order
                    // Clear session to force a new order creation
                    error_log('[PARCELOW DEBUG] process_payment - API failure, clearing session and retrying...');
                    
                    WC()->session->set('WC_COD_PEDIDO_NA_PARCELOW', '');
                    WC()->session->set('WC_COD_PEDIDO_LOCAL', '');
                    WC()->session->set('WC_COD_AUT_PARCELOW', '');
                    WC()->session->set('WC_PARCELOW_API_HOST', '');
                    
                    // Build minimal order data
                    $billing_email = $order->get_billing_email();
                    $billing_first_name = $order->get_billing_first_name();
                    $billing_last_name = $order->get_billing_last_name();
                    $billing_postcode = $order->get_billing_postcode();
                    $billing_phone = $order->get_billing_phone();
                    $billing_address_1 = $order->get_billing_address_1();
                    $billing_number = $order->get_meta('_billing_number', true);
                    if(empty($billing_number)) {
                        preg_match('/(\d+)/', $billing_address_1, $matches);
                        $billing_number = !empty($matches[0]) ? $matches[0] : 'S/N';
                    }
                    $billing_neighborhood = $order->get_meta('_billing_neighborhood', true);
                    $billing_city = $order->get_billing_city();
                    $billing_state = $order->get_billing_state();
                    
                    $total_order = intval($order->get_total() * 100);
                    
                    $args_retry = array(
                        'method' => 'POST',
                        'headers' => array(
                            'Authorization' => "Bearer ". $token,
                            'Content-Type' => "application/x-www-form-urlencoded",
                            'Accept' => "application/json"
                        ),
                        'timeout' => 90,
                        'body' => array(
                            'redirect[success]' => $this->get_return_url($order),
                            'redirect[failed]'  => home_url($wp->request) . '/carrinho',
                            'client[email]' => sanitize_email($billing_email),
                            'client[name]' => sanitize_text_field($billing_first_name) . ' ' . sanitize_text_field($billing_last_name),
                            'client[phone]' => sanitize_text_field($billing_phone),
                            'client[address_street]' => sanitize_text_field($billing_address_1),
                            'client[address_number]' => sanitize_text_field($billing_number),
                            'client[address_neighborhood]' => sanitize_text_field($billing_neighborhood),
                            'client[address_city]' => sanitize_text_field($billing_city),
                            'client[address_state]' => sanitize_text_field($billing_state),
                            'client[cpf]' => $doc_cpfcnpj,
                            'reference' => $REFERENCE,
                            'partner_reference' => $partner_reference,
                            'items[0][description]' => 'VENDA ONLINE',
                            'items[0][quantity]' => 1,
                            'items[0][amount]' => $total_order,
                            'currency' => 'BRL'
                        )
                    );
                    
                    $urlapi_retry = $this->host . "/api/orders/brl";
                    error_log('[PARCELOW DEBUG] process_payment - Retry API call: ' . $urlapi_retry);
                    
                    $resp_retry = wp_remote_post($urlapi_retry, $args_retry);
                    
                    if (is_wp_error($resp_retry)) {
                        error_log('[PARCELOW DEBUG] process_payment - Retry API error: ' . $resp_retry->get_error_message());
                    } else {
                        $body_retry = json_decode(wp_remote_retrieve_body($resp_retry), true);
                        error_log('[PARCELOW DEBUG] process_payment - Retry response: ' . wp_remote_retrieve_body($resp_retry));
                        
                        if (!empty($body_retry['success']) && $body_retry['success'] === true) {
                            $parcelow_order_id_retry = $body_retry['data']['order_id'];
                            $bearer_retry = $this->wcppa_secured_encrypt("Bearer " . $token);
                            $host_retry = $this->wcppa_secured_encrypt($this->host);
                            
                            WC()->session->set('WC_COD_PEDIDO_NA_PARCELOW', $parcelow_order_id_retry);
                            WC()->session->set('WC_COD_PEDIDO_LOCAL', $order_id);
                            WC()->session->set('WC_COD_AUT_PARCELOW', $bearer_retry);
                            WC()->session->set('WC_PARCELOW_API_HOST', $host_retry);
                            
                            // Also save to order meta for Blocks checkout fallback
                            $order->update_meta_data('_wc_cod_pedido_na_parcelow', $parcelow_order_id_retry);
                            $order->update_meta_data('_wc_cod_pedido_local', $order_id);
                            $order->update_meta_data('_wc_cod_aut_parcelow', $bearer_retry);
                            $order->update_meta_data('_wc_parcelow_api_host', $host_retry);
                            $order->save();
                            
                            error_log('[PARCELOW DEBUG] process_payment - Retry success! New Parcelow order: ' . $parcelow_order_id_retry);
                        }
                    }
                    
                    $blocks_redirect = add_query_arg('show_parcelow', '1', wc_get_checkout_url());
                    return [
                        'result' => 'success',
                        'redirect' => $blocks_redirect
                    ];
                }
            } else {
                // For USD orders, we need to create the Parcelow order so the modal can work
                // This is needed for Blocks checkout where we need the Parcelow order for the modal
                error_log('[PARCELOW DEBUG] process_payment - USD path: Creating Parcelow order...');
                
                // Build the order data similar to BRL but in USD
                $billing_email = $order->get_billing_email();
                $billing_first_name = $order->get_billing_first_name();
                $billing_last_name = $order->get_billing_last_name();
                $billing_postcode = $order->get_billing_postcode();
                $billing_phone = $order->get_billing_phone();
                $billing_address_1 = $order->get_billing_address_1();
                $billing_number = $order->get_meta('_billing_number', true);
                if(empty($billing_number)) {
                    // Try to extract number from address
                    preg_match('/(\d+)/', $billing_address_1, $matches);
                    $billing_number = !empty($matches[0]) ? $matches[0] : 'S/N';
                }
                $billing_neighborhood = $order->get_meta('_billing_neighborhood', true);
                $billing_city = $order->get_billing_city();
                $billing_state = $order->get_billing_state();
                
                $total_usd = $order->get_total();
                $total_usd_cents = intval($total_usd * 100);
                
                $args_usd = array(
                    'method' => 'POST',
                    'headers' => array(
                        'Authorization' => "Bearer ". $token,
                        'Content-Type' => "application/x-www-form-urlencoded",
                        'Accept' => "application/json"
                    ),
                    'timeout' => 90,
                    'body' => array(
                        'redirect[success]' => $this->get_return_url($order),
                        'redirect[failed]'  => home_url($wp->request) . '/carrinho',
                        'client[email]' => sanitize_email($billing_email),
                        'client[name]' => sanitize_text_field($billing_first_name) . ' ' . sanitize_text_field($billing_last_name),
                        'client[phone]' => sanitize_text_field($billing_phone),
                        'client[address_street]' => sanitize_text_field($billing_address_1),
                        'client[address_number]' => sanitize_text_field($billing_number),
                        'client[address_neighborhood]' => sanitize_text_field($billing_neighborhood),
                        'client[address_city]' => sanitize_text_field($billing_city),
                        'client[address_state]' => sanitize_text_field($billing_state),
                        'client[cpf]' => $doc_cpfcnpj,
                        'reference' => $REFERENCE,
                        'partner_reference' => $partner_reference,
                        'items[0][description]' => 'VENDA ONLINE',
                        'items[0][quantity]' => 1,
                        'items[0][amount]' => $total_usd_cents,
                        'currency' => 'USD'
                    )
                );
                
                $urlapi_usd = $this->host . "/api/orders";
                error_log('[PARCELOW DEBUG] process_payment - USD path: Calling API: ' . $urlapi_usd);
                
                $resp_usd = wp_remote_post($urlapi_usd, $args_usd);
                
                if (is_wp_error($resp_usd)) {
                    error_log('[PARCELOW DEBUG] process_payment - USD API error: ' . $resp_usd->get_error_message());
                    // For Blocks: still redirect even on API failure
                    $blocks_redirect = add_query_arg('show_parcelow', '1', wc_get_checkout_url());
                    return [
                        'result' => 'success',
                        'redirect' => $blocks_redirect
                    ];
                }
                
                $body_usd = json_decode(wp_remote_retrieve_body($resp_usd), true);
                error_log('[PARCELOW DEBUG] process_payment - USD API response: ' . wp_remote_retrieve_body($resp_usd));
                
                if (!empty($body_usd['success']) && $body_usd['success'] === true) {
                    // Successfully created Parcelow order - set session variables
                    $parcelow_order_id = $body_usd['data']['order_id'];
                    $bearer_usd = $this->wcppa_secured_encrypt("Bearer " . $token);
                    $host_usd = $this->wcppa_secured_encrypt($this->host);
                    
                    WC()->session->set('WC_COD_PEDIDO_NA_PARCELOW', $parcelow_order_id);
                    WC()->session->set('WC_COD_PEDIDO_LOCAL', $order_id);
                    WC()->session->set('WC_COD_AUT_PARCELOW', $bearer_usd);
                    WC()->session->set('WC_PARCELOW_API_HOST', $host_usd);
                    
                    // Also save to order meta for Blocks checkout fallback
                    $order->update_meta_data('_wc_cod_pedido_na_parcelow', $parcelow_order_id);
                    $order->update_meta_data('_wc_cod_pedido_local', $order_id);
                    $order->update_meta_data('_wc_cod_aut_parcelow', $bearer_usd);
                    $order->update_meta_data('_wc_parcelow_api_host', $host_usd);
                    $order->save();
                    
                    error_log('[PARCELOW DEBUG] process_payment - USD: Parcelow order created: ' . $parcelow_order_id);
                }
                
                // Redirect to modal regardless of whether API succeeded
                // The modal will handle any issues
                $blocks_redirect = add_query_arg('show_parcelow', '1', wc_get_checkout_url());
                error_log('[PARCELOW DEBUG] process_payment redirect URL (USD): ' . $blocks_redirect);
                return [
                    'result' => 'success',
                    'redirect' => $blocks_redirect
                ];
            }
        }

        public function wcppa_getInfoOrder($order_id, $token)
        {
            $payload = array(
                'method' => 'GET',
                'headers' => array(
                    'Authorization' => "Bearer " . $token,
                    'Content-Type' => "application/x-www-form-urlencoded",
                    'Accept' => "application/json"
                ),
                'timeout' => 90
            );
            $urlapi = $this->host . '/api/order/' . $order_id;

            $response = wp_remote_get($urlapi, $payload);
            if (is_wp_error($response)) {
                throw new Exception(__(
                    'There is issue for connectin payment gateway. Sorry for the inconvenience.',
                    'wc-gateway-nequi'
                ));
            }

            if (empty($response['body'])) {
                throw new Exception(__('Parcelow.com\'s Response was not get any data.', 'wc-gateway-nequi'));
            }

            $result = wp_remote_retrieve_body($response);
            $json = json_decode($result);
            $total_emdolar = 0;
            if (isset($json->data->total_usd)) {
                $total_emdolar = $json->data->total_usd;
                $v1 = substr($total_emdolar, 0, strlen($total_emdolar) - 2);
                $v2 = substr($total_emdolar, strlen($total_emdolar) - 2, 2);
                $total_emdolar = $v1 . "." . $v2;
            }
            WC()->session->set('WC_TOTAL_EM_DOLAR_PARCELOW', $total_emdolar);

            return true;
        }

        public function wcppa_geraCODRandNumber($n)
        {
            $obj = WC_Admin_Settings::get_option('woocommerce_parcelow_settings');
            $client_id_producao = $obj["client_id_producao"];
            $ambiente = $obj["ambiente"];
            $client_id_sandbox = $obj["client_id_sandbox"];

            if ($ambiente == 0) { //sandbox
                $client_id = $client_id_sandbox;
            } else {
                $client_id = $client_id_producao;
            }

            //return $client_id."-WC".strtoupper( substr(uniqid(mt_rand()), 0, $n) );
            return $client_id . "-WC";
        }

        public function wcppa_checkExistOrderNaParcelow($order_id, $token, $REFERENCE)
        {
            $payload = array(
                'method' => 'GET',
                'headers' => array(
                    'Authorization' => "Bearer " . $token,
                    'Content-Type' => "application/x-www-form-urlencoded",
                    'Accept' => "application/json"
                ),
                'timeout' => 90
            );
            $urlapi = $this->host . '/api/orders/reference/' . $REFERENCE;

            $response = wp_remote_get($urlapi, $payload);
            if (is_wp_error($response)) {
                throw new Exception(__(
                    'There is issue for connectin payment gateway. Sorry for the inconvenience.',
                    'wc-gateway-nequi'
                ));
            }

            if (empty($response['body'])) {
                throw new Exception(__('Parcelow.com\'s Response was not get any data.', 'wc-gateway-nequi'));
            }

            $result = wp_remote_retrieve_body($response);
            $json = json_decode($result, true);

            $retid = 0;
            //echo "DATAID = " . $json["data"][0]["id"];
            if (isset($json["data"][0]["id"])) {
                $retid = (int) $json["data"][0]["id"];
            }

            if ($json["success"] == 1 && $retid > 0) {
                return true;
            } else {
                return false;
            }
        }

        /*
		 * In case you need a webhook, like PayPal IPN etc
		 */
        public function webhook()
        {

            $raw_post = file_get_contents("php://input");
            $decoded = json_decode($raw_post);		

            //WC100686_129
            if (isset($decoded->order->reference)) {


                $ref = str_replace("'", "", str_replace("\"", "", $decoded->order->reference));
                $num_pedido = explode("_", $ref);
                $num_pedido = trim($num_pedido[1]);

                $order_status = "";
                if ($decoded->order->status == 1) { //confirmed
                    $order_status = "confirmed";
                    WC()->mailer()->emails['WC_Email_New_Order']->trigger($num_pedido);
                } else if ($decoded->order->status == 2) { //Order paid
                    $order_status = "paid";
                } else if ($decoded->order->status == 3) { //cancelled
                    $order_status = "cancelled";
                    WC()->mailer()->emails['WC_Email_Cancelled_Order']->trigger($num_pedido);
                } else if ($decoded->order->status == 4) { // Declined
                    $order_status = "failed";
                    WC()->mailer()->emails['WC_Email_Failed_Order']->trigger($num_pedido);
                } else if ($decoded->order->status == 5) {
                    $order_status = "waitingrec";
                } else if ($decoded->order->status == 6) {
                    $order_status = "waitingdocs";
                } else if ($decoded->order->status == 7) {
                    $order_status = "inreview";
                } else if ($decoded->order->status == 8) {
                    $order_status = "inantifrau";
                } else if ($decoded->order->status == 9) {
                    $order_status = "waitingpay";
                } else if ($decoded->order->status == 10) {
                    $order_status = "pixpayrev";
                } else if ($decoded->order->status == 12) {
                    $order_status = "expired";
                }

                if ($order_status != '') {
                    $order = wc_get_order($num_pedido);
                    $order->update_status($order_status);
                }
            }

            return;
        }
    }
}

add_action('init', 'wcppa_setcookie_control');
function wcppa_setcookie_control()
{
    if (!is_admin()) {
        $obj = WC_Admin_Settings::get_option('woocommerce_parcelow_settings');
        $secret_key_producao = (isset($obj["secret_key_producao"]) && $obj["secret_key_producao"] !== '') ? $obj["secret_key_producao"] : '';
        $client_id_producao = (isset($obj["client_id_producao"]) && $obj["client_id_producao"] !== '') ? $obj["client_id_producao"] : '';
        $parc_val_aprox = (isset($obj["parc_val_aprox"]) && $obj["parc_val_aprox"] !== '') ? $obj["parc_val_aprox"] : '';
        $host_producao = (isset($obj["host_producao"]) && $obj["host_producao"] !== '') ? $obj["host_producao"] : '';
        $host_sandbox = (isset($obj["host_sandbox"]) && $obj["host_sandbox"] !== '') ? $obj["host_sandbox"] : '';

        $ambiente = (isset($obj["ambiente"]) && $obj["ambiente"] !== '') ? $obj["ambiente"] : '';
        $client_id_sandbox = (isset($obj["client_id_sandbox"]) && $obj["client_id_sandbox"] !== '') ? $obj["client_id_sandbox"] : '';
        $secret_key_sandbox = (isset($obj["secret_key_sandbox"]) && $obj["secret_key_sandbox"] !== '') ? $obj["secret_key_sandbox"] : '';

        if ($ambiente == 0) { //sandbox
            $client_id = $client_id_sandbox;
            $secret_key = $secret_key_sandbox;
            $host_api = $host_sandbox;
        } else {
            $client_id = $client_id_producao;
            $secret_key = $secret_key_producao;
            $host_api = $host_producao;
        }
        //setcookie( 'WCPPA_OPT_ACC_TOK', '', time() - 43200); //1 mes
        //setcookie( 'WCPPA_OPT_ACC_TOK_AMBIENTE', '', time() - 43200); //1 mes

        if (isset($_COOKIE['WCPPA_OPT_ACC_TOK_AMBIENTE'])) {
            $ambiente_ant = $_COOKIE['WCPPA_OPT_ACC_TOK_AMBIENTE'];
            if ($ambiente_ant != $ambiente) {
                setcookie('WCPPA_OPT_ACC_TOK', '', time() - 43200); //1 mes
                setcookie('WCPPA_OPT_ACC_TOK_AMBIENTE', '', time() - 43200); //1 mes
                //echo "<script>alert('MUDOU AMBIENTE');</script>";
                echo "<script>location.reload();</script>";
            } else {
                //echo "<script>alert('MESMO AMBIENTE');</script>";
            }
        }

        if (!isset($_COOKIE['WCPPA_OPT_ACC_TOK'])) {
            $reqJson = array(
                'client_id' => $client_id,
                'client_secret' => $secret_key,
                'grant_type' => "client_credentials"
            );
            $payload = array(
                'method' => 'POST',
                'headers' => array(
                    'Content-Type' => "application/x-www-form-urlencoded",
                    'Accept' => "application/json",
                    'X-Requested-With' => "XMLHttpRequest"
                ),
                'body' =>  $reqJson,
                'timeout' => 90
            );
            $response = wp_remote_post($host_api . '/oauth/token', $payload);
            $body = json_decode(wp_remote_retrieve_body($response), true);
            setcookie('WCPPA_OPT_ACC_TOK', $body['access_token'], time() + 43200); //1 mes
            setcookie('WCPPA_OPT_ACC_TOK_AMBIENTE', $ambiente, time() + 43200); //1 mes
            //echo "<script>alert('GEROU NOVO COOKIE ACCESS TOKEN');</script>";
        } else {
            //echo "<script>alert('MESMO TOKEN');</script>";
        }
    }
}


add_action('wp_head', 'wcppa_getcookie_control');
function wcppa_getcookie_control()
{
    $alert = isset($_COOKIE['WCPPA_OPT_ACC_TOK']) ? $_COOKIE['WCPPA_OPT_ACC_TOK'] : 'not set';
}

function cfwc_create_custom_field()
{
    $args1 = array(
        'id' => 'custom_text_field_title_parcela',
        'label' => __('Quantidade máxima parcela(Parcelow)', 'cfwc'),
        'class' => 'cfwc-custom-field',
        'custom_attributes' => array('readonly' => 'readonly'),
        'type' => 'text',
        'desc_tip' => true,
        'description' => __('Quantidade máxima a ser dividido em Real Brasileiro.', 'ctwc'),
    );

    $args2 = array(
        'id' => 'custom_text_field_title_parcela_valor',
        'label' => __('Parcela máxima valor(Parcelow)', 'cfwc'),
        'class' => 'cfwc-custom-field',
        'custom_attributes' => array('readonly' => 'readonly'),
        'type' => 'text',
        'desc_tip' => true,
        'description' => __('Valor máximo da parcela em Real Brasileiro.', 'ctwc'),
    );

    $args3 = array(
        'id' => 'custom_text_field_title_parcela_time',
        'label' => __('Update time(Parcelow)', 'cfwc'),
        'class' => 'cfwc-custom-field',
        'custom_attributes' => array('readonly' => 'readonly'),
        'type' => 'text',
        'desc_tip' => true,
        'description' => __('Data hora da atualização da descrição da parcela', 'ctwc'),
    );

    $args4 = array(
        'id' => 'custom_text_field_title_parcela_dolar',
        'label' => __('Dollar(Parcelow)', 'cfwc'),
        'class' => 'cfwc-custom-field',
        'custom_attributes' => array('readonly' => 'readonly'),
        'type' => 'text',
        'desc_tip' => true,
        'description' => __('Dollar', 'ctwc'),
    );

    $args5 = array(
        'id' => 'custom_text_field_title_parcela_moeda',
        'label' => __('Moeda(Parcelow)', 'cfwc'),
        'class' => 'cfwc-custom-field',
        'custom_attributes' => array('readonly' => 'readonly'),
        'type' => 'text',
        'desc_tip' => true,
        'description' => __('Moeda atual', 'ctwc'),
    );

    $args6 = array(
        'id' => 'custom_text_field_title_parcela_valor_produto',
        'label' => __('Valor produto(Parcelow)', 'cfwc'),
        'class' => 'cfwc-custom-field',
        'custom_attributes' => array('readonly' => 'readonly'),
        'type' => 'text',
        'desc_tip' => true,
        'description' => __('Valor produto', 'ctwc'),
    );

    $args7 = array(
        'id' => 'custom_text_field_title_ted_valor_produto',
        'label' => __('TED (Parcelow)', 'cfwc'),
        'class' => 'cfwc-custom-field',
        'custom_attributes' => array('readonly' => 'readonly'),
        'type' => 'text',
        'desc_tip' => true,
        'description' => __('TED', 'ctwc'),
    );

    $args8 = array(
        'id' => 'custom_text_field_title_pix_valor_produto',
        'label' => __('PIX (Parcelow)', 'cfwc'),
        'class' => 'cfwc-custom-field',
        'custom_attributes' => array('readonly' => 'readonly'),
        'type' => 'text',
        'desc_tip' => true,
        'description' => __('PIX', 'ctwc'),
    );

    woocommerce_wp_text_input($args1);
    woocommerce_wp_text_input($args2);
    woocommerce_wp_text_input($args3);
    woocommerce_wp_text_input($args4);
    woocommerce_wp_text_input($args5);
    woocommerce_wp_text_input($args6);
    woocommerce_wp_text_input($args7);
    woocommerce_wp_text_input($args8);
}
add_action('woocommerce_product_options_general_product_data', 'cfwc_create_custom_field');

function cfwc_save_custom_field($post_id)
{
    $product = wc_get_product($post_id);
    //$parcela = isset( $_POST['custom_text_field_title_parcela'] ) ? $_POST['custom_text_field_title_parcela'] : '';
    $product->update_meta_data('custom_text_field_title_parcela_valor', sanitize_text_field('0.00'));
    $product->update_meta_data('custom_text_field_title_parcela', sanitize_text_field('0'));
    $product->update_meta_data('custom_text_field_title_parcela_time', sanitize_text_field(date('Y-m-d H:i:s')));
    $product->update_meta_data('custom_text_field_title_parcela_dolar', sanitize_text_field('0.00'));
    $product->update_meta_data('custom_text_field_title_parcela_moeda', sanitize_text_field(''));
    $product->update_meta_data('custom_text_field_title_parcela_valor_produto', sanitize_text_field('0.00'));
    $product->update_meta_data('custom_text_field_title_ted_valor_produto', sanitize_text_field('0.00'));
    $product->update_meta_data('custom_text_field_title_pix_valor_produto', sanitize_text_field('0.00'));

    $product->save();
}
add_action('woocommerce_process_product_meta', 'cfwc_save_custom_field');

/** Add Valor Aproximado ao lado de cada produto */
add_filter('woocommerce_get_price_html', 'add_approximately_price', 10, 2);
function add_approximately_price($price_html, $product)
{
    //setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf-8', 'portuguese'); 
    //date_default_timezone_set('America/Sao_Paulo');

    $moeda = get_option('woocommerce_currency');
    $custom_text_field_title_parcela = 0;
    $custom_text_field_title_parcela_valor = 0;
    $custom_text_field_title_parcela_time = 0;
    $custom_text_field_title_parcela_dolar = 0;
    $custom_text_field_title_parcela_moeda = '';
    $dolar = 0;
    $moeda2 = '';
    $em12x = 0;
    $in = 0;
    $prodvant = 0;
    $tedant = 0;
    $pixant = 0;
    $hmllegprice_pix = "";
    $hmllegprice_ted = "";

    foreach ($product->get_meta_data() as $object) {
        $object_array = array_values((array)$object);
        foreach ($object_array as $object_item) {
            if ('custom_text_field_title_parcela_valor' == $object_item['key']) {
                $custom_text_field_title_parcela_valor = $object_item['value'];
                $em12x = $custom_text_field_title_parcela_valor;
            }
            if ('custom_text_field_title_parcela_time' == $object_item['key']) {
                //echo strtotime('now'). " " . strtotime($object_item['value']) . "<br><br>"; 
                //echo date('Y-m-d H:i:s') . " - " . $object_item['value'] . "<br>";
                $strtotime = strtotime(date('Y-m-d H:i:s')) - strtotime($object_item['value']);
                $time = explode(":", date('H:i:s', $strtotime));
                $custom_text_field_title_parcela_time = 60 * $time[1] + $time[2];

                //echo "Seg: " . $custom_text_field_title_parcela_time . "<br><br>";
                //echo $object_item['value'] . "<br>";
                //
                //echo round(date('i',$strtotime));
                //echo "<br><br>";
                //break;
            }
            if ('custom_text_field_title_parcela' == $object_item['key']) {
                $custom_text_field_title_parcela = $object_item['value'];
                $in = $custom_text_field_title_parcela;
            }
            if ('custom_text_field_title_parcela_dolar' == $object_item['key']) {
                $custom_text_field_title_parcela_dolar = $object_item['value'];
                $dolar = $custom_text_field_title_parcela_dolar;
            }
            if ('custom_text_field_title_parcela_moeda' == $object_item['key']) {
                $custom_text_field_title_parcela_moeda = $object_item['value'];
                $moeda2 = $custom_text_field_title_parcela_moeda;
            }
            if ('custom_text_field_title_parcela_valor_produto' == $object_item['key']) {
                $prodvant = $object_item['value'];
            }
            if ('custom_text_field_title_ted_valor_produto' == $object_item['key']) {
                $tedant = $object_item['value'];
            }
            if ('custom_text_field_title_pix_valor_produto' == $object_item['key']) {
                $pixant = $object_item['value'];
            }
        }
    }

    $update_prods = 0;
    $unit_price = $product->get_price();
  
    if ($custom_text_field_title_parcela_time < 600 && $moeda2 == $moeda && $em12x > 0 && $prodvant ==  $unit_price) {
        if (!is_admin()) {
            //echo "SEMCACHE<br><br>";
            $lang = get_locale();

            $leg = "";

            if ($pixant > 0) {
                $hmllegprice_pix = "PIX - R$ " . number_format($pixant, 2, ",", ".") . ' cash only<br>';
                if ($lang == 'pt_BR') {
                    $hmllegprice_pix = "PIX - R$ " . number_format($pixant, 2, ",", ".") . ' à vista<br>';
                }
            }

            if ($tedant > 0) {
                $hmllegprice_ted = "<i class='fa-solid fa-money-bill-transfer'></i> TED R$ " . number_format($tedant, 2, ",", ".") . '<br>';
                if ($lang == 'pt_BR') {
                    $hmllegprice_ted = "<i class='fa-solid fa-money-bill-transfer'></i> TED R$ " . number_format($tedant, 2, ",", ".") . '<br>';
                }
            }

            if ($custom_text_field_title_parcela > 0) {
                $leg = "Or " . $custom_text_field_title_parcela . " payments of R$ " . number_format($custom_text_field_title_parcela_valor, 2, ",", ".") . '<br>';
                if ($lang == 'pt_BR') {
                    $leg = "Ou " . $custom_text_field_title_parcela . "x de R$ " . number_format($custom_text_field_title_parcela_valor, 2, ",", ".") . '<br>';
                }
            }
        }
    } else {
        $update_prods++;
        $obj = WC_Admin_Settings::get_option('woocommerce_parcelow_settings');
        $secret_key_producao = $obj["secret_key_producao"];
        $client_id_producao = $obj["client_id_producao"];
        $parc_val_aprox = $obj["parc_val_aprox"];
        $host_producao = $obj["host_producao"];
        $host_sandbox = $obj["host_sandbox"];
        
        $ambiente = $obj["ambiente"];
        $client_id_sandbox = $obj["client_id_sandbox"];
        $secret_key_sandbox = $obj["secret_key_sandbox"];

        if ($ambiente == 0) { //sandbox
            $client_id = $client_id_sandbox;
            $secret_key = $secret_key_sandbox;
            $host_api = $host_sandbox;
        } else {
            $client_id = $client_id_producao;
            $secret_key = $secret_key_producao;
            $host_api = $host_producao;
        }

        if (!is_admin()) {

            $count = 0;
            $em12x = 0;
            $in = 0;
            $leg = "";

            if ($parc_val_aprox == 0) {

                if (!isset($_COOKIE['WCPPA_OPT_ACC_TOK'])) {
                    $reqJson = array(
                        'client_id' => $client_id,
                        'client_secret' => $secret_key,
                        'grant_type' => "client_credentials"
                    );
                    $payload = array(
                        'method' => 'POST',
                        'headers' => array(
                            'Content-Type' => "application/x-www-form-urlencoded",
                            'Accept' => "application/json",
                            'X-Requested-With' => "XMLHttpRequest"
                        ),
                        'body' =>  $reqJson,
                        'timeout' => 90
                    );
                    $response = wp_remote_post($host_api . '/oauth/token', $payload);
                    $body = json_decode(wp_remote_retrieve_body($response), true);
                    $access_token = "Bearer " . $body['access_token'];
                } else {
                    $access_token = "Bearer " . $_COOKIE['WCPPA_OPT_ACC_TOK'];
                }

                $lang = get_locale();             


                if ('USD' ==  $moeda) {
                    //$aproximamente = $product->get_price() * $dolar;
                    $payload = array(
                        'method' => 'GET',
                        'headers' => array(
                            'Authorization' => $access_token,
                            'Content-Type' => "application/x-www-form-urlencoded",
                            'Accept' => "application/json"
                        ),
                        'timeout' => 90
                    );
                    $urlapi = $host_api . "/api/simulate?currency=USD&amount=" . $unit_price;
                    $response = wp_remote_get($urlapi, $payload);
                    $o = json_decode(wp_remote_retrieve_body($response), true);
                    if (isset($o["data"]["pix"]["amount"])) {
                        if ($o["data"]["pix"]["amount"] > 0) {
                            $pixant = $o["data"]["pix"]["amount"];
                            $hmllegprice_pix = "PIX - R$ " . number_format($o["data"]["pix"]["amount"], 2, ",", ".") . ' cash only<br>';
                            if ($lang == 'pt_BR') {
                                $hmllegprice_pix = "PIX - R$ " . number_format($o["data"]["pix"]["amount"], 2, ",", ".") . ' à vista<br>';
                            }
                        }
                    }

                    if (isset($o["data"]["ted"]["amount"])) {
                        if ($o["data"]["ted"]["amount"] > 0) {
                            $tedant = $o["data"]["ted"]["amount"];
                            $hmllegprice_ted = "<i class='fa-solid fa-money-bill-transfer'></i> TED R$ " . number_format($o["data"]["ted"]["amount"], 2, ",", ".") . '<br>';
                            if ($lang == 'pt_BR') {
                                $hmllegprice_ted = "<i class='fa-solid fa-money-bill-transfer'></i> TED R$ " . number_format($o["data"]["ted"]["amount"], 2, ",", ".") . '<br>';
                            }
                        }
                    }


                    if (isset($o["data"]["creditcard"]["installments"])) {
                        $parcelas = count($o["data"]["creditcard"]["installments"]);
                        $in = $parcelas;
                        $in2 = $parcelas - 1;
                        if (isset($o["data"]["creditcard"]["installments"][$in2]["monthly"])) {
                            if ($o["data"]["creditcard"]["installments"][$in2]["monthly"] !== null) {
                                $em12x = $o["data"]["creditcard"]["installments"][$in2]["monthly"];
                                if ($em12x > 0) {
                                    $leg = "Or " . $parcelas . " payments of R$ " . number_format($em12x, 2, ",", ".") . '<br>';
                                    if ($lang == 'pt_BR') {
                                        $leg = "Ou " . $parcelas . "x de R$ " . number_format($em12x, 2, ",", ".") . '<br>';
                                    }
                                }
                            }
                        }
                    }
                } else if ('BRL' ==  $moeda) {
                    //RECALCULA
                    $payload = array(
                        'method' => 'GET',
                        'headers' => array(
                            'Authorization' => $access_token,
                            'Content-Type' => "application/x-www-form-urlencoded",
                            'Accept' => "application/json"
                        ),
                        'timeout' => 90
                    );
                    //if($dolar > 0){
                    //$totp = $unit_price / $dolar;
                    $urlapi = $host_api . "/api/simulate?currency=BRL&amount=" . $unit_price;
                    $response = wp_remote_get($urlapi, $payload);
                    $o = json_decode(wp_remote_retrieve_body($response), true);

                    if (isset($o["data"]["pix"]["amount"])) {
                        if ($o["data"]["pix"]["amount"] > 0) {
                            $pixant = $o["data"]["pix"]["amount"];
                            $hmllegprice_pix = "PIX - R$ " . number_format($o["data"]["pix"]["amount"], 2, ",", ".") . ' cash only<br>';
                            if ($lang == 'pt_BR') {
                                $hmllegprice_pix = "PIX - R$ " . number_format($o["data"]["pix"]["amount"], 2, ",", ".") . ' à vista<br>';
                            }
                        }
                    }

                    if (isset($o["data"]["ted"]["amount"])) {
                        if ($o["data"]["ted"]["amount"] > 0) {
                            $tedant = $o["data"]["ted"]["amount"];
                            $hmllegprice_ted = "<i class='fa-solid fa-money-bill-transfer'></i> TED R$ " . number_format($o["data"]["ted"]["amount"], 2, ",", ".") . '<br>';
                            if ($lang == 'pt_BR') {
                                $hmllegprice_ted = "<i class='fa-solid fa-money-bill-transfer'></i> TED R$ " . number_format($o["data"]["ted"]["amount"], 2, ",", ".") . '<br>';
                            }
                        }
                    }

                    if (isset($o["data"]["creditcard"]["installments"])) {
                        $parcelas = count($o["data"]["creditcard"]["installments"]);
                        $in = $parcelas;
                        $in2 = $parcelas - 1;
                        if (isset($o["data"]["creditcard"]["installments"][$in2]["monthly"])) {
                            if ($o["data"]["creditcard"]["installments"][$in2]["monthly"] !== null) {
                                $em12x = $o["data"]["creditcard"]["installments"][$in2]["monthly"];
                                if ($em12x > 0) {
                                    $leg = "Or " . $parcelas . " payments of R$ " . number_format($em12x, 2, ",", ".") . '<br>';
                                    if ($lang == 'pt_BR') {
                                        $leg = "Ou " . $parcelas . "x de R$ " . number_format($em12x, 2, ",", ".") . '<br>';
                                    }
                                }
                            }
                        }
                    }
                    //}


                } else {
                    $payload = array(
                        'method' => 'GET',
                        'headers' => array(
                            'Authorization' => $access_token,
                            'Content-Type' => "application/x-www-form-urlencoded",
                            'Accept' => "application/json"
                        ),
                        'timeout' => 90
                    );
                    $urlapi = $host_api . "/api/simulate?currency=USD&amount=" . $unit_price;
                    $response = wp_remote_get($urlapi, $payload);
                    $o = json_decode(wp_remote_retrieve_body($response), true);

                    if (isset($o["data"]["pix"]["amount"])) {
                        if ($o["data"]["pix"]["amount"] > 0) {
                            $pixant = $o["data"]["pix"]["amount"];
                            $hmllegprice_pix = "PIX - R$ " . number_format($o["data"]["pix"]["amount"], 2, ",", ".") . ' cash only<br>';
                            if ($lang == 'pt_BR') {
                                $hmllegprice_pix = "PIX - R$ " . number_format($o["data"]["pix"]["amount"], 2, ",", ".") . ' à vista<br>';
                            }
                        }
                    }

                    if (isset($o["data"]["ted"]["amount"])) {
                        if ($o["data"]["ted"]["amount"] > 0) {
                            $tedant = $o["data"]["ted"]["amount"];
                            $hmllegprice_ted = "<i class='fa-solid fa-money-bill-transfer'></i> TED R$ " . number_format($o["data"]["ted"]["amount"], 2, ",", ".") . '<br>';
                            if ($lang == 'pt_BR') {
                                $hmllegprice_ted = "<i class='fa-solid fa-money-bill-transfer'></i> TED R$ " . number_format($o["data"]["ted"]["amount"], 2, ",", ".") . '<br>';
                            }
                        }
                    }

                    if (isset($o["data"]["creditcard"]["installments"])) {
                        $parcelas = count($o["data"]["creditcard"]["installments"]);
                        $in = $parcelas;
                        $in2 = $parcelas - 1;
                        if (isset($o["data"]["creditcard"]["installments"][$in2]["monthly"])) {
                            if ($o["data"]["creditcard"]["installments"][$in2]["monthly"] !== null) {
                                $em12x = $o["data"]["creditcard"]["installments"][$in2]["monthly"];
                                if ($em12x > 0) {
                                    $leg = "Or " . $parcelas . " payments of R$ " . number_format($em12x, 2, ",", ".") . '<br>';
                                    if ($lang == 'pt_BR') {
                                        $leg = "Ou " . $parcelas . "x de R$ " . number_format($em12x, 2, ",", ".") . '<br>';
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
    }

    if (!is_admin()) {
        if ($update_prods > 0) {
            $key_pills_1 = 'custom_text_field_title_parcela';
            $key_pills_2 = 'custom_text_field_title_parcela_valor';
            $key_pills_3 = 'custom_text_field_title_parcela_time';
            $key_pills_4 = 'custom_text_field_title_parcela_dolar';
            $key_pills_5 = 'custom_text_field_title_parcela_moeda';
            $key_pills_6 = 'custom_text_field_title_parcela_valor_produto';
            $key_pills_7 = 'custom_text_field_title_ted_valor_produto';
            $key_pills_8 = 'custom_text_field_title_pix_valor_produto';

            $product_pills1 = wc_get_product($product->get_id());
            $product_pills1->update_meta_data($key_pills_1, sanitize_text_field($in));
            $product_pills1->update_meta_data($key_pills_2, sanitize_text_field($em12x));
            $product_pills1->update_meta_data($key_pills_3, sanitize_text_field(date('Y-m-d H:i:s')));
            $product_pills1->update_meta_data($key_pills_4, sanitize_text_field($dolar));
            $product_pills1->update_meta_data($key_pills_5, sanitize_text_field($moeda));
            $product_pills1->update_meta_data($key_pills_6, sanitize_text_field($unit_price));
            $product_pills1->update_meta_data($key_pills_7, sanitize_text_field($tedant));
            $product_pills1->update_meta_data($key_pills_8, sanitize_text_field($pixant));


            $product_pills1->save(); // Sync and save to database
        }
            $price_html = '<span class="amount">' . wc_price($unit_price) . '</span><br><span style="color: #777;font-size:0.8em;">' . $hmllegprice_pix  . $leg . '</span>';
            if ($lang == 'pt_BR') {
                $price_html .= '<span style="color: #777;font-size:0.8em;">Com </span><img src="' . WCPPA_PARCELOW_GATEWAY_PLUGIN_URL . 'assets/imgs/parcelow.svg" style="width:80px;"><br>';
            }
            else{
                $price_html .= '<span style="color: #777;font-size:0.8em;">With </span><img src="' . WCPPA_PARCELOW_GATEWAY_PLUGIN_URL . 'assets/imgs/parcelow.svg" style="width:80px;"><br>';
            }
        
    }
    return  $price_html;
}


function filter_woocommerce_product_cross_sells_products_heading()
{
    $moeda = get_option('woocommerce_currency');
    $totalcart = WC()->cart->total;

    $custom_text_field_title_parcela = 0;
    $custom_text_field_title_parcela_valor = 0;
    $custom_text_field_title_parcela_time = 0;
    $custom_text_field_title_parcela_dolar = 0;
    $custom_text_field_title_parcela_moeda = '';
    $dolar = 0;
    $moeda2 = '';
    $em12x = 0;
    $in = 0;
    $prodvant = 0;
    $tedant = 0;
    $pixant = 0;
    $hmllegprice_pix = "";
    $hmllegprice_ted = "";
    $cotacao_dolar = "";
    $price_html = '';
    $update_prods = 0;

    $update_prods++;
    $obj = WC_Admin_Settings::get_option('woocommerce_parcelow_settings');
    $secret_key_producao = $obj["secret_key_producao"];
    $client_id_producao = $obj["client_id_producao"];
    $parc_val_aprox = $obj["parc_val_aprox"];
    $host_producao = $obj["host_producao"];
    $host_sandbox = $obj["host_sandbox"];

    $ambiente = $obj["ambiente"];
    $client_id_sandbox = $obj["client_id_sandbox"];
    $secret_key_sandbox = $obj["secret_key_sandbox"];

    if ($ambiente == 0) { //sandbox
        $client_id = $client_id_sandbox;
        $secret_key = $secret_key_sandbox;
        $host_api = $host_sandbox;
    } else {
        $client_id = $client_id_producao;
        $secret_key = $secret_key_producao;
        $host_api = $host_producao;
    }

    if (!is_admin()) {
        $count = 0;
        $em12x = 0;
        $in = 0;

        if ($parc_val_aprox == 0) {

            if (!isset($_COOKIE['WCPPA_OPT_ACC_TOK'])) {
                $reqJson = array(
                    'client_id' => $client_id,
                    'client_secret' => $secret_key,
                    'grant_type' => "client_credentials"
                );
                $payload = array(
                    'method' => 'POST',
                    'headers' => array(
                        'Content-Type' => "application/x-www-form-urlencoded",
                        'Accept' => "application/json",
                        'X-Requested-With' => "XMLHttpRequest"
                    ),
                    'body' =>  $reqJson,
                    'timeout' => 90
                );
                $response = wp_remote_post($host_api . '/oauth/token', $payload);
                $body = json_decode(wp_remote_retrieve_body($response), true);

                $access_token = "Bearer " . $body['access_token'];
            } else {
                $access_token = "Bearer " . $_COOKIE['WCPPA_OPT_ACC_TOK'];
            }

            $lang = get_locale();
            $leg = "";

            if ('USD' ==  $moeda) {
                $payload = array(
                    'method' => 'GET',
                    'headers' => array(
                        'Authorization' => $access_token,
                        'Content-Type' => "application/x-www-form-urlencoded",
                        'Accept' => "application/json"
                    ),
                    'timeout' => 90
                );
                $urlapi = $host_api . "/api/simulate?currency=USD&amount=" . $totalcart;
                $response = wp_remote_get($urlapi, $payload);
                $o = json_decode(wp_remote_retrieve_body($response), true);
                if(isset($o["data"]["dolar"])){
                    $cotacao_dolar = "<strong>Cotação do dólar: </strong>R$ ".$o["data"]["dolar"]."<br/>";
                }
                if (isset($o["data"]["pix"]["amount"])) {
                    if ($o["data"]["pix"]["amount"] > 0) {
                        $pixant = $o["data"]["pix"]["amount"];
                        $hmllegprice_pix = "PIX - R$ " . number_format($o["data"]["pix"]["amount"], 2, ",", ".") . ' cash only<br>';
                        if ($lang == 'pt_BR') {
                            $hmllegprice_pix = "PIX - R$ " . number_format($o["data"]["pix"]["amount"], 2, ",", ".") . ' à vista<br>';
                        }
                    }
                }

                if (isset($o["data"]["creditcard"]["installments"])) {
                    $parcelas = count($o["data"]["creditcard"]["installments"]);
                    $in = $parcelas;
                    $in2 = $parcelas - 1;
                    if (isset($o["data"]["creditcard"]["installments"][$in2]["monthly"])) {
                        if ($o["data"]["creditcard"]["installments"][$in2]["monthly"] !== null) {
                            $em12x = $o["data"]["creditcard"]["installments"][$in2]["monthly"];
                            if ($em12x > 0) {
                                $leg = "Or " . $parcelas . " payments of R$ " . number_format($em12x, 2, ",", ".") . '<br>';
                                if ($lang == 'pt_BR') {
                                    $leg = "Ou " . $parcelas . "x de R$ " . number_format($em12x, 2, ",", ".") . '<br>';
                                }
                            }
                        }
                    }
                    
                       $outrosparc = '<div class="modal fade" id="myModalParc">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header" style="padding-bottom:0px;">
                                    <h4 class="modal-title">Parcelow - Pague em reais</h4>
                                    <a type="button" class="close" data-bs-dismiss="modal"><span aria-hidden="true">&times;</span></a>
                                </div>
                                
                                <div class="modal-body">
                                    <p class="h5">'.$cotacao_dolar.'</p>
                                    <p class="h5 alert alert-success">Pagamento ' .$hmllegprice_pix.'</p>';
                                    
                                    $outrosparc .= '<p class="h5"> Parcelamento no cartão: </p>
                                    <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th class="small" class="small" style="width:20%;">Parcelas</th>
                                            <th class="small text-end">Valor </th>    
                                            <th class="small text-end">Valor Total </th>                   
                                        </tr>
                                    </thead>
                                    <tbody style="font-size:1.1em;">';
                                        for($i = 0; $i <= $in2; $i++){
                                            $outrosparc .=  "<tr><td style='padding-left:10px;'>".$o["data"]["creditcard"]["installments"][$i]["installment"] ." X </td><td class='text-end'>R$ ". number_format($o["data"]["creditcard"]["installments"][$i]["monthly"],2,',','.')."</td><td class='text-end'>R$ ". number_format($o["data"]["creditcard"]["installments"][$i]["total"],2,',','.')."</td>";
                                        }
                                        $outrosparc .= '</tbody>
                                    </table>
                                </div>
                                </div>
                            </div>
                        </div>';
                        echo $outrosparc;
                }
            } else if ('BRL' ==  $moeda) {

                //RECALCULA
                $payload = array(
                    'method' => 'GET',
                    'headers' => array(
                        'Authorization' => $access_token,
                        'Content-Type' => "application/x-www-form-urlencoded",
                        'Accept' => "application/json"
                    ),
                    'timeout' => 90
                );
                //if($dolar > 0){
                $urlapi = $host_api . "/api/simulate?currency=BRL&amount=" . $totalcart;
                $response = wp_remote_get($urlapi, $payload);
                $o = json_decode(wp_remote_retrieve_body($response), true);
                
                if(isset($o["data"]["dolar"])){
                    $cotacao_dolar = "<strong>Cotação do dólar: </strong>R$ ".$o["data"]["dolar"]."<br/>";
                }

                if (isset($o["data"]["pix"]["amount"])) {
                    if ($o["data"]["pix"]["amount"] > 0) {
                        $pixant = $o["data"]["pix"]["amount"];
                        $hmllegprice_pix = "PIX - R$ - R$ " . number_format($o["data"]["pix"]["amount"], 2, ",", ".") . ' cash only<br>';
                        if ($lang == 'pt_BR') {
                            $hmllegprice_pix = "PIX - R$ " . number_format($o["data"]["pix"]["amount"], 2, ",", ".") . ' à vista<br>';
                        }
                    }
                }

                if (isset($o["data"]["creditcard"]["installments"])) {
                    $parcelas = count($o["data"]["creditcard"]["installments"]);
                 
                    $in = $parcelas;
                    $in2 = $parcelas - 1;
                    if (isset($o["data"]["creditcard"]["installments"][$in2]["monthly"])) {
                        if ($o["data"]["creditcard"]["installments"][$in2]["monthly"] !== null) {
                            $em12x = $o["data"]["creditcard"]["installments"][$in2]["monthly"];
                            if ($em12x > 0) {
                                $leg = "Or " . $parcelas . " payments of R$ " . number_format($em12x, 2, ",", ".") . '<br>';
                                if ($lang == 'pt_BR') {
                                    $leg = "Ou " . $parcelas . "x de R$ " . number_format($em12x, 2, ",", ".") . '<br>';
                                }
                            }
                        }
                    }
                       $outrosparc = '<div class="modal fade" id="myModalParc">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header" style="padding-bottom:0px;">
                                    <h4 class="modal-title">Parcelow - Pague em reais</h4>
                                    <a type="button" class="close" data-bs-dismiss="modal"><span aria-hidden="true">&times;</span></a>
                                </div>
                                
                                <div class="modal-body">
                                     <p class="h5">'.$cotacao_dolar.'</p>
                                     <p class="h5 alert alert-success">Pagamento ' .$hmllegprice_pix.'</p>';
                                    
                                    $outrosparc .= '<p class="h5"> Parcelamento no cartão: </p>
                                    <table class="table table-striped">
                                    <thead>
                                        <tr>
                                           <th class="small" class="small" style="width:20%;">Parcelas</th>
                                            <th class="small text-end">Valor </th>    
                                            <th class="small text-end">Valor Total </th>                    
                                        </tr>
                                    </thead>
                                    <tbody style="font-size:1.1em;">';
                                        for($i = 0; $i <= $in2; $i++){
                                            $outrosparc .=  "<tr><td style='padding-left:10px;'>".$o["data"]["creditcard"]["installments"][$i]["installment"] ." X </td><td class='text-end'>R$ ". number_format($o["data"]["creditcard"]["installments"][$i]["monthly"],2,',','.')."</td><td class='text-end'>R$ ". number_format($o["data"]["creditcard"]["installments"][$i]["total"],2,',','.')."</td>";
                                        }
                                        $outrosparc .= '</tbody>
                                    </table>
                                </div>
                                </div>
                            </div>
                        </div>';
                        echo $outrosparc;
                }
                //}

            } else {
                $payload = array(
                    'method' => 'GET',
                    'headers' => array(
                        'Authorization' => $access_token,
                        'Content-Type' => "application/x-www-form-urlencoded",
                        'Accept' => "application/json"
                    ),
                    'timeout' => 90
                );
                $urlapi = $host_api . "/api/simulate?currency=USD&amount=" . $totalcart;
                $response = wp_remote_get($urlapi, $payload);
                $o = json_decode(wp_remote_retrieve_body($response), true);
                
                if(isset($o["data"]["dolar"])){
                     $cotacao_dolar = "<strong>Cotação do dólar: </strong>R$ ".$o["data"]["dolar"]."<br/>";
                }

                if (isset($o["data"]["pix"]["amount"])) {
                    if ($o["data"]["pix"]["amount"] > 0) {
                        $pixant = $o["data"]["pix"]["amount"];
                        $hmllegprice_pix = "PIX - R$ " . number_format($o["data"]["pix"]["amount"], 2, ",", ".") . ' cash only<br>';
                        if ($lang == 'pt_BR') {
                            $hmllegprice_pix = "PIX - R$ " . number_format($o["data"]["pix"]["amount"], 2, ",", ".") . ' à vista<br>';
                        }
                    }
                }

                if (isset($o["data"]["creditcard"]["installments"])) {
                    $parcelas = count($o["data"]["creditcard"]["installments"]);
                    $in = $parcelas;
                    $in2 = $parcelas - 1;
                    if (isset($o["data"]["creditcard"]["installments"][$in2]["monthly"])) {
                        if ($o["data"]["creditcard"]["installments"][$in2]["monthly"] !== null) {
                            $em12x = $o["data"]["creditcard"]["installments"][$in2]["monthly"];
                            if ($em12x > 0) {
                                $leg = "Or " . $parcelas . " payments of R$ " . number_format($em12x, 2, ",", ".") . '<br>';
                                if ($lang == 'pt_BR') {
                                    $leg = "Ou " . $parcelas . "x de R$ " . number_format($em12x, 2, ",", ".") . '<br>';
                                }
                            }
                        }
                    }
                    
                        $outrosparc = '<div class="modal fade" id="myModalParc">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header" style="padding-bottom:0px;">
                                    <h4 class="modal-title">Parcelow - Pague em reais</h4><br/>
                                    <a type="button" class="close" data-bs-dismiss="modal"><span aria-hidden="true">&times;</span></a>
                                </div>
                                
                                <div class="modal-body">
                                     <p class="h5">'.$cotacao_dolar.'</p>
                                    <p class="h5 alert alert-success">Pagamento ' .$hmllegprice_pix.'</p>';
                                    
                                    $outrosparc .= '<p class="h5"> Parcelamento no cartão: </p>
                                    <table class="table table-striped">
                                    <thead>
                                        <tr>
                                           <th class="small" class="small" style="width:20%;">Parcelas</th>
                                            <th class="small text-end">Valor </th>    
                                            <th class="small text-end">Valor Total </th>                   
                                        </tr>
                                    </thead>
                                    <tbody style="font-size:1.1em;">';
                                        for($i = 0; $i <= $in2; $i++){
                                            $outrosparc .=  "<tr><td style='padding-left:10px;'>".$o["data"]["creditcard"]["installments"][$i]["installment"] ." X </td><td class='text-end'>R$ ". number_format($o["data"]["creditcard"]["installments"][$i]["monthly"],2,',','.')."</td><td class='text-end'>R$ ". number_format($o["data"]["creditcard"]["installments"][$i]["total"],2,',','.')."</td>";
                                        }
                                        $outrosparc .= '</tbody>
                                    </table>
                                </div>
                                </div>
                            </div>
                        </div>';
                        echo $outrosparc;
                    
                }
            }
            
            $price_html .= '<strong style="line-height: 172%;">À vista ou parcelado. <span style="color:#0AA3EB;">Parcelow</span> é sua melhor escolha, veja a simulação abaixo:</strong><div class="pgto_parcelow">' .$cotacao_dolar . $hmllegprice_pix . $leg;
            if ($lang == 'pt_BR') {
                $price_html .= '<span style="color: #777;font-size:0.8em;">Com </span><img src="' . WCPPA_PARCELOW_GATEWAY_PLUGIN_URL . 'assets/imgs/parcelow.svg" style="width:110px;"><br>';
            }
            else{
                $price_html .= '<span style="color: #777;font-size:0.8em;">With </span><img src="' . WCPPA_PARCELOW_GATEWAY_PLUGIN_URL . 'assets/imgs/parcelow.svg" style="width:110px;"><br>';
            }
            $price_html .= '<a href="#myModalParc" data-bs-toggle="modal" class="modalparcelas text-decoration-none text-end"> Ver parcelas</a></div><br/>';
            $price_html .= '<img src="' . WCPPA_PARCELOW_GATEWAY_PLUGIN_URL . 'assets/imgs/compra_segura.png" style="width:246px; display: block;margin-left: auto; margin-right: auto;"><br>';
        }
        else{
            $price_html = '<img src="' . WCPPA_PARCELOW_GATEWAY_PLUGIN_URL . 'assets/imgs/compra_segura.png" style="width:246px; display: block;margin-left: auto; margin-right: auto;"><br>';
        }
    }
    echo  $price_html;
}

add_filter('woocommerce_proceed_to_checkout', 'filter_woocommerce_product_cross_sells_products_heading');
add_filter('woocommerce_checkout_terms_and_conditions', 'filter_woocommerce_product_cross_sells_products_heading');
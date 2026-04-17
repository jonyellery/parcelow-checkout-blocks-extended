<?php
/**
 * Parcelow Blocks Support for WooCommerce Checkout Blocks
 *
 * @package WCPPA\Parcelow\Blocks
 */

defined('ABSPATH') || exit;

use Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType;

if (!class_exists('Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType')) {
    return;
}

final class WCPPA_Parcelow_Blocks_Support extends AbstractPaymentMethodType {
    protected $name = 'parcelow';

    public function initialize() {
        error_log('[PARCELOW]initialize() called, name: ' . $this->name);
        $settings = get_option('woocommerce_parcelow_settings', array());
        $this->settings = is_array($settings) ? $settings : array();
        error_log('[PARCELOW]initialize() settings: ' . print_r($this->settings, true));
    }

    public function is_available() {
        error_log('[PARCELOW]is_available() called for: ' . $this->name);
        return true;
    }

    public function is_active() {
        error_log('[PARCELOW]is_active() called for: ' . $this->name);
        return $this->is_available();
    }

    public function canMakePayment() {
        error_log('[PARCELOW]canMakePayment() called for: ' . $this->name);
        if (!$this->is_available()) {
            error_log('[PARCELOW] NOT available!');
            return false;
        }
        error_log('[PARCELOW] CAN make payment!');
        return true;
    }

    public function get_payment_method_script_handles() {
        error_log('[PARCELOW] get_payment_method_script_handles() chamado');
        
        wp_register_script(
            'wc-parcelow-blocks-integration',
            PARCELOW_PLUGIN_URL . 'assets/js/parcelow-blocks.js',
            array('wc-blocks-registry', 'wp-hooks', 'wp-element', 'wp-i18n'),
            PARCELOW_VERSION,
            true
        );

        $title = !empty($this->settings['metodo_pagto_parcelow']) 
            ? $this->settings['metodo_pagto_parcelow'] 
            : 'Parcelow';

        wp_localize_script(
            'wc-parcelow-blocks-integration',
            'parcelowBlocksConfig',
            array(
                'ajaxUrl' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('parcelow_blocks_nonce'),
                'title' => $title,
                'supports' => array('products', 'credit_card'),
            )
        );

        error_log('[PARCELOW] Script registrado: wc-parcelow-blocks-integration');
        return array('wc-parcelow-blocks-integration');
    }

    public function get_payment_method_data() {
        error_log('[PARCELOW] get_payment_method_data() chamado');
        
        $title = !empty($this->settings['metodo_pagto_parcelow']) 
            ? $this->settings['metodo_pagto_parcelow'] 
            : 'Parcelow';
        
        $data = array(
            'id' => 'parcelow',
            'title' => $title,
            'description' => !empty($this->settings['method_description']) 
                ? $this->settings['method_description'] 
                : 'Pagamento via Parcelow com cartão de crédito',
            'supports' => array('products', 'credit_card'),
            'placeholder' => $title,
            'ariaLabel' => $title . ' Payment',
            'showIcon' => true,
            'icon' => PARCELOW_PLUGIN_URL . 'assets/imgs/card.png',
            'translations' => array(
                'placeholder' => $title,
            ),
        );
        
        error_log('[PARCELOW] Payment data: ' . print_r($data, true));
        return $data;
    }
}
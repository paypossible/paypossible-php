<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * E-commerce platform the application came from.
 *
 * - `bigcommerce`: BigCommerce
 * - `magento2`: Magento 2
 * - `shopify`: Shopify
 * - `snipcart`: SnipCart
 * - `woocommerce`: WooCommerce
 */
enum LeadChannel: string
{
    /** BigCommerce */
    case Bigcommerce = 'bigcommerce';

    /** Magento 2 */
    case Magento2 = 'magento2';

    /** Shopify */
    case Shopify = 'shopify';

    /** SnipCart */
    case Snipcart = 'snipcart';

    /** WooCommerce */
    case Woocommerce = 'woocommerce';
}

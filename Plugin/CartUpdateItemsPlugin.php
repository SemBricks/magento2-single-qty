<?php
/**
 * Copyright (c) SemBricks (https://sembricks.com)
 * See LICENSE for license details.
 */
declare(strict_types=1);

namespace Sembricks\SingleQty\Plugin;

use Magento\Checkout\Model\Cart;
use Sembricks\SingleQty\Model\Config;

/**
 * Cart page "Update Shopping Cart": every line stays at qty 1 (qty 0 keeps meaning "remove").
 */
class CartUpdateItemsPlugin
{
    /**
     * @var Config
     */
    private $config;

    /**
     * @param Config $config
     */
    public function __construct(Config $config)
    {
        $this->config = $config;
    }

    /**
     * Force every positive quantity to 1.
     *
     * @param Cart $subject
     * @param array $data
     * @return array
     */
    public function beforeUpdateItems(Cart $subject, $data): array
    {
        if (!is_array($data) || !$this->config->isEnabled($subject->getQuote()->getStoreId())) {
            return [$data];
        }
        foreach ($data as $itemId => $itemInfo) {
            if (is_array($itemInfo) && isset($itemInfo['qty']) && (float)$itemInfo['qty'] > 0) {
                $data[$itemId]['qty'] = 1;
            }
        }
        return [$data];
    }
}

<?php
/**
 * Copyright (c) SemBricks (https://sembricks.com)
 * See LICENSE for license details.
 */
declare(strict_types=1);

namespace Sembricks\SingleQty\Plugin;

use Magento\Checkout\Model\Sidebar;
use Sembricks\SingleQty\Model\Config;

/**
 * Minicart quantity update: always 1 (qty 0 keeps meaning "remove").
 */
class SidebarUpdatePlugin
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
     * Force a positive quantity to 1.
     *
     * @param Sidebar $subject
     * @param int $itemId
     * @param int|float|string $itemQty
     * @return array
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function beforeUpdateQuoteItem(Sidebar $subject, $itemId, $itemQty): array
    {
        if ($this->config->isEnabled() && (float)$itemQty > 0) {
            $itemQty = 1;
        }
        return [$itemId, $itemQty];
    }
}

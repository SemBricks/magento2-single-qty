<?php
/**
 * Copyright (c) SemBricks (https://sembricks.com)
 * See LICENSE for license details.
 */
declare(strict_types=1);

namespace Sembricks\SingleQty\ViewModel;

use Magento\Framework\View\Element\Block\ArgumentInterface;
use Sembricks\SingleQty\Model\Config;

/**
 * Gives the add-to-cart template access to the module switch.
 */
class SingleQty implements ArgumentInterface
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
     * Is single quantity mode active for the current store view?
     *
     * @return bool
     */
    public function isEnabled(): bool
    {
        return $this->config->isEnabled();
    }
}

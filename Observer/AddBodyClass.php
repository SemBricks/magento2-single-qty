<?php
/**
 * Copyright (c) SemBricks (https://sembricks.com)
 * See LICENSE for license details.
 */
declare(strict_types=1);

namespace Sembricks\SingleQty\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\View\Page\Config as PageConfig;
use Sembricks\SingleQty\Model\Config;

/**
 * Adds the "sembricks-single-qty" body class when the module is enabled; the stylesheet only acts on that class.
 */
class AddBodyClass implements ObserverInterface
{
    public const BODY_CLASS = 'sembricks-single-qty';

    /**
     * @var Config
     */
    private $config;

    /**
     * @var PageConfig
     */
    private $pageConfig;

    /**
     * @param Config $config
     * @param PageConfig $pageConfig
     */
    public function __construct(Config $config, PageConfig $pageConfig)
    {
        $this->config = $config;
        $this->pageConfig = $pageConfig;
    }

    /**
     * @inheritDoc
     */
    public function execute(Observer $observer)
    {
        if ($this->config->isEnabled()) {
            $this->pageConfig->addBodyClass(self::BODY_CLASS);
        }
    }
}

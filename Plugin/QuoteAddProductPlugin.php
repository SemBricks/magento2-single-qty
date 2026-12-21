<?php
/**
 * Copyright (c) SemBricks (https://sembricks.com)
 * See LICENSE for license details.
 */
declare(strict_types=1);

namespace Sembricks\SingleQty\Plugin;

use Magento\Catalog\Model\Product;
use Magento\Framework\DataObject;
use Magento\Quote\Model\Quote;
use Magento\Quote\Model\Quote\Item;
use Sembricks\SingleQty\Model\Config;

/**
 * Every product goes into the storefront cart with qty 1, and adding it again keeps it at 1.
 * Grouped products are left alone: their request carries one qty per child product.
 */
class QuoteAddProductPlugin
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
     * Force the requested quantity to 1.
     *
     * @param Quote $subject
     * @param Product $product
     * @param null|float|DataObject $request
     * @param null|string $processMode
     * @return array
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function beforeAddProduct(Quote $subject, $product, $request = null, $processMode = null): array
    {
        if (!$this->appliesTo($subject, $product)) {
            return [$product, $request, $processMode];
        }
        if ($request instanceof DataObject) {
            $request->setQty(1);
        } else {
            $request = 1;
        }
        return [$product, $request, $processMode];
    }

    /**
     * Adding a product that is already in the cart adds up the quantities; bring it back to 1.
     *
     * @param Quote $subject
     * @param Item|string $result
     * @param Product $product
     * @return Item|string
     */
    public function afterAddProduct(Quote $subject, $result, $product = null)
    {
        if ($result instanceof Item && $this->appliesTo($subject, $product) && (float)$result->getQty() > 1) {
            $result->setQty(1);
        }
        return $result;
    }

    /**
     * Should single quantity mode apply to this product in this quote?
     *
     * @param Quote $quote
     * @param mixed $product
     * @return bool
     */
    private function appliesTo(Quote $quote, $product): bool
    {
        if ($product instanceof Product && $product->getTypeId() === 'grouped') {
            return false;
        }
        return $this->config->isEnabled($quote->getStoreId());
    }
}

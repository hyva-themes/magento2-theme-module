<?php
/**
 * Hyvä Themes - https://hyva.io
 * Copyright © Hyvä Themes. All rights reserved.
 * See COPYING.txt for license details.
 */

declare(strict_types=1);

namespace Hyva\Theme\ViewModel;

use Hyva\Theme\Model\SocialShare\ShareDataInterface;
use Magento\Catalog\Block\Product\ImageFactory;
use Magento\Catalog\Model\Product;
use Magento\Framework\View\Element\Block\ArgumentInterface;

/**
 * The current product for a share menu on product pages: its url without category, name and large image.
 */
class ProductShareData implements ShareDataInterface, ArgumentInterface
{
    private readonly CurrentProduct $currentProduct;

    private readonly ImageFactory $imageFactory;

    public function __construct(CurrentProduct $currentProduct, ImageFactory $imageFactory)
    {
        $this->currentProduct = $currentProduct;
        $this->imageFactory = $imageFactory;
    }

    public function getShareUrl(): string
    {
        $product = $this->getProduct();
        return $product ? (string) $product->getUrlModel()->getUrl($product, ['_ignore_category' => true]) : '';
    }

    public function getShareTitle(): string
    {
        return (string) $this->getProduct()?->getName();
    }

    public function getShareImage(): string
    {
        $product = $this->getProduct();
        return $product ? (string) $this->imageFactory->create($product, 'product_page_image_large')->getImageUrl() : '';
    }

    private function getProduct(): ?Product
    {
        if (!$this->currentProduct->exists()) {
            return null;
        }
        $product = $this->currentProduct->get();
        return $product instanceof Product && $product->getId() ? $product : null;
    }
}

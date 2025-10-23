<?php
/**
 * @category    M2Commerce Enterprise
 * @package     M2Commerce_Outofstocklast
 * @copyright   Copyright (c) 2025 M2Commerce Enterprise
 * @author      dawoodgondaldev@gmail.com
 */

declare(strict_types=1);

namespace M2Commerce\OutOfStockAtLast\Plugin\Model\ResourceModel\Product\Collection;

use M2Commerce\OutOfStockAtLast\Model\Elasticsearch\Flag;
use Magento\Catalog\Model\ResourceModel\Product\Collection\ProductLimitation;

class ProductLimitationPlugin
{
    /**
     * @var Flag
     */
    private $flag;

    /**
     * @param Flag $flag
     * @noinspection PhpUnused
     */
    public function __construct(Flag $flag)
    {
        $this->flag = $flag;
    }

    /**
     * Ignore using price indexing @see Issue#10
     *
     * @param ProductLimitation $subject
     * @param bool $result
     * @return bool
     *
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function afterIsUsingPriceIndex(ProductLimitation $subject, bool $result): bool
    {
        if ($this->flag->isApplied()) {
            $result = false;
        }

        return $result;
    }
}

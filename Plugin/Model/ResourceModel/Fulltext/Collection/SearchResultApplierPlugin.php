<?php
/**
 * @category    M2Commerce Enterprise
 * @package     M2Commerce_Outofstocklast
 * @copyright   Copyright (c) 2025 M2Commerce Enterprise
 * @author      dawoodgondaldev@gmail.com
 */

declare(strict_types=1);

namespace M2Commerce\OutOfStockAtLast\Plugin\Model\ResourceModel\Fulltext\Collection;

use M2Commerce\OutOfStockAtLast\Model\Elasticsearch\Flag;
use Magento\Elasticsearch\Model\ResourceModel\Fulltext\Collection\SearchResultApplier;

class SearchResultApplierPlugin
{
    /**
     * @var Flag
     */
    private $flag;

    /**
     * @param Flag $flag
     */
    public function __construct(Flag $flag)
    {
        $this->flag = $flag;
    }

    /**
     * Mark start and stop for flag
     *
     * @param SearchResultApplier $subject
     * @param callable $proceed
     * @return void
     *
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function aroundApply(SearchResultApplier $subject, callable $proceed): void
    {
        $this->flag->apply();
        $proceed();
        $this->flag->stop();
    }
}

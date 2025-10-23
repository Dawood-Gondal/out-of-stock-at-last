<?php
/**
 * @category    M2Commerce Enterprise
 * @package     M2Commerce_Outofstocklast
 * @copyright   Copyright (c) 2025 M2Commerce Enterprise
 * @author      dawoodgondaldev@gmail.com
 */

declare(strict_types=1);

namespace M2Commerce\OutOfStockAtLast\Model\Elasticsearch;

class Flag
{
    /**
     * @var bool
     */
    private $isApplied = false;

    /**
     * Apply flag
     *
     * @return void
     */
    public function apply()
    {
        $this->isApplied = true;
    }

    /**
     * Stop applying flag
     *
     * @return void
     */
    public function stop()
    {
        $this->isApplied = false;
    }

    /**
     * Determine flag
     *
     * @return bool
     */
    public function isApplied(): bool
    {
        return $this->isApplied;
    }
}

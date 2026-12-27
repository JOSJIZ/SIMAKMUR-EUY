<?php

use App\Libraries\HarvestQuantityValidator;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class HarvestQuantityValidatorTest extends CIUnitTestCase
{
    public function testAllowsSalesThatExactlyMatchHarvest(): void
    {
        $this->assertFalse(HarvestQuantityValidator::exceedsHarvest('0.2', '0.1', '0.3'));
    }

    public function testRejectsCumulativeSalesAboveHarvest(): void
    {
        $this->assertTrue(HarvestQuantityValidator::exceedsHarvest('0.21', '0.1', '0.3'));
    }

    public function testComparesLargeAndHighPrecisionQuantitiesWithoutFloatRounding(): void
    {
        $this->assertTrue(HarvestQuantityValidator::exceedsHarvest(
            '1000000000000000000.000000000000000001',
            '0',
            '1000000000000000000.000000000000000000'
        ));
    }
}

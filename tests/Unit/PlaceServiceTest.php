<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\PlaceService;
use PHPUnit\Framework\TestCase;

class PlaceServiceTest extends TestCase
{
    public function test_feature_sync_data_is_prepared_correctly(): void
    {
        $service = new PlaceService;

        $result = $service->prepareFeatureSyncData([1, 3, 5]);

        $this->assertSame([
            1 => ['is_available' => true],
            3 => ['is_available' => true],
            5 => ['is_available' => true],
        ], $result);
    }

    public function test_empty_feature_ids_return_empty_array(): void
    {
        $service = new PlaceService;

        $result = $service->prepareFeatureSyncData([]);

        $this->assertSame([], $result);
    }

    public function test_feature_sync_data_contains_only_availability_flag(): void
    {
        $service = new PlaceService;

        $result = $service->prepareFeatureSyncData([2]);

        $this->assertArrayHasKey(2, $result);
        $this->assertTrue($result[2]['is_available']);
        $this->assertCount(1, $result[2]);
    }
}

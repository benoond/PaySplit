<?php

namespace Tests\Unit;

use App\Models\SplitRule;
use App\Services\SplitAllocationService;
use PHPUnit\Framework\TestCase;

class SplitAllocationServiceTest extends TestCase
{
    public function test_it_allocates_salary_according_to_priority(): void
    {
        $service = new SplitAllocationService();

        $salary = 10000000; // ₦100,000 in kobo.

        $rules = collect([
            new SplitRule([
                'id' => 1,
                'rule_type' => 'fixed',
                'value' => 2000000,
                'priority' => 1,
                'status' => 'active',
                'created_at' => now(),
            ]),
            new SplitRule([
                'id' => 2,
                'rule_type' => 'percentage',
                'value' => 3000,
                'priority' => 2,
                'status' => 'active',
                'created_at' => now(),
            ]),
            new SplitRule([
                'id' => 3,
                'rule_type' => 'fixed',
                'value' => 6000000,
                'priority' => 3,
                'status' => 'active',
                'created_at' => now(),
            ]),
        ]);

        $result = $service->calculate($salary, $rules);

        $this->assertSame(5000000, $result['allocated_amount']);
        $this->assertSame(5000000, $result['remaining_amount']);

        $this->assertSame(2000000, $result['items'][0]['allocated_amount']);
        $this->assertSame(3000000, $result['items'][1]['allocated_amount']);
        $this->assertSame(0, $result['items'][2]['allocated_amount']);

        $this->assertSame('allocated', $result['items'][0]['status']);
        $this->assertSame('allocated', $result['items'][1]['status']);
        $this->assertSame('skipped', $result['items'][2]['status']);
    }

    public function test_inactive_rules_are_not_processed(): void
    {
        $service = new SplitAllocationService();

        $rules = collect([
            new SplitRule([
                'id' => 1,
                'rule_type' => 'fixed',
                'value' => 2000000,
                'priority' => 1,
                'status' => 'inactive',
                'created_at' => now(),
            ]),
        ]);

        $result = $service->calculate(10000000, $rules);

        $this->assertSame(0, $result['allocated_amount']);
        $this->assertSame(10000000, $result['remaining_amount']);
        $this->assertCount(0, $result['items']);
    }

    public function test_it_rejects_zero_salary(): void
    {
        $service = new SplitAllocationService();

        $this->expectException(\InvalidArgumentException::class);

        $service->calculate(0, []);
    }
}

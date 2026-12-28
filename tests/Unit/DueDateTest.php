<?php

namespace Tests\Unit;

use App\Services\DueDate;
use PHPUnit\Framework\TestCase;

class DueDateTest extends TestCase
{
    public function test_month_end_does_not_overflow(): void
    {
        $this->assertSame('2027-02-28', DueDate::next('2027-01-31', 1, 'months'));
    }

    public function test_leap_day_plus_a_year(): void
    {
        $this->assertSame('2029-02-28', DueDate::next('2028-02-29', 12, 'months'));
    }

    public function test_days_and_weeks(): void
    {
        $this->assertSame('2027-01-02', DueDate::next('2026-12-28', 5, 'days'));
        $this->assertSame('2027-01-11', DueDate::next('2026-12-28', 2, 'weeks'));
    }

    public function test_status_boundaries(): void
    {
        $this->assertSame('overdue', DueDate::status('2026-12-27', '2026-12-28'));
        $this->assertSame('due_soon', DueDate::status('2026-12-28', '2026-12-28'));
        $this->assertSame('due_soon', DueDate::status('2027-01-04', '2026-12-28'));
        $this->assertSame('upcoming', DueDate::status('2027-01-05', '2026-12-28'));
    }
}

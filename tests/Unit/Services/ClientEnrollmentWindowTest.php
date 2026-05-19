<?php

namespace Tests\Unit\Services;

use App\Models\User;
use App\Services\ClientEnrollmentWindow;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ClientEnrollmentWindowTest extends TestCase
{
    public function test_no_window_configured_allows_submission(): void
    {
        $client = User::factory()->make([
            'role' => 'client',
            'enrollment_opens_on' => null,
            'enrollment_closes_on' => null,
        ]);

        $window = ClientEnrollmentWindow::forClient($client);

        $this->assertFalse($window->configured);
        $this->assertTrue($window->allowsEmployeeSubmission());
    }

    public function test_mid_window_allows_submission(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-05-10'));

        $client = User::factory()->make([
            'role' => 'client',
            'enrollment_opens_on' => '2026-05-01',
            'enrollment_closes_on' => '2026-05-20',
        ]);

        $window = ClientEnrollmentWindow::forClient($client);

        $this->assertTrue($window->configured);
        $this->assertSame('open', $window->phase);
        $this->assertTrue($window->allowsEmployeeSubmission());

        Carbon::setTestNow();
    }

    public function test_after_close_blocks_submission(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-06-01'));

        $client = User::factory()->make([
            'role' => 'client',
            'enrollment_opens_on' => '2026-05-01',
            'enrollment_closes_on' => '2026-05-20',
        ]);

        $window = ClientEnrollmentWindow::forClient($client);

        $this->assertSame('after', $window->phase);
        $this->assertFalse($window->allowsEmployeeSubmission());

        Carbon::setTestNow();
    }
}

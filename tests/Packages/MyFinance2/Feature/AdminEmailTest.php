<?php

declare(strict_types=1);

namespace Tests\Packages\MyFinance2\Feature;

use ovidiuro\myfinance2\App\Services\FinanceApiOutageNotifier;
use Tests\Packages\MyFinance2\MyFinance2TestCase;

/**
 * This app points MyFinance2's admin address (config/myfinance2.php: admin_email_to) at its own admin emails'
 * address, mail.from.address (the daily log digest's recipient), so the package's Yahoo Finance outage email goes
 * there unless an address of its own is set. The package's recipient order is tested in the package. Reads config
 * only.
 */
class AdminEmailTest extends MyFinance2TestCase
{
    public function test_the_admin_address_is_the_daily_log_digests_unless_set_on_its_own(): void
    {
        if (!empty(env('MYFINANCE2_ADMIN_EMAIL_TO'))) {
            $this->markTestSkipped('MYFINANCE2_ADMIN_EMAIL_TO is set: the admin address is that one.');
        }

        $this->assertNotEmpty(config('mail.from.address'));
        $this->assertSame(config('mail.from.address'), config('myfinance2.admin_email_to'));
    }

    public function test_the_outage_email_falls_back_to_the_admin_address(): void
    {
        config([
            'myfinance2.alerts.finance_api_outage.email_to' => null,
            'myfinance2.alerts.email_to'                    => null,
        ]);

        $this->assertSame(config('myfinance2.admin_email_to'), FinanceApiOutageNotifier::recipient());
    }
}

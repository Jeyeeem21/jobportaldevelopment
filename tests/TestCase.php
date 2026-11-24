<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        if (getenv('PORTAL_AUDIT_EXPORT')) {
            app(\Illuminate\Foundation\Vite::class)->useHotFile(storage_path('app/audit-preview/unused-hot-file'));
        }
    }
}

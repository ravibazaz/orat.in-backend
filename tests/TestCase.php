<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();

        // Tests use the local database inside rolled-back transactions.
        // Never let them run against a remote (e.g. live) database.
        $host = (string) config('database.connections.' . config('database.default') . '.host');
        if (!in_array($host, ['127.0.0.1', 'localhost', '::1'], true)) {
            $this->markTestSkipped("Refusing to run tests against non-local database host [$host].");
        }
    }
}

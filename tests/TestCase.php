<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('db:wipe', ['--force' => true]);
        $this->artisan('migrate', ['--seed' => true, '--force' => true]);
    }
}

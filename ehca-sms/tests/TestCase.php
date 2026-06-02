<?php

namespace Tests;

use Database\Factories\DepartmentFactory;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        
        // Reset factory sequences to ensure uniqueness across tests
        DepartmentFactory::resetSequence();
    }
}

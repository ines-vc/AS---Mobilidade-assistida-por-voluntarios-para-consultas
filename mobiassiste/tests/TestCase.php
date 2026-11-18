<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Os testes de funcionalidade não precisam dos assets compilados pelo Vite.
        $this->withoutVite();
    }
}

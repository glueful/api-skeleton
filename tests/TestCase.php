<?php

declare(strict_types=1);

namespace App\Tests;

use Glueful\Framework;
use Glueful\Testing\TestCase as FrameworkTestCase;

abstract class TestCase extends FrameworkTestCase
{
    protected function createApplication(): \Glueful\Application
    {
        // One app per test: start from clean process-wide registries, not the last test's.
        Framework::resetStatics();

        $framework = Framework::create(__DIR__ . '/..')
            ->withEnvironment('testing');
        return $framework->boot();
    }
}

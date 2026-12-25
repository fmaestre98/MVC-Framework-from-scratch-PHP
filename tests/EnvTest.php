<?php

declare(strict_types=1);

namespace Tests;

use Lib\Env;
use PHPUnit\Framework\TestCase;

class EnvTest extends TestCase
{
    public function testLoadsValuesFromFile(): void
    {
        $path = sys_get_temp_dir() . '/mvc-env-test.env';
        file_put_contents($path, "APP_NAME=\"Starter\"\nAPP_DEBUG=true\n");

        Env::reset();
        Env::load($path);

        $this->assertSame('Starter', Env::get('APP_NAME'));
        $this->assertTrue(Env::get('APP_DEBUG'));

        unlink($path);
    }
}

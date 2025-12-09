<?php

namespace Tests;

use Exan\Container\Container;
use Exan\Toilet\Bowl;
use PHPUnit\Framework\TestCase;

class BowlTest extends TestCase
{
    public function test_it_registers_classes()
    {
        $container = new Container();

        $bowl = new Bowl($container);

        $this->assertFalse($bowl->offsetExists(SomeInterface::class));

        $concrete = new class ('my-id') implements SomeInterface {
            public function __construct(string $id)
            {
            }
        };

        $bowl[SomeInterface::class] = $concrete;

        $this->assertEquals($concrete, $container->get(SomeInterface::class));
        $this->assertTrue($bowl->offsetExists(SomeInterface::class));
    }

    public function test_it_sets_registration_to_null()
    {
        $container = new Container();

        $bowl = new Bowl($container);

        $concrete = new class ('my-id') implements SomeInterface {
            public function __construct(string $id)
            {
            }
        };

        $bowl[SomeInterface::class] = $concrete;

        unset($bowl[SomeInterface::class]);

        $this->assertNull($bowl[SomeInterface::class]);
    }
}

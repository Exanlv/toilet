<?php

namespace Exan\Toilet;

use ArrayAccess;
use Exan\Container\Container;

class Bowl implements ArrayAccess
{
    public function __construct(
        private readonly Container $container,
    ){
    }

    public function offsetExists(mixed $offset): bool
    {
        return $this->container->has($offset);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->container->get($offset);
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        $this->container->register($offset, $value);
    }

    public function offsetUnset(mixed $offset): void
    {
        $this->container->register($offset, null);
    }
}

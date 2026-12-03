<?php

declare(strict_types=1);

namespace Magewirephp\Magewire;

/**
 * Stub class for Magewire Component.
 */
abstract class Component
{
    /**
     * @var array
     */
    protected $listeners = [];

    /**
     * @var array
     */
    protected $loader = [];

    /**
     * Dispatch an error flash message.
     *
     * @param mixed $message
     *
     * @return mixed
     */
    public function dispatchErrorMessage($message)
    {
        return null;
    }
}

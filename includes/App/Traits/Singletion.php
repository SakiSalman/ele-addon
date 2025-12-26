<?php

namespace Saki\EleAddons\App\Traits;


trait Singletion
{
    private static $instance = null;

    public static function get_instance()
    {
        if (null === self::$instance) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    private function __construct()
    {
        // Prevent direct instantiation
    }

    private function __clone()
    {
        // Prevent cloning
    }

    private function __wakeup()
    {
        // Prevent unserialization
    }
}

    
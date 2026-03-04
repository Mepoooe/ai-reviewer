<?php
namespace MVP\Config;

class Config
{
    public static function get(string $key, $default = null)
    {
        return $_ENV[$key] ?? $default;
    }
}
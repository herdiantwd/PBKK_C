<?php
namespace Config;
class Filters extends \CodeIgniter\Config\Filters
{
    public array $aliases = [
        'invalidchars' => \CodeIgniter\Filters\InvalidChars::class,
        'secureheaders' => \CodeIgniter\Filters\SecureHeaders::class,
    ];
    public array $required = ['before' => [], 'after' => []];
    public array $globals = ['before' => ['invalidchars'], 'after' => ['secureheaders']];
    public array $methods = [];
    public array $filters = [];
}

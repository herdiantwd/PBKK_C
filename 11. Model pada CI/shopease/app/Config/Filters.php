<?php
namespace Config;
class Filters extends \CodeIgniter\Config\Filters
{
    public array $aliases = [
        'csrf' => \CodeIgniter\Filters\CSRF::class,
        'invalidchars' => \CodeIgniter\Filters\InvalidChars::class,
        'secureheaders' => \CodeIgniter\Filters\SecureHeaders::class,
        'auth' => \App\Filters\AuthFilter::class,
    ];
    public array $required = ['before' => [], 'after' => []];
    public array $globals = ['before' => ['csrf', 'invalidchars'], 'after' => ['secureheaders']];
    public array $methods = [];
    public array $filters = [];
}

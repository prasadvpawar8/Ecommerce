<?php

namespace CodeIgniter\Autoloader;

class Autoloader
{
    protected array $psr4 = [];

    public function initialize($config)
    {
        if (property_exists($config, 'psr4')) {
            $this->psr4 = $config->psr4;
        }
    }

    public function register(): bool
    {
        spl_autoload_register([$this, 'autoload']);
        return true;
    }

    public function autoload(string $class): ?bool
    {
        foreach ($this->psr4 as $prefix => $path) {
            if (strpos($class, $prefix) === 0) {
                // Normalize path with trailing slash
                $basePath = rtrim($path, '/\\') . DIRECTORY_SEPARATOR;
                
                $file = str_replace($prefix . '\\', '', $class);
                $file = str_replace('\\', DIRECTORY_SEPARATOR, $file);
                $filePath = $basePath . $file . '.php';

                if (file_exists($filePath)) {
                    require_once $filePath;
                    return true;
                }
            }
        }

        return null;
    }
}

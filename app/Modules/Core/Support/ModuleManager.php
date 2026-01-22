<?php

namespace App\Modules\Core\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class ModuleManager
{
    protected static $modules = [];
    protected static $enabledModules = [];
    protected static $discovered = false;

    public static function discover()
    {
        if (self::$discovered) {
            return;
        }

        $path = app_path('Modules');
        if (!File::exists($path)) {
            return;
        }

        $directories = File::directories($path);

        foreach ($directories as $directory) {
            $moduleName = basename($directory);
            if ($moduleName === 'Core') {
                continue;
            }

            $configPath = $directory . '/module.php';
            if (File::exists($configPath)) {
                $config = require $configPath;
                if (self::validateConfig($config)) {
                    self::$modules[$moduleName] = $config;
                }
            }
        }

        self::resolveDependencies();
        self::$discovered = true;
    }

    protected static function validateConfig($config)
    {
        return isset($config['name'], $config['slug'], $config['type']);
    }

    protected static function resolveDependencies()
    {
        // Simple dependency resolution
        // In a real scenario, this might need topological sort
        // For now, we just check if required modules are present in the discovered list
        
        foreach (self::$modules as $name => $config) {
            $enabled = true;
            $requires = $config['requires'] ?? [];

            foreach ($requires as $requirement) {
                if ($requirement === 'Core') {
                    continue;
                }

                if (!isset(self::$modules[$requirement])) {
                    $enabled = false;
                    Log::warning("Module {$name} disabled. Missing dependency: {$requirement}");
                    break;
                }
            }

            if ($enabled) {
                self::$enabledModules[$name] = $config;
            }
        }
    }

    public static function all()
    {
        self::discover();
        return self::$modules;
    }

    public static function enabled($moduleName = null)
    {
        self::discover();
        if ($moduleName) {
            return isset(self::$enabledModules[$moduleName]);
        }
        return self::$enabledModules;
    }
    
    public static function disabled()
    {
        self::discover();
        return array_diff_key(self::$modules, self::$enabledModules);
    }

    public static function status()
    {
        self::discover();
        return [
            'total' => count(self::$modules),
            'enabled' => count(self::$enabledModules),
            'disabled' => count(self::$modules) - count(self::$enabledModules),
            'modules' => self::$modules,
        ];
    }

    public static function navigation()
    {
        self::discover();
        $nav = [];
        foreach (self::$enabledModules as $module) {
            if (($module['type'] ?? '') === 'ui' && ($module['navigation']['show'] ?? false)) {
                $nav[] = $module['navigation'];
            }
        }
        return $nav;
    }
}

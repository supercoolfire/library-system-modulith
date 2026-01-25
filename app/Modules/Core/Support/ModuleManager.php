<?php

namespace App\Modules\Core\Support;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class ModuleManager
{
    protected Application $app;
    protected array $modules = [];

    public function __construct(Application $app)
    {
        $this->app = $app;
    }

    public function discover(): void
    {
        $modulePath = app_path('Modules');
        if (!File::isDirectory($modulePath)) {
            return;
        }

        foreach (File::directories($modulePath) as $directory) {
            $metadataPath = $directory . DIRECTORY_SEPARATOR . 'module.php';
            if (!File::exists($metadataPath)) {
                continue;
            }
            $metadata = require $metadataPath;
            if ($this->isValidMetadata($metadata)) {
                $slug = $metadata['slug'];
                $this->modules[$slug] = [
                    'name' => $metadata['name'],
                    'slug' => $slug,
                    'type' => $metadata['type'],
                    'requires' => $metadata['requires'] ?? [],
                    'navigation' => $metadata['navigation'] ?? [],
                    'enabled' => true,
                ];
            }
        }

        $this->resolveDependencies();
    }

    protected function isValidMetadata(array $metadata): bool
    {
        return isset($metadata['name'], $metadata['slug'], $metadata['type']);
    }

    protected function resolveDependencies(): void
    {
        foreach ($this->modules as $slug => &$module) {
            foreach ($module['requires'] as $dependency) {
                if (!isset($this->modules[$dependency]) || !$this->modules[$dependency]['enabled']) {
                    $module['enabled'] = false;
                    Log::warning("Module '{$module['name']}' disabled due to missing dependency: {$dependency}");
                    break;
                }
            }
        }
    }

    public function enabled(string $slug): bool
    {
        return isset($this->modules[$slug]) && $this->modules[$slug]['enabled'] === true;
    }

    public function all(): array
    {
        return $this->modules;
    }

    public function navigation(): array
    {
        $navigation = [];
        foreach ($this->modules as $module) {
            if ($module['enabled'] && $module['type'] === 'ui') {
                $nav = $module['navigation'] ?? [];
                if (!empty($nav['show'])) {
                    $navigation[] = $nav;
                }
            }
        }
        return $navigation;
    }
}

<?php

namespace App\Modules\ModuleManager\Services;

use ZipArchive;
use Illuminate\Support\Facades\File;
use App\Modules\Core\Support\ModuleManager;

class ZipInspectorService
{
    protected $requiredFolders = [
        'Http',
        'Models',
        'Policies',
        'Routes',
        'Database',
        'Providers',
        'Config',
        'Tests',
    ];

    public function inspect(string $filePath)
    {
        $zip = new ZipArchive;
        if ($zip->open($filePath) !== true) {
            return ['status' => 'error', 'message' => 'Invalid ZIP file'];
        }

        $structure = $this->getStructure($zip);
        $moduleName = $this->detectModuleName($structure);

        if (!$moduleName) {
            $zip->close();
            return ['status' => 'error', 'message' => 'Could not detect module structure. Ensure "app/Modules/<ModuleName>/module.php" exists.'];
        }

        $metadata = $this->extractMetadata($zip, $moduleName);
        if (!$metadata) {
             $zip->close();
             return ['status' => 'error', 'message' => 'Invalid or missing module.php'];
        }

        $validation = $this->validateStructure($structure, $moduleName);
        $dependencies = $this->checkDependencies($metadata);

        $zip->close();

        return [
            'status' => 'success',
            'module_name' => $moduleName,
            'metadata' => $metadata,
            'structure_valid' => $validation['valid'],
            'missing_folders' => $validation['missing'],
            'dependencies' => $dependencies,
        ];
    }

    protected function getStructure(ZipArchive $zip)
    {
        $files = [];
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $files[] = $zip->getNameIndex($i);
        }
        return $files;
    }

    protected function detectModuleName(array $files)
    {
        foreach ($files as $file) {
            if (preg_match('#^app/Modules/([^/]+)/module\.php$#', $file, $matches)) {
                return $matches[1];
            }
        }
        return null;
    }

    protected function extractMetadata(ZipArchive $zip, string $moduleName)
    {
        $content = $zip->getFromName("app/Modules/{$moduleName}/module.php");
        if (!$content) {
            return null;
        }

        // Safe eval of array return
        // We wrap it in a function to isolate scope, but since it's a file content,
        // we might need to write it to a temp file to include it safely, or use a parser.
        // For simplicity and assuming trusted dev environment as per prompt (Developer Tooling),
        // we will try to parse it. But eval is dangerous.
        // Better: write to temp file and include.
        
        $tempFile = tempnam(sys_get_temp_dir(), 'mod');
        file_put_contents($tempFile, $content);
        
        try {
            $metadata = require $tempFile;
        } catch (\Throwable $e) {
            $metadata = null;
        } finally {
            unlink($tempFile);
        }

        return is_array($metadata) ? $metadata : null;
    }

    protected function validateStructure(array $files, string $moduleName)
    {
        $missing = [];
        $basePath = "app/Modules/{$moduleName}/";

        foreach ($this->requiredFolders as $folder) {
            $found = false;
            foreach ($files as $file) {
                if (strpos($file, $basePath . $folder) === 0) {
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                $missing[] = $folder;
            }
        }

        return [
            'valid' => empty($missing),
            'missing' => $missing,
        ];
    }

    protected function checkDependencies(array $metadata)
    {
        $requires = $metadata['requires'] ?? [];
        $results = [];

        foreach ($requires as $req) {
            $status = 'missing';
            if (ModuleManager::enabled($req)) {
                $status = 'enabled';
            } elseif (array_key_exists($req, ModuleManager::all())) {
                $status = 'disabled';
            }

            $results[] = [
                'module' => $req,
                'status' => $status,
            ];
        }

        return $results;
    }
}

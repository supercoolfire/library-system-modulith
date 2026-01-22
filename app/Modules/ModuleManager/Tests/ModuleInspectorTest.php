<?php

namespace App\Modules\ModuleManager\Tests;

use App\Modules\Core\Tests\CoreTestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class ModuleInspectorTest extends CoreTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->setAuthEnabled(false);
    }

    public function test_can_list_modules()
    {
        $response = $this->getJson('/api/system/modules');
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'total',
                'enabled',
                'disabled',
                'modules'
            ]);
    }

    public function test_can_inspect_valid_zip()
    {
        Storage::fake('local');
        
        $zipPath = Storage::path('test_module.zip');
        $zip = new ZipArchive;
        $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        
        // Add structure
        $zip->addEmptyDir('app/Modules/TestModule');
        $zip->addEmptyDir('app/Modules/TestModule/Http');
        $zip->addEmptyDir('app/Modules/TestModule/Models');
        $zip->addEmptyDir('app/Modules/TestModule/Policies');
        $zip->addEmptyDir('app/Modules/TestModule/Routes');
        $zip->addEmptyDir('app/Modules/TestModule/Database');
        $zip->addEmptyDir('app/Modules/TestModule/Providers');
        $zip->addEmptyDir('app/Modules/TestModule/Config');
        $zip->addEmptyDir('app/Modules/TestModule/Tests');
        
        // Add module.php
        $moduleConfig = "<?php return ['name' => 'Test Module', 'slug' => 'test-module', 'type' => 'api', 'requires' => ['Core']];";
        $zip->addFromString('app/Modules/TestModule/module.php', $moduleConfig);
        
        $zip->close();

        $file = new UploadedFile(
            $zipPath,
            'test_module.zip',
            'application/zip',
            null,
            true
        );

        $response = $this->postJson('/api/system/modules/zip/validate', [
            'module_zip' => $file
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'module_name' => 'TestModule',
                'structure_valid' => true,
            ]);
    }

    public function test_rejects_invalid_zip()
    {
        Storage::fake('local');
        
        $zipPath = Storage::path('bad_module.zip');
        $zip = new ZipArchive;
        $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString('random.txt', 'hello');
        $zip->close();

        $file = new UploadedFile(
            $zipPath,
            'bad_module.zip',
            'application/zip',
            null,
            true
        );

        $response = $this->postJson('/api/system/modules/zip/validate', [
            'module_zip' => $file
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'error',
            ]);
    }
}

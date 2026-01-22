<?php

namespace App\Modules\ModuleManager\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Modules\ModuleManager\Services\ZipInspectorService;
use App\Modules\Core\Support\ModuleManager;
use Illuminate\Http\Request;

class ModuleInspectorController extends Controller
{
    protected $inspector;

    public function __construct(ZipInspectorService $inspector)
    {
        $this->inspector = $inspector;
    }

    public function index()
    {
        return response()->json(ModuleManager::status());
    }

    public function validateZip(Request $request)
    {
        $request->validate([
            'module_zip' => 'required|file|mimes:zip',
        ]);

        $file = $request->file('module_zip');
        $result = $this->inspector->inspect($file->getPathname());

        return response()->json($result);
    }
}

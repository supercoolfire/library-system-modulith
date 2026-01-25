<?php

namespace App\Modules\LibrarySystemShell\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Modules\Core\Support\ModuleManager;

class HomeController extends Controller
{
    protected ModuleManager $moduleManager;

    public function __construct(ModuleManager $moduleManager)
    {
        $this->moduleManager = $moduleManager;
    }

    public function index()
    {
        $navigationItems = $this->moduleManager->navigation();
        $modules = $this->moduleManager->all();
        $shell = $modules['library-system-shell'] ?? ['name' => 'Library System', 'description' => null];
        $projectName = $shell['name'] ?? 'Library System';
        $projectDescription = $shell['description'] ?? null;
        return view('library-system-shell::home', compact('navigationItems', 'projectName', 'projectDescription'));
    }
}

<?php

namespace App\Modules\ModuleManager\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class ModuleManagerWebController extends Controller
{
    public function index()
    {
        return view('module-manager::index');
    }
}

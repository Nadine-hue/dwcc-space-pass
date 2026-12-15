<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Office;
use App\Models\Role;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class FoundationController extends Controller
{
    public function index(): View
    {
        return view('foundation.preview', [
            'catalog' => [
                ['label' => 'Departments', 'value' => Schema::hasTable('departments') ? Department::query()->where('active', true)->count() : 0],
                ['label' => 'Roles', 'value' => Schema::hasTable('roles') ? Role::query()->count() : 0],
                ['label' => 'Owner offices', 'value' => Schema::hasTable('offices') ? Office::query()->where('active', true)->count() : 0],
            ],
        ]);
    }
}

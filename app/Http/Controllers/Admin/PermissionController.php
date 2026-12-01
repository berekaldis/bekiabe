<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\View\View;

class PermissionController extends Controller
{
    public function index(): View
    {
        $permissions = Permission::with('roles')->orderBy('id')->get();
        $groupedPermissions = $permissions->groupBy('category');
        $total = $permissions->count();
        $roles = Role::orderBy('id')->get();

        return view('admin.permissions', compact('groupedPermissions', 'total', 'roles'));
    }
}

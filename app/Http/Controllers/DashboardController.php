<?php
namespace App\Http\Controllers;

use App\Services\DashboardDataService;
use App\Support\RoleNavigation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, DashboardDataService $service): View
    {
        $user = $request->user();
        $module = $request->string('module')->toString();

        if ($module !== '' && ! RoleNavigation::allows($user, $module)) {
            abort(403);
        }

        $moduleItem = collect(RoleNavigation::for($user))->firstWhere('key', $module);
        return view('dashboard', [
            'user' => $user,
            'dashboard' => $service->for($user),
            'module' => $moduleItem,
        ]);
    }
}

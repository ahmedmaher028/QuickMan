<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Role;
use App\Models\StoreSetting;
use App\Models\User;
use App\Services\SettingService;
use App\Services\StoreContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(): View
    {
        $staff = User::query()
            ->where('store_id', app(StoreContext::class)->id())
            ->staff()
            ->with('roles')->withCount('assignedDeliveries')->orderBy('role')->get();
        $roles = Role::query()->withCount('permissions')->get();

        return view('admin.staff.index', compact('staff', 'roles'));
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('manage-staff');
        abort_unless((int) $user->store_id === app(StoreContext::class)->id(), 404);

        $validated = $request->validate([
            'role' => ['required', Rule::enum(UserRole::class)],
        ]);

        $user->update(['role' => UserRole::from($validated['role'])]);
        $roleModel = Role::query()->where('slug', $validated['role'])->first();
        if ($roleModel) {
            $user->roles()->sync([$roleModel->id]);
        }

        return back()->with('success', "Updated role for {$user->name}.");
    }

    public function auditLogs(): View
    {
        $logs = ActivityLog::query()->with('user')->latest()->paginate(30);

        return view('admin.audit-logs.index', compact('logs'));
    }

    public function settings(): View
    {
        $groupedSettings = StoreSetting::query()->orderBy('group')->orderBy('id')->get()->groupBy('group');

        return view('admin.settings.index', compact('groupedSettings'));
    }

    public function updateSettings(Request $request, SettingService $settings): RedirectResponse
    {
        Gate::authorize('manage-settings');

        foreach ($request->input('settings', []) as $key => $value) {
            $settings->set($key, $value);
        }

        return back()->with('success', 'Store settings updated and cache refreshed.');
    }

    public function clearCache(): RedirectResponse
    {
        Cache::flush();
        Artisan::call('quickman:warm-cache');

        return back()->with('success', 'QuickMan application & catalog caches flushed and warmed.');
    }
}

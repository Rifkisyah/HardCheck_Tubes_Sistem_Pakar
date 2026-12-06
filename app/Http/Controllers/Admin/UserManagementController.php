<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KnowledgeAuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\View\View;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', 'in:admin,user'],
        ]);
        $search = trim($filters['q'] ?? '');
        $role = $filters['role'] ?? '';
        $usersQuery = User::query()->orderBy('name')->orderBy('id');

        if ($search !== '') {
            $usersQuery->where(function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($role !== '') {
            $usersQuery->where('role', $role);
        }

        return view('admin.users.index', [
            'users' => $usersQuery->paginate(25)->withQueryString(),
            'search' => $search,
            'roleFilter' => $role,
        ]);
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'in:admin,user'],
            'reason' => ['required', 'string', 'min:5', 'max:500'],
        ]);
        $actor = $request->user();

        DB::transaction(function () use ($user, $actor, $validated): void {
            // Lock the administrator set in a stable order so simultaneous
            // demotions cannot remove the final administrator.
            $administrators = User::query()
                ->where('role', 'admin')
                ->orderBy('id')
                ->lockForUpdate()
                ->get(['id']);

            $target = User::query()->lockForUpdate()->findOrFail($user->id);

            if ($target->role === 'admin' && $validated['role'] === 'user') {
                abort_if($target->id === $actor->id, 422, 'Admin tidak dapat menurunkan role akunnya sendiri.');
                abort_if($administrators->count() <= 1, 422, 'Role admin terakhir tidak dapat diturunkan.');
            }

            $previousRole = $target->role;
            $target->role = $validated['role'];
            $target->save();

            KnowledgeAuditLog::query()->create([
                'actor_id' => $actor->id,
                'action' => 'user.role_changed',
                'entity_type' => 'user',
                'entity_id' => $target->id,
                'before_json' => ['role' => $previousRole],
                'after_json' => ['role' => $target->role],
                'reason' => $validated['reason'],
            ]);
        });

        return back()->with('status', 'Role akun berhasil diperbarui.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Coa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CoaController extends Controller
{
    private const DEFAULT_GROUP_ID = 1;

    public function index(Request $request): View
    {

        $user = Auth::user();
        $userId = (int) ($user->id ?? 0);
        // 1. Grup aktif user
        $userGroupRows = collect();
        if ($userId > 0 && Schema::hasTable('group_user') && Schema::hasTable('groups')) {
            $ugQuery = DB::table('users as us')
                ->join('group_user as gu', 'gu.user_id', '=', 'us.id')
                ->join('groups as gs', 'gs.id', '=', 'gu.group_id')
                ->where('us.id', $userId);

            if (Schema::hasColumn('users', 'deleted_at')) {
                $ugQuery->whereNull('us.deleted_at');
            }
            if (Schema::hasColumn('groups', 'deleted_at')) {
                $ugQuery->whereNull('gs.deleted_at');
            }

            $userGroupRows = $ugQuery
                ->select(
                    'gs.id as group_id',
                    'gs.name as group_name',
                    'gu.role'
                )
                ->orderByRaw("CASE WHEN gu.role = 'owner' THEN 0 ELSE 1 END")
                ->orderBy('gs.id')
                ->get();
        }
        $activeGroup = $userGroupRows->first();
        return view('coa.index', [
            'title' => 'Chart of Accounts (COA)',
            'breadcrumbs' => [
                route('dashboard') => 'Dashboard',
                'COA',
            ],
            'activeGroup' => $activeGroup,
            'filters' => [
                'search' => $request->input('search_value', $request->input('search', '')),
                'type' => $request->input('type', ''),
            ],
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $groupId = self::DEFAULT_GROUP_ID;

        $query = Coa::forGroup($groupId)
            ->with([
                'creator:id,name,username',
                'updater:id,name,username',
            ]);

        $searchTerm = '';
        if ($request->filled('search_value')) {
            $searchTerm = trim((string) $request->input('search_value'));
        } elseif ($request->filled('search')) {
            $rawSearch = $request->input('search');
            if (is_array($rawSearch) && ! empty($rawSearch['value'])) {
                $searchTerm = trim((string) $rawSearch['value']);
            } elseif (is_string($rawSearch)) {
                $searchTerm = trim($rawSearch);
            }
        }

        if ($searchTerm !== '') {
            $query->where(function ($sub) use ($searchTerm) {
                $sub->where('number', 'like', "%{$searchTerm}%")
                    ->orWhere('name', 'like', "%{$searchTerm}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', (string) $request->input('type'));
        }

        $query->orderBy('number')->orderBy('id');

        return DataTables::eloquent($query)
            ->addIndexColumn()
            ->editColumn('number', fn (Coa $coa) => e($coa->number))
            ->editColumn('name', function (Coa $coa) {
                $group = $coa->group_id
                    ? '<span class="text-muted" style="font-size:.75rem;">Group #' . e($coa->group_id) . ' · ' . e(strtoupper((string) $coa->normal_balance)) . '</span>'
                    : '<span class="text-muted" style="font-size:.75rem;">' . e(strtoupper((string) $coa->normal_balance)) . '</span>';
                return '<div class="font-weight-semibold">' . e($coa->name) . '</div>' . $group;
            })
            ->editColumn('type', fn (Coa $coa) => '<span class="badge badge-pill px-2 py-1" style="background:#e0f2fe;color:#0284c7;">' . e(ucfirst((string) $coa->type)) . '</span>')
            ->editColumn('is_active', function (Coa $coa) {
                return $coa->is_active
                    ? '<span class="badge badge-pill px-2 py-1" style="background:#d1fae5;color:#059669;">Aktif</span>'
                    : '<span class="badge badge-pill px-2 py-1" style="background:#f1f5f9;color:#64748b;">Nonaktif</span>';
            })
            ->addColumn('creator_info', function (Coa $coa) {
                $name = e($coa->creator->name ?? ($coa->creator->username ?? 'Sistem'));
                $time = $coa->created_at ? $coa->created_at->format('d M Y H:i') : '-';
                return '<div class="font-weight-semibold">' . $name . '</div>'
                    . '<div class="text-muted" style="font-size:.75rem;"><i class="fa fa-clock-o mr-1"></i>' . $time . '</div>';
            })
            ->addColumn('updater_info', function (Coa $coa) {
                $name = e($coa->updater->name ?? ($coa->updater->username ?? ($coa->creator->name ?? 'Sistem')));
                $time = $coa->updated_at ? $coa->updated_at->format('d M Y H:i') : '-';
                return '<div class="font-weight-semibold">' . $name . '</div>'
                    . '<div class="text-muted" style="font-size:.75rem;"><i class="fa fa-clock-o mr-1"></i>' . $time . '</div>';
            })
            ->addColumn('action', function (Coa $coa) {
                $history = '<button type="button" class="btn btn-sm btn-soft-blue btn-history"'
                    . ' data-toggle="modal" data-target="#coaHistoryModal"'
                    . ' data-coa-id="' . $coa->id . '"'
                    . ' data-coa-number="' . e($coa->number) . '"'
                    . ' data-coa-name="' . e($coa->name) . '"'
                    . ' title="Lihat History"><i class="fa fa-history"></i></button>';

                $edit = '<a href="' . route('coa.edit', $coa) . '" class="btn btn-sm btn-soft-yellow" title="Edit"><i class="fa fa-pencil"></i></a>';

                $coaLabel = e($coa->number . ' - ' . $coa->name);

                $destroy = '<form action="' . route('coa.destroy', $coa) . '" method="POST" class="d-inline form-delete-coa"'
                    . ' data-coa-label="' . $coaLabel . '">'
                    . csrf_field() . method_field('DELETE')
                    . '<button type="submit" class="btn btn-sm btn-light border text-danger" style="border-radius:12px;" title="Hapus"><i class="fa fa-trash"></i></button>'
                    . '</form>';

                return '<div class="text-right text-nowrap">' . $history . ' ' . $edit . ' ' . $destroy . '</div>';
            })
            ->rawColumns(['name', 'type', 'is_active', 'creator_info', 'updater_info', 'action'])
            ->make(true);
    }

    public function logs(Coa $coa): JsonResponse
    {
        abort_unless((int) $coa->household_group_id === self::DEFAULT_GROUP_ID, 404);

        $logs = $coa->logs()
            ->with('user:id,name,username')
            ->orderByDesc('id')
            ->get()
            ->map(fn ($log) => [
                'action' => $log->action,
                'user_name' => $log->user->name ?? ($log->user->username ?? 'Sistem'),
                'user_username' => $log->user->username ?? null,
                'time' => $log->created_at ? $log->created_at->format('d M Y H:i:s') : '-',
                'changes' => $log->changes ?? [],
            ]);

        return response()->json($logs);
    }

    public function create(): View
    {

        $user = Auth::user();
        $userId = (int) ($user->id ?? 0);
        // 1. Grup aktif user
        $userGroupRows = collect();
        if ($userId > 0 && Schema::hasTable('group_user') && Schema::hasTable('groups')) {
            $ugQuery = DB::table('users as us')
                ->join('group_user as gu', 'gu.user_id', '=', 'us.id')
                ->join('groups as gs', 'gs.id', '=', 'gu.group_id')
                ->where('us.id', $userId);

            if (Schema::hasColumn('users', 'deleted_at')) {
                $ugQuery->whereNull('us.deleted_at');
            }
            if (Schema::hasColumn('groups', 'deleted_at')) {
                $ugQuery->whereNull('gs.deleted_at');
            }

            $userGroupRows = $ugQuery
                ->select(
                    'gs.id as group_id',
                    'gs.name as group_name',
                    'gu.role'
                )
                ->orderByRaw("CASE WHEN gu.role = 'owner' THEN 0 ELSE 1 END")
                ->orderBy('gs.id')
                ->get();
        }
        $activeGroup = $userGroupRows->first();

        return view('coa.form', [
            'title' => 'Tambah COA',
            'breadcrumbs' => [
                route('dashboard') => 'Dashboard',
                route('coa.index') => 'COA',
                'Tambah',
            ],
            'activeGroup' => $activeGroup,
            'coa' => new Coa([
                'type' => 'asset',
                'normal_balance' => 'debit',
                'group_id' => 1,
                'is_active' => true,
            ]),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $groupId = self::DEFAULT_GROUP_ID;

        $validated = $request->validate([
            'number' => [
                'required',
                'string',
                'max:32',
                Rule::unique('coas', 'number')
                    ->where('household_group_id', $groupId)
                    ->whereNull('deleted_at'),
            ],
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', Rule::in(['asset', 'liability', 'equity', 'income', 'expense'])],
            'normal_balance' => ['required', Rule::in(['debit', 'credit'])],
            'group_id' => ['nullable', 'integer', 'min:1', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        Coa::create([
            'household_group_id' => $groupId,
            'number' => trim($validated['number']),
            'name' => trim($validated['name']),
            'type' => $validated['type'],
            'normal_balance' => $validated['normal_balance'],
            'group_id' => $validated['group_id'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('coa.index')->with('status', 'COA berhasil ditambahkan.');
    }

    public function edit(Coa $coa): View
    {
        $user = Auth::user();
        $userId = (int) ($user->id ?? 0);
        // 1. Grup aktif user
        $userGroupRows = collect();
        if ($userId > 0 && Schema::hasTable('group_user') && Schema::hasTable('groups')) {
            $ugQuery = DB::table('users as us')
                ->join('group_user as gu', 'gu.user_id', '=', 'us.id')
                ->join('groups as gs', 'gs.id', '=', 'gu.group_id')
                ->where('us.id', $userId);

            if (Schema::hasColumn('users', 'deleted_at')) {
                $ugQuery->whereNull('us.deleted_at');
            }
            if (Schema::hasColumn('groups', 'deleted_at')) {
                $ugQuery->whereNull('gs.deleted_at');
            }

            $userGroupRows = $ugQuery
                ->select(
                    'gs.id as group_id',
                    'gs.name as group_name',
                    'gu.role'
                )
                ->orderByRaw("CASE WHEN gu.role = 'owner' THEN 0 ELSE 1 END")
                ->orderBy('gs.id')
                ->get();
        }
        $activeGroup = $userGroupRows->first();
        abort_unless((int) $coa->household_group_id === self::DEFAULT_GROUP_ID, 404);

        return view('coa.form', [
            'title' => 'Edit COA',
            'breadcrumbs' => [
                route('dashboard') => 'Dashboard',
                route('coa.index') => 'COA',
                'Edit',
            ],
            'activeGroup' => $activeGroup,
            'coa' => $coa,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Coa $coa): RedirectResponse
    {
        abort_unless((int) $coa->household_group_id === self::DEFAULT_GROUP_ID, 404);

        $groupId = self::DEFAULT_GROUP_ID;

        $validated = $request->validate([
            'number' => [
                'required',
                'string',
                'max:32',
                Rule::unique('coas', 'number')
                    ->where('household_group_id', $groupId)
                    ->whereNull('deleted_at')
                    ->ignore($coa->id),
            ],
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', Rule::in(['asset', 'liability', 'equity', 'income', 'expense'])],
            'normal_balance' => ['required', Rule::in(['debit', 'credit'])],
            'group_id' => ['nullable', 'integer', 'min:1', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $coa->update([
            'number' => trim($validated['number']),
            'name' => trim($validated['name']),
            'type' => $validated['type'],
            'normal_balance' => $validated['normal_balance'],
            'group_id' => $validated['group_id'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('coa.index')->with('status', 'COA berhasil diperbarui.');
    }

    public function destroy(Coa $coa): RedirectResponse
    {
        abort_unless((int) $coa->household_group_id === self::DEFAULT_GROUP_ID, 404);

        $coa->delete();

        return redirect()->route('coa.index')->with('status', 'COA berhasil dihapus.');
    }
}

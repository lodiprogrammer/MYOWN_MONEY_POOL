<?php

namespace App\Http\Controllers;

use App\Models\Coa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CoaController extends Controller
{
    private const DEFAULT_GROUP_ID = 1; // house1

    public function index(Request $request): View
    {
        $groupId = self::DEFAULT_GROUP_ID;

        $query = Coa::forGroup($groupId)
            ->with([
                'creator:id,name,username',
                'updater:id,name,username',
                'logs' => fn ($q) => $q->with('user:id,name,username')->orderByDesc('id'),
            ]);

        if ($request->filled('search')) {
            $term = trim($request->string('search'));
            $query->where(function ($sub) use ($term) {
                $sub->where('number', 'like', "%{$term}%")
                    ->orWhere('name', 'like', "%{$term}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->string('type'));
        }

        $coas = $query->orderBy('number')->paginate(20)->withQueryString();

        return view('coa.index', [
            'title' => 'Chart of Accounts (COA)',
            'breadcrumbs' => [
                route('dashboard') => 'Dashboard',
                'COA',
            ],
            'coas' => $coas,
            'filters' => $request->only(['search', 'type']),
        ]);
    }

    public function create(): View
    {
        return view('coa.form', [
            'title' => 'Tambah COA',
            'breadcrumbs' => [
                route('dashboard') => 'Dashboard',
                route('coa.index') => 'COA',
                'Tambah',
            ],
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
        abort_unless((int) $coa->household_group_id === self::DEFAULT_GROUP_ID, 404);

        return view('coa.form', [
            'title' => 'Edit COA',
            'breadcrumbs' => [
                route('dashboard') => 'Dashboard',
                route('coa.index') => 'COA',
                'Edit',
            ],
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

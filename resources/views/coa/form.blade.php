@extends('layouts.director', ['activeNav' => ''])

@section('content')
    @php
        $pageTitle = $isEdit ? 'Edit COA' : 'Tambah COA Baru';
        $isCheckedActive = (bool) old('is_active', $coa->is_active ?? true);
    @endphp

    <header class="mp-hero">
        <div class="mp-hero-inner">
            <a href="{{ route('coa.index') }}" class="mp-back-link">
                <i class="fa fa-arrow-left"></i>
                <span>{{ $pageTitle }}</span>
            </a>
            <a href="{{ route('coa.index') }}" class="mp-quick-pill">
                <i class="fa fa-list"></i>
                <span>Daftar COA</span>
            </a>
        </div>
    </header>

    <main class="mp-main">
        <section class="mp-card" style="max-width: 760px; margin: 0 auto;">
            <div class="mp-card-head" style="margin-bottom: 14px;">
                <div>
                    <h2 class="mp-card-title">{{ $pageTitle }}</h2>
                    <p style="margin: 2px 0 0; font-size: 12px; color: var(--mp-text-muted);">
                        Atur kode, nama akun, tipe, dan saldo normal Chart of Accounts.
                    </p>
                </div>
            </div>

            @if ($errors->any())
                <div class="mp-form-alert is-error" role="alert">
                    <i class="fa fa-exclamation-triangle"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ $isEdit ? route('coa.update', $coa) : route('coa.store') }}">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="mp-form-grid mp-form-grid--2">
                    <div class="mp-group">
                        <label for="number" class="mp-label">Nomor / Kode COA</label>
                        <input type="text"
                            id="number"
                            name="number"
                            class="mp-input @error('number') is-invalid @enderror"
                            placeholder="misal: 1.02.01.08"
                            value="{{ old('number', $coa->number) }}"
                            required>
                        @error('number')
                            <div class="mp-field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mp-group">
                        <label for="name" class="mp-label">Nama Akun</label>
                        <input type="text"
                            id="name"
                            name="name"
                            class="mp-input @error('name') is-invalid @enderror"
                            placeholder="misal: Pool Dana Darurat"
                            value="{{ old('name', $coa->name) }}"
                            required>
                        @error('name')
                            <div class="mp-field-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mp-form-grid mp-form-grid--3">
                    <div class="mp-group">
                        <label for="type" class="mp-label">Tipe Akun</label>
                        <select id="type"
                            name="type"
                            class="mp-select @error('type') is-invalid @enderror"
                            required>
                            @foreach (['asset' => 'Asset', 'liability' => 'Liability', 'equity' => 'Equity', 'income' => 'Income', 'expense' => 'Expense'] as $val => $label)
                                <option value="{{ $val }}" {{ old('type', $coa->type) === $val ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('type')
                            <div class="mp-field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mp-group">
                        <label for="normal_balance" class="mp-label">Saldo Normal</label>
                        <select id="normal_balance"
                            name="normal_balance"
                            class="mp-select @error('normal_balance') is-invalid @enderror"
                            required>
                            <option value="debit" {{ old('normal_balance', $coa->normal_balance) === 'debit' ? 'selected' : '' }}>
                                Debit
                            </option>
                            <option value="credit" {{ old('normal_balance', $coa->normal_balance) === 'credit' ? 'selected' : '' }}>
                                Credit
                            </option>
                        </select>
                        @error('normal_balance')
                            <div class="mp-field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mp-group">
                        <label for="group_id" class="mp-label">Group Klasifikasi</label>
                        <input type="number"
                            id="group_id"
                            name="group_id"
                            class="mp-input @error('group_id') is-invalid @enderror"
                            min="1"
                            max="255"
                            placeholder="1, 2, 4, 5..."
                            value="{{ old('group_id', $coa->group_id) }}">
                        @error('group_id')
                            <div class="mp-field-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mp-group" style="margin-top: 4px;">
                    <label class="mp-check-row" for="is_active">
                        <input type="checkbox"
                            id="is_active"
                            name="is_active"
                            value="1"
                            {{ $isCheckedActive ? 'checked' : '' }}>
                        <span>COA Aktif digunakan</span>
                    </label>
                </div>

                <div class="mp-form-actions">
                    <button type="submit" class="mp-btn-submit" style="margin-top: 0; flex: 1;">
                        <i class="fa fa-save"></i>
                        <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan COA' }}</span>
                    </button>
                    <a href="{{ route('coa.index') }}" class="mp-btn-cancel">
                        Batal
                    </a>
                </div>
            </form>
        </section>
    </main>
@endsection
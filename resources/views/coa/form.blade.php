@extends('layouts.app')

@section('content')
    <div class="soft-card" style="max-width: 720px;">
        <div class="soft-card-header">
            <h6 class="font-weight-bold mb-0">{{ $isEdit ? 'Edit COA' : 'Tambah COA Baru' }}</h6>
        </div>
        <div class="soft-card-body">
            @if ($errors->any())
                <div class="alert alert-danger border-0 small" style="border-radius: 14px;">
                    <i class="fa fa-exclamation-triangle mr-1"></i>{{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ $isEdit ? route('coa.update', $coa) : route('coa.store') }}">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="row">
                    <div class="col-md-5 form-group">
                        <label for="number" class="small font-weight-bold">Nomor / Kode COA</label>
                        <input type="text" id="number" name="number" class="form-control" style="border-radius: 12px;"
                            placeholder="misal: 1.02.01.08" value="{{ old('number', $coa->number) }}" required>
                    </div>
                    <div class="col-md-7 form-group">
                        <label for="name" class="small font-weight-bold">Nama Akun</label>
                        <input type="text" id="name" name="name" class="form-control" style="border-radius: 12px;"
                            placeholder="misal: Pool Dana Darurat" value="{{ old('name', $coa->name) }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 form-group">
                        <label for="type" class="small font-weight-bold">Tipe Akun</label>
                        <select id="type" name="type" class="form-control" style="border-radius: 12px;" required>
                            @foreach (['asset' => 'Asset', 'liability' => 'Liability', 'equity' => 'Equity', 'income' => 'Income', 'expense' => 'Expense'] as $val => $label)
                                <option value="{{ $val }}" {{ old('type', $coa->type) === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 form-group">
                        <label for="normal_balance" class="small font-weight-bold">Saldo Normal</label>
                        <select id="normal_balance" name="normal_balance" class="form-control" style="border-radius: 12px;" required>
                            <option value="debit" {{ old('normal_balance', $coa->normal_balance) === 'debit' ? 'selected' : '' }}>Debit</option>
                            <option value="credit" {{ old('normal_balance', $coa->normal_balance) === 'credit' ? 'selected' : '' }}>Credit</option>
                        </select>
                    </div>

                    <div class="col-md-4 form-group">
                        <label for="group_id" class="small font-weight-bold">Group Klasifikasi</label>
                        <input type="number" id="group_id" name="group_id" class="form-control" style="border-radius: 12px;"
                            min="1" max="255" placeholder="1, 2, 4, 5..." value="{{ old('group_id', $coa->group_id) }}">
                    </div>
                </div>

                <div class="custom-control custom-checkbox mb-4">
                    <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1"
                        {{ old('is_active', $coa->is_active) ? 'checked' : '' }}>
                    <label class="custom-control-label small" for="is_active">COA Aktif digunakan</label>
                </div>

                <div class="d-flex align-items-center">
                    <button type="submit" class="btn btn-sm btn-soft-yellow mr-2">
                        <i class="fa fa-save mr-1"></i>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan COA' }}
                    </button>
                    <a href="{{ route('coa.index') }}" class="btn btn-sm btn-light border" style="border-radius: 12px;">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
@extends('layouts.app')

@section('title', 'Ajukan Peminjaman')

@section('content')
    <div class="container mt-4">
        <div class="row mb-3">
            <div class="col">
                <h2>Ajukan Peminjaman</h2>
            </div>
        </div>

        @if (session('warning'))
            <div class="alert alert-warning">
                {{ session('warning') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="row">
            {{-- Form Peminjaman --}}
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-cart-plus me-2"></i>Form Peminjaman</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('user.peminjaman.store') }}" method="POST" id="peminjamanForm">
                            @csrf

                            {{-- Dynamic Form Container --}}
                            <div id="alat-container">
                                <div class="alat-row mb-3 p-3 border rounded bg-light" data-row-id="0">
                                    <div class="row align-items-end">
                                        <div class="col-md-4">
                                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                                            <select class="form-select kategori-select" name="alat[0][kategori_id]"
                                                required>
                                                <option value="">-- Pilih Kategori --</option>
                                                @foreach ($kategoris as $kategori)
                                                    <option value="{{ $kategori->id }}">{{ $kategori->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label">Alat <span class="text-danger">*</span></label>
                                            <select class="form-select alat-select" name="alat[0][alat_id]" required
                                                disabled>
                                                <option value="">-- Pilih Kategori Dulu --</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Jumlah <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control jumlah-input"
                                                name="alat[0][quantity]" value="1" min="1" disabled required>
                                            <small class="text-muted stok-info d-none">Stok: <span
                                                    class="stok-value">0</span></small>
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn-danger remove-row w-100" disabled>
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <button type="button" class="btn btn-primary" id="addAlatBtn">
                                    <i class="bi bi-plus-circle me-2"></i>Tambah Alat
                                </button>
                            </div>

                            <hr>

                            <div class="mb-3">
                                <label for="durasi_hari" class="form-label">Durasi Peminjaman (hari) <span
                                        class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('durasi_hari') is-invalid @enderror"
                                    id="durasi_hari" name="durasi_hari" value="{{ old('durasi_hari', 1) }}" min="1"
                                    max="30" required>
                                <div class="form-text">Maksimal 30 hari.</div>
                                @error('durasi_hari')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <textarea class="form-control" id="keterangan" name="keterangan" rows="3"
                                    placeholder="Tambahkan keterangan jika diperlukan...">{{ old('keterangan') }}</textarea>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success" id="submitBtn" disabled>
                                    <i class="bi bi-check-circle me-2"></i>Ajukan Peminjaman
                                </button>
                                <a href="{{ route('user.peminjaman') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left me-2"></i>Kembali
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const container = document.getElementById('alat-container');
                const addAlatBtn = document.getElementById('addAlatBtn');
                const submitBtn = document.getElementById('submitBtn');
                let rowCounter = 1;

                // Kategori data from server
                const kategoris = @json($kategoris->load('alat'));

                function getSelectedAlatIds() {
                    const selectedIds = [];
                    document.querySelectorAll('.alat-select').forEach(select => {
                        if (select.value) {
                            selectedIds.push(parseInt(select.value));
                        }
                    });
                    return selectedIds;
                }

                function populateAlatOptions(kategoriId, excludeIds = []) {
                    let alat = [];
                    const kategori = kategoris.find(k => k.id == kategoriId);
                    if (kategori) {
                        alat = kategori.alat.filter(alat => !excludeIds.includes(alat.id));
                    }
                    return alat;
                }

                function updateSubmitButton() {
                    const alatSelects = document.querySelectorAll('.alat-select');
                    let hasValidSelection = false;

                    alatSelects.forEach(select => {
                        if (select.value && select.value !== '') {
                            hasValidSelection = true;
                        }
                    });

                    submitBtn.disabled = !hasValidSelection;
                }

                function loadAlats(row, kategoriId, selectedAlatId = null) {
                    const alatSelect = row.querySelector('.alat-select');
                    const stokInfo = row.querySelector('.stok-info');
                    const quantityInput = row.querySelector('.jumlah-input');
                    const removeBtn = row.querySelector('.remove-row');

                    if (!kategoriId) {
                        alatSelect.innerHTML = '<option value="">-- Pilih Kategori Dulu --</option>';
                        alatSelect.disabled = true;
                        quantityInput.disabled = true;
                        removeBtn.disabled = true;
                        stokInfo.classList.add('d-none');
                        updateSubmitButton();
                        return;
                    }

                    const excludeIds = getSelectedAlatIds();
                    const alat = populateAlatOptions(kategoriId, excludeIds);

                    if (alat.length === 0) {
                        alatSelect.innerHTML = '<option value="">-- Tidak ada alat tersedia --</option>';
                    } else {
                        let options = '<option value="">-- Pilih Alat --</option>';
                        alat.forEach(alat => {
                            const selected = selectedAlatId == alat.id ? 'selected' : '';
                            options +=
                                `<option value="${alat.id}" ${selected}>${alat.name} (Stok: ${alat.quantity})</option>`;
                        });
                        alatSelect.innerHTML = options;
                    }

                    alatSelect.disabled = false;
                    quantityInput.disabled = true;
                    removeBtn.disabled = false;
                    stokInfo.classList.add('d-none');
                    updateSubmitButton();
                }

                function createNewRow() {
                    const row = document.createElement('div');
                    row.className = 'alat-row mb-3 p-3 border rounded bg-light';
                    row.dataset.rowId = rowCounter;

                    let options = '<option value="">-- Pilih Kategori --</option>';
                    kategoris.forEach(kategori => {
                        options += `<option value="${kategori.id}">${kategori.name}</option>`;
                    });

                    row.innerHTML = `
                <div class="row align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select class="form-select kategori-select" name="alat[${rowCounter}][kategori_id]" required>
                            ${options}
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Alat <span class="text-danger">*</span></label>
                        <select class="form-select alat-select" name="alat[${rowCounter}][alat_id]" required disabled>
                            <option value="">-- Pilih Kategori Dulu --</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Jumlah <span class="text-danger">*</span></label>
                        <input type="number" class="form-control jumlah-input" 
                               name="alat[${rowCounter}][quantity]" value="1" min="1" 
                               disabled required>
                        <small class="text-muted stok-info d-none">Stok: <span class="stok-value">0</span></small>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger remove-row w-100" disabled>
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            `;

                    container.appendChild(row);
                    rowCounter++;

                    attachRowEvents(row);
                    updateSubmitButton();
                }

                function attachRowEvents(row) {
                    const kategoriSelect = row.querySelector('.kategori-select');
                    const alatSelect = row.querySelector('.alat-select');
                    const jumlahInput = row.querySelector('.jumlah-input');
                    const removeBtn = row.querySelector('.remove-row');
                    const stokInfo = row.querySelector('.stok-info');
                    const stokValue = row.querySelector('.stok-value');

                    kategoriSelect.addEventListener('change', function() {
                        loadAlats(row, this.value);
                        jumlahInput.value = 1;
                        jumlahInput.max = 1;
                    });

                    alatSelect.addEventListener('change', function() {
                        const selectedOption = this.options[this.selectedIndex];
                        if (this.value) {
                            // Extract stock from option text
                            const match = selectedOption.text.match(/\(Stok: (\d+)\)/);
                            const stok = match ? parseInt(match[1]) : 0;

                            jumlahInput.max = stok;
                            if (parseInt(jumlahInput.value) > stok) {
                                jumlahInput.value = stok;
                            }
                            jumlahInput.disabled = false;

                            stokInfo.classList.remove('d-none');
                            stokValue.textContent = stok;
                        } else {
                            jumlahInput.disabled = true;
                            jumlahInput.value = 1;
                            stokInfo.classList.add('d-none');
                        }
                        updateSubmitButton();
                    });

                    jumlahInput.addEventListener('change', function() {
                        const max = parseInt(this.max);
                        if (parseInt(this.value) > max) {
                            this.value = max;
                        }
                        if (parseInt(this.value) < 1) {
                            this.value = 1;
                        }
                    });

                    removeBtn.addEventListener('click', function() {
                        row.remove();
                        updateSubmitButton();

                        // Update first row remove button state
                        const firstRowRemoveBtn = container.querySelector('.alat-row').querySelector(
                            '.remove-row');
                        const allRows = container.querySelectorAll('.alat-row');
                        firstRowRemoveBtn.disabled = allRows.length <= 1;
                    });
                }

                // Add Alat button click
                addAlatBtn.addEventListener('click', createNewRow);

                // Initialize first row events
                const firstRow = container.querySelector('.alat-row');
                attachRowEvents(firstRow);

                // Enable remove button if more than one row (after page reload with errors)
                const allRows = container.querySelectorAll('.alat-row');
                if (allRows.length > 1) {
                    allRows.forEach(row => {
                        row.querySelector('.remove-row').disabled = false;
                    });
                }
            });
        </script>
    @endpush
@endsection

@extends('admin.layout')

@section('title', 'Edit Jadwal PPDB')

@section('content')
    <div class="main-content">
        <div class="page-header">
            <h2 class="page-title">Edit Jadwal PPDB</h2>
            <div class="breadcrumb">
                <a href="{{ route('content.dashboard') }}">Dashboard</a> / 
                <a href="{{ route('content.jadwal') }}">Jadwal PPDB</a> / 
                <span>Edit</span>
            </div>
        </div>

        <form action="{{ route('content.jadwal.update', $schedule->id_gelombang) }}" method="POST" class="schedule-form">
            @csrf
            @method('PUT')
            
            <div class="form-card">
                <div class="form-section">
                    <h3 class="section-title">Informasi Gelombang</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="id_program" class="form-label">Program <span class="required">*</span></label>
                            <select name="id_program" id="id_program" class="form-control" required>
                                <option value="">Pilih Program</option>
                                @foreach ($programs as $program)
                                    <option value="{{ $program->id_program }}" {{ old('id_program', $schedule->id_program) == $program->id_program ? 'selected' : '' }}>
                                        {{ $program->nama_program }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_program')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="gelombang" class="form-label">Gelombang <span class="required">*</span></label>
                            <input type="text" name="gelombang" id="gelombang" class="form-control" 
                                   value="{{ old('gelombang', $schedule->gelombang) }}" required>
                            @error('gelombang')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="harga_formulir" class="form-label">Harga Formulir <span class="required">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="harga_formulir" id="harga_formulir" class="form-control" 
                                       value="{{ old('harga_formulir', $schedule->harga_formulir) }}" required>
                            </div>
                            @error('harga_formulir')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3 class="section-title">Periode Pendaftaran</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="tanggal_mulai" class="form-label">Tanggal Mulai <span class="required">*</span></label>
                            <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control" 
                                   value="{{ old('tanggal_mulai', $schedule->tanggal_mulai ? $schedule->tanggal_mulai->format('Y-m-d') : '') }}" required>
                            @error('tanggal_mulai')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="tanggal_selesai" class="form-label">Tanggal Selesai <span class="required">*</span></label>
                            <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control" 
                                   value="{{ old('tanggal_selesai', $schedule->tanggal_selesai ? $schedule->tanggal_selesai->format('Y-m-d') : '') }}" required>
                            @error('tanggal_selesai')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <textarea name="keterangan" id="keterangan" class="form-control" rows="3">{{ old('keterangan', $schedule->keterangan) }}</textarea>
                            @error('keterangan')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <div class="section-header">
                        <h3 class="section-title">Detail Biaya</h3>
                        <button type="button" class="btn-add" onclick="addBiayaField()">
                            <i class="fas fa-plus"></i> Tambah Biaya
                        </button>
                    </div>
                    
                    <div id="biaya-container" class="biaya-container">
                        @foreach ($schedule->detailBiaya as $index => $biaya)
                            <div class="biaya-item">
                                <div class="biaya-row">
                                    <div class="form-group">
                                        <label class="form-label">Nama Biaya <span class="required">*</span></label>
                                        <input type="text" name="detail_biaya[{{ $index }}][nama_biaya]" 
                                               value="{{ old('detail_biaya.' . $index . '.nama_biaya', $biaya->nama_biaya) }}" 
                                               class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Nominal <span class="required">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text">Rp</span>
                                            <input type="number" name="detail_biaya[{{ $index }}][nominal]" 
                                                   value="{{ old('detail_biaya.' . $index . '.nominal', $biaya->nominal) }}" 
                                                   class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Keterangan</label>
                                    <textarea name="detail_biaya[{{ $index }}][keterangan]" class="form-control" rows="2">{{ old('detail_biaya.' . $index . '.keterangan', $biaya->keterangan) }}</textarea>
                                </div>
                                <button type="button" class="btn-remove" onclick="removeBiayaField(this)">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="form-section">
                    <h3 class="section-title">Statistik Pendaftar</h3>
                    <div class="info-box">
                        <div class="info-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="info-content">
                            <h4>Total Pendaftar</h4>
                            <p>{{ $schedule->calonSiswa->count() }} orang</p>
                            <small class="text-muted">Data pendaftar tidak dapat diubah di halaman ini</small>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('content.jadwal') }}" class="btn-cancel">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
    :root {
        --primary-color: #4361ee;
        --primary-hover: #3a56d4;
        --secondary-color: #6c757d;
        --success-color: #4bb543;
        --danger-color: #f44336;
        --light-color: #f8f9fa;
        --dark-color: #212529;
        --border-color: #dee2e6;
        --border-radius: 8px;
        --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        --transition: all 0.3s ease;
    }

    /* Base Styles */
    .main-content {
        flex: 1;
        padding: 2rem;
        max-width: 1200px;
        margin: 0 auto;
        width: 100%;
        box-sizing: border-box;
    }

    .page-header {
        margin-bottom: 2rem;
    }

    .page-title {
        font-size: 1.75rem;
        color: var(--dark-color);
        margin-bottom: 0.5rem;
        font-weight: 600;
    }

    .breadcrumb {
        font-size: 0.9rem;
        color: var(--secondary-color);
    }

    .breadcrumb a {
        color: var(--primary-color);
        text-decoration: none;
        transition: var(--transition);
    }

    .breadcrumb a:hover {
        text-decoration: underline;
    }

    /* Form Card */
    .form-card {
        background: #fff;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        padding: 2rem;
        margin-bottom: 2rem;
    }

    /* Form Sections */
    .form-section {
        margin-bottom: 2rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid var(--border-color);
    }

    .form-section:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .section-title {
        font-size: 1.25rem;
        color: var(--dark-color);
        font-weight: 600;
        margin: 0;
    }

    /* Form Grid */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1.5rem;
    }

    /* Form Groups */
    .form-group {
        margin-bottom: 1rem;
    }

    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: var(--dark-color);
    }

    .required {
        color: var(--danger-color);
        margin-left: 0.2rem;
    }

    .form-control {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius);
        font-size: 1rem;
        transition: var(--transition);
    }

    .form-control:focus {
        border-color: var(--primary-color);
        outline: none;
        box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
    }

    textarea.form-control {
        min-height: 100px;
        resize: vertical;
    }

    .form-error {
        color: var(--danger-color);
        font-size: 0.85rem;
        margin-top: 0.25rem;
        display: block;
    }

    /* Input Group */
    .input-group {
        display: flex;
    }

    .input-group-text {
        padding: 0.75rem;
        background-color: var(--light-color);
        border: 1px solid var(--border-color);
        border-right: none;
        border-radius: var(--border-radius) 0 0 var(--border-radius);
        color: var(--secondary-color);
    }

    .input-group .form-control {
        border-radius: 0 var(--border-radius) var(--border-radius) 0;
    }

    /* Biaya Container */
    .biaya-container {
        margin-top: 1rem;
    }

    .biaya-item {
        background: var(--light-color);
        border-radius: var(--border-radius);
        padding: 1rem;
        margin-bottom: 1rem;
        position: relative;
    }

    .biaya-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .btn-remove {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        background: none;
        border: none;
        color: var(--danger-color);
        cursor: pointer;
        font-size: 0.85rem;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        transition: var(--transition);
    }

    .btn-remove:hover {
        background: rgba(244, 67, 54, 0.1);
    }

    /* Info Box */
    .info-box {
        display: flex;
        align-items: center;
        background: var(--light-color);
        border-radius: var(--border-radius);
        padding: 1.5rem;
    }

    .info-icon {
        font-size: 2rem;
        color: var(--primary-color);
        margin-right: 1.5rem;
    }

    .info-content h4 {
        margin: 0 0 0.5rem 0;
        font-size: 1.1rem;
        color: var(--dark-color);
    }

    .info-content p {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--primary-color);
    }

    .text-muted {
        color: var(--secondary-color);
        font-size: 0.85rem;
    }

    /* Buttons */
    .btn-add {
        background: var(--primary-color);
        color: white;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: var(--border-radius);
        cursor: pointer;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: var(--transition);
    }

    .btn-add:hover {
        background: var(--primary-hover);
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 1rem;
        margin-top: 2rem;
    }

    .btn-submit {
        background: var(--primary-color);
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: var(--border-radius);
        cursor: pointer;
        font-size: 1rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: var(--transition);
    }

    .btn-submit:hover {
        background: var(--primary-hover);
        transform: translateY(-2px);
    }

    .btn-cancel {
        background: white;
        color: var(--secondary-color);
        border: 1px solid var(--border-color);
        padding: 0.75rem 1.5rem;
        border-radius: var(--border-radius);
        cursor: pointer;
        font-size: 1rem;
        font-weight: 500;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: var(--transition);
    }

    .btn-cancel:hover {
        background: var(--light-color);
        color: var(--dark-color);
    }

    /* Responsive Styles */
    @media (max-width: 992px) {
        .main-content {
            padding: 1.5rem;
        }
        
        .form-grid {
            grid-template-columns: 1fr;
        }
        
        .biaya-row {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .main-content {
            padding: 1rem;
        }
        
        .page-title {
            font-size: 1.5rem;
        }
        
        .form-card {
            padding: 1.5rem;
        }
        
        .section-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .btn-submit, .btn-cancel {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 576px) {
        .form-card {
            padding: 1rem;
        }
        
        .info-box {
            flex-direction: column;
            text-align: center;
        }
        
        .info-icon {
            margin-right: 0;
            margin-bottom: 1rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    let biayaIndex = {{ $schedule->detailBiaya->count() }};
    
    function addBiayaField() {
        const container = document.getElementById('biaya-container');
        const newField = document.createElement('div');
        newField.className = 'biaya-item';
        newField.innerHTML = `
            <div class="biaya-row">
                <div class="form-group">
                    <label class="form-label">Nama Biaya <span class="required">*</span></label>
                    <input type="text" name="detail_biaya[${biayaIndex}][nama_biaya]" 
                           class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Nominal <span class="required">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" name="detail_biaya[${biayaIndex}][nominal]" 
                               class="form-control" required>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Keterangan</label>
                <textarea name="detail_biaya[${biayaIndex}][keterangan]" class="form-control" rows="2"></textarea>
            </div>
            <button type="button" class="btn-remove" onclick="removeBiayaField(this)">
                <i class="fas fa-trash"></i> Hapus
            </button>
        `;
        container.appendChild(newField);
        biayaIndex++;
    }
    
    function removeBiayaField(button) {
        const item = button.closest('.biaya-item');
        if (item && confirm('Apakah Anda yakin ingin menghapus biaya ini?')) {
            item.remove();
        }
    }
</script>
@endpush
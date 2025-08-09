@extends('admin.layout')

@section('title', 'Edit Data SDIT')

@section('content')
    <div class="data-section card">
        <div class="card-header bg-white">
            <h3 class="card-title">Edit Data SDIT</h3>
        </div>
        
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle mr-2"></i>
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <ul class="mb-0 pl-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <form action="{{ route('content.sistem.sdit.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="form-row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="judul" class="form-label">Judul</label>
                            <input type="text" name="judul" id="judul" class="form-control form-control-lg" 
                                   value="{{ old('judul', $item->judul) }}" required maxlength="255"
                                   placeholder="Masukkan judul SDIT">
                        </div>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" id="deskripsi" class="form-control form-control-lg" rows="8"
                                      placeholder="Masukkan deskripsi SDIT">{{ old('deskripsi', $item->deskripsi) }}</textarea>
                        </div>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="gambar" class="form-label">Gambar</label>
                            <div class="mb-3">
                                @if ($item->gambar)
                                    <div class="current-image-container">
                                        <p class="text-muted mb-2">Gambar saat ini:</p>
                                        <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}" 
                                             class="img-thumbnail current-image">
                                        <div class="mt-3">
                                            <button type="button" class="btn btn-sm btn-outline-danger" id="remove-image-btn">
                                                <i class="fas fa-trash-alt mr-1"></i> Hapus Gambar
                                            </button>
                                        </div>
                                        <input type="hidden" name="remove_image" id="remove-image" value="0">
                                    </div>
                                @else
                                    <p class="text-muted">Tidak ada gambar yang diunggah</p>
                                @endif
                            </div>
                            <div class="custom-file">
                                <input type="file" name="gambar" id="gambar" class="custom-file-input form-control-lg" 
                                       accept="image/jpeg,image/png,image/jpg">
                                <label class="custom-file-label" for="gambar">Pilih file gambar (biarkan kosong jika tidak ingin mengganti)</label>
                            </div>
                            <small class="form-text text-muted">Format yang didukung: JPEG, PNG, JPG. Ukuran maksimal: 2MB</small>
                        </div>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="urutan" class="form-label">Urutan</label>
                            <input type="number" name="urutan" id="urutan" class="form-control form-control-lg" 
                                   value="{{ old('urutan', $item->urutan) }}" required min="0"
                                   placeholder="Masukkan urutan tampilan">
                        </div>
                    </div>
                </div>
                
                <div class="form-footer mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save mr-2"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('content.sistem') }}" class="btn btn-outline-secondary btn-lg">
                        <i class="fas fa-arrow-left mr-2"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('styles')
<style>
    :root {
        --primary: #4e73df;
        --primary-hover: #3a5ec2;
        --secondary: #858796;
        --secondary-hover: #717384;
        --success: #1cc88a;
        --danger: #e74a3b;
        --warning: #f6c23e;
        --info: #36b9cc;
        --light: #f8f9fc;
        --dark: #5a5c69;
        --white: #ffffff;
        --gray: #dddfeb;
        --gray-dark: #b7b9cc;
    }
    
    body {
        background-color: #f8f9fc;
        font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    }
    
    .data-section {
        border: none;
        border-radius: 0.5rem;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        margin: 2rem auto;
        max-width: 1200px;
    }
    
    .card-header {
        background-color: var(--white);
        border-bottom: 1px solid #e3e6f0;
        padding: 1.5rem 2rem;
        border-radius: 0.5rem 0.5rem 0 0 !important;
    }
    
    .card-title {
        font-weight: 700;
        font-size: 1.5rem;
        color: var(--dark);
        margin-bottom: 0;
    }
    
    .card-body {
        padding: 2rem;
    }
    
    .alert {
        border-radius: 0.5rem;
        padding: 1.25rem 1.5rem;
        border: none;
        margin-bottom: 1.5rem;
    }
    
    .alert-success {
        background-color: rgba(28, 200, 138, 0.1);
        color: var(--success);
        border-left: 4px solid var(--success);
    }
    
    .alert-danger {
        background-color: rgba(231, 74, 59, 0.1);
        color: var(--danger);
        border-left: 4px solid var(--danger);
    }
    
    .alert ul {
        margin-bottom: 0;
    }
    
    .form-label {
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 0.75rem;
        display: block;
        font-size: 1rem;
    }
    
    .form-control, .form-control-lg {
        border: 1px solid #d1d3e2;
        border-radius: 0.5rem;
        padding: 1rem 1.25rem;
        font-size: 1rem;
        transition: all 0.3s ease;
        height: auto;
        width: 100%;
    }
    
    .form-control:focus, .form-control-lg:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
    }
    
    .form-control::placeholder {
        color: #b7b9cc;
        opacity: 1;
    }
    
    textarea.form-control {
        min-height: 180px;
        resize: vertical;
    }
    
    .custom-file {
        margin-bottom: 0.75rem;
    }
    
    .custom-file-input {
        height: calc(3.5rem + 2px);
    }
    
    .custom-file-label {
        padding: 1rem 1.25rem;
        height: calc(3.5rem + 2px);
        border-radius: 0.5rem;
        border: 1px solid #d1d3e2;
        font-size: 1rem;
        color: #6e707e;
        background-color: var(--white);
    }
    
    .custom-file-label::after {
        height: calc(3.5rem + 1px);
        padding: 1rem 1.25rem;
        background-color: #eaecf4;
        color: var(--dark);
        border-left: 1px solid #d1d3e2;
        border-radius: 0 0.5rem 0.5rem 0;
    }
    
    .current-image-container {
        margin-bottom: 1.5rem;
        text-align: center;
    }
    
    .current-image {
        max-width: 100%;
        height: auto;
        max-height: 300px;
        border-radius: 0.5rem;
        box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.1);
        margin-bottom: 1rem;
    }
    
    .form-footer {
        display: flex;
        gap: 1rem;
        padding-top: 1.5rem;
        border-top: 1px solid #e3e6f0;
        margin-top: 2rem;
    }
    
    .btn {
        font-weight: 600;
        padding: 1rem 2rem;
        border-radius: 0.5rem;
        font-size: 1rem;
        line-height: 1.5;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    
    .btn-lg {
        padding: 1.25rem 2.5rem;
        font-size: 1.1rem;
    }
    
    .btn-primary {
        background-color: var(--primary);
        border-color: var(--primary);
    }
    
    .btn-primary:hover {
        background-color: var(--primary-hover);
        border-color: var(--primary-hover);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    
    .btn-outline-secondary {
        color: var(--secondary);
        border-color: var(--secondary);
    }
    
    .btn-outline-secondary:hover {
        background-color: var(--secondary);
        border-color: var(--secondary);
        color: var(--white);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    
    .btn-outline-danger {
        color: var(--danger);
        border-color: var(--danger);
    }
    
    .btn-outline-danger:hover {
        background-color: var(--danger);
        border-color: var(--danger);
        color: var(--white);
    }
    
    .img-thumbnail {
        padding: 0.5rem;
        background-color: var(--white);
        border: 1px solid #dddfeb;
    }
    
    /* Animation for form elements */
    .form-group {
        transition: all 0.3s ease;
        margin-bottom: 1.75rem;
    }
    
    /* Responsive adjustments */
    @media (max-width: 992px) {
        .card-body {
            padding: 1.5rem;
        }
    }
    
    @media (max-width: 768px) {
        .card-body {
            padding: 1.25rem;
        }
        
        .form-footer {
            flex-direction: column;
            gap: 1rem;
        }
        
        .btn {
            width: 100%;
        }
        
        .form-control, .form-control-lg {
            padding: 0.875rem 1rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Show filename when file is selected
    document.querySelector('.custom-file-input').addEventListener('change', function(e) {
        var fileName = document.getElementById("gambar").files[0]?.name || 'Pilih file gambar';
        var nextSibling = e.target.nextElementSibling;
        nextSibling.innerText = fileName;
    });
    
    // Handle image removal
    document.getElementById('remove-image-btn')?.addEventListener('click', function() {
        const removeInput = document.getElementById('remove-image');
        const currentImageContainer = document.querySelector('.current-image-container');
        
        if (confirm('Apakah Anda yakin ingin menghapus gambar ini?')) {
            removeInput.value = '1';
            currentImageContainer.innerHTML = `
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Gambar akan dihapus saat perubahan disimpan
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            `;
        }
    });
</script>
@endpush
@extends('admin.layout')

@section('content')
<!-- Bootstrap CSS CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<!-- Dropzone CSS -->
<link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css">

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0 overflow-hidden">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-primary"><i class="bi bi-newspaper me-2"></i>Edit Berita</h5>
                    <a href="{{ route('content.sistem') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body p-4">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('content.sistem.berita.update', $berita->id_berita) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="row g-4">
                            <!-- Left Column -->
                            <div class="col-lg-8">
                                <div class="card border-0 shadow-sm mb-4">
                                    <div class="card-header bg-light border-bottom">
                                        <h6 class="mb-0 text-uppercase fw-bold"><i class="bi bi-pencil-square me-2"></i>Informasi Berita</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="judul" class="form-label">Judul Berita <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control rounded-3 shadow-sm" id="judul" name="judul" value="{{ old('judul', $berita->judul) }}" required>
                                            <div class="invalid-feedback">Judul berita wajib diisi</div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="deskripsi" class="form-label">Deskripsi</label>
                                            <textarea class="form-control rounded-3 shadow-sm" id="deskripsi" name="deskripsi" rows="5">{{ old('deskripsi', $berita->deskripsi) }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-lg-4">
                                <div class="card border-0 shadow-sm mb-4">
                                    <div class="card-header bg-light border-bottom">
                                        <h6 class="mb-0 text-uppercase fw-bold"><i class="bi bi-gear me-2"></i>Pengaturan</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="id_program" class="form-label">Program <span class="text-danger">*</span></label>
                                            <select class="form-select rounded-3 shadow-sm" id="id_program" name="id_program" required>
                                                @foreach ($programs as $program)
                                                    <option value="{{ $program->id_program }}" {{ $berita->id_program == $program->id_program ? 'selected' : '' }}>
                                                        {{ $program->nama_program }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label for="tanggal_publikasi" class="form-label">Tanggal Publikasi</label>
                                            <input type="date" class="form-control rounded-3 shadow-sm" id="tanggal_publikasi" name="tanggal_publikasi" value="{{ old('tanggal_publikasi', $berita->tanggal_publikasi->format('Y-m-d')) }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="card border-0 shadow-sm mb-4">
                                    <div class="card-header bg-light border-bottom">
                                        <h6 class="mb-0 text-uppercase fw-bold"><i class="bi bi-image me-2"></i>Gambar Utama</h6>
                                    </div>
                                    <div class="card-body">
                                        @if ($berita->gambar_utama)
                                            <div class="mb-3 text-center">
                                                <img src="{{ Storage::url($berita->gambar_utama) }}" alt="Gambar Utama" class="img-fluid rounded-3 shadow-sm mb-2 border" style="max-height: 200px; width: 100%; object-fit: cover;">
                                                <div class="form-check form-switch d-flex justify-content-center">
                                                    <input class="form-check-input me-2" type="checkbox" id="hapus_gambar" name="hapus_gambar">
                                                    <label class="form-check-label text-danger" for="hapus_gambar">
                                                        Hapus gambar ini
                                                    </label>
                                                </div>
                                            </div>
                                        @endif

                                        <div class="file-upload-area p-4 rounded-3 border border-dashed bg-light text-center">
                                            <i class="bi bi-cloud-arrow-up display-5 text-muted mb-3"></i>
                                            <h6 class="mb-2">Upload Gambar Baru</h6>
                                            <p class="small text-muted mb-3">Format: JPG, PNG. Maksimal 2MB</p>
                                            <input type="file" class="form-control rounded-3 shadow-sm d-none" id="gambar_utama" name="gambar_utama" accept="image/jpeg,image/png,image/jpg">
                                            <label for="gambar_utama" class="btn btn-sm btn-primary rounded-pill px-4">
                                                <i class="bi bi-upload me-1"></i> Pilih File
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Gallery Section -->
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-light border-bottom">
                                <h6 class="mb-0 text-uppercase fw-bold"><i class="bi bi-images me-2"></i>Galeri Berita</h6>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    @foreach ($galeri as $index => $item)
                                        <div class="col-md-4 col-6">
                                            <div class="card h-100 border shadow-sm gallery-item">
                                                <div class="card-body p-3">
                                                    <div class="position-relative">
                                                        <img src="{{ Storage::url($item->gambar) }}" class="img-fluid rounded-2 mb-2" alt="Galeri {{ $index + 1 }}" style="height: 120px; width: 100%; object-fit: cover;">
                                                        <a href="{{ route('content.sistem.berita.galeri.destroy', $item->id_galeri) }}" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 rounded-circle" onclick="return confirm('Hapus gambar ini?')">
                                                            <i class="bi bi-trash"></i>
                                                        </a>
                                                    </div>
                                                    <input type="hidden" name="existing_gambar[{{ $index }}][id_galeri]" value="{{ $item->id_galeri }}">
                                                    <div class="file-upload-replace mt-2">
                                                        <input type="file" class="form-control form-control-sm d-none" id="existing_gambar_{{ $index }}" name="existing_gambar[{{ $index }}][gambar]" accept="image/jpeg,image/png,image/jpg">
                                                        <label for="existing_gambar_{{ $index }}" class="btn btn-sm btn-outline-secondary w-100">
                                                            <i class="bi bi-arrow-repeat me-1"></i> Ganti Gambar
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach

                                    <div class="col-md-4 col-6">
                                        <div class="card h-100 border border-dashed hover-shadow gallery-upload-area">
                                            <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                                                <i class="bi bi-plus-circle display-6 text-muted mb-2"></i>
                                                <h6 class="text-muted">Tambah Gambar</h6>
                                                <input type="file" class="d-none" id="gambar_bundle" name="gambar_bundle[]" multiple accept="image/jpeg,image/png,image/jpg">
                                                <label for="gambar_bundle" class="btn btn-sm btn-primary rounded-pill mt-2 px-4">
                                                    <i class="bi bi-upload me-1"></i> Pilih File
                                                </label>
                                                <small class="text-muted text-center mt-2">Drag & drop atau klik untuk upload</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="reset" class="btn btn-outline-secondary me-3 rounded-pill px-4">
                                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                            </button>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">
                                <i class="bi bi-save2 me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Dropzone JS -->
<script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>

<style>
    .file-upload-area {
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .file-upload-area:hover {
        border-color: #0d6efd !important;
        background-color: rgba(13, 110, 253, 0.05) !important;
    }
    
    .gallery-item {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .gallery-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
    
    .gallery-upload-area {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .gallery-upload-area:hover {
        border-color: #0d6efd !important;
        background-color: rgba(13, 110, 253, 0.05);
    }
    
    .card-header {
        padding: 1rem 1.25rem;
    }
    
    .form-control, .form-select, .input-group-text {
        border-radius: 0.5rem !important;
    }
    
    .btn {
        transition: all 0.2s ease;
    }
    
    .btn-primary {
        background-color: #0d6efd;
        border-color: #0d6efd;
    }
    
    .btn-primary:hover {
        background-color: #0b5ed7;
        border-color: #0a58ca;
    }
    
    .btn-outline-secondary:hover {
        background-color: #f8f9fa;
    }
    
    .invalid-feedback {
        font-size: 0.85rem;
    }
    
    .was-validated .form-control:invalid, 
    .was-validated .form-select:invalid {
        border-color: #dc3545;
    }
    
    .was-validated .form-control:valid, 
    .was-validated .form-select:valid {
        border-color: #198754;
    }
</style>

<script>
    // Form validation
    (function () {
        'use strict'
        
        var forms = document.querySelectorAll('.needs-validation')
        
        Array.prototype.slice.call(forms)
            .forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    
                    form.classList.add('was-validated')
                }, false)
            })
    })()
    
    // Preview image before upload
    document.getElementById('gambar_utama').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                const preview = document.createElement('img');
                preview.src = event.target.result;
                preview.className = 'img-fluid rounded-3 shadow-sm mb-2 border';
                preview.style = 'max-height: 200px; width: 100%; object-fit: cover;';
                
                const uploadArea = document.querySelector('.file-upload-area');
                uploadArea.innerHTML = '';
                uploadArea.appendChild(preview);
                
                // Add checkbox to remove image
                const checkboxDiv = document.createElement('div');
                checkboxDiv.className = 'form-check form-switch d-flex justify-content-center';
                checkboxDiv.innerHTML = `
                    <input class="form-check-input me-2" type="checkbox" id="hapus_gambar_baru" name="hapus_gambar_baru">
                    <label class="form-check-label text-danger" for="hapus_gambar_baru">
                        Hapus gambar ini
                    </label>
                `;
                uploadArea.appendChild(checkboxDiv);
            };
            reader.readAsDataURL(file);
        }
    });
    
    // Initialize Dropzone for multiple file uploads
    Dropzone.autoDiscover = false;
    const dropzone = new Dropzone("#gambar_bundle", {
        url: "/file/post",
        autoProcessQueue: false,
        uploadMultiple: true,
        parallelUploads: 10,
        maxFiles: 10,
        acceptedFiles: "image/jpeg,image/png,image/jpg",
        addRemoveLinks: true,
        dictDefaultMessage: "Drop files here or click to upload",
        dictRemoveFile: "Remove",
        init: function() {
            this.on("addedfile", function(file) {
                console.log("File added: " + file.name);
            });
        }
    });
</script>
@endsection
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran TKIT Ar-Royyan</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --green-primary: #2C6B51; 
            --green-secondary: #4CAF7D;
            --green-light: #E8F5F0;
            --white-smoke: #F8F9FA;
            --dark-text: #2D3436;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--green-light);
            color: var(--dark-text);
            line-height: 1.6;
        }

        .form-container {
            max-width: 900px;
            margin: 3rem auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            padding: 2rem;
        }

        .form-section {
            margin-bottom: 2.5rem;
        }

        .form-section h3 {
            color: var(--green-primary);
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--green-secondary);
        }

        .form-label {
            font-weight: 500;
        }

        .form-control, .form-select {
            border-radius: 10px;
            padding: 0.6rem 1rem;
            border: 1px solid #ced4da;
        }

        .form-check-input:checked {
            background-color: var(--green-primary);
            border-color: var(--green-primary);
        }

        .btn-green {
            background-color: var(--green-primary);
            color: white;
            padding: 0.6rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-green:hover {
            background-color: var(--green-secondary);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .transport-icon {
            width: 2.5rem;
            height: 2.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 0.5rem;
            color: var(--green-primary);
            border: 2px solid var(--green-primary);
            border-radius: 8px;
            font-size: 1.2rem;
        }

        .transport-option {
            cursor: pointer;
        }

        .transport-option.active .transport-icon {
            background-color: var(--green-primary);
            color: white;
        }

        .file-upload {
            border: 2px dashed #ced4da;
            border-radius: 10px;
            padding: 1rem;
            text-align: center;
            color: #6c757d;
            transition: all 0.3s ease;
        }

        .file-upload:hover {
            border-color: var(--green-primary);
            background-color: #f8f9fa;
        }

        .form-check-label {
            cursor: pointer;
        }

        /* Custom Ojek Icon */
        .ojek-icon {
            font-size: 2rem;
            margin-top: -5px;
        }

        /* Medical Section Styling */
        .medical-section {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
        }

        .medical-subsection {
            margin-bottom: 2rem;
        }

        .medical-table {
            width: 100%;
            border-collapse: collapse;
        }

        .medical-table th, .medical-table td {
            padding: 0.5rem;
            vertical-align: top;
        }

        .medical-table th {
            width: 20%;
            font-weight: 500;
        }

        .medical-table .form-check-input {
            margin-right: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container" data-aos="fade-up">
            <div class="text-center mb-4">
                <h1 class="fw-bold mb-2">FORMULIR PENDAFTARAN</h1>
                <h3 class="h5 fw-bold text-muted">TKIT AR-ROYYAN</h3>
                <p class="small text-muted">Jl. Cikambangan No. 20 RT. 003/RW 002, Kalimulya, Cilodong, Depok</p>
            </div>

            <form>
                <!-- Nomor Pendaftaran -->
                <div class="form-section">
                    <h3 class="h5">Nomor Pendaftaran & Tahun Ajaran</h3>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nomor Pendaftaran</label>
                            <input type="text" class="form-control" placeholder="Nomor Pendaftaran">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tahun Ajaran</label>
                            <input type="text" class="form-control" placeholder="2025/2026">
                        </div>
                    </div>
                </div>

                <!-- Identitas Siswa -->
                <div class="form-section">
                    <h3 class="h5">Identitas Calon Siswa</h3>
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" placeholder="Nama Lengkap">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Nama Panggilan</label>
                            <input type="text" class="form-control" placeholder="Nama Panggilan">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jenis Kelamin</label>
                            <select class="form-select">
                                <option selected>Pilih Jenis Kelamin</option>
                                <option value="laki">Laki-laki</option>
                                <option value="perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NIK (Nomor Induk Kependudukan)</label>
                            <input type="text" class="form-control" placeholder="NIK">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kewarganegaraan</label>
                            <input type="text" class="form-control" placeholder="Kewarganegaraan">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tempat & Tanggal Lahir</label>
                            <input type="date" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Agama</label>
                            <select class="form-select">
                                <option selected>Pilih Agama</option>
                                <option value="islam">Islam</option>
                                <option value="kristen">Kristen</option>
                                <option value="katolik">Katolik</option>
                                <option value="hindu">Hindu</option>
                                <option value="buddha">Buddha</option>
                                <option value="konghucu">Konghucu</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Anak Ke-</label>
                            <input type="text" class="form-control" placeholder="Anak Ke">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">dari</label>
                            <input type="text" class="form-control" placeholder="Jumlah Saudara">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Status dalam Keluarga</label>
                            <input type="text" class="form-control" placeholder="Status dalam Keluarga">
                        </div>
                    </div>
                </div>

                <!-- Data Orang Tua -->
                <div class="form-section">
                    <h3 class="h5">Data Orang Tua / Wali Murid</h3>
                    
                    <h4 class="h6 fw-bold mb-3">1. Ayah</h4>
                    <div class="row g-3 mb-4">
                        <div class="col-md-12">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" placeholder="Nama Ayah">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tempat & Tanggal Lahir</label>
                            <input type="date" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NIK</label>
                            <input type="text" class="form-control" placeholder="NIK Ayah">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kewarganegaraan</label>
                            <input type="text" class="form-control" placeholder="Kewarganegaraan">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Alamat Lengkap</label>
                            <textarea class="form-control" rows="3" placeholder="Alamat Lengkap"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kode Pos</label>
                            <input type="text" class="form-control" placeholder="Kode Pos">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Agama</label>
                            <input type="text" class="form-control" placeholder="Agama">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Pendidikan Terakhir</label>
                            <input type="text" class="form-control" placeholder="Pendidikan Terakhir">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Pekerjaan</label>
                            <input type="text" class="form-control" placeholder="Pekerjaan">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Penghasilan</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="ayahIncome" id="ayah1">
                                <label class="form-check-label" for="ayah1">Rp. 500.000,- s/d Rp. 1.000.000,-</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="ayahIncome" id="ayah2">
                                <label class="form-check-label" for="ayah2">Rp. 1.000.001,- s/d Rp. 2.000.000,-</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="ayahIncome" id="ayah3">
                                <label class="form-check-label" for="ayah3">Rp. 2.000.001,- s/d Rp. 4.000.000,-</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="ayahIncome" id="ayah4">
                                <label class="form-check-label" for="ayah4">≥ Rp. 4.000.001,-</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No Telepon</label>
                            <input type="tel" class="form-control" placeholder="No Telepon">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" placeholder="Email Ayah">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Seminar/Workshop Parenting yang Pernah Diikuti</label>
                            <textarea class="form-control" rows="3" placeholder="List Seminar/Workshop"></textarea>
                        </div>
                    </div>

                    <h4 class="h6 fw-bold mb-3">2. Ibu</h4>
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" placeholder="Nama Ibu">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tempat & Tanggal Lahir</label>
                            <input type="date" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NIK</label>
                            <input type="text" class="form-control" placeholder="NIK Ibu">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kewarganegaraan</label>
                            <input type="text" class="form-control" placeholder="Kewarganegaraan">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Alamat Lengkap</label>
                            <textarea class="form-control" rows="3" placeholder="Alamat Lengkap"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kode Pos</label>
                            <input type="text" class="form-control" placeholder="Kode Pos">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Agama</label>
                            <input type="text" class="form-control" placeholder="Agama">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Pendidikan Terakhir</label>
                            <input type="text" class="form-control" placeholder="Pendidikan Terakhir">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Pekerjaan</label>
                            <input type="text" class="form-control" placeholder="Pekerjaan">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Penghasilan</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="ibuIncome" id="ibu1">
                                <label class="form-check-label" for="ibu1">Rp. 500.000,- s/d Rp. 1.000.000,-</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="ibuIncome" id="ibu2">
                                <label class="form-check-label" for="ibu2">Rp. 1.000.001,- s/d Rp. 2.000.000,-</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="ibuIncome" id="ibu3">
                                <label class="form-check-label" for="ibu3">Rp. 2.000.001,- s/d Rp. 4.000.000,-</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="ibuIncome" id="ibu4">
                                <label class="form-check-label" for="ibu4">≥ Rp. 4.000.001,-</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No Telepon</label>
                            <input type="tel" class="form-control" placeholder="No Telepon">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" placeholder="Email Ibu">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Seminar/Workshop Parenting yang Pernah Diikuti</label>
                            <textarea class="form-control" rows="3" placeholder="List Seminar/Workshop"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Data Periodik -->
                <div class="form-section">
                    <h3 class="h5">Data Periodik</h3>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Tinggi Badan (cm)</label>
                            <input type="text" class="form-control" placeholder="cm">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Berat Badan (kg)</label>
                            <input type="text" class="form-control" placeholder="kg">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jarak dari Rumah ke Sekolah</label>
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="meter/kilometer">
                                <span class="input-group-text">(Coret yang tidak perlu)</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Waktu Tempuh ke Sekolah (menit)</label>
                            <input type="text" class="form-control" placeholder="menit">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Moda Transportasi</label>
                            <div class="d-flex flex-wrap gap-2">
                                <div class="transport-option d-flex align-items-center rounded-3 p-2 bg-light" data-value="jalan kaki">
                                    <div class="transport-icon"><i class="fas fa-walking"></i></div>
                                    <span>Jalan Kaki</span>
                                </div>
                                <div class="transport-option d-flex align-items-center rounded-3 p-2 bg-light" data-value="sepeda motor">
                                    <div class="transport-icon"><i class="fas fa-motorcycle"></i></div>
                                    <span>Sepeda Motor</span>
                                </div>
                                <div class="transport-option d-flex align-items-center rounded-3 p-2 bg-light" data-value="angkutan umum">
                                    <div class="transport-icon"><i class="fas fa-bus"></i></div>
                                    <span>Angkutan Umum</span>
                                </div>
                                <div class="transport-option d-flex align-items-center rounded-3 p-2 bg-light" data-value="ojek">
                                    <div class="transport-icon ojek-icon">🏍️</div>
                                    <span>Ojek</span>
                                </div>
                                <div class="transport-option d-flex align-items-center rounded-3 p-2 bg-light" data-value="mobil pribadi">
                                    <div class="transport-icon"><i class="fas fa-car"></i></div>
                                    <span>Mobil Pribadi</span>
                                </div>
                            </div>
                            <input type="hidden" id="transportMode">
                        </div>
                    </div>
                </div>

                <!-- Data Konseling -->
                <div class="form-section medical-section">
                    <h3 class="h5">Data Konseling</h3>
                    
                    <div class="medical-subsection">
                        <h4 class="h6 fw-bold mb-3">Riwayat Masa Kehamilan</h4>
                        <table class="medical-table">
                            <tr>
                                <th>1. Usia Ibu Melahirkan:</th>
                                <td><input type="text" class="form-control" placeholder="Tahun"></td>
                            </tr>
                            <tr>
                                <th>2. Penyakit yang Pernah Didapat Ibu:</th>
                                <td>
                                    <textarea class="form-control" rows="3" placeholder="Daftar penyakit"></textarea>
                                </td>
                            </tr>
                            <tr>
                                <th>3. Usia Bayi dalam Kandungan:</th>
                                <td><input type="text" class="form-control" placeholder="minggu"></td>
                            </tr>
                            <tr>
                                <th>4. Gangguan pada Masa Kehamilan:</th>
                                <td><input type="text" class="form-control" placeholder="Deskripsi"></td>
                            </tr>
                            <tr>
                                <th>5. Proses Persalinan:</th>
                                <td>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="persalinan" id="normal">
                                        <label class="form-check-label" for="normal">Normal</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="persalinan" id="cesar">
                                        <label class="form-check-label" for="cesar">Cesar</label>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th>Tempat Lahir:</th>
                                <td><input type="text" class="form-control" placeholder="Rumah Sakit/Klinik"></td>
                            </tr>
                            <tr>
                                <th>Penolong Persalinan:</th>
                                <td><input type="text" class="form-control" placeholder="Dokter/Bidan"></td>
                            </tr>
                            <tr>
                                <th>Gangguan pada Saat Persalinan:</th>
                                <td><input type="text" class="form-control" placeholder="Deskripsi"></td>
                            </tr>
                            <tr>
                                <th>Berat Badan Bayi Lahir:</th>
                                <td><input type="text" class="form-control" placeholder="kg"></td>
                            </tr>
                            <tr>
                                <th>Panjang Badan Bayi Lahir:</th>
                                <td><input type="text" class="form-control" placeholder="cm"></td>
                            </tr>
                        </table>
                    </div>

                    <div class="medical-subsection">
                        <h4 class="h6 fw-bold mb-3">Data Perkembangan Balita</h4>
                        <table class="medical-table">
                            <tr>
                                <th>1. ASI Eksklusif:</th>
                                <td>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="asi" id="iya">
                                        <label class="form-check-label" for="iya">Ya</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="asi" id="tidak">
                                        <label class="form-check-label" for="tidak">Tidak</label>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th>2. Kesulitan Makan:</th>
                                <td>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="makan" id="ada">
                                        <label class="form-check-label" for="ada">Ada</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="makan" id="tidak_makan">
                                        <label class="form-check-label" for="tidak_makan">Tidak</label>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th>3. Usia Mulai Merangkak:</th>
                                <td><input type="text" class="form-control" placeholder="bulan"></td>
                            </tr>
                            <tr>
                                <th>4. Usia Mulai Berdiri:</th>
                                <td><input type="text" class="form-control" placeholder="bulan"></td>
                            </tr>
                            <tr>
                                <th>5. Usia Mulai Berjalan:</th>
                                <td><input type="text" class="form-control" placeholder="bulan"></td>
                            </tr>
                            <tr>
                                <th>6. Usia Mulai Bubbling:</th>
                                <td><input type="text" class="form-control" placeholder="bulan"></td>
                            </tr>
                            <tr>
                                <th>7. Usia Mulai Mengucapkan Kata Tunggal:</th>
                                <td><input type="text" class="form-control" placeholder="bulan"></td>
                            </tr>
                            <tr>
                                <th>8. Usia Mulai Berbicara Kalimat Lengkap:</th>
                                <td><input type="text" class="form-control" placeholder="bulan"></td>
                            </tr>
                            <tr>
                                <th>9. Riwayat Kesehatan Anak:</th>
                                <td><textarea class="form-control" rows="3" placeholder="Penyakit/kondisi"></textarea></td>
                            </tr>
                            <tr>
                                <th>10. Ukuran Baju Anak:</th>
                                <td><input type="text" class="form-control" placeholder="Contoh: 6-12 bulan"></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Register -->
                <div class="form-section">
                    <h3 class="h5">Register</h3>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Jenis Pendaftaran</label>
                            <select class="form-select">
                                <option selected>Pilih Jenis</option>
                                <option value="baru">Siswa Baru</option>
                                <option value="pindahan">Pindahan</option>
                                <option value="sekolah_lagi">Sekolah Lagi</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Untuk Siswa Pindahan</label>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Tanggal Masuk Sekolah</label>
                                    <input type="date" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">NISN</label>
                                    <input type="text" class="form-control" placeholder="Nomor Induk Siswa Nasional">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Berkas Persyaratan -->
                <div class="form-section">
                    <h3 class="h5">Persyaratan Dokumen</h3>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Foto Copy Akte Lahir</label>
                            <div class="file-upload">
                                <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                                <p class="small mb-0">Upload Berkas</p>
                                <input type="file" class="d-none">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Foto Copy Kartu Keluarga</label>
                            <div class="file-upload">
                                <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                                <p class="small mb-0">Upload Berkas</p>
                                <input type="file" class="d-none">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Foto Copy KTP Orang Tua</label>
                            <div class="file-upload">
                                <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                                <p class="small mb-0">Upload Berkas</p>
                                <input type="file" class="d-none">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Uang Formulir</label>
                            <div class="file-upload">
                                <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                                <p class="small mb-0">Upload Bukti Pembayaran</p>
                                <input type="file" class="d-none">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pernyataan Orang Tua -->
                <div class="form-section">
                    <h3 class="h5">Pernyataan Dari Orang Tua</h3>
                    <div class="bg-light p-3 rounded mb-3">
                        <p class="small mb-0">Apabila pada saat proses Sit In ditemukan Gangguan Perkembangan pada anak saya maka saya selaku orangtua bersedia mengikuti prosedur yang sudah ditetapkan Panitia Penerimaan Siswa Baru TKIT Ar Royyan.</p>
                        <p class="small mt-2 mb-0">Jika terjadi sesuatu dan lain hal yang mengakibatkan putra/putri kami tidak jadi sekolah di TKIT Ar Royyan, maka kami tidak akan menuntut pengembalian uang sekolah.</p>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="agreeCheck">
                        <label class="form-check-label" for="agreeCheck">
                            Saya setuju dengan pernyataan di atas
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-green">Kirim Formulir</button>
                </div>
            </form>

            <!-- Catatan -->
            <div class="mt-4 p-3 bg-light rounded">
                <h5 class="fw-bold mb-2">Catatan Penting:</h5>
                <ol class="list-unstyled small">
                    <li>Formulir dikembalikan paling lambat 1 minggu setelah pengambilan dengan membayar uang pangkal 50%.</li>
                    <li>Jika terjadi pembatalan/pengunduran diri setelah pembayaran uang pangkal awal, dikenakan potongan 50% dari uang pangkal pertama.</li>
                    <li>Biaya PPDB harus dilunasi dalam 3 bulan setelah mendaftar.</li>
                </ol>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script> 
    
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script> 
    
    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true
        });

        // Transportasi option selection
        document.querySelectorAll('.transport-option').forEach(option => {
            option.addEventListener('click', () => {
                document.querySelectorAll('.transport-option').forEach(opt => opt.classList.remove('active'));
                option.classList.add('active');
                document.getElementById('transportMode').value = option.getAttribute('data-value');
            });
        });
    </script>
</body>
</html>
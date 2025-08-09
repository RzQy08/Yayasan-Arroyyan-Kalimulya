@extends('admin.layout')

@section('title', 'Dashboard Admin')

@section('content')
    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <h1 class="dashboard-title">Dashboard</h1>
        <div class="dashboard-actions">
            <div class="date-filter">
                <i class="fas fa-calendar-alt"></i>
                <span>Today: {{ now()->format('d M Y') }}</span>
            </div>
        </div>
    </div>

    <!-- Dashboard Cards -->
    <div class="card-grid">
        <!-- Card 1 - Total Pendaftar -->
        <div class="dashboard-card total-registrants">
            <div class="card-content">
                <div class="card-text">
                    <span class="card-label">Total Pendaftar</span>
                    <span class="card-value">{{ number_format($totalPendaftar) }}</span>
                </div>
                <div class="card-icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <div class="card-footer">
                <div class="footer-text">
                    <i class="fas fa-info-circle"></i> Total semua pendaftar
                </div>
                <div class="card-filter">
                    <form method="GET" action="{{ route('content.dashboard') }}">
                        <select name="jenjang_total" onchange="this.form.submit()">
                            <option value="">Semua Jenjang</option>
                            <option value="SDIT" {{ request('jenjang_total') == 'SDIT' ? 'selected' : '' }}>SDIT</option>
                            <option value="TKIT" {{ request('jenjang_total') == 'TKIT' ? 'selected' : '' }}>TKIT</option>
                            <option value="KBIT" {{ request('jenjang_total') == 'KBIT' ? 'selected' : '' }}>KBIT</option>
                        </select>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Card 2 - Pendaftar Baru -->
        <div class="dashboard-card new-registrants">
            <div class="card-content">
                <div class="card-text">
                    <span class="card-label">Pendaftar Baru</span>
                    <span class="card-value">{{ number_format($pendaftarBaru) }}</span>
                </div>
                <div class="card-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
            </div>
            <div class="card-footer">
                <div class="footer-text">
                    <i class="fas fa-clock"></i> 7 hari terakhir
                </div>
                <div class="card-filter">
                    <form method="GET" action="{{ route('content.dashboard') }}">
                        <select name="jenjang_baru" onchange="this.form.submit()">
                            <option value="">Semua Jenjang</option>
                            <option value="SDIT" {{ request('jenjang_baru') == 'SDIT' ? 'selected' : '' }}>SDIT</option>
                            <option value="TKIT" {{ request('jenjang_baru') == 'TKIT' ? 'selected' : '' }}>TKIT</option>
                            <option value="KBIT" {{ request('jenjang_baru') == 'KBIT' ? 'selected' : '' }}>KBIT</option>
                        </select>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Card 3 - Terverifikasi -->
        <div class="dashboard-card verified">
            <div class="card-content">
                <div class="card-text">
                    <span class="card-label">Terverifikasi</span>
                    <span class="card-value">{{ number_format($terverifikasi) }}</span>
                </div>
                <div class="card-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
            <div class="card-footer">
                <div class="footer-text">
                    <i class="fas fa-check"></i> Sudah diverifikasi
                </div>
                <div class="card-filter">
                    <form method="GET" action="{{ route('content.dashboard') }}">
                        <select name="jenjang_terverifikasi" onchange="this.form.submit()">
                            <option value="">Semua Jenjang</option>
                            <option value="SDIT" {{ request('jenjang_terverifikasi') == 'SDIT' ? 'selected' : '' }}>SDIT</option>
                            <option value="TKIT" {{ request('jenjang_terverifikasi') == 'TKIT' ? 'selected' : '' }}>TKIT</option>
                            <option value="KBIT" {{ request('jenjang_terverifikasi') == 'KBIT' ? 'selected' : '' }}>KBIT</option>
                        </select>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Card 4 - Menunggu -->
        <div class="dashboard-card pending">
            <div class="card-content">
                <div class="card-text">
                    <span class="card-label">Menunggu</span>
                    <span class="card-value">{{ number_format($menunggu) }}</span>
                </div>
                <div class="card-icon">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
            <div class="card-footer">
                <div class="footer-text">
                    <i class="fas fa-exclamation-circle"></i> Belum diverifikasi
                </div>
                <div class="card-filter">
                    <form method="GET" action="{{ route('content.dashboard') }}">
                        <select name="jenjang_menunggu" onchange="this.form.submit()">
                            <option value="">Semua Jenjang</option>
                            <option value="SDIT" {{ request('jenjang_menunggu') == 'SDIT' ? 'selected' : '' }}>SDIT</option>
                            <option value="TKIT" {{ request('jenjang_menunggu') == 'TKIT' ? 'selected' : '' }}>TKIT</option>
                            <option value="KBIT" {{ request('jenjang_menunggu') == 'KBIT' ? 'selected' : '' }}>KBIT</option>
                        </select>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Analytics Section -->
    <div class="analytics-section">
        <!-- Chart Card -->
        <div class="analytics-card chart-card">
            <div class="card-header">
                <h3 class="card-title">Pendaftar per Jenjang</h3>
                <div class="time-filters">
                    <button class="time-filter active">Hari Ini</button>
                    <button class="time-filter">Minggu Ini</button>
                    <button class="time-filter">Bulan Ini</button>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="jenjangChart"></canvas>
            </div>
        </div>
        
        <!-- Status Distribution Card -->
        <div class="analytics-card status-card">
            <div class="card-header">
                <h3 class="card-title">Distribusi Status</h3>
            </div>
            <div class="chart-container">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Recent Registrations -->
    <div class="recent-registrations">
        <div class="section-header">
            <h2 class="section-title">Pendaftaran Terbaru</h2>
            <a href="{{ route('content.pendaftar') }}" class="view-all-btn">
                Lihat Semua
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>
        
        <div class="registrations-table-container">
            <table class="registrations-table">
                <thead>
                    <tr>
                        <th>Nama Siswa</th>
                        <th>Jenjang</th>
                        <th>Tanggal Daftar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentRegistrations as $pendaftar)
                    <tr>
                        <td>
                            <div class="student-info">
                                <div class="student-avatar">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($pendaftar->nama_lengkap) }}&background=random" alt="Student">
                                </div>
                                <div class="student-details">
                                    <div class="student-name">{{ $pendaftar->nama_lengkap }}</div>
                                    <div class="student-id">{{ $pendaftar->nomor_pendaftaran }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge jenjang-badge">{{ $pendaftar->jenjang }}</span>
                        </td>
                        <td>{{ $pendaftar->created_at->format('d M Y') }}</td>
                        <td>
                            <span class="status-badge status-{{ strtolower($pendaftar->register->jenis_pendaftaran ?? 'pending') }}">
                                {{ $pendaftar->register->jenis_pendaftaran ?? 'Menunggu' }}
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('pendaftar.show', $pendaftar->id) }}" class="action-btn view-btn" title="Lihat">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('pendaftar.edit', $pendaftar->id) }}" class="action-btn edit-btn" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('pendaftar.destroy', $pendaftar->id) }}" method="POST" class="delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn delete-btn" title="Hapus" onclick="return confirm('Apakah Anda yakin?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('styles')
<style>
    /* Base Styles */
    :root {
        --primary: #4361ee;
        --primary-light: #eef2ff;
        --secondary: #3f37c9;
        --success: #4cc9f0;
        --info: #4895ef;
        --warning: #f8961e;
        --danger: #f72585;
        --light: #f8f9fa;
        --dark: #212529;
        --white: #ffffff;
        --gray: #6c757d;
        --gray-light: #e9ecef;
        --border-radius: 8px;
        --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        --transition: all 0.3s ease;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f5f7fb;
        color: var(--dark);
        line-height: 1.6;
    }

    /* Dashboard Header */
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        padding: 1rem 0;
    }

    .dashboard-title {
        font-size: 1.75rem;
        font-weight: 600;
        color: var(--dark);
    }

    .dashboard-actions {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .date-filter {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background-color: var(--white);
        padding: 0.5rem 1rem;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        font-size: 0.9rem;
    }

    .date-filter i {
        color: var(--primary);
    }

    /* Card Grid */
    .card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    /* Dashboard Card */
    .dashboard-card {
        background-color: var(--white);
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        overflow: hidden;
        transition: var(--transition);
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .card-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem;
    }

    .card-text {
        display: flex;
        flex-direction: column;
    }

    .card-label {
        font-size: 0.9rem;
        color: var(--gray);
        margin-bottom: 0.5rem;
        font-weight: 500;
    }

    .card-value {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--dark);
    }

    .card-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: var(--white);
    }

    .card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 1.5rem;
        background-color: rgba(0, 0, 0, 0.03);
        border-top: 1px solid var(--gray-light);
    }

    .footer-text {
        font-size: 0.8rem;
        color: var(--gray);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .card-filter select {
        padding: 0.3rem 0.5rem;
        border-radius: 4px;
        border: 1px solid var(--gray-light);
        font-size: 0.8rem;
        background-color: var(--white);
        cursor: pointer;
    }

    /* Card Color Variants */
    .total-registrants .card-icon {
        background: linear-gradient(135deg, #4361ee, #3f37c9);
    }

    .total-registrants .card-value {
        color: #4361ee;
    }

    .new-registrants .card-icon {
        background: linear-gradient(135deg, #4cc9f0, #4895ef);
    }

    .new-registrants .card-value {
        color: #4cc9f0;
    }

    .verified .card-icon {
        background: linear-gradient(135deg, #38b000, #70e000);
    }

    .verified .card-value {
        color: #38b000;
    }

    .pending .card-icon {
        background: linear-gradient(135deg, #f8961e, #f3722c);
    }

    .pending .card-value {
        color: #f8961e;
    }

    /* Analytics Section */
    .analytics-section {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .analytics-card {
        background-color: var(--white);
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        padding: 1.5rem;
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .card-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--dark);
    }

    .time-filters {
        display: flex;
        gap: 0.5rem;
    }

    .time-filter {
        padding: 0.4rem 0.8rem;
        border: 1px solid var(--gray-light);
        border-radius: 20px;
        font-size: 0.8rem;
        background-color: transparent;
        cursor: pointer;
        transition: var(--transition);
    }

    .time-filter:hover, .time-filter.active {
        background-color: var(--primary);
        color: var(--white);
        border-color: var(--primary);
    }

    .chart-container {
        position: relative;
        height: 250px;
    }

    /* Recent Registrations */
    .recent-registrations {
        background-color: var(--white);
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        padding: 1.5rem;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .section-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--dark);
    }

    .view-all-btn {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--primary);
        text-decoration: none;
        font-size: 0.9rem;
        transition: var(--transition);
    }

    .view-all-btn:hover {
        color: var(--secondary);
    }

    .registrations-table-container {
        overflow-x: auto;
    }

    .registrations-table {
        width: 100%;
        border-collapse: collapse;
    }

    .registrations-table th {
        text-align: left;
        padding: 0.75rem 1rem;
        font-size: 0.8rem;
        color: var(--gray);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid var(--gray-light);
    }

    .registrations-table td {
        padding: 1rem;
        font-size: 0.9rem;
        border-bottom: 1px solid var(--gray-light);
    }

    .registrations-table tr:last-child td {
        border-bottom: none;
    }

    .student-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .student-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        overflow: hidden;
    }

    .student-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .student-details {
        display: flex;
        flex-direction: column;
    }

    .student-name {
        font-weight: 500;
        color: var(--dark);
    }

    .student-id {
        font-size: 0.8rem;
        color: var(--gray);
    }

    .badge {
        display: inline-block;
        padding: 0.35rem 0.65rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .jenjang-badge {
        background-color: var(--primary-light);
        color: var(--primary);
    }

    .status-badge {
        display: inline-block;
        padding: 0.35rem 0.65rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .status-pending {
        background-color: #fff3cd;
        color: #856404;
    }

    .status-approved {
        background-color: #d4edda;
        color: #155724;
    }

    .status-rejected {
        background-color: #f8d7da;
        color: #721c24;
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
    }

    .action-btn {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        background-color: transparent;
        cursor: pointer;
        transition: var(--transition);
    }

    .view-btn {
        color: var(--info);
        background-color: rgba(72, 149, 239, 0.1);
    }

    .view-btn:hover {
        background-color: rgba(72, 149, 239, 0.2);
    }

    .edit-btn {
        color: var(--warning);
        background-color: rgba(248, 150, 30, 0.1);
    }

    .edit-btn:hover {
        background-color: rgba(248, 150, 30, 0.2);
    }

    .delete-btn {
        color: var(--danger);
        background-color: rgba(247, 37, 133, 0.1);
    }

    .delete-btn:hover {
        background-color: rgba(247, 37, 133, 0.2);
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .analytics-section {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .dashboard-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }

        .card-grid {
            grid-template-columns: 1fr 1fr;
        }

        .card-content {
            padding: 1rem;
        }

        .card-footer {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
            padding: 0.75rem 1rem;
        }

        .card-filter select {
            width: 100%;
        }
    }

    @media (max-width: 576px) {
        .card-grid {
            grid-template-columns: 1fr;
        }

        .time-filters {
            flex-wrap: wrap;
        }

        .registrations-table th, 
        .registrations-table td {
            padding: 0.75rem 0.5rem;
        }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Chart untuk pendaftar per jenjang
        const ctx = document.getElementById('jenjangChart').getContext('2d');
        const jenjangChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($pendaftarPerJenjang->keys()) !!},
                datasets: [{
                    label: 'Jumlah Pendaftar',
                    data: {!! json_encode($pendaftarPerJenjang->values()) !!},
                    backgroundColor: [
                        'rgba(67, 97, 238, 0.7)',
                        'rgba(76, 201, 240, 0.7)',
                        'rgba(248, 150, 30, 0.7)'
                    ],
                    borderColor: [
                        'rgba(67, 97, 238, 1)',
                        'rgba(76, 201, 240, 1)',
                        'rgba(248, 150, 30, 1)'
                    ],
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            drawBorder: false,
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Chart untuk distribusi status (contoh)
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        const statusChart = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Terverifikasi', 'Menunggu', 'Ditolak'],
                datasets: [{
                    data: [{{ $terverifikasi }}, {{ $menunggu }}, 0], // Anggap ada 0 yang ditolak
                    backgroundColor: [
                        'rgba(56, 176, 0, 0.7)',
                        'rgba(248, 150, 30, 0.7)',
                        'rgba(247, 37, 133, 0.7)'
                    ],
                    borderColor: [
                        'rgba(56, 176, 0, 1)',
                        'rgba(248, 150, 30, 1)',
                        'rgba(247, 37, 133, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Time filter buttons functionality
        const timeFilters = document.querySelectorAll('.time-filter');
        timeFilters.forEach(filter => {
            filter.addEventListener('click', function() {
                timeFilters.forEach(f => f.classList.remove('active'));
                this.classList.add('active');
                // Here you would typically fetch new data based on the selected time filter
                // For now, it's just UI interaction
            });
        });
    });
</script>
@endpush
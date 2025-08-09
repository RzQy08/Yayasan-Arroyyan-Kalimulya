@extends('admin.layout')

@section('title', 'Data Pendaftar')

@section('content')
    <!-- Success/Error Messages -->
    @if (session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif
    
    <!-- Main Content Container -->
    <div class="dashboard-card">
        <!-- Header Section -->
        <div class="card-header">
            <div class="header-title">
                <i class="fas fa-users"></i>
                <h2>Data Pendaftar</h2>
            </div>
            <div class="header-actions">
                <a href="{{ route('content.pendaftar.export') }}" class="btn-export">
                    <i class="fas fa-file-export"></i> Export Excel
                </a>
            </div>
        </div>
        
        <!-- Filter Section -->
        <div class="card-filter">
            <form method="GET" action="{{ route('content.pendaftar') }}" class="filter-form">
                <div class="filter-grid">
                    <div class="filter-group">
                        <label for="jenjangFilter">
                            <i class="fas fa-graduation-cap"></i> Jenjang
                        </label>
                        <div class="custom-select">
                            <select id="jenjangFilter" name="jenjang">
                                <option value="">Semua Jenjang</option>
                                <option value="SDIT" {{ request('jenjang') == 'SDIT' ? 'selected' : '' }}>SDIT</option>
                                <option value="TKIT" {{ request('jenjang') == 'TKIT' ? 'selected' : '' }}>TKIT</option>
                                <option value="KBIT" {{ request('jenjang') == 'KBIT' ? 'selected' : '' }}>KBIT</option>
                            </select>
                            <div class="select-arrow">
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="filter-group">
                        <label for="statusFilter">
                            <i class="fas fa-info-circle"></i> Status
                        </label>
                        <div class="custom-select">
                            <select id="statusFilter" name="status">
                                <option value="">Semua Status</option>
                                <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                            <div class="select-arrow">
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="filter-group">
                        <label for="dateFilter">
                            <i class="fas fa-calendar-alt"></i> Tanggal
                        </label>
                        <div class="date-input">
                            <input type="date" id="dateFilter" name="date" value="{{ request('date') }}">
                            <i class="fas fa-calendar"></i>
                        </div>
                    </div>
                    
                    <div class="filter-buttons">
                        <button type="submit" class="btn-filter">
                            <i class="fas fa-filter"></i> Terapkan
                        </button>
                        <a href="{{ route('content.pendaftar') }}" class="btn-reset">
                            <i class="fas fa-undo"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Data Table Section -->
        <div class="card-body">
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No. Pendaftaran</th>
                            <th>Nama Siswa</th>
                            <th>Jenjang</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pendaftars as $pendaftar)
                        <tr>
                            <td><span class="badge-id">{{ $pendaftar->nomor_pendaftaran }}</span></td>
                            <td>
                                <div class="user-info">
                                    <div class="user-avatar">
                                        {{ substr($pendaftar->nama_lengkap, 0, 1) }}
                                    </div>
                                    <div class="user-details">
                                        <span class="user-name">{{ $pendaftar->nama_lengkap }}</span>
                                        <span class="user-school">{{ $pendaftar->asal_sekolah ?? 'Belum ditentukan' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge-jenjang">{{ $pendaftar->jenjang }}</span></td>
                            <td>{{ $pendaftar->created_at->format('d M Y') }}</td>
                            <td>
                                <span class="status-badge status-{{ strtolower($pendaftar->status ?? 'pending') }}">
                                    <i class="status-icon"></i>
                                    {{ ucfirst($pendaftar->status ?? 'Menunggu') }}
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('content.pendaftar.show', $pendaftar->id) }}" class="btn-action view" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('content.pendaftar.edit', $pendaftar->id) }}" class="btn-action edit" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('content.pendaftar.destroy', $pendaftar->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action delete" title="Hapus" onclick="return confirm('Apakah Anda yakin menghapus data ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="empty-data">
                                <i class="fas fa-database"></i> Tidak ada data pendaftar
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($pendaftars->hasPages())
            <div class="pagination-container">
                {{ $pendaftars->appends(request()->query())->links() }}
            </div>
            @endif
        </div>
    </div>
@endsection

@push('styles')
<style>
    /* Base Variables */
    :root {
        --primary: #4361ee;
        --primary-light: #e6ecff;
        --primary-dark: #3a56d4;
        --secondary: #6c757d;
        --success: #28a745;
        --success-light: #e6f9ed;
        --warning: #ffc107;
        --warning-light: #fff8e6;
        --danger: #dc3545;
        --danger-light: #fce8ea;
        --light: #f8f9fa;
        --dark: #212529;
        --gray: #6c757d;
        --light-gray: #e9ecef;
        --border: #dee2e6;
        --white: #ffffff;
        --radius: 8px;
        --shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
        --transition: all 0.3s ease;
    }

    /* Base Styles */
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: var(--dark);
    }

    /* Dashboard Card */
    .dashboard-card {
        background-color: var(--white);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        overflow: hidden;
    }

    /* Card Header */
    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--light-gray);
    }

    .header-title {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .header-title i {
        color: var(--primary);
        font-size: 1.25rem;
    }

    .header-title h2 {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--dark);
    }

    .header-actions {
        display: flex;
        gap: 0.75rem;
    }

    /* Export Button */
    .btn-export {
        background-color: var(--success);
        color: var(--white);
        padding: 0.5rem 1rem;
        border-radius: var(--radius);
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.85rem;
        font-weight: 500;
        transition: var(--transition);
    }

    .btn-export:hover {
        background-color: #218838;
        transform: translateY(-2px);
        box-shadow: 0 2px 8px rgba(40, 167, 69, 0.3);
    }

    /* Filter Section */
    .card-filter {
        padding: 1rem 1.5rem;
        background-color: var(--light);
        border-bottom: 1px solid var(--border);
    }

    .filter-form {
        width: 100%;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 1rem;
        align-items: end;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .filter-group label {
        font-size: 0.8rem;
        color: var(--gray);
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .filter-group label i {
        font-size: 0.9rem;
    }

    /* Custom Select */
    .custom-select {
        position: relative;
    }

    .custom-select select {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        width: 100%;
        padding: 0.6rem 2.5rem 0.6rem 1rem;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        background-color: var(--white);
        font-size: 0.85rem;
        color: var(--dark);
        cursor: pointer;
        transition: var(--transition);
    }

    .custom-select select:focus {
        border-color: var(--primary);
        outline: none;
        box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
    }

    .select-arrow {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: none;
        color: var(--gray);
        font-size: 0.8rem;
    }

    /* Date Input */
    .date-input {
        position: relative;
    }

    .date-input input {
        width: 100%;
        padding: 0.6rem 2.5rem 0.6rem 1rem;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        background-color: var(--white);
        font-size: 0.85rem;
        transition: var(--transition);
    }

    .date-input input:focus {
        border-color: var(--primary);
        outline: none;
        box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
    }

    .date-input i {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray);
        font-size: 0.9rem;
    }

    /* Filter Buttons - New Improved Layout */
    .filter-buttons {
        display: flex;
        gap: 0.75rem;
        align-self: flex-end;
        width: auto;
        margin-left: auto;
    }

    .btn-filter {
        background-color: var(--primary);
        color: var(--white);
        border: none;
        padding: 0.6rem 1.25rem;
        border-radius: var(--radius);
        font-size: 0.85rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
        transition: var(--transition);
        white-space: nowrap;
        min-width: 120px;
        justify-content: center;
    }

    .btn-filter:hover {
        background-color: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 2px 8px rgba(67, 97, 238, 0.3);
    }

    .btn-reset {
        background-color: var(--light-gray);
        color: var(--gray);
        border: none;
        padding: 0.6rem 1.25rem;
        border-radius: var(--radius);
        font-size: 0.85rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
        text-decoration: none;
        transition: var(--transition);
        white-space: nowrap;
        min-width: 120px;
        justify-content: center;
    }

    .btn-reset:hover {
        background-color: #dde0e4;
        color: var(--dark);
    }

    /* Table Container */
    .card-body {
        padding: 1.5rem;
    }

    .table-container {
        overflow-x: auto;
        border-radius: var(--radius);
    }

    /* Data Table */
    .data-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.85rem;
        min-width: 800px;
    }

    .data-table th {
        background-color: var(--light);
        color: var(--gray);
        font-weight: 600;
        text-align: left;
        padding: 0.9rem 1rem;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
    }

    .data-table td {
        padding: 1rem;
        border-bottom: 1px solid var(--light-gray);
        vertical-align: middle;
    }

    .data-table tr:last-child td {
        border-bottom: none;
    }

    .data-table tr:hover {
        background-color: var(--primary-light);
    }

    /* User Info */
    .user-info {
        display: flex;
        align-items: center;
        gap: 0.8rem;
    }

    .user-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background-color: var(--primary);
        color: var(--white);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        flex-shrink: 0;
    }

    .user-details {
        display: flex;
        flex-direction: column;
    }

    .user-name {
        font-weight: 500;
        color: var(--dark);
    }

    .user-school {
        font-size: 0.75rem;
        color: var(--gray);
        margin-top: 0.15rem;
    }

    /* Badges */
    .badge-id {
        background-color: var(--light-gray);
        color: var(--dark);
        padding: 0.3rem 0.6rem;
        border-radius: 4px;
        font-family: 'Courier New', monospace;
        font-size: 0.8rem;
    }

    .badge-jenjang {
        background-color: #e6f7ff;
        color: #1890ff;
        padding: 0.3rem 0.6rem;
        border-radius: 4px;
        font-weight: 500;
    }

    /* Status Badges */
    .status-badge {
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    .status-icon {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
    }

    .status-pending,
    .status-menunggu {
        background-color: var(--warning-light);
        color: #b58a00;
    }

    .status-pending .status-icon,
    .status-menunggu .status-icon {
        background-color: var(--warning);
    }

    .status-approved,
    .status-disetujui {
        background-color: var(--success-light);
        color: #1e7e34;
    }

    .status-approved .status-icon,
    .status-disetujui .status-icon {
        background-color: var(--success);
    }

    .status-rejected,
    .status-ditolak {
        background-color: var(--danger-light);
        color: #bd2130;
    }

    .status-rejected .status-icon,
    .status-ditolak .status-icon {
        background-color: var(--danger);
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 0.5rem;
    }

    .btn-action {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        border: none;
        cursor: pointer;
        transition: var(--transition);
    }

    .btn-action.view {
        background-color: var(--primary);
    }

    .btn-action.edit {
        background-color: var(--warning);
    }

    .btn-action.delete {
        background-color: var(--danger);
    }

    .btn-action:hover {
        transform: scale(1.1);
        opacity: 0.9;
    }

    .btn-action i {
        font-size: 0.7rem;
    }

    /* Empty Data */
    .empty-data {
        text-align: center;
        padding: 2rem;
        color: var(--gray);
        background-color: var(--light);
        border-radius: var(--radius);
    }

    .empty-data i {
        margin-right: 0.5rem;
        font-size: 1rem;
    }

    /* Pagination */
    .pagination-container {
        margin-top: 1.5rem;
        display: flex;
        justify-content: center;
    }

    .pagination {
        display: flex;
        gap: 0.5rem;
    }

    .page-item {
        list-style: none;
    }

    .page-link {
        padding: 0.5rem 0.8rem;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        color: var(--primary);
        text-decoration: none;
        font-size: 0.85rem;
        transition: var(--transition);
    }

    .page-link:hover {
        background-color: var(--primary-light);
    }

    .page-item.active .page-link {
        background-color: var(--primary);
        color: var(--white);
        border-color: var(--primary);
    }

    /* Alert */
    .alert {
        padding: 0.8rem 1rem;
        border-radius: var(--radius);
        margin-bottom: 1.5rem;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .alert-success {
        background-color: var(--success-light);
        color: var(--success);
        border: 1px solid rgba(40, 167, 69, 0.3);
    }

    .alert i {
        font-size: 1rem;
    }

    /* Responsive Adjustments */
    @media (max-width: 1200px) {
        /* Adjust for sidebar expansion */
        .filter-grid {
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        }
        
        .filter-buttons {
            flex-direction: column;
            gap: 0.5rem;
            width: 100%;
        }
        
        .btn-filter,
        .btn-reset {
            width: 100%;
        }
    }

    @media (max-width: 992px) {
        .filter-grid {
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        }
    }

    @media (max-width: 768px) {
        .card-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
            padding: 1rem;
        }

        .card-filter {
            padding: 1rem;
        }

        .filter-grid {
            grid-template-columns: 1fr;
        }

        .filter-buttons {
            grid-column: 1 / -1;
            margin-top: 0.5rem;
        }

        .card-body {
            padding: 1rem;
        }
    }

    @media (max-width: 576px) {
        .header-title h2 {
            font-size: 1.1rem;
        }

        .btn-export {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Auto-submit form when filters change
    document.querySelectorAll('#jenjangFilter, #statusFilter, #dateFilter').forEach(input => {
        input.addEventListener('change', function() {
            setTimeout(() => {
                document.querySelector('.filter-form').submit();
            }, 100);
        });
    });

    // Add active class to filter buttons when clicked
    document.querySelectorAll('.btn-filter, .btn-reset').forEach(button => {
        button.addEventListener('click', function() {
            this.classList.add('active');
            setTimeout(() => {
                this.classList.remove('active');
            }, 300);
        });
    });
</script>
@endpush
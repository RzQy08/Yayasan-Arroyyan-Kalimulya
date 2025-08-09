@extends('admin.layout')

@section('title', 'Laporan PPDB')

@section('content')
    <!-- Main Content -->
    <div class="main-content">
        <!-- Success/Error Messages -->
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Report Section -->
        <div class="report-section">
            <div class="section-header">
                <h3 class="section-title">Laporan PPDB</h3>
                <form id="filterForm" action="{{ route('content.laporan') }}" method="GET" class="filter-controls">
                    <div class="filter-group">
                        <label class="filter-label">Program</label>
                        <select class="filter-control" id="programFilter" name="program">
                            <option value="">Semua Program</option>
                            @foreach ($programs as $program)
                                <option value="{{ $program->id_program }}" {{ request('program') == $program->id_program ? 'selected' : '' }}>
                                    {{ $program->nama_program }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="filter-group">
                        <label class="filter-label">Periode</label>
                        <input type="month" class="filter-control" id="periodFilter" name="period" value="{{ request('period') }}">
                    </div>
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    <a href="{{ route('content.laporan.export') }}" class="btn-primary">
                        <i class="fas fa-file-export"></i> Export
                    </a>
                </form>
            </div>
            
            <div class="report-cards">
                <div class="report-card">
                    <h3 class="report-card-title">Total Pendaftar</h3>
                    <div class="report-card-value">{{ $totalRegistrants }}</div>
                    <p class="report-card-desc">Total seluruh pendaftar PPDB untuk periode ini</p>
                    <a href="{{ route('content.laporan.export', ['type' => 'registrants']) }}" class="download-btn">
                        <i class="fas fa-download"></i> Unduh
                    </a>
                </div>
                
                <div class="report-card">
                    <h3 class="report-card-title">Pendaftar Diterima</h3>
                    <div class="report-card-value">{{ $acceptedRegistrants }}</div>
                    <p class="report-card-desc">Pendaftar yang sudah diverifikasi dan diterima</p>
                    <a href="{{ route('content.laporan.export', ['type' => 'accepted']) }}" class="download-btn">
                        <i class="fas fa-download"></i> Unduh
                    </a>
                </div>
                
                <div class="report-card">
                    <h3 class="report-card-title">Pendaftar Ditolak</h3>
                    <div class="report-card-value">{{ $rejectedRegistrants }}</div>
                    <p class="report-card-desc">Pendaftar yang tidak memenuhi persyaratan</p>
                    <a href="{{ route('content.laporan.export', ['type' => 'rejected']) }}" class="download-btn">
                        <i class="fas fa-download"></i> Unduh
                    </a>
                </div>
            </div>
            
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Nama Laporan</th>
                        <th>Jenis</th>
                        <th>Periode</th>
                        <th>Tanggal Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reports as $report)
                        <tr>
                            <td>{{ $report->name }}</td>
                            <td>{{ $report->type }}</td>
                            <td>{{ $report->period }}</td>
                            <td>{{ $report->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('content.laporan.download', $report->id) }}" class="download-btn">
                                    <i class="fas fa-download"></i> Unduh
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center;">Tidak ada laporan tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            
            <!-- Pagination -->
            <div class="pagination">
                {{ $reports->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    :root {
        --primary: #2e7d32;
        --primary-light: #4caf50;
        --primary-dark: #1b5e20;
        --accent: #8bc34a;
        --white: #ffffff;
        --light: #f1f8e9;
        --gray: #6c757d;
        --dark: #212529;
        --sidebar-width: 250px;
    }
    
    /* Main Content */
    .main-content {
        flex: 1;
        padding: 1.5rem;
        box-sizing: border-box;
        width: 100%;
        background-color: var(--white); /* Match report-section background */
    }
    
    /* Report Section */
    .report-section {
        background-color: var(--white);
        border-radius: 10px;
        padding: 1.5rem;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        margin-bottom: 1.5rem;
        width: 100%; /* Ensure full width of main-content */
    }
    
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
    }
    
    .section-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: var(--dark);
    }
    
    .filter-controls {
        display: flex;
        gap: 1rem;
        align-items: center;
        flex-wrap: wrap;
    }
    
    .filter-group {
        display: flex;
        flex-direction: column;
    }
    
    .filter-label {
        font-size: 0.8rem;
        color: var(--gray);
        margin-bottom: 0.3rem;
    }
    
    .filter-control {
        padding: 0.6rem 1rem;
        border: 1px solid #e9ecef;
        border-radius: 5px;
        font-size: 0.9rem;
        background-color: var(--white);
        width: 100%;
        max-width: 200px;
    }
    
    .filter-control:focus {
        border-color: var(--primary);
        outline: none;
        box-shadow: 0 0 0 3px rgba(46,125,50,0.1);
    }
    
    .btn-primary {
        background-color: var(--primary);
        color: white;
        border: none;
        padding: 0.7rem 1.2rem;
        border-radius: 5px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
        text-decoration: none;
    }
    
    .btn-primary:hover {
        background-color: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    
    /* Report Cards */
    .report-cards {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .report-card {
        background-color: var(--white);
        border-radius: 10px;
        padding: 1.5rem;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        border: 1px solid rgba(0, 0, 0, 0.05);
    }
    
    .report-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }
    
    .report-card-title {
        font-size: 0.9rem;
        color: var(--gray);
        margin-bottom: 0.5rem;
    }
    
    .report-card-value {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--primary-dark);
        margin-bottom: 1rem;
    }
    
    .report-card-desc {
        font-size: 0.8rem;
        color: var(--gray);
        line-height: 1.5;
    }
    
    .download-btn {
        background-color: var(--light);
        color: var(--primary);
        border: 1px solid var(--primary);
        border-radius: 5px;
        padding: 0.5rem 1rem;
        font-size: 0.8rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        margin-top: 1rem;
        text-decoration: none;
    }
    
    .download-btn:hover {
        background-color: var(--primary);
        color: var(--white);
    }
    
    /* Report Table */
    .report-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 1.5rem;
    }
    
    .report-table th {
        text-align: left;
        padding: 1rem;
        font-size: 0.8rem;
        color: var(--gray);
        border-bottom: 2px solid #e9ecef;
        background-color: #f8f9fa;
    }
    
    .report-table td {
        padding: 1rem;
        font-size: 0.9rem;
        border-bottom: 1px solid #e9ecef;
    }
    
    .report-table tr:hover td {
        background-color: #f8f9fa;
    }
    
    /* Pagination */
    .pagination {
        display: flex;
        justify-content: center;
        gap: 5px;
        margin-top: 1.5rem;
        flex-wrap: wrap;
    }
    
    .page-item {
        list-style: none;
    }
    
    .page-link {
        display: block;
        padding: 0.5rem 0.8rem;
        border: 1px solid #dee2e6;
        border-radius: 5px;
        color: var(--primary);
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .page-link:hover {
        background-color: var(--light);
    }
    
    .page-link.active, .page-link:active, .page-link:focus {
        background-color: var(--primary);
        color: white;
        border-color: var(--primary);
    }
    
    /* Alert styling */
    .alert-success {
        background-color: #d4edda;
        color: #155724;
        padding: 1rem;
        border-radius: 5px;
        margin-bottom: 1rem;
    }
    
    /* Responsive adjustments */
    @media (max-width: 992px) {
        .main-content {
            width: 100%;
            padding: 1rem;
        }
        
        .report-cards {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .filter-controls {
            flex-direction: column;
            align-items: flex-start;
        }
    }
    
    @media (max-width: 576px) {
        .report-cards {
            grid-template-columns: 1fr;
        }
        
        .report-section {
            padding: 1rem;
        }
        
        .section-title {
            font-size: 1rem;
        }
        
        .filter-control {
            max-width: 100%;
        }
        
        .btn-primary, .download-btn {
            padding: 0.5rem 0.8rem;
            font-size: 0.8rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.getElementById('searchInput').addEventListener('input', function() {
        const searchValue = this.value.toLowerCase();
        const rows = document.querySelectorAll('.report-table tbody tr');
        rows.forEach(row => {
            const name = row.querySelector('td:first-child').textContent.toLowerCase();
            row.style.display = name.includes(searchValue) ? '' : 'none';
        });
    });

    document.getElementById('filterForm').addEventListener('submit', function() {
        document.getElementById('searchInput').value = '';
    });
</script>
@endpush

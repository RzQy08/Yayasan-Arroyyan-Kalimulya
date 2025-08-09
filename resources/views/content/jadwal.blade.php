@extends('admin.layout')

@section('title', 'Jadwal PPDB')

@section('content')
    <!-- Main Content -->
    <div class="main-content">
        <!-- Success/Error Messages -->
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        <!-- Page Header -->
        <div class="page-header">
            <div>
                <h1 class="page-title">Jadwal PPDB</h1>
                <p class="page-description">Kelola jadwal pendaftaran siswa baru</p>
            </div>
            <div class="header-actions">
                <a href="{{ route('content.jadwal.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Jadwal
                </a>
                <a href="{{ route('content.jadwal.export') }}" class="btn btn-secondary">
                    <i class="fas fa-file-export"></i> Export
                </a>
            </div>
        </div>
        
        <!-- Main Tab Navigation -->
        <div class="main-tabs">
            <div class="program-tabs-container">
                <div class="program-tabs-scroll">
                    <button class="program-tab active" data-tab="all">Semua Program</button>
                    @foreach ($programs as $program)
                        <button class="program-tab" data-tab="program-{{ $program->id_program }}">
                            {{ $program->nama_program }}
                        </button>
                    @endforeach
                </div>
            </div>
            
            <!-- Filter Section -->
            <div class="filter-section">
                <form id="filterForm" action="{{ route('content.jadwal') }}" method="GET" class="filter-form">
                    <div class="filter-group">
                        <label for="dateFilter">Filter Tanggal:</label>
                        <input type="date" id="dateFilter" name="date" value="{{ request('date') }}" class="form-control">
                        <button type="submit" class="btn btn-filter">
                            <i class="fas fa-filter"></i> Terapkan
                        </button>
                        @if(request('date'))
                            <a href="{{ route('content.jadwal') }}" class="btn btn-filter">
                                <i class="fas fa-times"></i> Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Tab Contents -->
        <div class="tab-contents">
            <!-- All Programs Tab -->
            <div id="all" class="tab-content active">
                @if($schedules->isEmpty())
                    <div class="empty-state">
                        <i class="fas fa-calendar-times"></i>
                        <p>Tidak ada jadwal tersedia</p>
                    </div>
                @else
                    @foreach($schedules->groupBy('gelombang') as $wave => $waveSchedules)
                        <div class="wave-section">
                            <h3 class="wave-title">Gelombang {{ $wave }}</h3>
                            <div class="wave-schedules {{ count($waveSchedules) === 1 ? 'single-wave' : '' }}">
                                @foreach($waveSchedules as $schedule)
                                    @include('content.jadwal.schedule-card', [
                                        'schedule' => $schedule,
                                        'isSingle' => count($waveSchedules) === 1
                                    ])
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
            
            <!-- Program Specific Tabs -->
            @foreach($programs as $program)
                <div id="program-{{ $program->id_program }}" class="tab-content">
                    @php
                        $programSchedules = $schedules->where('id_program', $program->id_program);
                    @endphp
                    
                    @if($programSchedules->isEmpty())
                        <div class="empty-state">
                            <i class="fas fa-calendar-times"></i>
                            <p>Tidak ada jadwal untuk {{ $program->nama_program }}</p>
                        </div>
                    @else
                        @foreach($programSchedules->groupBy('gelombang') as $wave => $waveSchedules)
                            <div class="wave-section">
                                <h3 class="wave-title">Gelombang {{ $wave }}</h3>
                                <div class="wave-schedules {{ count($waveSchedules) === 1 ? 'single-wave' : '' }}">
                                    @foreach($waveSchedules as $schedule)
                                        @include('content.jadwal.schedule-card', [
                                            'schedule' => $schedule,
                                            'isSingle' => count($waveSchedules) === 1
                                        ])
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        @if($schedules->hasPages())
            <div class="pagination-wrapper">
                {{ $schedules->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
@endsection

@push('styles')
<style>
    /* Base Styles */
    :root {
        --primary: #4CAF50;
        --primary-light: #E8F5E9;
        --primary-dark: #388E3C;
        --secondary: #2196F3;
        --secondary-light: #E3F2FD;
        --danger: #F44336;
        --danger-light: #FFEBEE;
        --warning: #FF9800;
        --warning-light: #FFF3E0;
        --light: #f8f9fa;
        --lighter: #f5f5f5;
        --dark: #343a40;
        --gray: #6c757d;
        --gray-light: #e9ecef;
        --white: #ffffff;
    }
    
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }
    
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        line-height: 1.6;
        color: var(--dark);
        background-color: var(--lighter);
    }
    
    /* Page Header */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        gap: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--gray-light);
    }
    
    .page-title {
        font-size: 1.75rem;
        font-weight: 600;
        color: var(--dark);
    }
    
    .page-description {
        color: var(--gray);
        font-size: 0.9rem;
    }
    
    .header-actions {
        display: flex;
        gap: 0.75rem;
    }
    
    /* Alert */
    .alert-success {
        background-color: #d4edda;
        color: #155724;
        padding: 1rem;
        border-radius: 5px;
        margin-bottom: 1.5rem;
        border-left: 4px solid #28a745;
    }
    
    /* Main Tabs Container */
    .main-tabs {
        background-color: var(--white);
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        margin-bottom: 1.5rem;
        overflow: hidden;
    }
    
    .program-tabs-container {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    
    .program-tabs-scroll {
        display: flex;
        min-width: max-content;
        border-bottom: 1px solid var(--gray-light);
    }
    
    .program-tab {
        padding: 0.75rem 1.5rem;
        background: none;
        border: none;
        cursor: pointer;
        font-weight: 500;
        color: var(--gray);
        position: relative;
        transition: all 0.3s ease;
        white-space: nowrap;
        border-bottom: 3px solid transparent;
    }
    
    .program-tab.active {
        color: var(--primary);
        font-weight: 600;
        border-bottom-color: var(--primary);
    }
    
    .program-tab:hover:not(.active) {
        color: var(--primary-dark);
        background-color: var(--primary-light);
    }
    
    /* Filter Section */
    .filter-section {
        padding: 1rem 1.5rem;
        border-top: 1px solid var(--gray-light);
    }
    
    .filter-form {
        display: flex;
        align-items: center;
    }
    
    .filter-group {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
    }
    
    .filter-group label {
        font-size: 0.85rem;
        color: var(--gray);
    }
    
    .form-control {
        padding: 0.5rem 0.75rem;
        border: 1px solid var(--gray-light);
        border-radius: 4px;
        font-size: 0.9rem;
    }
    
    .form-control:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
    }
    
    /* Tab Contents */
    .tab-contents {
        background-color: var(--white);
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        padding: 1.5rem;
    }
    
    .tab-content {
        display: none;
    }
    
    .tab-content.active {
        display: block;
    }
    
    /* Wave Sections */
    .wave-section {
        margin-bottom: 2rem;
    }
    
    .wave-section:last-child {
        margin-bottom: 0;
    }
    
    .wave-title {
        font-size: 1.25rem;
        color: var(--dark);
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid var(--gray-light);
    }
    
    .wave-schedules {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1.25rem;
    }
    
    /* Full-width single card in a wave */
    .wave-schedules.single-wave {
        grid-template-columns: 1fr;
    }
    
    .wave-schedules.single-wave .ppdb-schedule-card {
        max-width: 100%;
    }
    
    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 3rem;
        color: var(--gray);
    }
    
    .empty-state i {
        font-size: 3rem;
        margin-bottom: 1rem;
        color: #dee2e6;
    }
    
    /* Buttons */
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 4px;
        font-size: 0.9rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        border: 1px solid transparent;
    }
    
    .btn-primary {
        background-color: var(--primary);
        color: var(--white);
    }
    
    .btn-primary:hover {
        background-color: var(--primary-dark);
        transform: translateY(-1px);
    }
    
    .btn-secondary {
        background-color: var(--secondary);
        color: var(--white);
    }
    
    .btn-secondary:hover {
        background-color: #1976D2;
        transform: translateY(-1px);
    }
    
    .btn-filter {
        background-color: var(--light);
        color: var(--dark);
        border: 1px solid var(--gray-light);
    }
    
    .btn-filter:hover {
        background-color: #e9ecef;
    }
    
    /* Pagination */
    .pagination-wrapper {
        margin-top: 2rem;
        display: flex;
        justify-content: center;
    }
    
    .pagination-wrapper .pagination {
        display: flex;
        gap: 0.5rem;
    }
    
    .pagination-wrapper .page-item.active .page-link {
        background-color: var(--primary);
        border-color: var(--primary);
    }
    
    .pagination-wrapper .page-link {
        color: var(--primary);
        border: 1px solid var(--gray-light);
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .header-actions {
            width: 100%;
            justify-content: flex-end;
        }
        
        .wave-schedules:not(.single-wave) {
            grid-template-columns: 1fr;
        }
        
        .filter-group {
            width: 100%;
        }
        
        .form-control {
            flex: 1;
        }
    }
    
    @media (max-width: 576px) {
        .program-tab {
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
        }
        
        .filter-group {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .filter-group .form-control {
            width: 100%;
        }
        
        .btn-filter {
            width: 100%;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Program Tab Switching
    document.querySelectorAll('.program-tab').forEach(tab => {
        tab.addEventListener('click', () => {
            // Remove active class from all tabs
            document.querySelectorAll('.program-tab').forEach(t => {
                t.classList.remove('active');
            });
            
            // Add active class to clicked tab
            tab.classList.add('active');
            
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            
            // Show corresponding tab content
            const tabId = tab.getAttribute('data-tab');
            document.getElementById(tabId).classList.add('active');
        });
    });
</script>
@endpush
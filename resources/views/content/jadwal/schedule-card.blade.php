<div class="ppdb-schedule-card @if($isSingle) ppdb-single-card @endif">
    <div class="ppdb-card-header">
        <div class="ppdb-program-name">
            {{ $schedule->program ? $schedule->program->nama_program : 'N/A' }}
        </div>
        <div class="ppdb-status-badge" style="background-color: {{ $schedule->tanggal_mulai && $schedule->tanggal_selesai && now()->between($schedule->tanggal_mulai, $schedule->tanggal_selesai) ? '#4CAF50' : ($schedule->tanggal_mulai && now()->lt($schedule->tanggal_mulai) ? '#FF9800' : '#F44336') }}">
            {{ $schedule->tanggal_mulai && $schedule->tanggal_selesai ? (now()->between($schedule->tanggal_mulai, $schedule->tanggal_selesai) ? 'Aktif' : (now()->lt($schedule->tanggal_mulai) ? 'Akan Datang' : 'Selesai')) : 'Tidak Valid' }}
        </div>
    </div>
    
    <div class="ppdb-card-content">
        <div class="ppdb-period-info">
            <i class="fas fa-calendar-day ppdb-period-icon"></i>
            <div class="ppdb-period-details">
                <h4 class="ppdb-detail-title">Periode Pendaftaran</h4>
                <p class="ppdb-detail-text">{{ $schedule->tanggal_mulai ? $schedule->tanggal_mulai->format('d M Y') : 'N/A' }} - {{ $schedule->tanggal_selesai ? $schedule->tanggal_selesai->format('d M Y') : 'N/A' }}</p>
            </div>
        </div>
        
        <div class="ppdb-detail-grid">
            <div class="ppdb-detail-item">
                <i class="fas fa-money-bill-wave ppdb-detail-icon"></i>
                <div class="ppdb-detail-content">
                    <h5 class="ppdb-detail-label">Harga Formulir</h5>
                    <p class="ppdb-detail-value">Rp {{ number_format($schedule->harga_formulir, 0, ',', '.') }}</p>
                </div>
            </div>
            
            <div class="ppdb-detail-item">
                <i class="fas fa-users ppdb-detail-icon"></i>
                <div class="ppdb-detail-content">
                    <h5 class="ppdb-detail-label">Pendaftar</h5>
                    <p class="ppdb-detail-value">{{ $schedule->calonSiswa->count() }} Pendaftar</p>
                </div>
            </div>
        </div>
        
        @if($schedule->detailBiaya->isNotEmpty())
            <div class="ppdb-cost-section">
                <h5 class="ppdb-cost-title">Detail Biaya:</h5>
                @foreach($schedule->detailBiaya as $biaya)
                    <div class="ppdb-cost-item">
                        <span class="ppdb-cost-name">{{ $biaya->nama_biaya }}</span>
                        <span class="ppdb-cost-amount">Rp {{ number_format($biaya->nominal, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
    
    <div class="ppdb-card-actions">
        <a href="{{ route('content.jadwal.edit', $schedule->id_gelombang) }}" class="ppdb-action-btn ppdb-edit-btn">
            <i class="fas fa-edit"></i> Edit
        </a>
        <form action="{{ route('content.jadwal.destroy', $schedule->id_gelombang) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="ppdb-action-btn ppdb-delete-btn" onclick="return confirm('Apakah Anda yakin?')">
                <i class="fas fa-trash"></i> Hapus
            </button>
        </form>
    </div>
</div>

<style>
    /* Base Card Styles */
    .ppdb-schedule-card {
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        transition: all 0.3s ease;
        border: 1px solid #e9ecef;
        width: 100%;
        margin-bottom: 1.5rem;
    }
    
    /* Full-width single card style */
    .ppdb-single-card {
        max-width: 100%;
    }
    
    /* Header Section */
    .ppdb-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 1.5rem;
        background-color: #E8F5E9;
        border-bottom: 1px solid #e9ecef;
    }
    
    .ppdb-program-name {
        font-weight: 600;
        color: #388E3C;
        font-size: 1.1rem;
    }
    
    .ppdb-status-badge {
        padding: 0.4rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
        color: white;
    }
    
    /* Card Content */
    .ppdb-card-content {
        padding: 1.5rem;
    }
    
    /* Period Info */
    .ppdb-period-info {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    
    .ppdb-period-icon {
        font-size: 1.5rem;
        color: #4CAF50;
    }
    
    .ppdb-period-details h4 {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }
    
    .ppdb-period-details p {
        font-size: 1rem;
        color: #6c757d;
    }
    
    /* Detail Grid */
    .ppdb-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    /* Single card layout adjustment */
    .ppdb-single-card .ppdb-detail-grid {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    }
    
    .ppdb-detail-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .ppdb-detail-icon {
        color: #4CAF50;
        font-size: 1.25rem;
        min-width: 30px;
    }
    
    .ppdb-detail-label {
        font-size: 1rem;
        font-weight: 500;
        margin-bottom: 0.25rem;
    }
    
    .ppdb-detail-value {
        font-size: 0.9rem;
        color: #6c757d;
    }
    
    /* Cost Section */
    .ppdb-cost-section {
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 1px dashed #e9ecef;
    }
    
    .ppdb-cost-title {
        font-size: 1rem;
        font-weight: 500;
        margin-bottom: 0.75rem;
        color: #343a40;
    }
    
    .ppdb-cost-item {
        display: flex;
        justify-content: space-between;
        font-size: 0.9rem;
        padding: 0.5rem 0;
    }
    
    .ppdb-cost-item:not(:last-child) {
        border-bottom: 1px solid #e9ecef;
    }
    
    /* Card Actions */
    .ppdb-card-actions {
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
        padding: 1rem 1.5rem;
        border-top: 1px solid #e9ecef;
    }
    
    .ppdb-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 4px;
        font-size: 0.9rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
        border: 1px solid transparent;
    }
    
    .ppdb-edit-btn {
        background-color: #E3F2FD;
        color: #2196F3;
    }
    
    .ppdb-edit-btn:hover {
        background-color: #2196F3;
        color: white;
    }
    
    .ppdb-delete-btn {
        background-color: #FFEBEE;
        color: #F44336;
    }
    
    .ppdb-delete-btn:hover {
        background-color: #F44336;
        color: white;
    }
    
    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .ppdb-card-header {
            padding: 0.75rem 1rem;
        }
        
        .ppdb-card-content {
            padding: 1rem;
        }
        
        .ppdb-detail-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
    }
    
    @media (max-width: 576px) {
        .ppdb-period-info {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }
        
        .ppdb-card-actions {
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .ppdb-action-btn {
            width: 100%;
            text-align: center;
        }
    }
</style>
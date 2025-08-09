@extends('admin.layout')

@section('title', 'Tambah Jadwal PPDB')

@section('content')
    <div class="main-content">
        <h3>Tambah Jadwal PPDB</h3>
        <form action="{{ route('content.jadwal.store') }}" method="POST">
            @csrf
            <div class="schedule-card">
                <div class="schedule-body">
                    <div>
                        <div class="schedule-detail">
                            <label for="id_program">Program</label>
                            <select name="id_program" id="id_program" class="filter-control" required>
                                <option value="">Pilih Program</option>
                                @foreach ($programs as $program)
                                    <option value="{{ $program->id_program }}" {{ old('id_program') == $program->id_program ? 'selected' : '' }}>{{ $program->nama_program }}</option>
                                @endforeach
                            </select>
                            @error('id_program')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="schedule-detail">
                            <label for="gelombang">Gelombang</label>
                            <input type="text" name="gelombang" id="gelombang" class="filter-control" value="{{ old('gelombang') }}" required>
                            @error('gelombang')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="schedule-detail">
                            <label for="harga_formulir">Harga Formulir</label>
                            <input type="number" name="harga_formulir" id="harga_formulir" class="filter-control" value="{{ old('harga_formulir') }}" required>
                            @error('harga_formulir')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div>
                        <div class="schedule-detail">
                            <label for="tanggal_mulai">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="filter-control" value="{{ old('tanggal_mulai') }}" required>
                            @error('tanggal_mulai')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="schedule-detail">
                            <label for="tanggal_selesai">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="filter-control" value="{{ old('tanggal_selesai') }}" required>
                            @error('tanggal_selesai')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="schedule-detail">
                            <label for="keterangan">Keterangan</label>
                            <textarea name="keterangan" id="keterangan" class="filter-control">{{ old('keterangan') }}</textarea>
                            @error('keterangan')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="schedule-detail">
                    <h5>Detail Biaya</h5>
                    <div id="biaya-container">
                        <div class="biaya-item">
                            <input type="text" name="detail_biaya[0][nama_biaya]" placeholder="Nama Biaya" class="filter-control" value="{{ old('detail_biaya.0.nama_biaya') }}" required>
                            <input type="number" name="detail_biaya[0][nominal]" placeholder="Nominal" class="filter-control" value="{{ old('detail_biaya.0.nominal') }}" required>
                            <textarea name="detail_biaya[0][keterangan]" placeholder="Keterangan" class="filter-control">{{ old('detail_biaya.0.keterangan') }}</textarea>
                        </div>
                    </div>
                    <button type="button" class="btn-primary" onclick="addBiayaField()">Tambah Biaya</button>
                </div>
                <div class="schedule-actions">
                    <button type="submit" class="btn-primary">Simpan</button>
                    <a href="{{ route('content.jadwal') }}" class="btn-outline">Batal</a>
                </div>
            </div>
        </form>
    </div>

    @push('styles')
    <style>
        .main-content { 
            flex: 1;
            padding: 1.5rem;
            max-width: 100%;
            box-sizing: border-box;
            margin: 0 auto;
            width: calc(100% - 2rem);
        }
        .schedule-card { 
            background: #fff; 
            border-radius: 10px; 
            padding: 1.5rem; 
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); 
            width: 100%;
        }
        .schedule-body { 
            display: grid; 
            grid-template-columns: 1fr 1fr; 
            gap: 1rem; 
        }
        .schedule-detail { 
            margin-bottom: 0.8rem; 
        }
        .filter-control { 
            width: 100%; 
            padding: 0.6rem; 
            border: 1px solid #e9ecef; 
            border-radius: 5px; 
        }
        .text-danger { 
            color: #f44336; 
            font-size: 0.8rem; 
        }
        .btn-primary { 
            background: #2e7d32; 
            color: #fff; 
            border: none; 
            padding: 0.7rem 1.2rem; 
            border-radius: 5px; 
            cursor: pointer;
        }
        .btn-primary:hover { 
            background: #1b5e20; 
        }
        .btn-outline { 
            background: transparent; 
            border: 1px solid #2e7d32; 
            color: #2e7d32; 
            padding: 0.5rem 1rem; 
            border-radius: 5px; 
            text-decoration: none;
        }
        .btn-outline:hover { 
            background: #2e7d32; 
            color: #fff; 
        }
        .biaya-item { 
            display: flex; 
            gap: 10px; 
            margin-bottom: 10px; 
        }
        .biaya-item input, .biaya-item textarea { 
            flex: 1; 
        }
        @media (max-width: 992px) {
            .main-content { 
                width: 100%; 
                padding: 1rem; 
            }
            .schedule-body { 
                grid-template-columns: 1fr; 
            }
            .biaya-item { 
                flex-direction: column; 
            }
        }
        @media (max-width: 576px) {
            .schedule-card { 
                padding: 1rem; 
            }
            .btn-primary, .btn-outline { 
                padding: 0.5rem 0.8rem; 
                font-size: 0.8rem; 
            }
        }
    </style>
    @endpush

    @push('scripts')
    <script>
        let biayaIndex = 1;
        function addBiayaField() {
            const container = document.getElementById('biaya-container');
            const newField = document.createElement('div');
            newField.className = 'biaya-item';
            newField.innerHTML = `
                <input type="text" name="detail_biaya[${biayaIndex}][nama_biaya]" placeholder="Nama Biaya" class="filter-control" required>
                <input type="number" name="detail_biaya[${biayaIndex}][nominal]" placeholder="Nominal" class="filter-control" required>
                <textarea name="detail_biaya[${biayaIndex}][keterangan]" placeholder="Keterangan" class="filter-control"></textarea>
            `;
            container.appendChild(newField);
            biayaIndex++;
        }
    </script>
    @endpush
@endsection
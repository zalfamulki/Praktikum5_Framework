@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Data Mata Kuliah</h1>
            <p class="page-subtitle">Kelola data mata kuliah yang tersedia di kampus.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('matkul.create') }}" class="btn btn--primary">Tambah Mata Kuliah</a>
        </div>
    </div>

    <div class="card">
        <div class="card__header">
            <div class="card__header-left">
                <label class="search">
                    <span class="search__label">Cari:</span>
                    <input id="searchInput" class="search__input" type="search" placeholder="Cari kode, nama, atau jurusan..." aria-label="Cari mata kuliah" />
                </label>
            </div>
            <div class="card__header-right">
                <span class="badge">Total: {{ $matkul->count() }}</span>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="table" aria-label="Daftar mata kuliah">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Jurusan</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="dataTable">
                    @forelse($matkul as $item)
                        <tr>
                            <td>{{ $item->kode }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->jurusan ?? '-' }}</td>
                            <td class="text-right">
                                <a href="{{ route('matkul.edit', $item) }}" class="btn btn--text">Edit</a>
                                <form class="inline-form" action="{{ route('matkul.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus data mata kuliah ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn--text btn--danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Belum ada data mata kuliah. Tambahkan data terlebih dahulu.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

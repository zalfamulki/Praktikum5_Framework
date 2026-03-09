@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Data Dosen</h1>
            <p class="page-subtitle">Kelola data dosen yang mengajar di kampus.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('dosen.create') }}" class="btn btn--primary">Tambah Dosen</a>
        </div>
    </div>

    <div class="card">
        <div class="card__header">
            <div class="card__header-left">
                <label class="search">
                    <span class="search__label">Cari:</span>
                    <input id="searchInput" class="search__input" type="search" placeholder="Cari nama, NIDN, atau departemen..." aria-label="Cari data dosen" />
                </label>
            </div>
            <div class="card__header-right">
                <span class="badge">Total: {{ $dosens->count() }}</span>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="table" aria-label="Daftar dosen">
                <thead>
                    <tr>
                        <th>NIDN</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Departemen</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="dataTable">
                    @forelse($dosens as $dosen)
                        <tr>
                            <td>{{ $dosen->nidn }}</td>
                            <td>{{ $dosen->nama }}</td>
                            <td>{{ $dosen->email ?? '-' }}</td>
                            <td>{{ $dosen->departemen ?? '-' }}</td>
                            <td class="text-right">
                                <a href="{{ route('dosen.edit', $dosen) }}" class="btn btn--text">Edit</a>
                                <form class="inline-form" action="{{ route('dosen.destroy', $dosen) }}" method="POST" onsubmit="return confirm('Hapus data dosen ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn--text btn--danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Belum ada data dosen. Tambahkan data dosen terlebih dahulu.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

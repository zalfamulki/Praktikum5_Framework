@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Data Mahasiswa</h1>
            <p class="page-subtitle">Kelola data mahasiswa, termasuk NIM, nama, email, dan jurusan.</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('mahasiswa.create') }}" class="btn btn--primary">Tambah Mahasiswa</a>
        </div>
    </div>

    <div class="card">
        <div class="card__header">
            <div class="card__header-left">
                <label class="search">
                    <span class="search__label">Cari:</span>
                    <input id="searchInput" class="search__input" type="search" placeholder="Cari nama, NIM, atau jurusan..." aria-label="Cari data mahasiswa" />
                </label>
            </div>
            <div class="card__header-right">
                <span class="badge">Total: {{ $mahasiswas->count() }}</span>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="table" aria-label="Daftar mahasiswa">
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Jurusan</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="dataTable">
                    @forelse($mahasiswas as $mahasiswa)
                        <tr>
                            <td>{{ $mahasiswa->nim }}</td>
                            <td>{{ $mahasiswa->nama }}</td>
                            <td>{{ $mahasiswa->email ?? '-' }}</td>
                            <td>{{ $mahasiswa->jurusan ?? '-' }}</td>
                            <td class="text-right">
                                <a href="{{ route('mahasiswa.edit', $mahasiswa) }}" class="btn btn--text">Edit</a>
                                <form class="inline-form" action="{{ route('mahasiswa.destroy', $mahasiswa) }}" method="POST" onsubmit="return confirm('Hapus data mahasiswa ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn--text btn--danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Belum ada data mahasiswa. Tambahkan data mahasiswa terlebih dahulu.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

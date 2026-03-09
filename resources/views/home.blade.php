@extends('layouts.app')

@section('content')
    <section class="hero">
        <div class="hero__content">
            <h1 class="hero__title">Selamat datang di KampusApp</h1>
            <p class="hero__subtitle">
                Kelola data akademik dengan mudah: mahasiswa, dosen, dan mata kuliah.
                Klik salah satu kartu di bawah untuk mulai mengelola data.
            </p>

            <div class="grid grid--cards">
                <a href="{{ route('mahasiswa.index') }}" class="card">
                    <h2>Mahasiswa</h2>
                    <p>Tambah, ubah, dan hapus data mahasiswa dengan cepat.</p>
                </a>

                <a href="{{ route('dosen.index') }}" class="card">
                    <h2>Dosen</h2>
                    <p>Kelola data dosen, seperti NIDN, nama, dan departemen.</p>
                </a>

                <a href="{{ route('matkul.index') }}" class="card">
                    <h2>Mata Kuliah</h2>
                    <p>Atur mata kuliah, kode, dan jurusan yang tersedia di kampus.</p>
                </a>
            </div>
        </div>
    </section>
@endsection

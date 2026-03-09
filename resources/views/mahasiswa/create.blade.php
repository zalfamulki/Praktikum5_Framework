@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Tambah Mahasiswa</h1>
            <p class="page-subtitle">Tambahkan data baru untuk mahasiswa.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('mahasiswa.index') }}" class="btn btn--secondary">Kembali</a>
        </div>
    </div>

    <div class="card">
        <form action="{{ route('mahasiswa.store') }}" method="POST" class="form">
            @csrf

            <div class="form__row">
                <label class="form__label" for="nim">NIM</label>
                <input class="form__input" type="text" name="nim" id="nim" value="{{ old('nim') }}" required />
            </div>

            <div class="form__row">
                <label class="form__label" for="nama">Nama</label>
                <input class="form__input" type="text" name="nama" id="nama" value="{{ old('nama') }}" required />
            </div>

            <div class="form__row">
                <label class="form__label" for="email">Email</label>
                <input class="form__input" type="email" name="email" id="email" value="{{ old('email') }}" />
            </div>

            <div class="form__row">
                <label class="form__label" for="jurusan">Jurusan</label>
                <input class="form__input" type="text" name="jurusan" id="jurusan" value="{{ old('jurusan') }}" />
            </div>

            <div class="form__actions">
                <button class="btn btn--primary" type="submit">Simpan</button>
                <a href="{{ route('mahasiswa.index') }}" class="btn btn--secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection

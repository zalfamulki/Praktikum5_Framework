@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Ubah Mahasiswa</h1>
            <p class="page-subtitle">Perbarui data mahasiswa dan simpan perubahan.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('mahasiswa.index') }}" class="btn btn--secondary">Kembali</a>
        </div>
    </div>

    <div class="card">
        <form action="{{ route('mahasiswa.update', $mahasiswa) }}" method="POST" class="form">
            @csrf
            @method('PUT')

            <div class="form__row">
                <label class="form__label" for="nim">NIM</label>
                <input class="form__input" type="text" name="nim" id="nim" value="{{ old('nim', $mahasiswa->nim) }}" required />
            </div>

            <div class="form__row">
                <label class="form__label" for="nama">Nama</label>
                <input class="form__input" type="text" name="nama" id="nama" value="{{ old('nama', $mahasiswa->nama) }}" required />
            </div>

            <div class="form__row">
                <label class="form__label" for="email">Email</label>
                <input class="form__input" type="email" name="email" id="email" value="{{ old('email', $mahasiswa->email) }}" />
            </div>

            <div class="form__row">
                <label class="form__label" for="jurusan">Jurusan</label>
                <input class="form__input" type="text" name="jurusan" id="jurusan" value="{{ old('jurusan', $mahasiswa->jurusan) }}" />
            </div>

            <div class="form__actions">
                <button class="btn btn--primary" type="submit">Perbarui</button>
                <a href="{{ route('mahasiswa.index') }}" class="btn btn--secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection

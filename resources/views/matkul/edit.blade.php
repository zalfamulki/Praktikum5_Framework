@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Ubah Mata Kuliah</h1>
            <p class="page-subtitle">Perbarui data mata kuliah yang sudah ada.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('matkul.index') }}" class="btn btn--secondary">Kembali</a>
        </div>
    </div>

    <div class="card">
        <form action="{{ route('matkul.update', $matkul) }}" method="POST" class="form">
            @csrf
            @method('PUT')

            <div class="form__row">
                <label class="form__label" for="kode">Kode</label>
                <input class="form__input" type="text" name="kode" id="kode" value="{{ old('kode', $matkul->kode) }}" required />
            </div>

            <div class="form__row">
                <label class="form__label" for="nama">Nama Mata Kuliah</label>
                <input class="form__input" type="text" name="nama" id="nama" value="{{ old('nama', $matkul->nama) }}" required />
            </div>

            <div class="form__row">
                <label class="form__label" for="jurusan">Jurusan</label>
                <input class="form__input" type="text" name="jurusan" id="jurusan" value="{{ old('jurusan', $matkul->jurusan) }}" />
            </div>

            <div class="form__actions">
                <button class="btn btn--primary" type="submit">Perbarui</button>
                <a href="{{ route('matkul.index') }}" class="btn btn--secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection

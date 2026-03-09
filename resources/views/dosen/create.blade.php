@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Tambah Dosen</h1>
            <p class="page-subtitle">Tambahkan data baru untuk dosen.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('dosen.index') }}" class="btn btn--secondary">Kembali</a>
        </div>
    </div>

    <div class="card">
        <form action="{{ route('dosen.store') }}" method="POST" class="form">
            @csrf

            <div class="form__row">
                <label class="form__label" for="nidn">NIDN</label>
                <input class="form__input" type="text" name="nidn" id="nidn" value="{{ old('nidn') }}" required />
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
                <label class="form__label" for="departemen">Departemen</label>
                <input class="form__input" type="text" name="departemen" id="departemen" value="{{ old('departemen') }}" />
            </div>

            <div class="form__actions">
                <button class="btn btn--primary" type="submit">Simpan</button>
                <a href="{{ route('dosen.index') }}" class="btn btn--secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection

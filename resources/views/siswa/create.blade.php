@extends('template/layouts')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Tambah Siswa</h3>
            </div>

            <form action="{{ route('siswa.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="card-body">

                    {{-- NAMA --}}
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" 
                               name="nama" 
                               class="form-control @error('nama') is-invalid @enderror" 
                               value="{{ old('nama') }}"
                               placeholder="Masukkan nama siswa">

                        @error('nama')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- NIS --}}
                    <div class="form-group">
                        <label>NIS</label>
                        <input type="text" 
                               name="nis" 
                               class="form-control @error('nis') is-invalid @enderror" 
                               value="{{ old('nis') }}"
                               placeholder="Masukkan NIS">

                        @error('nis')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- JENIS KELAMIN --}}
                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin" 
                                class="form-control @error('jenis_kelamin') is-invalid @enderror">
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-Laki</option>
                            <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>

                        @error('jenis_kelamin')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- TANGGAL LAHIR --}}
                    <div class="form-group">
                        <label>Tanggal Lahir</label>
                        <input type="date" 
                               name="tanggal_lahir" 
                               class="form-control @error('tanggal_lahir') is-invalid @enderror" 
                               value="{{ old('tanggal_lahir') }}">

                        @error('tanggal_lahir')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- KELAS --}}
                    <div class="form-group">
                        <label>Kelas</label>
                        <input type="text" 
                               name="kelas" 
                               class="form-control @error('kelas') is-invalid @enderror" 
                               value="{{ old('kelas') }}"
                               placeholder="Contoh: XI-A">

                        @error('kelas')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- JURUSAN --}}
                    <div class="form-group">
                        <label>Jurusan</label>
                        <input type="text" 
                               name="jurusan" 
                               class="form-control @error('jurusan') is-invalid @enderror" 
                               value="{{ old('jurusan') }}"
                               placeholder="Contoh: RPL">

                        @error('jurusan')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- ALAMAT --}}
                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea name="alamat" 
                                  class="form-control @error('alamat') is-invalid @enderror" 
                                  rows="3"
                                  placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>

                        @error('alamat')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- NOMOR HP --}}
                    <div class="form-group">
                        <label>Nomor HP</label>
                        <input type="text" 
                               name="nomor_hp" 
                               class="form-control @error('nomor_hp') is-invalid @enderror" 
                               value="{{ old('nomor_hp') }}"
                               placeholder="Masukkan nomor HP">

                        @error('nomor_hp')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- FOTO --}}
                    <div class="form-group">
                        <label>Foto</label>
                        <input type="file" 
                               name="foto" 
                               class="form-control @error('foto') is-invalid @enderror">

                        @error('foto')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>
                </div>

            </form>

        </div>

    </div>
</div>
</div>
@endsection

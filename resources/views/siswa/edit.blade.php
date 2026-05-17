@extends('template/layouts')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Edit Data Siswa</h3>
            </div>

            <form action="{{ route('siswa.update', $siswa->id) }}" 
                  method="POST" 
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="card-body">

                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control" 
                               value="{{ $siswa->nama }}">
                    </div>

                    <div class="form-group">
                        <label>NIS</label>
                        <input type="text" name="nis" class="form-control" 
                               value="{{ $siswa->nis }}">
                    </div>

                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control">
                            <option value="L" {{ $siswa->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-Laki</option>
                            <option value="P" {{ $siswa->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control" 
                               value="{{ $siswa->tanggal_lahir }}">
                    </div>

                    <div class="form-group">
                        <label>Kelas</label>
                        <input type="text" name="kelas" class="form-control" 
                               value="{{ $siswa->kelas }}">
                    </div>

                    <div class="form-group">
                        <label>Jurusan</label>
                        <input type="text" name="jurusan" class="form-control" 
                               value="{{ $siswa->jurusan }}">
                    </div>

                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea name="alamat" class="form-control">{{ $siswa->alamat }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Nomor HP</label>
                        <input type="text" name="nomor_hp" class="form-control" 
                               value="{{ $siswa->nomor_hp }}">
                    </div>

                    <div class="form-group">
                        <label>Foto</label>
                        <input type="file" name="foto" class="form-control">

                        @if ($siswa->foto)
                            <div class="mt-2">
                                <img src="/foto_siswa/{{ $siswa->foto }}" 
                                     width="120" 
                                     class="img-thumbnail">
                            </div>
                        @endif
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Update</button>

                    <a href="{{ route('siswa.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>
        </div>

    </div>
</div>
@endsection

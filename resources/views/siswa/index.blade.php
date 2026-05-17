@extends('template/layouts')
@section('content')

<div class="row">
    <div class="col-12">

        <div class="card">
            <div class="card-header">
                Data Siswa
            </div>

            <div class="card-body table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>NIS</th>
                            <th>Kelas</th>
                            <th>Jurusan</th>
                            <th>Foto</th>
                            <th>
                                <a href="{{ route('siswa.create') }}" class="btn btn-primary btn-sm">
                                    Tambah Siswa
                                </a>
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($siswa as $s)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $s->nama }}</td>
                            <td>{{ $s->nis }}</td>
                            <td>{{ $s->kelas }}</td>
                            <td>{{ $s->jurusan }}</td>

                            <td>
                                @if ($s->foto)
                                    <img src="{{ asset('foto_siswa/'.$s->foto) }}" width="60" style="object-fit:cover; border-radius:6px;">
                                @else
                                    <img src="{{ asset('images/no-image.png') }}" width="60" style="object-fit:cover; border-radius:6px;">
                                @endif
                            </td>

                            <td>
                                <form action="{{ route('siswa.destroy', $s->id) }}" method="POST" style="display:inline">
                                    @csrf
                                    @method('DELETE')

                                    <a href="{{ route('siswa.edit', $s->id) }}" class="btn btn-success btn-sm">
                                        Edit
                                    </a>

                                    <button type="submit" 
                                            onclick="return confirm('Hapus data siswa ini?')" 
                                            class="btn btn-danger btn-sm">
                                            Delete
                                    </button>
                                </form>
                            </td>

                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>

    </div>
</div>

@endsection

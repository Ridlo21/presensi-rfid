@extends('template')
@section('konten')
    <section class="container-fluid p-4">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
                <div
                    class="border-bottom pb-3 mb-3 d-flex flex-column flex-lg-row gap-3 justify-content-between align-items-lg-center">
                    <div>
                        <h1 class="mb-0 h2 fw-bold">Entry Karyawan</h1>
                    </div>
                </div>
            </div>
        </div>
        <div class="row gy-4 mb-4">
            <div class="col-xl-12 col-12">
                <div class="card">
                    <!-- card header  -->
                    <div class="card-header">
                        <a href="{{ route('karyawanAdd') }}" class="btn btn-primary">Tambah Karyawan</a>
                    </div>
                    <!-- table  -->
                    <div class="table-responsive">
                        <table class="table table-hover text-nowrap mb-0 table-centered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>NIP</th>
                                    <th>Nama</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Jabatan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($data->isEmpty())
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            Tidak ada data yang tersedia
                                        </td>
                                    </tr>
                                @else
                                    @foreach ($data as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->nip }}</td>
                                            <td>{{ $item->nama }}</td>
                                            <td>{{ $item->jenis_kelamin == 'L' ? 'Laki-Laki' : 'Perempuan' }}</td>
                                            <td>{{ $item->jabatan }}</td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ url('editKaryawan', ['id' => $item->id]) }}"
                                                        class="btn btn-sm btn-primary">Edit</a>
                                                    <form action="{{ route('enroll', ['id' => $item->id]) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('POST')
                                                        <button class="btn btn-sm btn-success"
                                                            {{ $item->status == 'sudah' ? 'disabled' : '' }}
                                                            type="submit">Enroll</button>
                                                    </form>
                                                    {{-- <form action="{{ route('setmode', ['id' => $item->id]) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('POST')
                                                        <button class="btn btn-sm btn-success"
                                                            type="submit">Enroll</button>
                                                    </form> --}}
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

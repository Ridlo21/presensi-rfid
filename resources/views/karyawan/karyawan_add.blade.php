@extends('template')
@section('konten')
    <section class="container-fluid p-4">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
                <div
                    class="border-bottom pb-3 mb-3 d-flex flex-column flex-lg-row gap-3 justify-content-between align-items-lg-center">
                    <div>
                        <h1 class="mb-0 h2 fw-bold">Tambah Karyawan</h1>
                    </div>
                </div>
            </div>
        </div>
        <div class="row gy-4 mb-4">
            <div class="col-xl-12 col-12">
                <!-- Card -->
                <form action="{{ route('createKaryawan') }}" method="POST" class="needs-validation" novalidate>
                    @csrf
                    <div class="card mb-4">
                        <!-- Card Header -->
                        <div class="card-header">
                            <h3 class="mb-0">Formulir Karyawan</h3>
                        </div>
                        <!-- Card Body -->
                        <div class="card-body">
                            <div class="row">
                                <div class="mb-3 col-12 col-md-4">
                                    <label class="form-label" for="nama">Nama</label>
                                    <input type="text" id="nama" name="nama" class="form-control"
                                        placeholder="Nama" required>
                                    <div class="invalid-feedback">Nama tidak boleh kosong</div>
                                </div>
                                <div class="mb-3 col-12 col-md-4">
                                    <label class="form-label" for="jenis_kelamin">Jenis Kelamin</label>
                                    <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" data-width="100%"
                                        required>
                                        <option value="">Pilih Jenis Kelamin</option>
                                        <option value="L">Laki-Laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                    <div class="invalid-feedback">Jenis kelamin tidak boleh kosong</div>
                                </div>
                                <div class="mb-3 col-12 col-md-4">
                                    <label class="form-label" for="tanggal">Tanggal</label>
                                    <select class="form-select" id="tanggal" name="tanggal" data-width="100%" required>
                                        <option value="">Tanggal Lahir</option>
                                        @for ($i = 1; $i <= 31; $i++)
                                            <option value="{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}">
                                                {{ str_pad($i, 2, '0', STR_PAD_LEFT) }}
                                            </option>
                                        @endfor
                                    </select>
                                    <div class="invalid-feedback">Tanggal lahir tidak boleh kosong</div>
                                </div>
                                <div class="mb-3 col-12 col-md-4">
                                    <label class="form-label" for="bulan">Bulan</label>
                                    <select class="form-select" id="bulan" name="bulan" data-width="100%" required>
                                        <option value="">Bulan Lahir</option>
                                        @for ($u = 1; $u <= 12; $u++)
                                            <option value="{{ str_pad($u, 2, '0', STR_PAD_LEFT) }}">
                                                {{ $bulan[$u] }}
                                            </option>
                                        @endfor
                                    </select>
                                    <div class="invalid-feedback">Bulan lahir tidak boleh kosong</div>
                                </div>
                                <div class="mb-3 col-12 col-md-4">
                                    <label class="form-label" for="tahun">Tahun</label>
                                    <select class="form-select" id="tahun" name="tahun" data-width="100%" required>
                                        <option value="">Tahun Lahir</option>
                                        @for ($t = 1990; $t <= date('Y') + 2; $t++)
                                            <option value="{{ $t }}">{{ $t }}</option>
                                        @endfor
                                    </select>
                                    <div class="invalid-feedback">Tahun lahir tidak boleh kosong</div>
                                </div>
                                <div class="mb-3 col-12 col-md-4">
                                    <label class="form-label" for="jabatan">Jabatan</label>
                                    <select class="form-select" id="jabatan" name="jabatan" data-width="100%" required>
                                        <option value="">Pilih Jabatan</option>
                                        <option value="Ketua">Ketua</option>
                                        <option value="Sekretaris">Sekretaris</option>
                                        <option value="Bendahara">Bendahara</option>
                                        <option value="Kebersihan">Kebersihan</option>
                                        <option value="Sarpras">Sarpras</option>
                                    </select>
                                    <div class="invalid-feedback">Jabatan tidak boleh kosong</div>
                                </div>
                            </div>
                        </div>
                        <!-- Card Footer -->
                        <div class="card-footer">
                            <a href="{{ route('karyawan') }}" class="btn btn-secondary">Cancel</a>
                            <button class="btn btn-primary float-end">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

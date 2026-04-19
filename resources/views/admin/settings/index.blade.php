@extends('admin.layout.app')

@section('title', 'Pengaturan Web')

@section('content')
<div class="card">
    <div class="card-header">
        Form Pengaturan Website
    </div>
    <div class="card-body">
        <form action="{{ route('admin.settings.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row mb-4">
                <h6 class="fw-bold border-bottom pb-2">Identitas & Hero Section</h6>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Sekolah / Title</label>
                    <input type="text" name="site_title" class="form-control" value="{{ $settings['site_title'] ?? 'SMA PGRI 1 KOTA MOJOKERTO' }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Hero Badge (Msl. Terakreditasi A)</label>
                    <input type="text" name="hero_badge" class="form-control" value="{{ $settings['hero_badge'] ?? 'TERAKREDITASI A' }}">
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Hero Title (Gunakan <br> untuk baris baru)</label>
                    <input type="text" name="hero_title" class="form-control" value="{{ $settings['hero_title'] ?? 'Membangun Generasi <br><span class=\'highlight-yellow\'>Cerdas & Berkarakter</span>' }}">
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Hero Tagline</label>
                    <textarea name="hero_tagline" class="form-control" rows="3">{{ $settings['hero_tagline'] ?? 'Selamat Datang di Portal Resmi SMA PGRI 1 Kota Mojokerto. Wadah pencetak kader bangsa yang unggul dalam prestasi dan berjati diri PGRI.' }}</textarea>
                </div>
            </div>

            <div class="row mb-4">
                <h6 class="fw-bold border-bottom pb-2">Sambutan Kepala Sekolah</h6>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Foto Kepala Sekolah</label>
                    <input type="file" name="sambutan_image" class="form-control" accept="image/*">
                    @if(isset($settings['sambutan_image']))
                        <div class="mt-2">
                            <img src="{{ asset('storage/'.$settings['sambutan_image']) }}" alt="Foto Kepala Sekolah" class="img-thumbnail" width="150">
                        </div>
                    @endif
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Kepala Sekolah</label>
                    <input type="text" name="sambutan_name" class="form-control" value="{{ $settings['sambutan_name'] ?? 'Nama Kepala Sekolah, S.Pd., M.M.' }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jabatan (Title)</label>
                    <input type="text" name="sambutan_role" class="form-control" value="{{ $settings['sambutan_role'] ?? 'Kepala Sekolah SMA PGRI 1 Kota Mojokerto' }}">
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Isi Sambutan</label>
                    <textarea name="sambutan_text" class="form-control" rows="5">{{ $settings['sambutan_text'] ?? 'Kami berkomitmen untuk terus berinovasi dalam dunia pendidikan, memadukan Iptek dan Imtaq, serta menanamkan nilai-nilai luhur perjuangan PGRI kepada seluruh peserta didik kami.' }}</textarea>
                </div>
            </div>

            <div class="row mb-4">
                <h6 class="fw-bold border-bottom pb-2">Footer & Kontak</h6>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="footer_address" class="form-control" rows="2">{{ $settings['footer_address'] ?? 'Jl. [Nama Jalan] No. [Nomor], Kota Mojokerto, Jawa Timur' }}</textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text" name="footer_phone" class="form-control" value="{{ $settings['footer_phone'] ?? '(0321) XXXXXX' }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="footer_email" class="form-control" value="{{ $settings['footer_email'] ?? 'info@smapgri1mojokerto.sch.id' }}">
                </div>
            </div>

            <button type="submit" class="btn btn-pgri px-5">Simpan Pengaturan</button>
        </form>
    </div>
</div>
@endsection

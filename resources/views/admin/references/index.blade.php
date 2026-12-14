@extends('layouts.panel')

@section('title', 'Kategori & Program Studi - Digital Repository FST UIN Jakarta')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/users.css') }}">
@endpush

@section('content')
    <section class="panel-hero panel-hero-admin">
        <div class="panel-hero-copy">
            <span class="panel-eyebrow">Data Referensi</span>
            <h1>Kategori & Program Studi</h1>
            <p>Kelola daftar kategori koleksi dan program studi Fakultas Sains dan Teknologi.</p>
        </div>
        <div class="panel-hero-icon" aria-hidden="true">📁</div>
    </section>

    @include('partials.alerts')

    @error('reference')
        <div class="alert alert-danger" role="alert">{{ $message }}</div>
    @enderror

    {{-- BAGIAN 1: KATEGORI --}}
    <section class="user-table-card" style="margin-bottom: 1.75rem;">
        <div class="user-table-head">
            <div>
                <h2 class="panel-section-title">Manajemen Kategori</h2>
                <p class="panel-section-sub">Tambah atau perbarui kategori dokumen repository.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="user-btn user-btn-ghost">← Panel Admin</a>
        </div>

        <form method="POST" action="{{ route('admin.references.categories.store') }}" class="user-toolbar" style="padding: 1rem 1.25rem; border-bottom: 1px solid #e5e7eb; flex-wrap: wrap;">
            @csrf
            <input type="text" name="nama" placeholder="Nama kategori (mis. Skripsi)" required style="padding: .55rem .75rem; border: 1px solid #d1d5db; border-radius: .5rem; min-width: 210px;">
            <input type="text" name="ikon" placeholder="Ikon (mis. 📘)" value="📁" style="padding: .55rem .75rem; border: 1px solid #d1d5db; border-radius: .5rem; width: 110px;">
            <input type="number" name="urutan" placeholder="Urutan" min="0" style="padding: .55rem .75rem; border: 1px solid #d1d5db; border-radius: .5rem; width: 95px;">
            <input type="text" name="deskripsi" placeholder="Deskripsi singkat (opsional)" style="padding: .55rem .75rem; border: 1px solid #d1d5db; border-radius: .5rem; flex: 1; min-width: 200px;">
            <label style="display: inline-flex; align-items: center; gap: .4rem; font-size: .9rem;">
                <input type="checkbox" name="is_active" value="1" checked> Aktif
            </label>
            <button type="submit" class="user-btn user-btn-gold">+ Tambah Kategori</button>
        </form>

        <div class="user-table-wrap">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>Nama & Deskripsi</th>
                        <th>Slug</th>
                        <th>Urutan</th>
                        <th>Dokumen</th>
                        <th>Status</th>
                        <th class="user-col-actions">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>
                                <form id="cat-form-{{ $category->id }}" method="POST" action="{{ route('admin.references.categories.update', $category) }}" style="display: flex; flex-direction: column; gap: .35rem;">
                                    @csrf
                                    @method('PUT')
                                    <div style="display: flex; gap: .4rem;">
                                        <input type="text" name="ikon" value="{{ $category->ikon }}" style="width: 48px; padding: .35rem; border: 1px solid #d1d5db; border-radius: .4rem;">
                                        <input type="text" name="nama" value="{{ $category->nama }}" required style="flex: 1; padding: .35rem .55rem; border: 1px solid #d1d5db; border-radius: .4rem; font-weight: 600;">
                                    </div>
                                    <input type="text" name="deskripsi" value="{{ $category->deskripsi }}" placeholder="Deskripsi..." style="padding: .3rem .55rem; border: 1px solid #e5e7eb; border-radius: .4rem; font-size: .85rem;">
                                </form>
                            </td>
                            <td><span class="user-mono">{{ $category->slug }}</span></td>
                            <td>
                                <input form="cat-form-{{ $category->id }}" type="number" name="urutan" value="{{ $category->urutan }}" min="0" style="width: 70px; padding: .35rem; border: 1px solid #d1d5db; border-radius: .4rem;">
                            </td>
                            <td>{{ $category->documents_count }}</td>
                            <td>
                                <label style="display: inline-flex; align-items: center; gap: .35rem; font-size: .85rem;">
                                    <input form="cat-form-{{ $category->id }}" type="checkbox" name="is_active" value="1" @checked($category->is_active)>
                                    {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                </label>
                            </td>
                            <td class="user-col-actions">
                                <div class="user-actions">
                                    <button form="cat-form-{{ $category->id }}" type="submit" class="user-action-edit">Simpan</button>
                                    <form method="POST" action="{{ route('admin.references.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="user-action-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="user-empty">Belum ada kategori.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- BAGIAN 2: PROGRAM STUDI --}}
    <section class="user-table-card">
        <div class="user-table-head">
            <div>
                <h2 class="panel-section-title">Manajemen Program Studi</h2>
                <p class="panel-section-sub">Kelola daftar program studi FST UIN Jakarta.</p>
            </div>
            <span class="user-count-pill">{{ $programStudis->count() }} Prodi</span>
        </div>

        <form method="POST" action="{{ route('admin.references.prodi.store') }}" class="user-toolbar" style="padding: 1rem 1.25rem; border-bottom: 1px solid #e5e7eb; flex-wrap: wrap;">
            @csrf
            <input type="text" name="kode" placeholder="Kode (mis. TI)" required style="padding: .55rem .75rem; border: 1px solid #d1d5db; border-radius: .5rem; width: 120px;">
            <input type="text" name="nama" placeholder="Nama Program Studi" required style="padding: .55rem .75rem; border: 1px solid #d1d5db; border-radius: .5rem; min-width: 220px; flex: 1;">
            <input type="text" name="singkatan" placeholder="Singkatan" style="padding: .55rem .75rem; border: 1px solid #d1d5db; border-radius: .5rem; width: 115px;">
            <select name="jenjang" required style="padding: .55rem .75rem; border: 1px solid #d1d5db; border-radius: .5rem;">
                <option value="S1">S1</option>
                <option value="S2">S2</option>
                <option value="S3">S3</option>
            </select>
            <label style="display: inline-flex; align-items: center; gap: .4rem; font-size: .9rem;">
                <input type="checkbox" name="is_active" value="1" checked> Aktif
            </label>
            <button type="submit" class="user-btn user-btn-gold">+ Tambah Prodi</button>
        </form>

        <div class="user-table-wrap">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Program Studi</th>
                        <th>Singkatan</th>
                        <th>Jenjang</th>
                        <th>Dokumen / User</th>
                        <th>Status</th>
                        <th class="user-col-actions">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($programStudis as $prodi)
                        <tr>
                            <td>
                                <form id="prodi-form-{{ $prodi->id }}" method="POST" action="{{ route('admin.references.prodi.update', $prodi) }}">
                                    @csrf
                                    @method('PUT')
                                </form>
                                <input form="prodi-form-{{ $prodi->id }}" type="text" name="kode" value="{{ $prodi->kode }}" required style="width: 85px; padding: .35rem; border: 1px solid #d1d5db; border-radius: .4rem; font-family: monospace;">
                            </td>
                            <td>
                                <input form="prodi-form-{{ $prodi->id }}" type="text" name="nama" value="{{ $prodi->nama }}" required style="width: 100%; min-width: 190px; padding: .35rem .55rem; border: 1px solid #d1d5db; border-radius: .4rem;">
                            </td>
                            <td>
                                <input form="prodi-form-{{ $prodi->id }}" type="text" name="singkatan" value="{{ $prodi->singkatan }}" style="width: 85px; padding: .35rem; border: 1px solid #d1d5db; border-radius: .4rem;">
                            </td>
                            <td>
                                <select form="prodi-form-{{ $prodi->id }}" name="jenjang" style="padding: .35rem; border: 1px solid #d1d5db; border-radius: .4rem;">
                                    @foreach (['S1', 'S2', 'S3'] as $j)
                                        <option value="{{ $j }}" @selected($prodi->jenjang === $j)>{{ $j }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>{{ $prodi->documents_count }} dok / {{ $prodi->users_count }} user</td>
                            <td>
                                <label style="display: inline-flex; align-items: center; gap: .35rem; font-size: .85rem;">
                                    <input form="prodi-form-{{ $prodi->id }}" type="checkbox" name="is_active" value="1" @checked($prodi->is_active)>
                                    {{ $prodi->is_active ? 'Aktif' : 'Nonaktif' }}
                                </label>
                            </td>
                            <td class="user-col-actions">
                                <div class="user-actions">
                                    <button form="prodi-form-{{ $prodi->id }}" type="submit" class="user-action-edit">Simpan</button>
                                    <form method="POST" action="{{ route('admin.references.prodi.destroy', $prodi) }}" onsubmit="return confirm('Hapus program studi ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="user-action-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="user-empty">Belum ada data program studi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

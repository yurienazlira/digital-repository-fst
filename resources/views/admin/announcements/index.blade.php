@extends('layouts.panel')

@section('title', 'Kelola Pengumuman - Digital Repository FST UIN Jakarta')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/users.css') }}">
@endpush

@section('content')
    <section class="panel-hero panel-hero-admin">
        <div class="panel-hero-copy">
            <span class="panel-eyebrow">Informasi Sivitas</span>
            <h1>Pengumuman Repository</h1>
            <p>Terbitkan, ubah, dan jadwalkan pengumuman untuk dosen dan mahasiswa FST.</p>
        </div>
        <div class="panel-hero-icon" aria-hidden="true">📢</div>
    </section>

    @include('partials.alerts')

    <section class="user-table-card" style="margin-bottom: 1.75rem;">
        <div class="user-table-head">
            <div>
                <h2 class="panel-section-title">Buat Pengumuman Baru</h2>
                <p class="panel-section-sub">Pengumuman aktif akan tampil di dashboard pengguna.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="user-btn user-btn-ghost">← Panel Admin</a>
        </div>

        <form method="POST" action="{{ route('admin.announcements.store') }}" style="padding: 1.25rem; display: grid; gap: .9rem;">
            @csrf
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: .9rem;">
                <div>
                    <label style="display: block; font-size: .85rem; font-weight: 600; margin-bottom: .3rem;">Judul Pengumuman</label>
                    <input type="text" name="judul" required placeholder="Contoh: Batas Akhir Unggah Skripsi Semester Ganjil" style="width: 100%; padding: .55rem .75rem; border: 1px solid #d1d5db; border-radius: .5rem;">
                </div>
                <div>
                    <label style="display: block; font-size: .85rem; font-weight: 600; margin-bottom: .3rem;">Tipe</label>
                    <select name="tipe" style="width: 100%; padding: .55rem .75rem; border: 1px solid #d1d5db; border-radius: .5rem;">
                        <option value="info">Info (Biru)</option>
                        <option value="warning">Peringatan (Kuning)</option>
                        <option value="success">Sukses / Penting (Hijau)</option>
                    </select>
                </div>
            </div>

            <div>
                <label style="display: block; font-size: .85rem; font-weight: 600; margin-bottom: .3rem;">Isi Pengumuman</label>
                <textarea name="konten" rows="3" required placeholder="Tulis detail pengumuman untuk sivitas akademika..." style="width: 100%; padding: .55rem .75rem; border: 1px solid #d1d5db; border-radius: .5rem;"></textarea>
            </div>

            <div style="display: flex; flex-wrap: wrap; gap: 1rem; align-items: end;">
                <div>
                    <label style="display: block; font-size: .85rem; font-weight: 600; margin-bottom: .3rem;">Tanggal Mulai (Opsional)</label>
                    <input type="date" name="tanggal_mulai" style="padding: .5rem .75rem; border: 1px solid #d1d5db; border-radius: .5rem;">
                </div>
                <div>
                    <label style="display: block; font-size: .85rem; font-weight: 600; margin-bottom: .3rem;">Tanggal Selesai (Opsional)</label>
                    <input type="date" name="tanggal_selesai" style="padding: .5rem .75rem; border: 1px solid #d1d5db; border-radius: .5rem;">
                </div>
                <label style="display: inline-flex; align-items: center; gap: .4rem; font-size: .9rem; padding-bottom: .5rem;">
                    <input type="checkbox" name="is_active" value="1" checked> Aktifkan sekarang
                </label>
                <button type="submit" class="user-btn user-btn-gold" style="margin-left: auto;">+ Terbitkan Pengumuman</button>
            </div>
        </form>
    </section>

    <section class="user-table-card">
        <div class="user-table-head">
            <div>
                <h2 class="panel-section-title">Daftar Pengumuman</h2>
                <p class="panel-section-sub">Kelola seluruh pengumuman yang pernah dibuat.</p>
            </div>
            <span class="user-count-pill">{{ $announcements->count() }} Pengumuman</span>
        </div>

        <div class="user-table-wrap">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>Judul & Konten</th>
                        <th>Tipe</th>
                        <th>Periode Tayang</th>
                        <th>Status</th>
                        <th class="user-col-actions">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($announcements as $item)
                        <tr>
                            <td>
                                <form id="ann-form-{{ $item->id }}" method="POST" action="{{ route('admin.announcements.update', $item) }}" style="display: flex; flex-direction: column; gap: .4rem;">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="judul" value="{{ $item->judul }}" required style="padding: .35rem .55rem; border: 1px solid #d1d5db; border-radius: .4rem; font-weight: 600;">
                                    <textarea name="konten" rows="2" required style="padding: .35rem .55rem; border: 1px solid #e5e7eb; border-radius: .4rem; font-size: .85rem;">{{ $item->konten }}</textarea>
                                </form>
                            </td>
                            <td>
                                <select form="ann-form-{{ $item->id }}" name="tipe" style="padding: .35rem; border: 1px solid #d1d5db; border-radius: .4rem;">
                                    <option value="info" @selected($item->tipe === 'info')>Info</option>
                                    <option value="warning" @selected($item->tipe === 'warning')>Warning</option>
                                    <option value="success" @selected($item->tipe === 'success')>Success</option>
                                </select>
                            </td>
                            <td>
                                <div style="display: flex; flex-direction: column; gap: .3rem;">
                                    <input form="ann-form-{{ $item->id }}" type="date" name="tanggal_mulai" value="{{ $item->tanggal_mulai?->format('Y-m-d') }}" style="padding: .3rem; border: 1px solid #d1d5db; border-radius: .4rem; font-size: .8rem;">
                                    <input form="ann-form-{{ $item->id }}" type="date" name="tanggal_selesai" value="{{ $item->tanggal_selesai?->format('Y-m-d') }}" style="padding: .3rem; border: 1px solid #d1d5db; border-radius: .4rem; font-size: .8rem;">
                                </div>
                            </td>
                            <td>
                                <label style="display: inline-flex; align-items: center; gap: .35rem; font-size: .85rem;">
                                    <input form="ann-form-{{ $item->id }}" type="checkbox" name="is_active" value="1" @checked($item->is_active)>
                                    {{ $item->is_active ? 'Aktif' : 'Draft' }}
                                </label>
                            </td>
                            <td class="user-col-actions">
                                <div class="user-actions">
                                    <button form="ann-form-{{ $item->id }}" type="submit" class="user-action-edit">Simpan</button>
                                    <form method="POST" action="{{ route('admin.announcements.destroy', $item) }}" onsubmit="return confirm('Hapus pengumuman ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="user-action-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="user-empty">Belum ada pengumuman yang diterbitkan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

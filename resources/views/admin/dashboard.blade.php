@extends('layouts.app')

@section('title', 'Admin Dashboard | ' . config('barkalin.name'))
@section('body_class', 'page-inner page-admin')

@section('content')
<section class="section" style="background: #111517; padding-top: 40px; padding-bottom: 80px; min-height: 90vh;">
    <div class="container">
        {{-- Header Panel --}}
        <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 24px; border-bottom: 1px solid rgba(255,255,255,0.08); margin-bottom: 32px;">
            <div>
                <span class="eyebrow" style="color: var(--color-gold);">ADMIN CONTROL PANEL</span>
                <h1 style="color: #fff; font-size: 2rem; margin: 4px 0 0;">Barkalin Management</h1>
                <p style="color: #8b9296; margin: 4px 0 0; font-size: 0.95rem;">Selamat datang, <strong>{{ auth()->user()->name }}</strong></p>
            </div>
            <div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn--outline" style="border-color: #dc3545; color: #ff6b6b; font-size: 0.88rem; padding: 8px 18px;">
                        Keluar (Logout)
                    </button>
                </form>
            </div>
        </div>

        {{-- Alerts --}}
        @if (session('success'))
            <div style="background: rgba(40, 167, 69, 0.15); border-left: 4px solid #28a745; color: #75b798; padding: 14px 18px; border-radius: 4px; margin-bottom: 24px; font-weight: 500;">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="background: rgba(220, 53, 69, 0.15); border-left: 4px solid #dc3545; color: #ff6b6b; padding: 14px 18px; border-radius: 4px; margin-bottom: 24px;">
                <strong>Perhatian:</strong>
                <ul style="margin: 8px 0 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- SECTION 1: COMPANY PARTNERS --}}
        <div style="background: #181d20; border-radius: 8px; border: 1px solid rgba(255,255,255,0.08); padding: 28px; margin-bottom: 36px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;">
                <div>
                    <span class="eyebrow" style="color: var(--color-gold);">BAGIAN 1</span>
                    <h2 style="color: #fff; font-size: 1.4rem; margin: 4px 0 0;">Company Partners (Mitra Klien)</h2>
                    <p style="color: #8b9296; font-size: 0.88rem; margin-top: 4px;">Kelola logo dan nama rekanan industri (Maksimal file logo &lt; 1 MB)</p>
                </div>
            </div>

            {{-- Form Tambah Partner --}}
            <form action="{{ route('admin.partners.store') }}" method="POST" enctype="multipart/form-data" style="background: #121517; padding: 20px; border-radius: 6px; border: 1px dashed rgba(255,255,255,0.15); margin-bottom: 24px;">
                @csrf
                <h3 style="color: #e5e7eb; font-size: 1rem; margin-top: 0; margin-bottom: 14px;">+ Tambah Mitra Baru</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
                    <div>
                        <label style="display: block; color: #9ca3af; font-size: 0.82rem; margin-bottom: 6px;">Nama Perusahaan *</label>
                        <input type="text" name="name" required placeholder="Contoh: PT Semen Indonesia" style="width: 100%; padding: 10px; background: #1a1e21; border: 1px solid rgba(255,255,255,0.1); border-radius: 4px; color: #fff; font-size: 0.9rem; box-sizing: border-box;">
                    </div>
                    <div>
                        <label style="display: block; color: #9ca3af; font-size: 0.82rem; margin-bottom: 6px;">Sektor Industri</label>
                        <input type="text" name="industry" placeholder="Contoh: Manufaktur & Semen" style="width: 100%; padding: 10px; background: #1a1e21; border: 1px solid rgba(255,255,255,0.1); border-radius: 4px; color: #fff; font-size: 0.9rem; box-sizing: border-box;">
                    </div>
                    <div>
                        <label style="display: block; color: #9ca3af; font-size: 0.82rem; margin-bottom: 6px;">File Logo (&lt; 1 MB) *</label>
                        <input type="file" name="logo" required accept="image/*" style="width: 100%; padding: 8px; background: #1a1e21; border: 1px solid rgba(255,255,255,0.1); border-radius: 4px; color: #fff; font-size: 0.85rem; box-sizing: border-box;">
                    </div>
                </div>
                <div style="margin-top: 14px; text-align: right;">
                    <button type="submit" class="btn btn--gold" style="font-size: 0.85rem; padding: 8px 18px;">Simpan Partner</button>
                </div>
            </form>

            <form class="admin-partner-search" action="{{ route('admin.dashboard') }}" method="GET" role="search">
                <label class="admin-partner-search__label" for="partner-search">Cari partner</label>
                <div class="admin-partner-search__controls">
                    <input
                        id="partner-search"
                        type="search"
                        name="partner_search"
                        value="{{ $partnerSearch }}"
                        maxlength="255"
                        placeholder="Nama perusahaan atau sektor industri"
                    >
                    <button class="admin-partner-search__submit" type="submit">Cari</button>
                    @if ($partnerSearch !== '')
                        <a class="admin-partner-search__clear" href="{{ route('admin.dashboard') }}">Hapus pencarian</a>
                    @endif
                </div>
                <p class="admin-partner-search__hint">Cari berdasarkan nama partner atau sektor industri.</p>
            </form>

            {{-- Tabel List Partner + Pagination --}}
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem;">
                    <thead>
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.1); color: #9ca3af;">
                            <th style="padding: 12px 14px;">Logo</th>
                            <th style="padding: 12px 14px;">Nama Partner</th>
                            <th style="padding: 12px 14px;">Industri</th>
                            <th style="padding: 12px 14px; text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($partners as $partner)
                            @php
                                $logoUrl = str_starts_with($partner->logo, 'partners/') 
                                    ? asset('storage/' . $partner->logo) 
                                    : asset('images/' . $partner->logo);
                            @endphp
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.05); color: #e5e7eb;">
                                <td style="padding: 12px 14px;">
                                    <div style="width: 80px; height: 42px; background: #fff; border-radius: 4px; display: flex; align-items: center; justify-content: center; padding: 4px;">
                                        <img src="{{ $logoUrl }}" alt="{{ $partner->name }}" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                    </div>
                                </td>
                                <td style="padding: 12px 14px; font-weight: 600;">{{ $partner->name }}</td>
                                <td style="padding: 12px 14px; color: #9ca3af;">{{ $partner->industry ?? '-' }}</td>
                                <td style="padding: 12px 14px; text-align: right;">
                                    <form action="{{ route('admin.partners.destroy', $partner) }}" method="POST" onsubmit="return confirm('Hapus partner {{ $partner->name }}?');" style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background: transparent; border: 1px solid #dc3545; color: #ff6b6b; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-size: 0.8rem;">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="padding: 24px; text-align: center; color: #6b7280;">
                                    {{ $partnerSearch !== '' ? 'Tidak ada partner yang cocok dengan pencarian.' : 'Belum ada partner terdaftar.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination Links --}}
            <div style="margin-top: 20px;">
                {{ $partners->links() }}
            </div>
        </div>

        {{-- SECTION 2: COMPANY OPERATIONS / SERVICES --}}
        <div style="background: #181d20; border-radius: 8px; border: 1px solid rgba(255,255,255,0.08); padding: 28px; margin-bottom: 36px;">
            <div style="margin-bottom: 20px;">
                <span class="eyebrow" style="color: var(--color-gold);">BAGIAN 2</span>
                <h2 style="color: #fff; font-size: 1.4rem; margin: 4px 0 0;">Company Services / Operations</h2>
                <p style="color: #8b9296; font-size: 0.88rem; margin-top: 4px;">Kelola tahapan kegiatan operasional (Maksimal file &lt; 1 MB)</p>
            </div>

            <details style="margin-bottom: 20px;">
                <summary class="btn btn--gold" style="display: inline-flex; cursor: pointer; list-style: none; font-size: 0.88rem; padding: 9px 18px;">+ Tambah Tahap</summary>
                <form action="{{ route('admin.operations.store') }}" method="POST" enctype="multipart/form-data" style="margin-top: 16px; background: #121517; padding: 20px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.06);">
                    @csrf
                    <p style="color: #9ca3af; font-size: 0.82rem; margin: 0 0 14px;">Nomor tahap akan dibuat otomatis.</p>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
                        <div>
                            <label style="display: block; color: #9ca3af; font-size: 0.82rem; margin-bottom: 6px;">Judul Tahap *</label>
                            <input type="text" name="title" value="{{ old('title') }}" required maxlength="255" style="width: 100%; padding: 10px; background: #1a1e21; border: 1px solid rgba(255,255,255,0.1); border-radius: 4px; color: #fff; font-size: 0.9rem; box-sizing: border-box;">
                        </div>
                        <div>
                            <label style="display: block; color: #9ca3af; font-size: 0.82rem; margin-bottom: 6px;">Foto Tahap (&lt; 1 MB) *</label>
                            <input type="file" name="image" required accept="image/jpeg,image/png,image/webp" style="width: 100%; padding: 8px; background: #1a1e21; border: 1px solid rgba(255,255,255,0.1); border-radius: 4px; color: #fff; font-size: 0.85rem; box-sizing: border-box;">
                        </div>
                        <div style="grid-column: 1 / -1;">
                            <label style="display: block; color: #9ca3af; font-size: 0.82rem; margin-bottom: 6px;">Deskripsi Tahap *</label>
                            <textarea name="description" rows="4" required style="width: 100%; padding: 8px 10px; background: #1a1e21; border: 1px solid rgba(255,255,255,0.1); border-radius: 4px; color: #fff; font-size: 0.88rem; box-sizing: border-box;">{{ old('description') }}</textarea>
                        </div>
                    </div>
                    <div style="margin-top: 14px; text-align: right;">
                        <button type="submit" class="btn btn--gold" style="font-size: 0.85rem; padding: 8px 18px;">Simpan Tahap</button>
                    </div>
                </form>
            </details>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px;">
                @forelse ($facilities as $facility)
                    @php
                        $facilityImageUrl = str_starts_with($facility->image, 'operations/') 
                            ? asset('storage/' . $facility->image) 
                            : asset('images/' . $facility->image);
                    @endphp
                    <article style="display: flex; flex-direction: column; background: #121517; padding: 16px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.06);">
                        <img src="{{ $facilityImageUrl }}" alt="{{ $facility->title }}" style="width: 100%; height: 150px; object-fit: cover; border-radius: 4px; border: 1px solid rgba(255,255,255,0.1);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin: 14px 0 8px;">
                            <span style="color: var(--color-gold); font-weight: 700; font-size: 0.85rem;">TAHAP {{ $facility->number }}</span>
                            <span style="color: #9ca3af; font-size: 0.8rem;">ID: {{ $facility->id }}</span>
                        </div>
                        <h3 style="color: #e5e7eb; font-size: 1.1rem; margin: 0 0 8px;">{{ $facility->title }}</h3>
                        <p style="color: #9ca3af; font-size: 0.85rem; white-space: pre-line; margin: 0 0 14px;">{{ $facility->description }}</p>
                        <details style="margin-top: auto; padding-top: 12px; border-top: 1px solid rgba(255,255,255,0.08);">
                            <summary class="btn btn--outline" style="display: inline-flex; cursor: pointer; list-style: none; font-size: 0.82rem; padding: 7px 14px;">Edit Tahap</summary>
                            <form action="{{ route('admin.operations.update', $facility) }}" method="POST" enctype="multipart/form-data" style="margin-top: 14px;">
                                @csrf
                                @method('PUT')
                                <div style="margin-bottom: 12px;">
                                    <label style="display: block; color: #9ca3af; font-size: 0.82rem; margin-bottom: 4px;">Judul Tahap *</label>
                                    <input type="text" name="title" value="{{ old('title', $facility->title) }}" required maxlength="255" style="width: 100%; padding: 8px 10px; background: #1a1e21; border: 1px solid rgba(255,255,255,0.1); border-radius: 4px; color: #fff; font-size: 0.9rem; box-sizing: border-box;">
                                </div>
                                <div style="margin-bottom: 12px;">
                                    <label style="display: block; color: #9ca3af; font-size: 0.82rem; margin-bottom: 4px;">Deskripsi Tahap *</label>
                                    <textarea name="description" rows="4" required style="width: 100%; padding: 8px 10px; background: #1a1e21; border: 1px solid rgba(255,255,255,0.1); border-radius: 4px; color: #fff; font-size: 0.88rem; box-sizing: border-box;">{{ old('description', $facility->description) }}</textarea>
                                </div>
                                <div style="margin-bottom: 14px;">
                                    <label style="display: block; color: #9ca3af; font-size: 0.78rem; margin-bottom: 4px;">Ganti Foto (&lt; 1 MB)</label>
                                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp" style="width: 100%; font-size: 0.75rem; color: #fff;">
                                </div>
                                <div style="text-align: right;">
                                    <button type="submit" class="btn btn--gold" style="font-size: 0.85rem; padding: 7px 16px;">Simpan Perubahan</button>
                                </div>
                            </form>
                        </details>
                    </article>
                @empty
                    <p style="color: #9ca3af;">Belum ada tahap operasional.</p>
                @endforelse
            </div>
        </div>

        {{-- SECTION 3: CONTACT INFORMATION --}}
        <div style="background: #181d20; border-radius: 8px; border: 1px solid rgba(255,255,255,0.08); padding: 28px;">
            <div style="margin-bottom: 20px;">
                <span class="eyebrow" style="color: var(--color-gold);">BAGIAN 3</span>
                <h2 style="color: #fff; font-size: 1.4rem; margin: 4px 0 0;">Contact Information (Kontak Perusahaan)</h2>
                <p style="color: #8b9296; font-size: 0.88rem; margin-top: 4px;">Perbarui alamat, nomor telepon, fax, dan email yang tampil di halaman Kontak dan Footer</p>
            </div>

            <form action="{{ route('admin.contact.update') }}" method="POST" style="background: #121517; padding: 22px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.06);">
                @csrf
                @method('PUT')

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 18px;">
                    <div>
                        <label style="display: block; color: #9ca3af; font-size: 0.82rem; margin-bottom: 6px;">Alamat Kantor Pusat *</label>
                        <input type="text" name="office_address" value="{{ old('office_address', $contact->office_address ?? '') }}" required style="width: 100%; padding: 10px; background: #1a1e21; border: 1px solid rgba(255,255,255,0.1); border-radius: 4px; color: #fff; font-size: 0.9rem; box-sizing: border-box;">
                    </div>
                    <div>
                        <label style="display: block; color: #9ca3af; font-size: 0.82rem; margin-bottom: 6px;">Alamat Stockpile *</label>
                        <input type="text" name="stockpile_address" value="{{ old('stockpile_address', $contact->stockpile_address ?? '') }}" required style="width: 100%; padding: 10px; background: #1a1e21; border: 1px solid rgba(255,255,255,0.1); border-radius: 4px; color: #fff; font-size: 0.9rem; box-sizing: border-box;">
                    </div>
                    <div>
                        <label style="display: block; color: #9ca3af; font-size: 0.82rem; margin-bottom: 6px;">Nomor Telepon (format lokal) *</label>
                        <input type="tel" inputmode="tel" name="phone" value="{{ old('phone', $contact->phone ?? '') }}" required placeholder="08123456789" aria-describedby="phone-format-help" style="width: 100%; padding: 10px; background: #1a1e21; border: 1px solid rgba(255,255,255,0.1); border-radius: 4px; color: #fff; font-size: 0.9rem; box-sizing: border-box;">
                        <small id="phone-format-help" style="display: block; color: #8b9296; font-size: 0.75rem; margin-top: 5px;">Masukkan nomor lokal yang diawali 0. Kode +62 untuk tautan telepon dibuat otomatis.</small>
                    </div>
                    <div>
                        <label style="display: block; color: #9ca3af; font-size: 0.82rem; margin-bottom: 6px;">Nomor Fax</label>
                        <input type="text" name="fax" value="{{ old('fax', $contact->fax ?? '') }}" placeholder="031 – 357 0524" style="width: 100%; padding: 10px; background: #1a1e21; border: 1px solid rgba(255,255,255,0.1); border-radius: 4px; color: #fff; font-size: 0.9rem; box-sizing: border-box;">
                    </div>
                    <div>
                        <label style="display: block; color: #9ca3af; font-size: 0.82rem; margin-bottom: 6px;">Email Resmi Perusahaan *</label>
                        <input type="email" name="email" value="{{ old('email', $contact->email ?? '') }}" required placeholder="coal@barkalin.com" style="width: 100%; padding: 10px; background: #1a1e21; border: 1px solid rgba(255,255,255,0.1); border-radius: 4px; color: #fff; font-size: 0.9rem; box-sizing: border-box;">
                    </div>
                </div>

                <div style="margin-top: 18px; text-align: right;">
                    <button type="submit" class="btn btn--gold" style="font-size: 0.9rem; padding: 9px 20px;">Simpan Perubahan Kontak</button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection

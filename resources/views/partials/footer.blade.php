@php
    $contactInfo = \App\Models\CompanyContact::first();
    $officeAddress = $contactInfo->office_address ?? config('barkalin.office_address');
    $stockpileAddress = $contactInfo->stockpile_address ?? config('barkalin.stockpile_address');
    $phone = $contactInfo->phone ?? config('barkalin.phone');
    $phoneTel = $contactInfo->phone_tel ?? config('barkalin.phone_tel');
    $fax = $contactInfo->fax ?? config('barkalin.fax');
    $email = $contactInfo->email ?? config('barkalin.email');
@endphp

<footer class="footer">
    <div class="container footer__grid">
        <div>
            <a class="footer__brand home-footer__brand" href="{{ route('home') }}">
                <img src="{{ asset('images/logobarkalin.png') }}" alt="">
                <span>{{ config('barkalin.name') }}</span>
            </a>
            <p class="footer__muted">Kegiatan usaha di bidang pertambangan dan energi{{ config('barkalin.founded') ? ', didirikan pada ' . config('barkalin.founded') : '' }}.</p>
            <a href="{{ route('contact') }}" class="btn btn--gold home-footer__contact">Hubungi Kami <span aria-hidden="true">→</span></a>
        </div>
        <nav aria-label="Navigasi footer">
            <h2 class="footer__title">Navigasi</h2>
            <ul>
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                <li><a href="{{ route('operations') }}">Operasional</a></li>
                <li><a href="{{ route('contact') }}">Kontak</a></li>
            </ul>
        </nav>
        <address>
            <h2 class="footer__title">Kontak</h2>
            @if ($officeAddress)
                <p><strong>Kantor</strong><br>{{ $officeAddress }}</p>
            @endif
            @if ($stockpileAddress)
                <p><strong>Stockpile</strong><br>{{ $stockpileAddress }}</p>
            @endif
            @if ($phone || $fax || $email)
                <p>
                    @if ($phone && $phoneTel)
                        Telp: <a href="tel:{{ $phoneTel }}">{{ $phone }}</a><br>
                    @endif
                    @if ($fax)
                        Fax: {{ $fax }}<br>
                    @endif
                    @if ($email)
                        <a href="mailto:{{ $email }}">{{ $email }}</a>
                    @endif
                </p>
            @endif
        </address>
    </div>
    <div class="container footer__bottom">
        © {{ date('Y') }} {{ config('barkalin.name') }}. Hak cipta dilindungi.
    </div>
</footer>

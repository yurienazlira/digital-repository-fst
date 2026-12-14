<footer class="footer">
    <div class="container">
        <div class="footer-grid">

            {{-- Brand --}}
            <div class="footer-brand">
                <div class="footer-logo-row">
                    <div class="footer-logo-wrap">
                        @if(file_exists(public_path('images/logo-uin.png')))
                            <img src="{{ asset('images/logo-uin.png') }}" alt="Logo UIN" width="48" height="48">
                        @else
                            <svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" width="48" height="48">
                                <circle cx="24" cy="24" r="23" fill="#0F1E3D" stroke="#C9A227" stroke-width="2"/>
                                <rect x="13" y="16" width="10" height="15" rx="1.5" fill="#C9A227"/>
                                <rect x="25" y="16" width="10" height="15" rx="1.5" fill="#fff"/>
                                <line x1="24" y1="16" x2="24" y2="31" stroke="#C9A227" stroke-width="1.5"/>
                                <polygon points="24,8 25.1,11.5 28.9,11.5 25.8,13.6 26.9,17 24,14.8 21.1,17 22.2,13.6 19.1,11.5 22.9,11.5" fill="#C9A227"/>
                            </svg>
                        @endif
                    </div>
                    <div>
                        <div class="footer-brand-name">{{ __('ui.common.app_name') }} FST</div>
                        <div class="footer-brand-sub">{{ __('ui.common.university') }}</div>
                    </div>
                </div>

                <p class="footer-desc">
                    {{ __('ui.footer.description') }}
                </p>

                <div class="footer-social">
                    <a href="https://fst.uinjkt.ac.id" target="_blank" rel="noopener" class="social-link" title="Website FST"><i>fb</i></a>
                    <a href="https://fst.uinjkt.ac.id" target="_blank" rel="noopener" class="social-link" title="Website FST"><i>ig</i></a>
                    <a href="https://fst.uinjkt.ac.id" target="_blank" rel="noopener" class="social-link" title="Website FST"><i>yt</i></a>
                    <a href="mailto:repository.fst@uinjkt.ac.id" class="social-link" title="Email"><i>✉</i></a>
                </div>
            </div>

            {{-- Koleksi --}}
            <div class="footer-col">
                <h4>{{ __('ui.footer.collections') }}</h4>
                <div class="footer-links">
                    @foreach ($navCategories as $navCategory)
                        <a href="{{ route('repository.category', $navCategory) }}">› {{ $navCategory->nama }}</a>
                    @endforeach
                    <a href="{{ route('repository.categories') }}">› {{ __('ui.nav.all_collections') }}</a>
                </div>
            </div>

            {{-- Navigasi --}}
            <div class="footer-col">
                <h4>{{ __('ui.footer.navigation') }}</h4>
                <div class="footer-links">
                    <a href="{{ route('home') }}">› {{ __('ui.nav.home') }}</a>
                    <a href="{{ route('repository.index') }}">› {{ __('ui.footer.search') }}</a>
                    <a href="{{ route('repository.program-studi.index') }}">› {{ __('ui.common.program_studi') }}</a>
                    <a href="{{ route('repository.statistics') }}">› {{ __('ui.nav.statistics') }}</a>
                    <a href="{{ route('repository.guide') }}">› {{ __('ui.nav.guide') }}</a>
                    <a href="{{ route('repository.about') }}">› {{ __('ui.footer.about_repository') }}</a>
                </div>
            </div>

            {{-- Kontak --}}
            <div class="footer-col">
                <h4>{{ __('ui.footer.contact') }}</h4>
                <div class="footer-contacts">
                    <div class="footer-contact-item">
                        <div class="contact-ic">📍</div>
                        <span>{{ __('ui.footer.address') }}</span>
                    </div>
                    <div class="footer-contact-item">
                        <div class="contact-ic">📞</div>
                        <span>(021) 7493606</span>
                    </div>
                    <div class="footer-contact-item">
                        <div class="contact-ic">✉️</div>
                        <span>repository.fst@uinjkt.ac.id</span>
                    </div>
                    <div class="footer-contact-item">
                        <div class="contact-ic">🌐</div>
                        <a href="https://fst.uinjkt.ac.id" target="_blank" style="color:var(--gold-light)">fst.uinjkt.ac.id</a>
                    </div>
                </div>
            </div>

        </div>{{-- /footer-grid --}}

        <div class="footer-bottom">
            <p class="footer-copy">
                &copy; {{ date('Y') }} <strong>Digital Repository FST UIN Jakarta</strong>. {{ __('ui.footer.copyright') }}
            </p>
            <div class="footer-bottom-links">
                <a href="{{ route('repository.about') }}#privasi">{{ __('ui.footer.privacy') }}</a>
                <a href="{{ route('repository.about') }}#syarat">{{ __('ui.footer.terms') }}</a>
                <a href="{{ route('home') }}">{{ __('ui.footer.sitemap') }}</a>
            </div>
        </div>
    </div>
</footer>

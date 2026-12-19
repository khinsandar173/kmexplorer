<footer class="sv-footer" id="footer">
    <div class="container-site">
        <div class="sv-footer__grid">
            <div>
                <div class="sv-footer__brand">KM <span>Explore</span></div>
                <p class="sv-footer__tagline">{{ __('pages.footer.tagline') }}</p>
                <div class="sv-footer__social" style="margin-top: 1.5rem;">
                    <a href="https://www.facebook.com" target="_blank" rel="noopener noreferrer" class="sv-footer__social-link" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="https://www.instagram.com" target="_blank" rel="noopener noreferrer" class="sv-footer__social-link" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="https://www.twitter.com" target="_blank" rel="noopener noreferrer" class="sv-footer__social-link" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
                    <a href="https://www.youtube.com" target="_blank" rel="noopener noreferrer" class="sv-footer__social-link" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                </div>
            </div>

            <div>
                <h4 class="sv-footer__heading">{{ __('pages.footer.destinations') }}</h4>
                <ul class="sv-footer__links">
                    <li><a href="{{ route('places.index') }}">{{ __('pages.footer.all') }}</a></li>
                    <li><a href="{{ route('compare.index') }}">{{ __('pages.footer.compare') }}</a></li>
                    <li><a href="{{ route('tours.index') }}">{{ __('pages.footer.tours') }}</a></li>
                    <li><a href="{{ route('places.index', ['country' => 'Myanmar']) }}">{{ __('pages.footer.myanmar') }}</a></li>
                    <li><a href="{{ route('places.index', ['country' => 'Korea']) }}">{{ __('pages.footer.korea') }}</a></li>
                </ul>
            </div>

            <div>
                <h4 class="sv-footer__heading">{{ __('pages.footer.account') }}</h4>
                <ul class="sv-footer__links">
                    <li><a href="{{ route('login') }}">{{ __('pages.footer.sign_in') }}</a></li>
                    <li><a href="{{ route('register') }}">{{ __('pages.footer.register') }}</a></li>
                    <li><a href="{{ route('user.dashboard') }}">{{ __('pages.footer.dashboard') }}</a></li>
                    <li><a href="{{ route('profile.edit') }}">{{ __('pages.footer.profile') }}</a></li>
                    <li><a href="{{ route('bookings.index') }}">{{ __('pages.footer.bookings') }}</a></li>
                </ul>
            </div>

            <div>
                <h4 class="sv-footer__heading">{{ __('pages.footer.support') }}</h4>
                <ul class="sv-footer__links">
                    <li><a href="{{ route('welcome') }}#why">{{ __('pages.footer.how') }}</a></li>
                    <li><a href="{{ route('about') }}">{{ __('pages.footer.about') }}</a></li>
                    <li><a href="{{ route('contact.create') }}">{{ __('pages.footer.contact') }}</a></li>
                    <li><a href="{{ route('privacy') }}">{{ __('pages.footer.privacy') }}</a></li>
                    <li><a href="{{ route('terms') }}">{{ __('pages.footer.terms') }}</a></li>
                </ul>
            </div>
        </div>

        <div class="sv-footer__bottom">
            <p class="sv-footer__copy">{{ __('pages.footer.copy', ['year' => date('Y')]) }}</p>
        </div>
    </div>
</footer>

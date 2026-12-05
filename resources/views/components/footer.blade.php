<footer class="site-footer">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
                <a class="footer-brand" href="{{ route('website.index') }}"><img src="{{ asset('images/logo.svg') }}" alt="" width="34" height="34"> Savora<span>.</span></a>
                <p class="mt-3 text-white-50">Discover the best tables in town, choose your meals in advance and enjoy a seamless dining experience.</p>
                <div class="social mt-4">
                    <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" aria-label="X"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="#" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Explore</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="{{ route('website.index') }}">Home</a></li>
                    <li><a href="{{ route('website.restaurants') }}">Restaurants</a></li>
                    <li><a href="{{ route('website.reservation') }}">Reserve a table</a></li>
                    <li><a href="{{ route('website.reservations') }}">My reservations</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Account</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="{{ route('website.login') }}">Login</a></li>
                    <li><a href="{{ route('website.register') }}">Register</a></li>
                    <li><a href="{{ route('admin.dashboard') }}">Admin area</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h6>Contact</h6>
                <ul class="list-unstyled footer-links">
                    <li><i class="fa-solid fa-location-dot"></i> Sfax, Tunisia</li>
                    <li><i class="fa-solid fa-phone"></i> +216 74 000 000</li>
                    <li><i class="fa-solid fa-envelope"></i> hello@savora.tn</li>
                    <li><i class="fa-solid fa-clock"></i> Support 9:00 – 22:00, every day</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">© {{ date('Y') }} Savora. All rights reserved.</div>
    </div>
</footer>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Savora') — Restaurant Reservations</title>
    <link rel="icon" href="{{ asset('images/logo.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/site.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="@yield('body_class')">
    <x-navbar />

        <main>
        <div class="container pt-3">
            @if (session('success'))
                <x-alert>
                    {{ session('success') }}
                </x-alert>
            @endif
            @if (session('error'))
                <x-alert type="danger">
                    {{ session('error') }}
                </x-alert>
            @endif
            @if ($errors->any())
                <x-alert type="danger">
                    <p class="fw-semibold mb-1">Le formulaire contient des erreurs :</p>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </x-alert>
            @endif
        </div>

        @yield('content')
    </main>

    <x-footer />

    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="toastArea"></div>

    <script>window.APP = { currency: 'TND', routes: { reservations: @json(route('website.reservations')), login: @json(route('website.login')) } };</script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/site.js') }}"></script>
    @stack('scripts')
</body>
</html>

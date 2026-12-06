<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — Savora Admin</title>
    <link rel="icon" href="{{ asset('images/logo.svg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="admin">
    <x-admin.sidebar />
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="admin-main">
        <x-admin.topbar />
        <div class="admin-content">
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
            @yield('content')
        </div>
    </div>

    {{-- Shared delete confirmation modal --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm"><div class="modal-content border-0 rounded-4">
            <div class="modal-body text-center p-4">
                <i class="fa-solid fa-trash-can text-danger fs-1 mb-3"></i>
                <h5>Delete this item?</h5>
                <p class="text-muted small"><strong id="deleteName"></strong> will be permanently removed.</p>
                <div class="d-flex gap-2 justify-content-center"><button class="btn btn-outline-green" data-bs-dismiss="modal">Cancel</button><button class="btn btn-danger" id="deleteConfirm">Delete</button></div>
            </div>
        </div></div>
    </div>
    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="toastArea"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/admin.js') }}"></script>
    @stack('scripts')
</body>
</html>

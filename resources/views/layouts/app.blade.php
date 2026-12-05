<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-layout="vertical" data-topbar="light" data-sidebar="light" data-sidebar-size="lg" data-sidebar-image="none">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#c62828">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Street Fighter 2')</title>
    <link rel="shortcut icon" href="{{ asset('velzon/images/favicon.ico') }}">

    <script>
        try {
            if (localStorage.getItem('sf2-layout-mode') === 'dark') {
                document.documentElement.setAttribute('data-layout-mode', 'dark');
            }
        } catch (e) {}
    </script>
    <link href="{{ asset('velzon/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('velzon/css/icons.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('velzon/css/app.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('velzon/css/custom.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}" rel="stylesheet">
    @stack('styles')
</head>

<body class="mobile-app">
    <a class="app-skip-link" href="#app-content">Saltar al contenido</a>
    <div id="layout-wrapper">
        @include('layouts.partials.topbar')

        <div class="vertical-overlay"></div>

        <main class="main-content" id="app-content" tabindex="-1">
            <div class="page-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0">@yield('page-title', 'Registro de Matches')</h4>
                                <span class="app-season">Temporada {{ $season ?? now()->year }}</span>
                            </div>
                        </div>
                    </div>

                    @yield('content')
                </div>
            </div>

            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">{{ date('Y') }} &copy; Street Fighter 2</div>
                    </div>
                </div>
            </footer>
        </main>
        @include('layouts.partials.mobile-nav')
    </div>

    @include('layouts.partials.sidebar')
    @stack('modals')

    <script src="{{ asset('velzon/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('velzon/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('velzon/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ asset('velzon/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('velzon/js/plugins.js') }}"></script>
    <script>
        document.querySelectorAll('.modal').forEach(function (modal) {
            if (modal.parentElement !== document.body) {
                document.body.appendChild(modal);
            }
        });

        document.querySelector('.light-dark-mode')?.addEventListener('click', function () {
            var mode = document.documentElement.getAttribute('data-layout-mode') === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-layout-mode', mode);
            this.setAttribute('aria-pressed', mode === 'dark' ? 'true' : 'false');
            try {
                localStorage.setItem('sf2-layout-mode', mode);
            } catch (e) {}
        });
        document.querySelector('.light-dark-mode')?.setAttribute('aria-pressed', document.documentElement.getAttribute('data-layout-mode') === 'dark' ? 'true' : 'false');

        document.querySelectorAll('#navbar-nav [data-bs-toggle="modal"]').forEach(function (link) {
            link.addEventListener('click', function (event) {
                event.preventDefault();
                event.stopPropagation();

                var menu = document.getElementById('app-menu');
                menu.addEventListener('hidden.bs.offcanvas', function () {
                    bootstrap.Modal.getOrCreateInstance(document.querySelector(link.dataset.bsTarget)).show();
                }, { once: true });
                bootstrap.Offcanvas.getInstance(menu).hide();
            });
        });
    </script>
    @stack('scripts')
</body>

</html>

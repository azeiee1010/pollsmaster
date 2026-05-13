<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PollsMaster')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">

    @yield('head')
</head>
<body>

    {{-- ===== NAVBAR ===== --}}
    <nav class="pm-navbar">
        <div class="container">
            <div class="nav-inner">
                {{-- Brand --}}
                <a href="{{ route('dashboard') }}" class="pm-logo">
                    <i class="fas fa-poll-h"></i> PollsMaster
                </a>

                {{-- Desktop Nav --}}
                <div class="d-none d-md-flex align-items-center gap-2">
                    {{-- Auth links — hidden until JS confirms token --}}
                    <div id="nav-auth" style="display:none;" class="align-items-center gap-2">
                        <a href="{{ route('dashboard') }}"
                           class="pm-nav-link {{ request()->is('/') || request()->is('dashboard') ? 'active' : '' }}">
                            <i class="fas fa-home me-1"></i>Home
                        </a>
                        <a href="{{ route('polls.byUser') }}" class="pm-nav-link">
                            <i class="fas fa-list me-1"></i>My Polls
                        </a>
                        <div class="dropdown ms-1">
                            <div class="pm-avatar" id="nav-avatar" data-bs-toggle="dropdown"
                                 style="cursor:pointer;" title="Account">
                                ?
                            </div>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0"
                                style="border-radius:.875rem;min-width:200px;margin-top:.5rem;">
                                <li class="px-3 py-2">
                                    <p class="mb-0 fw-semibold" style="font-size:.9rem;" id="nav-user-name"></p>
                                    <p class="mb-0 text-muted" id="nav-user-email" style="font-size:.8rem;"></p>
                                </li>
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <a class="dropdown-item text-danger d-flex align-items-center gap-2"
                                       href="#" onclick="pmLogout(); return false;">
                                        <i class="fas fa-sign-out-alt fa-fw"></i> Logout
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    {{-- Guest links --}}
                    <div id="nav-guest" style="display:none;" class="align-items-center gap-2">
                        <a href="{{ route('login') }}" class="pm-btn pm-btn-ghost pm-btn-sm">Login</a>
                        <a href="{{ route('register') }}" class="pm-btn pm-btn-primary pm-btn-sm">Sign Up</a>
                    </div>
                </div>

                {{-- Mobile Hamburger --}}
                <button class="btn d-md-none p-1" type="button"
                        data-bs-toggle="offcanvas" data-bs-target="#mobileNav"
                        style="border:none;background:none;">
                    <i class="fas fa-bars fs-5" style="color:var(--pm-gray-700);"></i>
                </button>
            </div>
        </div>
    </nav>

    {{-- ===== MOBILE OFFCANVAS ===== --}}
    <div class="offcanvas offcanvas-end" tabindex="-1" id="mobileNav"
         style="max-width:300px;">
        <div class="offcanvas-header border-bottom">
            <span class="pm-logo" style="font-size:1.2rem;">
                <i class="fas fa-poll-h"></i> PollsMaster
            </span>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body pt-3">
            <div id="mob-auth" style="display:none;">
                <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                    <div class="pm-avatar" id="mob-avatar" style="width:44px;height:44px;font-size:1.125rem;">?</div>
                    <div>
                        <p class="mb-0 fw-semibold" id="mob-user-name" style="font-size:.9rem;color:var(--pm-gray-900);"></p>
                        <p class="mb-0" id="mob-user-email" style="font-size:.8rem;color:var(--pm-gray-500);"></p>
                    </div>
                </div>
                <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 py-2 px-1 text-decoration-none"
                   style="color:var(--pm-gray-700);font-weight:500;font-size:.9375rem;border-radius:.5rem;">
                    <i class="fas fa-home fa-fw"></i> Home
                </a>
                <a href="{{ route('polls.byUser') }}" class="d-flex align-items-center gap-2 py-2 px-1 text-decoration-none"
                   style="color:var(--pm-gray-700);font-weight:500;font-size:.9375rem;border-radius:.5rem;">
                    <i class="fas fa-list fa-fw"></i> My Polls
                </a>
                <hr class="my-3">
                <a href="#" onclick="pmLogout(); return false;"
                   class="d-flex align-items-center gap-2 py-2 px-1 text-decoration-none text-danger"
                   style="font-weight:500;font-size:.9375rem;">
                    <i class="fas fa-sign-out-alt fa-fw"></i> Logout
                </a>
            </div>
            <div id="mob-guest" style="display:none;">
                <a href="{{ route('login') }}" class="pm-btn pm-btn-ghost w-100 mb-2">Login</a>
                <a href="{{ route('register') }}" class="pm-btn pm-btn-primary w-100">Sign Up</a>
            </div>
        </div>
    </div>

    {{-- ===== MAIN CONTENT ===== --}}
    <main>@yield('content')</main>

    {{-- ===== FOOTER ===== --}}
    <footer class="pm-footer mt-5">
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="pm-footer-brand mb-2"><i class="fas fa-poll-h me-2"></i>PollsMaster</div>
                    <p class="mb-0" style="font-size:.9rem;line-height:1.7;">
                        Create polls, collect opinions, and make better decisions — all in one place.
                    </p>
                </div>
                <div class="col-md-4">
                    <h6>Quick Links</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-1"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="mb-1"><a href="{{ route('polls.byUser') }}">My Polls</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6>Connect</h6>
                    <div class="d-flex gap-3" style="font-size:1.25rem;">
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-github"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
            <hr class="pm-divider">
            <p class="text-center mb-0" style="font-size:.85rem;">&copy; {{ date('Y') }} PollsMaster. All rights reserved.</p>
        </div>
    </footer>

    {{-- ===== TOAST CONTAINER ===== --}}
    <div class="pm-toast-container" id="pmToasts"></div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // ---------- Auth state ----------
        (function () {
            const token   = localStorage.getItem('access_token');
            const name    = localStorage.getItem('user_name')  || '';
            const email   = localStorage.getItem('user_email') || '';
            const initial = name ? name.charAt(0).toUpperCase() : '?';

            const navAuth  = document.getElementById('nav-auth');
            const navGuest = document.getElementById('nav-guest');
            const mobAuth  = document.getElementById('mob-auth');
            const mobGuest = document.getElementById('mob-guest');

            if (token) {
                // Show auth sections — nav uses flex, mobile uses block
                if (navAuth)  navAuth.style.display  = 'flex';
                if (mobAuth)  mobAuth.style.display   = 'block';
                // Hide guest sections
                if (navGuest) navGuest.style.display  = 'none';
                if (mobGuest) mobGuest.style.display  = 'none';

                // Fill avatar initials
                ['nav-avatar','mob-avatar'].forEach(id => {
                    const el = document.getElementById(id);
                    if (el) el.textContent = initial;
                });
                // Fill name/email
                ['nav-user-name','mob-user-name'].forEach(id => {
                    const el = document.getElementById(id);
                    if (el) el.textContent = name;
                });
                ['nav-user-email','mob-user-email'].forEach(id => {
                    const el = document.getElementById(id);
                    if (el) el.textContent = email;
                });
            } else {
                // Hide auth sections
                if (navAuth)  navAuth.style.display  = 'none';
                if (mobAuth)  mobAuth.style.display   = 'none';
                // Show guest sections
                if (navGuest) navGuest.style.display  = 'flex';
                if (mobGuest) mobGuest.style.display  = 'block';
            }
        })();

        function pmLogout() {
            ['access_token','user_name','user_email','user_id'].forEach(k => localStorage.removeItem(k));
            window.location.href = '/login';
        }

        // ---------- Toast helper ----------
        function pmToast(message, type = 'success') {
            const icons  = { success: 'fa-check-circle', error: 'fa-exclamation-circle', warning: 'fa-exclamation-triangle' };
            const colors = { success: 'var(--pm-success)', error: 'var(--pm-danger)', warning: 'var(--pm-warning)' };
            const id     = 'toast-' + Date.now();
            const html   = `
                <div id="${id}" class="pm-toast ${type}">
                    <i class="fas ${icons[type] || icons.success}" style="color:${colors[type]||colors.success};font-size:1.125rem;flex-shrink:0;"></i>
                    <span style="font-size:.9375rem;font-weight:500;color:var(--pm-gray-800);">${message}</span>
                    <button class="pm-toast-close" onclick="document.getElementById('${id}').remove()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>`;
            document.getElementById('pmToasts').insertAdjacentHTML('beforeend', html);
            setTimeout(() => { const el = document.getElementById(id); if (el) el.remove(); }, 4500);
        }

        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
    </script>

    @stack('scripts')
</body>
</html>

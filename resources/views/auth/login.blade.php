@extends('layouts.guest')
@section('title', 'Sign In — PollsMaster')

@section('content')
<div class="auth-page">

    {{-- ===== LEFT BRANDING PANEL ===== --}}
    <div class="auth-panel-left">
        <a href="{{ route('dashboard') }}" class="auth-brand-logo">
            <div class="logo-icon"><i class="fas fa-poll-h"></i></div>
            <span class="logo-text">PollsMaster</span>
        </a>

        <div class="auth-brand-headline">
            <h1>Your voice,<br><span>amplified.</span></h1>
            <p>Create polls in seconds, share instantly, and gather insights that matter.</p>

            <ul class="auth-features mt-4">
                <li>
                    <div class="feat-icon"><i class="fas fa-bolt"></i></div>
                    Create polls in under 60 seconds
                </li>
                <li>
                    <div class="feat-icon"><i class="fas fa-share-alt"></i></div>
                    Share via link — no account needed to vote
                </li>
                <li>
                    <div class="feat-icon"><i class="fas fa-chart-bar"></i></div>
                    Real-time results and analytics
                </li>
                <li>
                    <div class="feat-icon"><i class="fas fa-shield-alt"></i></div>
                    One vote per person — fair & secure
                </li>
            </ul>
        </div>

        <p class="auth-panel-footer">&copy; {{ date('Y') }} PollsMaster. All rights reserved.</p>
    </div>

    {{-- ===== RIGHT FORM PANEL ===== --}}
    <div class="auth-panel-right">
        <div class="auth-form-box">

            <div class="auth-form-header">
                <h2>Welcome back</h2>
                <p>Sign in to your account to continue</p>
            </div>

            <div id="auth-error" class="auth-alert error d-none">
                <i class="fas fa-exclamation-circle" style="flex-shrink:0;margin-top:2px;"></i>
                <span id="auth-error-msg"></span>
            </div>

            <form id="loginForm" novalidate>
                <div class="auth-form-group">
                    <label class="pm-label" for="email">Email address</label>
                    <div class="auth-input-group">
                        <input type="email" id="email" name="email" class="auth-input"
                               placeholder="you@example.com" autocomplete="email" required>
                        <i class="fas fa-envelope auth-input-icon"></i>
                    </div>
                </div>

                <div class="auth-form-group">
                    <label class="pm-label" for="password">Password</label>
                    <div class="auth-input-group">
                        <input type="password" id="password" name="password" class="auth-input"
                               placeholder="Enter your password" autocomplete="current-password" required>
                        <i class="fas fa-lock auth-input-icon" id="pwd-icon" style="cursor:pointer;"
                           onclick="togglePwd('password','pwd-icon')"></i>
                    </div>
                </div>

                <button type="submit" class="auth-submit-btn" id="loginBtn">
                    <span class="btn-text"><i class="fas fa-sign-in-alt me-2"></i>Sign In</span>
                </button>
            </form>

            <div class="auth-switch">
                Don't have an account?
                <a href="{{ route('register') }}">Create one free</a>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    $(function () {
        // Already logged in → go to dashboard
        if (localStorage.getItem('access_token')) {
            window.location.replace('/dashboard');
            return;
        }

        $('#loginForm').on('submit', function (e) {
            e.preventDefault();

            const $btn  = $('#loginBtn');
            const $err  = $('#auth-error');
            const $msg  = $('#auth-error-msg');

            $err.addClass('d-none');
            $btn.addClass('is-loading').prop('disabled', true);

            $.ajax({
                url: '/api/login',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({
                    email:    $('#email').val().trim(),
                    password: $('#password').val(),
                }),
                success(res) {
                    localStorage.setItem('access_token', res.access_token);
                    localStorage.setItem('user_name',    res.user.name);
                    localStorage.setItem('user_email',   res.user.email);
                    localStorage.setItem('user_id',      res.user.id);
                    window.location.replace('/dashboard');
                },
                error(xhr) {
                    const msg = xhr.responseJSON?.message || 'Login failed. Please check your credentials.';
                    $msg.text(msg);
                    $err.removeClass('d-none');
                    $btn.removeClass('is-loading').prop('disabled', false);
                    $('#password').val('').focus();
                }
            });
        });
    });

    function togglePwd(inputId, iconId) {
        const inp  = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (inp.type === 'password') {
            inp.type = 'text';
            icon.classList.replace('fa-lock', 'fa-lock-open');
        } else {
            inp.type = 'password';
            icon.classList.replace('fa-lock-open', 'fa-lock');
        }
    }
</script>
@endpush

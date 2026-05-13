@extends('layouts.guest')
@section('title', 'Create Account — PollsMaster')

@section('content')
<div class="auth-page">

    {{-- ===== LEFT BRANDING PANEL ===== --}}
    <div class="auth-panel-left">
        <a href="{{ route('dashboard') }}" class="auth-brand-logo">
            <div class="logo-icon"><i class="fas fa-poll-h"></i></div>
            <span class="logo-text">PollsMaster</span>
        </a>

        <div class="auth-brand-headline">
            <h1>Start polling<br><span>for free.</span></h1>
            <p>Join thousands of creators who use PollsMaster to make decisions, gather feedback, and engage communities.</p>

            <ul class="auth-features mt-4">
                <li>
                    <div class="feat-icon"><i class="fas fa-infinity"></i></div>
                    Unlimited polls with no expiry limits
                </li>
                <li>
                    <div class="feat-icon"><i class="fas fa-users"></i></div>
                    Invite anyone to vote — no signup required
                </li>
                <li>
                    <div class="feat-icon"><i class="fas fa-tags"></i></div>
                    Organise polls by category
                </li>
                <li>
                    <div class="feat-icon"><i class="fas fa-lock"></i></div>
                    Anonymous or named voting
                </li>
            </ul>
        </div>

        <p class="auth-panel-footer">&copy; {{ date('Y') }} PollsMaster. All rights reserved.</p>
    </div>

    {{-- ===== RIGHT FORM PANEL ===== --}}
    <div class="auth-panel-right">
        <div class="auth-form-box">

            <div class="auth-form-header">
                <h2>Create your account</h2>
                <p>Free forever — no credit card required</p>
            </div>

            <div id="auth-error" class="auth-alert error d-none">
                <i class="fas fa-exclamation-circle" style="flex-shrink:0;margin-top:2px;"></i>
                <span id="auth-error-msg"></span>
            </div>
            <div id="auth-success" class="auth-alert success d-none">
                <i class="fas fa-check-circle" style="flex-shrink:0;margin-top:2px;"></i>
                <span id="auth-success-msg"></span>
            </div>

            <form id="registerForm" novalidate>
                <div class="auth-form-group">
                    <label class="pm-label" for="name">Full name</label>
                    <div class="auth-input-group">
                        <input type="text" id="name" name="name" class="auth-input"
                               placeholder="John Smith" autocomplete="name" required>
                        <i class="fas fa-user auth-input-icon"></i>
                    </div>
                </div>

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
                               placeholder="Minimum 6 characters" autocomplete="new-password" required>
                        <i class="fas fa-lock auth-input-icon" id="pwd-icon" style="cursor:pointer;"
                           onclick="togglePwd('password','pwd-icon')"></i>
                    </div>
                </div>

                <div class="auth-form-group">
                    <label class="pm-label" for="password_confirmation">Confirm password</label>
                    <div class="auth-input-group">
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               class="auth-input" placeholder="Re-enter password"
                               autocomplete="new-password" required>
                        <i class="fas fa-lock auth-input-icon" id="pwd2-icon" style="cursor:pointer;"
                           onclick="togglePwd('password_confirmation','pwd2-icon')"></i>
                    </div>
                </div>

                <button type="submit" class="auth-submit-btn" id="registerBtn">
                    <span class="btn-text"><i class="fas fa-user-plus me-2"></i>Create Account</span>
                </button>
            </form>

            <div class="auth-switch">
                Already have an account?
                <a href="{{ route('login') }}">Sign in</a>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    $(function () {
        if (localStorage.getItem('access_token')) {
            window.location.replace('/dashboard');
            return;
        }

        $('#registerForm').on('submit', function (e) {
            e.preventDefault();

            const $btn    = $('#registerBtn');
            const $err    = $('#auth-error');
            const $errMsg = $('#auth-error-msg');
            const $suc    = $('#auth-success');
            const $sucMsg = $('#auth-success-msg');

            $err.addClass('d-none');
            $suc.addClass('d-none');
            $btn.addClass('is-loading').prop('disabled', true);

            $.ajax({
                url: '/api/register',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({
                    name:                  $('#name').val().trim(),
                    email:                 $('#email').val().trim(),
                    password:              $('#password').val(),
                    password_confirmation: $('#password_confirmation').val(),
                }),
                success(res) {
                    localStorage.setItem('access_token', res.access_token);
                    localStorage.setItem('user_name',    res.user.name);
                    localStorage.setItem('user_email',   res.user.email);
                    localStorage.setItem('user_id',      res.user.id);

                    $sucMsg.text('Account created! Redirecting…');
                    $suc.removeClass('d-none');
                    $btn.removeClass('is-loading').prop('disabled', false);
                    setTimeout(() => window.location.replace('/dashboard'), 800);
                },
                error(xhr) {
                    const msg = xhr.responseJSON?.message || 'Registration failed. Please try again.';
                    $errMsg.text(msg);
                    $err.removeClass('d-none');
                    $btn.removeClass('is-loading').prop('disabled', false);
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

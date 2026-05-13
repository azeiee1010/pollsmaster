@extends('layouts.app')
@section('title', 'Vote — PollsMaster')

@section('head')
    <link rel="stylesheet" href="{{ asset('assets/css/polls.css') }}">
@endsection

@section('content')
<div class="polls-page">

    {{-- Share Modal --}}
    <div class="pm-share-overlay" id="shareOverlay">
        <div class="pm-share-box">
            <button class="pm-share-box-close" id="shareClose">
                <i class="fas fa-times"></i>
            </button>

            <h3 class="pm-share-title">Share This Poll</h3>
            <p class="pm-share-subtitle">Copy the link or share directly to social media</p>

            <div class="pm-share-url-wrap">
                <input type="text" id="shareUrlInput" class="pm-share-url-input" readonly>
                <button class="pm-copy-btn" id="copyBtn">
                    <i class="fas fa-copy"></i> Copy
                </button>
            </div>

            <div class="pm-share-options">
                <a href="#" class="pm-share-option twitter" id="shareTwitter">
                    <i class="fab fa-twitter"></i><span>Twitter</span>
                </a>
                <a href="#" class="pm-share-option facebook" id="shareFacebook">
                    <i class="fab fa-facebook-f"></i><span>Facebook</span>
                </a>
                <a href="#" class="pm-share-option whatsapp" id="shareWhatsApp">
                    <i class="fab fa-whatsapp"></i><span>WhatsApp</span>
                </a>
                <a href="#" class="pm-share-option telegram" id="shareTelegram">
                    <i class="fab fa-telegram"></i><span>Telegram</span>
                </a>
                <a href="#" class="pm-share-option email" id="shareEmail">
                    <i class="fas fa-envelope"></i><span>Email</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Poll Card --}}
    <div class="container">
        <div class="pm-poll-view-card">

            {{-- Gradient header --}}
            <div class="pm-poll-view-header">
                <button class="pm-share-btn" id="openShare" title="Share this poll">
                    <i class="fas fa-share-alt"></i>
                </button>

                <div class="pm-poll-view-icon"><i class="fas fa-poll"></i></div>
                <h1 class="pm-poll-view-question" id="pollQuestion">Loading…</h1>
                <p class="pm-poll-view-description" id="pollDescription"></p>

                <div class="pm-votes-badge" id="votesDisplay" style="display:none;">
                    <i class="fas fa-users"></i>
                    <span id="voteCount">0</span> Total Votes
                </div>
            </div>

            {{-- Options / Results --}}
            <div class="pm-poll-view-body">
                <div id="pollBody">
                    <div class="pm-poll-view-body-loading">
                        <div class="pm-spinner-lg"></div>
                        <p class="pm-loading-text mt-3">Loading poll…</p>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <a href="javascript:history.back()" class="pm-back-link">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
(function () {
    const publicId   = "{{ $public_id }}";
    const currentUrl = window.location.href;
    const token      = localStorage.getItem('access_token');
    let pollData     = null;

    /* ---- Share overlay ---- */
    function openShare() {
        document.getElementById('shareUrlInput').value = currentUrl;
        document.getElementById('shareOverlay').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeShare() {
        document.getElementById('shareOverlay').classList.remove('active');
        document.body.style.overflow = '';
    }

    document.getElementById('openShare').addEventListener('click', openShare);
    document.getElementById('shareClose').addEventListener('click', closeShare);
    document.getElementById('shareOverlay').addEventListener('click', function (e) {
        if (e.target === this) closeShare();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeShare();
    });

    /* Copy URL */
    document.getElementById('copyBtn').addEventListener('click', function () {
        const btn = this;
        navigator.clipboard.writeText(currentUrl).then(function () {
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            btn.classList.add('copied');
            pmToast('Link copied!');
            setTimeout(function () {
                btn.innerHTML = '<i class="fas fa-copy"></i> Copy';
                btn.classList.remove('copied');
            }, 2500);
        });
    });

    /* Social share links */
    document.getElementById('shareTwitter').addEventListener('click', function (e) {
        e.preventDefault();
        const text = pollData ? `Check out this poll: "${pollData.question}"` : 'Check out this poll!';
        window.open(`https://twitter.com/intent/tweet?text=${encodeURIComponent(text)}&url=${encodeURIComponent(currentUrl)}`, '_blank', 'width=600,height=400');
    });
    document.getElementById('shareFacebook').addEventListener('click', function (e) {
        e.preventDefault();
        window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(currentUrl)}`, '_blank', 'width=600,height=400');
    });
    document.getElementById('shareWhatsApp').addEventListener('click', function (e) {
        e.preventDefault();
        const text = pollData ? `Check out this poll: "${pollData.question}" ${currentUrl}` : currentUrl;
        window.open(`https://wa.me/?text=${encodeURIComponent(text)}`, '_blank');
    });
    document.getElementById('shareTelegram').addEventListener('click', function (e) {
        e.preventDefault();
        const text = pollData ? `Check out this poll: "${pollData.question}"` : 'Check out this poll!';
        window.open(`https://t.me/share/url?url=${encodeURIComponent(currentUrl)}&text=${encodeURIComponent(text)}`, '_blank');
    });
    document.getElementById('shareEmail').addEventListener('click', function (e) {
        e.preventDefault();
        const subject = pollData ? `Poll: ${pollData.question}` : 'Check out this poll!';
        const body    = pollData
            ? `Vote here: ${currentUrl}\n\n${pollData.description || ''}`
            : `Vote here: ${currentUrl}`;
        window.location.href = `mailto:?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
    });

    /* ---- Load poll ---- */
    $.ajax({
        url: `/api/polls/public/${publicId}`,
        method: 'GET',
        headers: token ? { Authorization: 'Bearer ' + token } : {},
        success(data) {
            if (data.error) { renderError(data.error); return; }

            pollData = data.poll;
            document.getElementById('pollQuestion').textContent    = data.poll.question;
            document.getElementById('pollDescription').textContent = data.poll.description || '';

            if (data.has_voted) {
                loadResults(publicId);
            } else {
                renderOptions(data.options);
            }
        },
        error() { renderError('Failed to load poll. Please try again.'); }
    });

    function renderOptions(options) {
        const $body = $('#pollBody').empty();

        options.forEach(function (opt, i) {
            const $btn = $(`
                <button class="pm-vote-option" data-id="${opt.id}">
                    ${escHtml(opt.text)}
                </button>`);
            $body.append($btn);
        });

        $body.on('click', '.pm-vote-option', function () {
            const optionId  = $(this).data('id');
            const $clicked  = $(this);

            $('.pm-vote-option').prop('disabled', true);
            $clicked.addClass('is-loading');

            $.ajax({
                url: `/api/polls/${publicId}/vote`,
                method: 'POST',
                data: { option_id: optionId },
                headers: token ? { Authorization: 'Bearer ' + token } : {},
                success(res) {
                    if (res.already_voted) {
                        pmToast(res.reason || 'You have already voted.', 'warning');
                        loadResults(publicId);
                        return;
                    }
                    pmToast('Vote recorded!');
                    setTimeout(function () { showResults(res.results); }, 800);
                },
                error(xhr) {
                    const msg = xhr.responseJSON?.message || xhr.responseJSON?.reason || 'Vote failed. Please try again.';
                    pmToast(msg, 'error');
                    $('.pm-vote-option').prop('disabled', false);
                    $clicked.removeClass('is-loading');
                }
            });
        });
    }

    function loadResults(id) {
        $.ajax({
            url: `/api/polls/${id}/results`,
            method: 'GET',
            headers: token ? { Authorization: 'Bearer ' + token } : {},
            success(res) { showResults(res.results); },
            error()      { renderError('Failed to load results.'); }
        });
    }

    function showResults(results) {
        const total  = results.reduce(function (s, r) { return s + r.votes; }, 0);
        const $body  = $('#pollBody').empty();

        document.getElementById('voteCount').textContent = total;
        document.getElementById('votesDisplay').style.display = '';

        results.forEach(function (r) {
            const pct = total > 0 ? Math.round((r.votes / total) * 100) : 0;
            const $item = $(`
                <div class="pm-result-item">
                    <div class="pm-result-option-text">${escHtml(r.option)}</div>
                    <div class="pm-result-meta">
                        <span>${r.votes} vote${r.votes !== 1 ? 's' : ''}</span>
                        <span>${pct}%</span>
                    </div>
                    <div class="pm-result-track">
                        <div class="pm-result-bar" style="width:0%;"></div>
                    </div>
                </div>`);
            $body.append($item);
            setTimeout(function () { $item.find('.pm-result-bar').css('width', pct + '%'); }, 200);
        });
    }

    function renderError(msg) {
        $('#pollBody').html(`
            <div class="pm-error-state" style="border:none;box-shadow:none;background:transparent;">
                <i class="fas fa-exclamation-triangle pm-error-state-icon"></i>
                <h3>Oops!</h3>
                <p>${escHtml(msg)}</p>
                <button class="pm-retry-btn" onclick="location.reload()">
                    <i class="fas fa-redo"></i> Try Again
                </button>
            </div>`);
    }

    function escHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }
})();
</script>
@endpush

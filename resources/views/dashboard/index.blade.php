@extends('layouts.app')
@section('title', 'Dashboard — PollsMaster')

@section('head')
    <link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}">
@endsection

@section('content')

{{-- ===== PAGE HEADER ===== --}}
<div class="dash-header">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between gap-3">
            <div>
                <h1 id="dash-greeting">Dashboard</h1>
                <p class="mb-0">Browse polls, vote, and share your opinion.</p>
            </div>
            <div id="dash-create-btn" style="display:none;flex-shrink:0;">
                <button class="pm-btn pm-btn-primary"
                        data-bs-toggle="modal" data-bs-target="#createPollModal">
                    <i class="fas fa-plus"></i>
                    <span class="d-none d-sm-inline">New Poll</span>
                </button>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">

    {{-- ===== STATS ROW ===== --}}
    <div class="row g-3 dash-stats-row">
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon indigo"><i class="fas fa-poll-h"></i></div>
                <div>
                    <div class="stat-value">{{ number_format($stats['total_polls']) }}</div>
                    <div class="stat-label">Total Polls</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
                <div>
                    <div class="stat-value">{{ number_format($stats['active_polls']) }}</div>
                    <div class="stat-label">Active Polls</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon cyan"><i class="fas fa-vote-yea"></i></div>
                <div>
                    <div class="stat-value">{{ number_format($stats['total_votes']) }}</div>
                    <div class="stat-label">Total Votes</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon violet"><i class="fas fa-users"></i></div>
                <div>
                    <div class="stat-value">{{ number_format($stats['total_users']) }}</div>
                    <div class="stat-label">Members</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== CATEGORIES ===== --}}
    @if ($categories->count())
    <div class="mb-5">
        <div class="dash-section-head mb-4">
            <h2 class="dash-section-title">Browse by Category</h2>
            <span class="pm-badge pm-badge-primary">{{ $categories->count() }} categories</span>
        </div>

        <div class="row g-3">
            @php
                $knownCats = ['sports','technology','tech','politics','study','education','cinema','movies','music','food','travel','science','health','gaming'];
                $emojiMap  = [
                    'sports'=>'⚽','technology'=>'💻','tech'=>'💻','politics'=>'🗳️',
                    'study'=>'📚','education'=>'📚','cinema'=>'🎬','movies'=>'🎬',
                    'music'=>'🎵','food'=>'🍕','travel'=>'✈️','science'=>'🔬',
                    'health'=>'💊','gaming'=>'🎮',
                ];
            @endphp

            @foreach ($categories as $index => $category)
                @php
                    $catKey   = strtolower(preg_replace('/[^a-z]/i', '', $category->name));
                    $catClass = in_array($catKey, $knownCats) ? 'cat-'.$catKey : 'cat-index-'.($index % 8);
                    $emoji    = $emojiMap[$catKey] ?? '📊';
                @endphp

                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ route('polls.byCategory', $category->id) }}"
                       class="cat-card {{ $catClass }} d-block">
                        <div class="cat-emoji">{{ $emoji }}</div>
                        <h3 class="cat-name">{{ $category->name }}</h3>
                        <span class="cat-count">
                            {{ $category->polls_count }} poll{{ $category->polls_count !== 1 ? 's' : '' }}
                        </span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ===== RECENT POLLS ===== --}}
    <div class="mb-4">
        <div class="dash-section-head mb-4">
            <h2 class="dash-section-title">Recent Polls</h2>
            <span class="pm-badge pm-badge-gray">Latest 10</span>
        </div>

        @forelse ($polls as $poll)
            <div class="row g-3" style="display:contents;">
        @if ($loop->first)<div class="row g-3">@endif

            <div class="col-12 col-md-6 col-lg-4">
                <a href="/polls/view/{{ $poll->public_id }}" class="poll-card">
                    <h3 class="poll-card-question">{{ $poll->question }}</h3>

                    @if ($poll->description)
                        <p class="poll-card-desc">{{ $poll->description }}</p>
                    @endif

                    <div class="poll-card-meta">
                        <span class="pm-badge pm-badge-gray">
                            <i class="fas fa-vote-yea"></i>
                            {{ number_format($poll->votes_count) }}
                        </span>

                        @if ($poll->category)
                            <span class="pm-badge pm-badge-primary">
                                <i class="fas fa-tag"></i>
                                {{ $poll->category->name }}
                            </span>
                        @endif

                        @if ($poll->is_closed)
                            <span class="pm-badge pm-badge-danger">
                                <i class="fas fa-lock"></i> Closed
                            </span>
                        @elseif ($poll->expires_at?->isPast())
                            <span class="pm-badge pm-badge-warning">
                                <i class="fas fa-clock"></i> Expired
                            </span>
                        @else
                            <span class="pm-badge pm-badge-success">
                                <i class="fas fa-circle" style="font-size:.5rem;"></i> Active
                            </span>
                        @endif
                    </div>
                </a>
            </div>

        @if ($loop->last)</div>@endif
        @empty
            <div class="empty-state">
                <i class="fas fa-poll-h empty-state-icon"></i>
                <h4>No polls yet</h4>
                <p>Be the first to create a poll and start gathering opinions!</p>
            </div>
        @endforelse
    </div>

</div>

@include('dashboard.partials.create_poll_modal')

@endsection

@push('scripts')
<script>
$(function () {
    // Show "New Poll" button + personalised greeting for logged-in users
    const token = localStorage.getItem('access_token');
    const name  = localStorage.getItem('user_name');

    if (token) {
        document.getElementById('dash-create-btn').style.display = '';
        if (name) {
            document.getElementById('dash-greeting').textContent = 'Welcome back, ' + name.split(' ')[0] + '!';
        }
    }

    // ---- Options management ----
    let optionCount = 2;

    $('#addOptionBtn').on('click', function () {
        if (optionCount >= 10) { pmToast('Maximum 10 options allowed.', 'warning'); return; }
        optionCount++;
        $('#optionsWrapper').append(`
            <div class="input-group mb-2 option-row">
                <input type="text" name="options[]" class="form-control pm-input"
                       placeholder="Option ${optionCount}" required style="border-radius:.625rem 0 0 .625rem;">
                <button type="button" class="btn btn-outline-danger remove-option"
                        style="border-radius:0 .625rem .625rem 0;">
                    <i class="fas fa-times"></i>
                </button>
            </div>`);
    });

    $(document).on('click', '.remove-option', function () {
        if ($('.option-row').length <= 2) { pmToast('Minimum 2 options required.', 'warning'); return; }
        $(this).closest('.option-row, .input-group').remove();
    });

    // ---- Create Poll ----
    $('#createPollForm').on('submit', function (e) {
        e.preventDefault();
        const tok = localStorage.getItem('access_token');
        if (!tok) { pmToast('Please login to create a poll.', 'error'); return; }

        const $btn = $('#createPollSubmit');
        $btn.prop('disabled', true).html('<span class="pm-spinner"></span>');

        $.ajax({
            url: '/api/polls',
            method: 'POST',
            data: $(this).serialize(),
            headers: { Authorization: 'Bearer ' + tok },
            success() {
                $('#createPollModal').modal('hide');
                pmToast('Poll created successfully!');
                setTimeout(() => location.reload(), 900);
            },
            error(xhr) {
                let msg = 'Failed to create poll.';
                if (xhr.responseJSON?.errors) {
                    msg = Object.values(xhr.responseJSON.errors).flat()[0];
                } else if (xhr.responseJSON?.message) {
                    msg = xhr.responseJSON.message;
                }
                pmToast(msg, 'error');
                $btn.prop('disabled', false).html('<i class="fas fa-paper-plane me-2"></i>Publish Poll');
            }
        });
    });

    // Reset modal on close
    $('#createPollModal').on('hidden.bs.modal', function () {
        $('#createPollForm')[0].reset();
        optionCount = 2;
        $('#optionsWrapper').html(`
            <div class="input-group mb-2 option-row">
                <input type="text" name="options[]" class="form-control pm-input"
                       placeholder="Option 1" required style="border-radius:.625rem 0 0 .625rem;">
            </div>
            <div class="input-group mb-2 option-row">
                <input type="text" name="options[]" class="form-control pm-input"
                       placeholder="Option 2" required style="border-radius:.625rem 0 0 .625rem;">
            </div>`);
    });
});
</script>
@endpush

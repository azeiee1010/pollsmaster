@extends('layouts.app')
@section('title', 'Category Polls — PollsMaster')

@section('head')
    <link rel="stylesheet" href="{{ asset('assets/css/polls.css') }}">
@endsection

@section('content')

{{-- ===== HERO BANNER ===== --}}
<div class="pm-polls-hero">
    <div class="container text-center">
        <div class="pm-polls-hero-icon"><i class="fas fa-tags"></i></div>
        <h1 class="pm-page-title">Category Polls</h1>
        <p class="pm-page-subtitle">Discover and vote in polls from this category</p>
    </div>
</div>

{{-- ===== CONTENT (floats over hero) ===== --}}
<div class="container pm-polls-content">

    {{-- Breadcrumb --}}
    <nav class="pm-breadcrumb mb-4" aria-label="breadcrumb">
        <a href="{{ route('dashboard') }}" class="pm-breadcrumb-link">
            <i class="fas fa-home"></i> Dashboard
        </a>
        <span class="pm-breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
        <span class="pm-breadcrumb-current">Category Polls</span>
    </nav>

    {{-- Loading --}}
    <div class="pm-loading-box" id="pollsLoading">
        <div class="pm-loading-inner">
            <div class="pm-spinner-lg"></div>
            <p class="pm-loading-text">Loading polls…</p>
        </div>
    </div>

    {{-- Poll Grid --}}
    <div class="row g-3" id="pollsGrid" style="display:none;"></div>

    {{-- Back --}}
    <div class="text-center mt-5">
        <a href="{{ route('dashboard') }}" class="pm-back-link">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

</div>

@endsection

@push('scripts')
<script>
$(function () {
    const categoryId = '{{ $categoryId }}';

    $.ajax({
        url: `/api/polls/category/${categoryId}`,
        method: 'GET',
        success(response) {
            $('#pollsLoading').fadeOut(200, function () {
                const $grid = $('#pollsGrid').show();

                if (!response.length) {
                    $grid.html(`
                        <div class="col-12">
                            <div class="pm-empty-state">
                                <i class="fas fa-poll-h pm-empty-state-icon"></i>
                                <h3>No Polls in This Category</h3>
                                <p>There are no polls here yet. Check back soon!</p>
                            </div>
                        </div>`);
                    return;
                }

                response.forEach(poll => {
                    $grid.append(`
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="pm-poll-list-card"
                                 onclick="location.href='/polls/view/${poll.public_id}'">
                                <div class="pm-poll-list-card-body">
                                    <h5 class="pm-poll-list-question">${poll.question}</h5>
                                    <div class="pm-poll-list-meta">
                                        <i class="fas fa-clock"></i>
                                        Created ${poll.created_diff}
                                    </div>
                                    <a href="/polls/view/${poll.public_id}"
                                       class="pm-poll-action-btn"
                                       onclick="event.stopPropagation()">
                                        <i class="fas fa-vote-yea"></i>
                                        View &amp; Vote
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>`);
                });
            });
        },
        error() {
            $('#pollsLoading').fadeOut(200, function () {
                $('#pollsGrid').show().html(`
                    <div class="col-12">
                        <div class="pm-error-state">
                            <i class="fas fa-exclamation-triangle pm-error-state-icon"></i>
                            <h3>Failed to Load Polls</h3>
                            <p>Something went wrong. Please try again.</p>
                            <button class="pm-retry-btn" onclick="location.reload()">
                                <i class="fas fa-redo"></i> Try Again
                            </button>
                        </div>
                    </div>`);
            });
        }
    });
});
</script>
@endpush

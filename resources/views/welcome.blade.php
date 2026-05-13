@extends('layouts.app')
@section('title', 'PollsMaster — Create & Vote on Polls')

@section('head')
    <link rel="stylesheet" href="{{ asset('assets/css/landing.css') }}">
@endsection

@section('content')

{{-- ===== HERO ===== --}}
<section class="landing-hero">
    <div class="hero-aurora">
        <div class="aurora-orb aurora-orb-1"></div>
        <div class="aurora-orb aurora-orb-2"></div>
        <div class="aurora-orb aurora-orb-3"></div>
    </div>
    <div class="hero-grid-pattern"></div>

    <div class="container">
        <div class="hero-inner">

            {{-- Left: Text --}}
            <div class="hero-content">
                <div class="hero-badge">
                    <span class="hero-badge-dot"></span>
                    Live polls · Real-time results
                </div>

                <h1 class="hero-title">
                    The Simplest Way to
                    <span class="hero-gradient-text">Gather Opinions</span>
                    That Matter
                </h1>

                <p class="hero-lead">
                    Create polls in seconds, share with anyone, and watch results roll in live.
                    No account needed to vote — just open and click.
                </p>

                <div class="hero-ctas">
                    <a href="{{ route('register') }}" class="pm-btn pm-btn-primary pm-btn-lg hero-cta-primary">
                        <i class="fas fa-rocket"></i> Start for Free
                    </a>
                    <a href="{{ route('dashboard') }}" class="hero-cta-ghost">
                        Browse polls <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="hero-social-proof">
                    <div class="hero-avatars">
                        <div class="hero-avatar" style="background:linear-gradient(135deg,#6366f1,#8b5cf6);">A</div>
                        <div class="hero-avatar" style="background:linear-gradient(135deg,#06b6d4,#0891b2);">B</div>
                        <div class="hero-avatar" style="background:linear-gradient(135deg,#10b981,#059669);">C</div>
                        <div class="hero-avatar" style="background:linear-gradient(135deg,#f59e0b,#f97316);">D</div>
                    </div>
                    <span>Joined by <strong>5,000+</strong> creators worldwide</span>
                </div>
            </div>

            {{-- Right: Product mockup --}}
            <div class="hero-mockup-wrap">
                <div class="hero-mockup">
                    <div class="hm-window-bar">
                        <span class="hm-dot hm-dot-red"></span>
                        <span class="hm-dot hm-dot-yellow"></span>
                        <span class="hm-dot hm-dot-green"></span>
                        <span class="hm-url">pollsmaster.app/vote/xyz123</span>
                    </div>
                    <div class="hm-content">
                        <div class="hm-poll-icon"><i class="fas fa-poll-h"></i></div>
                        <h3 class="hm-question">What's your go-to programming language?</h3>
                        <div class="hm-options">
                            <div class="hm-option-row hm-winner">
                                <div class="hm-option-meta">
                                    <span>Python</span><strong>45%</strong>
                                </div>
                                <div class="hm-bar-track">
                                    <div class="hm-bar-fill" style="width:45%"></div>
                                </div>
                            </div>
                            <div class="hm-option-row">
                                <div class="hm-option-meta">
                                    <span>JavaScript</span><strong>32%</strong>
                                </div>
                                <div class="hm-bar-track">
                                    <div class="hm-bar-fill hm-bar-violet" style="width:32%"></div>
                                </div>
                            </div>
                            <div class="hm-option-row">
                                <div class="hm-option-meta">
                                    <span>TypeScript</span><strong>23%</strong>
                                </div>
                                <div class="hm-bar-track">
                                    <div class="hm-bar-fill hm-bar-cyan" style="width:23%"></div>
                                </div>
                            </div>
                        </div>
                        <div class="hm-footer">
                            <span><i class="fas fa-users"></i> 2,847 votes</span>
                            <span class="hm-live-badge">
                                <i class="fas fa-circle hm-pulse"></i> Live
                            </span>
                        </div>
                    </div>
                </div>

                <div class="hero-chip hero-chip-share">
                    <i class="fas fa-share-alt"></i> Shared 127 times
                </div>
                <div class="hero-chip hero-chip-vote">
                    <i class="fas fa-check-circle"></i> Vote recorded!
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ===== TRUST BAR ===== --}}
<div class="trust-bar">
    <div class="container">
        <div class="trust-inner">
            <span class="trust-label">Trusted by developers, students &amp; teams</span>
            <div class="trust-stats">
                <div class="trust-stat"><strong>10K+</strong><span>Polls created</span></div>
                <div class="trust-divider"></div>
                <div class="trust-stat"><strong>50K+</strong><span>Votes cast</span></div>
                <div class="trust-divider"></div>
                <div class="trust-stat"><strong>5K+</strong><span>Active users</span></div>
                <div class="trust-divider"></div>
                <div class="trust-stat"><strong>99.9%</strong><span>Uptime</span></div>
            </div>
        </div>
    </div>
</div>

{{-- ===== HOW IT WORKS ===== --}}
<section class="hiw-section">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-chip">How it works</div>
            <h2 class="section-title">Three steps to your first poll</h2>
            <p class="section-subtitle">No setup. No complexity. Just pure simplicity.</p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="hiw-step">
                    <div class="hiw-number">01</div>
                    <div class="hiw-icon hiw-icon-indigo"><i class="fas fa-pen-fancy"></i></div>
                    <h4>Create Your Poll</h4>
                    <p>Type your question, add up to 10 options, set an expiry — then publish in under 60 seconds.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="hiw-step">
                    <div class="hiw-number">02</div>
                    <div class="hiw-icon hiw-icon-violet"><i class="fas fa-share-nodes"></i></div>
                    <h4>Share Everywhere</h4>
                    <p>Get a unique link and share via WhatsApp, Twitter, Telegram — or just copy it.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="hiw-step">
                    <div class="hiw-number">03</div>
                    <div class="hiw-icon hiw-icon-cyan"><i class="fas fa-chart-column"></i></div>
                    <h4>Watch Results Live</h4>
                    <p>Animated progress bars update in real-time as votes pour in from anywhere on earth.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== FEATURES ===== --}}
<section id="features" class="features-section">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-chip">Features</div>
            <h2 class="section-title">Everything you need, nothing you don't</h2>
            <p class="section-subtitle">Powerful, fast, and beautifully simple.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card feature-indigo">
                    <div class="feature-icon"><i class="fas fa-bolt"></i></div>
                    <h4>Instant Creation</h4>
                    <p>Build a complete poll with up to 10 options in under 60 seconds — no setup required.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card feature-violet">
                    <div class="feature-icon"><i class="fas fa-chart-pie"></i></div>
                    <h4>Live Results</h4>
                    <p>Watch votes roll in with animated bars and instant percentages after every vote.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card feature-cyan">
                    <div class="feature-icon"><i class="fas fa-share-alt"></i></div>
                    <h4>One-click Share</h4>
                    <p>Share via Twitter, WhatsApp, Telegram or email — your choice, one click away.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card feature-emerald">
                    <div class="feature-icon"><i class="fas fa-folder-tree"></i></div>
                    <h4>Smart Categories</h4>
                    <p>Polls organised by Sports, Tech, Music, and more — each with its own vivid color.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card feature-rose">
                    <div class="feature-icon"><i class="fas fa-shield-halved"></i></div>
                    <h4>Vote Protection</h4>
                    <p>One vote per person — IP-based for guests, account-based for registered users.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card feature-amber">
                    <div class="feature-icon"><i class="fas fa-mobile-screen"></i></div>
                    <h4>Mobile-first</h4>
                    <p>Perfectly designed for every screen — phone, tablet, or desktop. Always beautiful.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== CTA ===== --}}
<section class="cta-section">
    <div class="cta-aurora">
        <div class="cta-orb cta-orb-1"></div>
        <div class="cta-orb cta-orb-2"></div>
    </div>
    <div class="cta-grid-pattern"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 text-center">
                <div class="cta-chip">Free forever · No credit card needed</div>
                <h2 class="cta-title">Ready to Create Your First Poll?</h2>
                <p class="cta-lead">Join thousands of users already creating polls every day.</p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="{{ route('register') }}" class="pm-btn pm-btn-primary pm-btn-lg cta-btn-primary">
                        <i class="fas fa-user-plus"></i> Create Free Account
                    </a>
                    <a href="{{ route('dashboard') }}" class="cta-btn-ghost">
                        <i class="fas fa-eye"></i> Browse Polls
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

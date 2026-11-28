@extends('layouts.app')

@section('title', 'CanopyForge Consultants')
@section('meta_description', 'Portland green building consulting — net-zero strategy, materials selection, IAQ, water efficiency, and Living Building prep by CanopyForge.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>CanopyForge<br>Consultants</h1>
        <p>Green building strategy that survives Oregon budgets and climates — materials, net-zero pathways, and healthy indoor environments for owners who want performance, not slogans.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View consulting services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Consulting services</h2>
        <p class="lede">From early design charrettes to Living Building prep — advisory packages for architects, developers, and campuses.</p>
        <div class="grid-3">
            @foreach([
                ['green-strategy','Green Building Strategy','Early charrettes that align owners, architects, and contractors on performance goals.','https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1600&q=80'],
                ['materials-selection','Materials Selection Advisory','Low-toxicity, low-carbon product pathways that remain constructible in the PNW.','https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=80'],
                ['net-zero','Net-Zero Pathway Consulting','Load reduction, electrification, and renewables sequenced for Oregon projects.','https://images.unsplash.com/photo-1509391366360-2e959784a276?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why CanopyForge</h2>
        <p class="lede">Consultants who treat carbon, comfort, and constructability as one conversation.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Performance over plaques</h3>
                <p>We design pathways that meet energy, water, and materials goals without stranding the contractor with unbuildable specs.</p>
            </div>
            <div class="panel">
                <h3>Pacific Northwest realism</h3>
                <p>Rain, mild winters, and local supply chains shape our recommendations — not generic national checklists.</p>
            </div>
            <div class="panel">
                <h3>ERP-run practice ops</h3>
                <p>Engagements, libraries, invoices, and workshops live in one stack so clients see clear milestones.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the CanopyForge ERP used to schedule charrettes, track deliverables, and close engagement invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Active projects</div>
                    <div class="metric"><strong>$210k</strong> Pipeline</div>
                    <div class="metric"><strong>97%</strong> On-time deliverables</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0;font-size:1.4rem">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Consulting projects & milestones</li>
                    <li>Reference material library</li>
                    <li>Invoices & retainers</li>
                    <li>AI content + troubleshooting</li>
                </ul>
                <a class="btn btn-primary" style="margin-top:1rem" href="/admin">Open admin ERP</a>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the studio notes</h2>
        <p class="lede">Practical notes for Portland architects, owners, and facility teams.</p>
        <div class="grid-3">
            @forelse($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @empty
                <div class="panel"><p>Blog posts will appear after seeding.</p></div>
            @endforelse
        </div>
    </div>
</section>
@endsection

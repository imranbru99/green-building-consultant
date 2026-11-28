@extends('layouts.app')
@section('title', 'Green Building Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">CanopyForge delivers green building strategy, materials selection, net-zero consulting, indoor air quality advisory, water efficiency, and Living Building Challenge preparation across the Willamette Valley.</p>
        <div class="grid-3">
            @foreach([
                ['green-strategy','Green Building Strategy','https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1600&q=80'],
                ['materials-selection','Materials Selection Advisory','https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=80'],
                ['net-zero','Net-Zero Pathway Consulting','https://images.unsplash.com/photo-1509391366360-2e959784a276?auto=format&fit=crop&w=1600&q=80'],
                ['indoor-air-quality','Indoor Air Quality Advisory','https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1600&q=80'],
                ['water-efficiency','Water Efficiency Planning','https://images.unsplash.com/photo-1460472178825-e5240623afd5?auto=format&fit=crop&w=1600&q=80'],
                ['living-building-prep','Living Building Prep','https://images.unsplash.com/photo-1518002171953-a080ee817e1f?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection

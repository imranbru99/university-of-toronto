@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Torontospan offers Civic Skills Diagnostic, Analytic Methods Coaching, Case Law Review Block, Urban Lab Studio, Metro Research Cohort, and Dean Progress Review across Toronto, Mississauga, Scarborough, North York & GTA.</p>
        <div class="grid-3">
            @foreach([
                ['civic-skills-diagnostic','Civic Skills Diagnostic','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['analytic-methods-coaching','Analytic Methods Coaching','https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80'],
                ['case-law-review-block','Case Law Review Block','https://images.unsplash.com/photo-1504384308090-c434fd89e95f?auto=format&fit=crop&w=1600&q=80'],
                ['urban-lab-studio','Urban Lab Studio','https://images.unsplash.com/photo-1573164713704-8395c97db3c7?auto=format&fit=crop&w=1600&q=80'],
                ['metro-research-cohort','Metro Research Cohort','https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1600&q=80'],
                ['dean-progress-review','Dean Progress Review','https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1600&q=80'],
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

@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Skillform delivers leadership workshops, sales academies, compliance refreshers, custom cohort design, facilitator-led on-sites, and manager coaching intensives across Metro Atlanta.</p>
        <div class="grid-3">
            @foreach([
                ['leadership-workshop','Leadership Workshop','https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80'],
                ['sales-academy','Sales Academy','https://images.unsplash.com/photo-1542744173-8e2bd5376914?auto=format&fit=crop&w=1600&q=80'],
                ['compliance-refresher','Compliance Refresher','https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1600&q=80'],
                ['custom-cohort-design','Custom Cohort Design','https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=1600&q=80'],
                ['on-site-facilitation','On-site Facilitation','https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1600&q=80'],
                ['manager-coaching-intensive','Manager Coaching Intensive','https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=1600&q=80'],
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

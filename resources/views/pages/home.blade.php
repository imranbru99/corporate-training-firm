@extends('layouts.app')

@section('title', 'Skillform Training Co.')
@section('meta_description', 'Atlanta corporate training with leadership workshops, sales academies, and compliance refreshers — cohorts, facilitators, and invoices tracked in one ERP from discovery to post-course scorecards.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Skillform<br>Training Co.</h1>
        <p>Atlanta corporate training with leadership workshops, sales academies, and compliance refreshers — cohorts, facilitators, and invoices tracked in one ERP from discovery to post-course scorecards.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a discovery call</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse training programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Skillform delivers leadership workshops, sales academies, compliance refreshers, custom cohort design, facilitator-led on-sites, and manager coaching intensives across Metro Atlanta.</p>
        <div class="grid-3">
            @foreach([
                ['leadership-workshop','Leadership Workshop','Practice labs with scorecards.','https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80'],
                ['sales-academy','Sales Academy','Multi-week pipeline skills.','https://images.unsplash.com/photo-1542744173-8e2bd5376914?auto=format&fit=crop&w=1600&q=80'],
                ['compliance-refresher','Compliance Refresher','Tracked completion for audits.','https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Atlanta teams train with Skillform</h2>
        <p class="lede">A firm that treats facilitator hours, learner seats, and ROI notes as one system — not three vendor portals.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Workshops with scorecards</h3>
                <p>Pre/post measures live on the engagement job.</p>
            </div>
            <div class="panel">
                <h3>Facilitators who prep</h3>
                <p>Materials and agendas are inventoried and scheduled.</p>
            </div>
            <div class="panel">
                <h3>ERP-run cohorts</h3>
                <p>Seats, invoices, and follow-ups stay visible.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Skillform ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>76</strong> Active learners</div>
                    <div class="metric"><strong>$214k</strong> Pipeline</div>
                    <div class="metric"><strong>9</strong> Open cohorts</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection

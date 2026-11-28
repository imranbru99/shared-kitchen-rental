@extends('layouts.app')

@section('title', 'Hearthshift Shared Kitchen')
@section('meta_description', 'Book licensed prep suites, cold storage, and dish pits by the hour — ERP calendars, deposit holds, and health-code checklists for Austin makers and caterers.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Hearthshift<br>Shared Kitchen</h1>
        <p>Book licensed prep suites, cold storage, and dish pits by the hour — ERP calendars, deposit holds, and health-code checklists for Austin makers and caterers.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a kitchen block</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Tour suite options</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Hearthshift rents hourly prep suites, monthly dedicated bays, cold storage lockers, dish-pit packs, and after-hours access across East Austin.</p>
        <div class="grid-3">
            @foreach([
                ['hourly-prep-suite','Hourly Prep Suite','Licensed prep blocks with cleanup buffers.','https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1600&q=80'],
                ['monthly-dedicated-bay','Monthly Dedicated Bay','Reserved shelf space and preferred windows.','https://images.unsplash.com/photo-1600565193348-f74bd3bb3b8f?auto=format&fit=crop&w=1600&q=80'],
                ['cold-storage-locker','Cold Storage Locker','Keyed lockers tied to your calendar.','https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why makers choose Hearthshift</h2>
        <p class="lede">Shared kitchens fail when calendars and cold storage collide. We run blocks, lockers, and invoices as one ops stack.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Licensed suites</h3>
                <p>Prep bays built for cottage-food scale-ups and catering teams.</p>
            </div>
            <div class="panel">
                <h3>Calendar honesty</h3>
                <p>Blocks, overlaps, and cleanup buffers show before you pay a deposit.</p>
            </div>
            <div class="panel">
                <h3>ERP-run ops</h3>
                <p>Keys, lockers, invoices, and appointments live in one admin.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Hearthshift ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>42</strong> Active blocks</div>
                    <div class="metric"><strong>$88k</strong> Pipeline</div>
                    <div class="metric"><strong>18</strong> Suites</div>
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

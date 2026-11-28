@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Hearthshift rents hourly prep suites, monthly dedicated bays, cold storage lockers, dish-pit packs, and after-hours access across East Austin.</p>
        <div class="grid-3">
            @foreach([
                ['hourly-prep-suite','Hourly Prep Suite','https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1600&q=80'],
                ['monthly-dedicated-bay','Monthly Dedicated Bay','https://images.unsplash.com/photo-1600565193348-f74bd3bb3b8f?auto=format&fit=crop&w=1600&q=80'],
                ['cold-storage-locker','Cold Storage Locker','https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?auto=format&fit=crop&w=1600&q=80'],
                ['dish-pit-pack','Dish-Pit Pack','https://images.unsplash.com/photo-1577219491135-ce391730fb2c?auto=format&fit=crop&w=1600&q=80'],
                ['after-hours-access','After-Hours Access','https://images.unsplash.com/photo-1556911220-bff31c5750ea?auto=format&fit=crop&w=1600&q=80'],
                ['facility-tour','Facility Tour','https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1600&q=80'],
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

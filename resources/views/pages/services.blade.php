@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Tidehigh offers Maritime Admissions Tour, Nautical Science Pathways, Dock & Sea Practicum, Port Career & Regatta Day, Maritime Career Counseling, and Transcript & Logbook across Norfolk, Virginia Beach, Chesapeake, Portsmouth & Hampton Roads.</p>
        <div class="grid-3">
            @foreach([
                ['maritime-admissions-tour','Maritime Admissions Tour','https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1600&q=80'],
                ['nautical-science-pathways','Nautical Science Pathways','https://images.unsplash.com/photo-1559827260-dc66d52bef19?auto=format&fit=crop&w=1600&q=80'],
                ['dock-sea-practicum','Dock & Sea Practicum','https://images.unsplash.com/photo-1569162063954-3a8c2f2e5a0a?auto=format&fit=crop&w=1600&q=80'],
                ['port-career-regatta-day','Port Career & Regatta Day','https://images.unsplash.com/photo-1494415851905-1323912434da?auto=format&fit=crop&w=1600&q=80'],
                ['maritime-career-counseling','Maritime Career Counseling','https://images.unsplash.com/photo-1559827260-dc66d52bef19?auto=format&fit=crop&w=1600&q=80'],
                ['transcript-logbook','Transcript & Logbook','https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1600&q=80'],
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

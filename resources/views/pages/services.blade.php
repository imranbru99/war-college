@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Warcollegeforge offers War College Skills Diagnostic, Campaign Planning Math Coaching, Military History Literacy Block, Forbes Avenue Study Lab, Senior Officer Cohort, and Dean Progress Review across Carlisle, Harrisburg, Gettysburg, Chambersburg & South Central PA.</p>
        <div class="grid-3">
            @foreach([
                ['war-college-skills-diagnostic','War College Skills Diagnostic','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
                ['campaign-planning-math-coaching','Campaign Planning Math Coaching','https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80'],
                ['military-history-literacy-block','Military History Literacy Block','https://images.unsplash.com/photo-1504384308090-c434fd89e95f?auto=format&fit=crop&w=1600&q=80'],
                ['forbes-avenue-study-lab','Forbes Avenue Study Lab','https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1600&q=80'],
                ['senior-officer-cohort','Senior Officer Cohort','https://images.unsplash.com/photo-1573164713704-8395c97db3c7?auto=format&fit=crop&w=1600&q=80'],
                ['dean-progress-review','Dean Progress Review','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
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

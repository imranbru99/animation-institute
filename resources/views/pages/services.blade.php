@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Animwell offers Animation Skills Diagnostic, Timing & Frames Coaching, Storyboard Literacy Block, Hastings Street Anim Lab, Animator Studio Cohort, and Animation Lead Progress Review across Vancouver, Gastown, Kitsilano, Yaletown & Metro Vancouver.</p>
        <div class="grid-3">
            @foreach([
                ['animation-skills-diagnostic','Animation Skills Diagnostic','https://images.unsplash.com/photo-1618005182384-a83a8bd93f8f?auto=format&fit=crop&w=1600&q=80'],
                ['timing-frames-coaching','Timing & Frames Coaching','https://images.unsplash.com/photo-1605812950771-0d2ff615826d?auto=format&fit=crop&w=1600&q=80'],
                ['storyboard-literacy-block','Storyboard Literacy Block','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
                ['hastings-street-anim-lab','Hastings Street Anim Lab','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
                ['animator-studio-cohort','Animator Studio Cohort','https://images.unsplash.com/photo-1559027615-cd071f6e638c?auto=format&fit=crop&w=1600&q=80'],
                ['animation-lead-progress-review','Animation Lead Progress Review','https://images.unsplash.com/photo-1503454537195-1c649d5752e5?auto=format&fit=crop&w=1600&q=80'],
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

@extends('layouts.app')

@section('content')

<h2 class="title" style="color: #ff69b4; text-align: center; margin-bottom: 20px;">Featured Activity</h2>

<div class="container" style="display: flex; justify-content: center;">
    <div class="card" style="background-color: #ffe6f0; padding: 20px; border-radius: 15px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 100%; max-width: 600px; text-align: center;">
        @if($featured)
            <h3 style="color: #ff1493; margin-bottom: 15px;">{{ $featured->name }}</h3>
            <p><strong>Description:</strong> {{ $featured->description }}</p>
            <p><strong>Date:</strong> {{ $featured->date }}</p>
        @else
            <p>No featured activity at the moment.</p>
        @endif

        <a href="/activities" class="btn" style="display: inline-block; margin-top: 20px; background-color: #ff69b4; color: white; padding: 10px 15px; border-radius: 10px; text-decoration: none;">← Back</a>
    </div>
</div>

@endsection
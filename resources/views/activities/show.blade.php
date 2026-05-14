@extends('layouts.app')

@section('content')

<style>
    .detail-container {
        display: flex;
        justify-content: center;
        margin-top: 40px;
    }

    .detail-card {
        background-color: white;
        border: 2px solid #ff4d88;
        padding: 25px;
        width: 350px;
        border-radius: 12px;
        box-shadow: 2px 2px 15px rgba(0,0,0,0.1);
        text-align: center;
    }

    .detail-card h2 {
        color: #cc3366;
    }

    .detail-card p {
        margin: 10px 0;
    }

    .back-btn {
        display: inline-block;
        margin-top: 20px;
        padding: 8px 15px;
        border-radius: 6px;
        text-decoration: none;
        background-color: #ff4d88;
        color: white;
        transition: 0.3s;
    }

    .back-btn:hover {
        background-color: #cc3366;
    }
</style>

<div class="detail-container">
    <div class="detail-card">
        <h2>{{ $activity->name }}</h2>
        <p><strong>Description:</strong> {{ $activity->description }}</p>
        <p><strong>Location:</strong> {{ $activity->location }}</p>
        <p><strong>Date:</strong> {{ $activity->date }}</p>
        
        <a href="{{ route('activities.index') }}" class="back-btn">← Back</a>
    </div>
</div>

@endsection
@extends('layouts.app')

@section('content')

<h2 class="main-title" 
    style="background-color:#ff4d88; color:white; padding:15px; border-radius:8px; margin-bottom:20px; text-align:center;">
    Edit Youth Activity
</h2>

@if ($errors->any())
    <div style="background-color:#ffccd9; padding:10px; border-radius:8px; color:#b30059; margin-bottom:20px; text-align:center;">
        <ul style="list-style:none; padding-left:0;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div style="display:flex; justify-content:center; margin-bottom:30px;">
    <form action="{{ route('activities.update', $activity->id) }}" method="POST" 
          style="background-color:#ffc0d9; padding:30px; border-radius:12px; width:400px; box-shadow:0 4px 6px rgba(0,0,0,0.1);">
        @csrf
        @method('PUT')

        <div style="margin-bottom:15px;">
            <label style="font-weight:bold; color:#ff1a75;">Activity Name</label>
            <input type="text" name="name" value="{{ $activity->name }}" 
                   style="width:100%; padding:10px; border-radius:5px; border:1px solid #ff99c2;">
        </div>

        <div style="margin-bottom:15px;">
            <label style="font-weight:bold; color:#ff1a75;">Description</label>
            <textarea name="description" rows="4" 
                      style="width:100%; padding:10px; border-radius:5px; border:1px solid #ff99c2;">{{ $activity->description }}</textarea>
        </div>

        <div style="margin-bottom:15px;">
            <label style="font-weight:bold; color:#ff1a75;">Location</label>
            <input type="text" name="location" value="{{ $activity->location }}" 
                   style="width:100%; padding:10px; border-radius:5px; border:1px solid #ff99c2;">
        </div>

        <div style="margin-bottom:20px;">
            <label style="font-weight:bold; color:#ff1a75;">Date</label>
            <input type="date" name="date" value="{{ $activity->date }}" 
                   style="width:100%; padding:10px; border-radius:5px; border:1px solid #ff99c2;">
        </div>

        <button type="submit" 
                style="width:100%; padding:12px; background-color:#ff4d88; color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer;">
            Update Activity
        </button>

        <a href="{{ route('activities.index') }}" 
           style="display:block; margin-top:15px; text-align:center; color:#ff1a75; text-decoration:none; font-weight:bold;">
           ← Back to Activities
        </a>
    </form>
</div>

@endsection
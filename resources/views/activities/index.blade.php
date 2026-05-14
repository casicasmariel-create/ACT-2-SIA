@extends('layouts.app')

@section('content')

<h2 class="main-title" style="background-color:#ff4d88; color:white; padding:15px; border-radius:8px; margin-bottom:20px;">
    All Youth Activities
</h2>

<div style="text-align:center; margin-bottom:20px;">
    <a href="/activities/featured" class="btn">View Featured Activity</a>
</div>

@if(session('success'))
    <p style="color: green; text-align:center;">{{ session('success') }}</p>
@endif

<div style="display:flex; justify-content:center; flex-wrap:wrap; gap:20px;">

    @foreach($activities as $activity)
        <div style="background-color:#ffc0d9; padding:20px; border-radius:10px; width:220px; text-align:center; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3 style="color:#ff1a75;">{{ $activity->name }}</h3>
            <p><strong>Date:</strong> {{ $activity->date }}</p>
            <p><strong>Location:</strong> {{ $activity->location }}</p>
            <a href="{{ route('activities.show', $activity->id) }}" 
               style="display:inline-block; margin-top:10px; padding:5px 10px; background-color:#ff4d88; color:white; border-radius:5px; text-decoration:none;">
               View Details
            </a>
            <div style="margin-top:10px;">
                <a href="{{ route('activities.edit', $activity->id) }}" 
                   style="padding:5px 10px; background-color:#ff66a3; color:white; border-radius:5px; text-decoration:none; margin-right:5px;">
                   Edit
                </a>
                <form action="{{ route('activities.destroy', $activity->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                        style="padding:5px 10px; background-color:#ff1a75; color:white; border:none; border-radius:5px; cursor:pointer;">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    @endforeach

</div>

<div style="text-align:center; margin-top:30px;">
    <a href="{{ route('activities.create') }}" 
       style="padding:10px 20px; background-color:#ff4d88; color:white; border-radius:8px; text-decoration:none; font-weight:bold;">
       + Add New Activity
    </a>
</div>

@endsection
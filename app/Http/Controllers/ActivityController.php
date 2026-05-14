<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{   
    
    /**
     * Display a list of all activities.
     */
    public function index()
    {
        $activities = Activity::all(); // Fetch all activities
        return view('activities.index', compact('activities'));
    }

    /**
     * Display a single activity.
     */
    public function show($id)
    {
        $activity = Activity::findOrFail($id); // Fetch by id
        return view('activities.show', compact('activity'));
    }

    /**
     * Display the featured activity.
     */
    public function featured()
    {
        //$featured = \App\Models\Activity::orderBy('id', 'asc')->first(); // if ever mo ingon si sir what if ang gusto naho mo gawas sa featured kay ang kina unhan sa list. hahaha
        $featured = Activity::latest()->first(); // latest activity
        return view('activities.featured', compact('featured')); // pass as $featured
    }

    /**
     * Show the form for creating a new activity.
     */
    public function create()
    {
        return view('activities.create');
    }

    /**
     * Store a newly created activity.
     */
    public function store(Request $request)
    {
    $request->validate([
        'name' => 'required',
        'description' => 'required',
        'location' => 'required',
        'date' => 'required',
    ]);

    Activity::create([
        'name' => $request->name,
        'description' => $request->description,
        'location' => $request->location,
        'date' => $request->date,
    ]);

    return redirect()->route('activities.index')
                     ->with('success', 'Activity added successfully!');
}

    /**
     * Show the form for editing an activity.
     */
    public function edit($id)
    {
        $activity = Activity::findOrFail($id);
        return view('activities.edit', compact('activity'));
    }

    /**
     * Update an existing activity.
     */
    public function update(Request $request, $id)
    {
        $activity = Activity::findOrFail($id);

    $request->validate([
        'name' => 'required',
        'description' => 'required',
        'location' => 'required',
        'date' => 'required',
    ]);

    $activity->update([
        'name' => $request->name,
        'description' => $request->description,
        'location' => $request->location,
        'date' => $request->date,
    ]);

    return redirect()->route('activities.index')
                     ->with('success', 'Activity updated successfully!');
}

    /**
     * Delete an activity.
     */
    public function destroy($id)
    {
        $activity = Activity::findOrFail($id);
        $activity->delete();

        return redirect()->route('activities.index')
                         ->with('success', 'Activity deleted successfully.');
    }
}
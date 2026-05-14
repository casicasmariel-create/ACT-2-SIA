<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ItemController extends Controller
{
    private $activities = [
        ['id'=>1,'name'=>'Youth Worship Night','description'=>'Praise and worship event','date'=>'2026-04-10'],
        ['id'=>2,'name'=>'Bible Study','description'=>'Learning the Word of God','date'=>'2026-04-12'],
        ['id'=>3,'name'=>'Outreach Program','description'=>'Feeding and helping community','date'=>'2026-04-15'],
        ['id'=>4,'name'=>'Youth Camp','description'=>'Retreat and bonding','date'=>'2026-04-20'],
        ['id'=>5,'name'=>'Prayer Night','description'=>'Prayer and reflection','date'=>'2026-04-25'],
    ];

    public function index()
    {
        $items = $this->activities;
        return view('items.index', compact('items'));
    }

    public function show($id)
    {
        $item = collect($this->activities)->firstWhere('id', $id);

        if (!$item) {
            abort(404);
        }

        return view('items.show', compact('item'));
    }

    public function featured()
    {
    $featured = collect($this->activities)->first(); // featured
    return view('items.featured', compact('featured'));
    }
}
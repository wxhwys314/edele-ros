<?php

namespace App\Http\Controllers;

use App\Models\announcements;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $announcements = announcements::all()->sortByDesc('created_at');
        return view('announcements.index', compact('announcements'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!Auth::check() && Auth::user()->role === 'owner') {
            return view('announcements.index');
        }

        return view('announcements.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:25',
            'content' => 'required',
        ]);

        announcements::create($validated);
        return redirect()->route('announcements.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(announcements $announcements)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(announcements $announcement)
    {
        return view('announcements.edit', compact('announcement'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, announcements $announcement)
    {
        $validated = $request->validate([
            'title' => 'required|max:25',
            'content' => 'required',
        ]);

        $announcement->update($validated);
        $announcement->save();
        return redirect()->route('announcements.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(announcements $announcement)
    {
        $announcement->delete();
        return redirect()->route('announcements.index');
    }
}

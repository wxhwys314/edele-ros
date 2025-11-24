<?php

namespace App\Http\Controllers;

use App\Models\Horse;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;

class HorseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $horses = Horse::all();
        return view('horses.index', compact('horses'));
    }

    /**
     * Show the form for creating a new resource.
     */

    public function create()
    {
        return view('horses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:50',
            'description' => 'required|max:255',
            'gender' => 'required|in:ruin,hengst,merrie',
            'temperament' => 'required|in:wild,average,tame',
            'age' => 'required|integer|min:1|max:50',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if (Horse::where('name', $validated['name'])->exists()) {
            return redirect()->back()->withErrors(['name' => 'Naam van paard bestaat al!']);
        }

        $image = $validated['image'];
        $imageName = $image->getClientOriginalName();
        $path = 'images/horses/' . $imageName;
        $image->move(public_path('images/horses'), $imageName);
        $validated['image'] = $path;

        horse::create($validated);

        return redirect()->route('horses.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(Horse $horse)
    {
        return view('horses.show', compact('horse'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Horse $horse)
    {
        return view('horses.edit', compact('horse'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Horse $horse)
    {
        $validated = $request->validate([
            'name' => 'required|max:50',
            'description' => 'required|max:255',
            'gender' => 'required|in:ruin,hengst,merrie',
            'temperament' => 'required|in:wild,average,tame',
            'age' => 'required|integer|min:1|max:50',
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if (Horse::where('name', $validated['name'])->exists()) {
            return redirect()->back()->withErrors(['name' => 'Naam van paard bestaat al!']);
        }

        if ($validated['image']) {
            $image = $validated['image'];
            $imageName = $image->getClientOriginalName();
            $path = 'images/horses/' . $imageName;

            $oldImagePath = $horse->image;
            File::delete($oldImagePath);
            $image->move(public_path('images/horses'), $imageName);
            $validated['image'] = $path;
        } else {
            //if image was left empty the old image will be displayed again
            $validated['image'] = $horse->image;
        }

        $horse->update($validated);
        $horse->save();
        return redirect()->route('horses.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Horse $horse)
    {
        if ($horse->horseLessons()->where('status', 'scheduled')->exists()) {
            return back()->withErrors(['horseDelete' => $horse->name . ' is nog verbonden aan een les']);
        }

        $path = $horse->image;

        if (File::exists($path)) {
            File::delete($path);
        }

        $horse->delete();
        return redirect()->route('horses.index');
    }
}

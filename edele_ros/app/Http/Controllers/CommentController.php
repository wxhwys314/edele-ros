<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Lesson $lesson)
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Lesson $lesson)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $lesson->comments()->create([
            'content' => $request->content,
            'user_id' => auth()->id(),
        ]);

        return back()->with('success', 'Comment added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Comment $comment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Comment $comment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, Comment $comment)
    {
        if ($comment->user_id !== auth()->id()) {
            return redirect()->route('lessons.show', $lesson->id)->with('error', 'Je hebt geen toestemming om deze reactie te bewerken.');
        }

        $validated = $request->validate([
            'content' => 'required|string|max:1000',
        ]);
        
        $comment->update($validated);

        $lesson = $comment->lesson;
        return redirect()->route('lessons.show', $lesson->id)->with('success', 'Reactie bijgewerkt.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comment $comment)
    {
        $comment->delete();
        return back()->with('success', 'Comment deleted successfully!');
    }
}

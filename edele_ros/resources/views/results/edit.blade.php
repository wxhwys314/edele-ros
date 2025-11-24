@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Resultaat Bewerken</h1>
        @if(isset($result) && $result->exists)
            <a href="{{ route('results.index', ['lesson_id' => $result->lesson_id]) }}" class="btn btn-secondary">Terug naar Resultaten</a>
        @else
            <a href="{{ url()->previous() }}" class="btn btn-secondary">Terug</a>
        @endif
    </div>

    <div class="card">
        <div class="card-body">
            @if(isset($result))
                <h5 class="card-title">Student: {{ $result->student->first_name }} {{ $result->student->last_name }}</h5>
                <p class="card-text">Les: {{ $result->lesson->lesson_goal }}</p>

                <form action="{{ route('results.update', $result) }}" method="POST">
                    @csrf @method('PUT')
                    
                    <div class="mb-3">
                        <label for="score" class="form-label">Score (0-10)</label>
                        <input type="number" class="form-control" id="score" name="score" min="0" max="10" step="0.1" required value="{{ old('score', $result->score) }}">
                        @error('score')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="comment" class="form-label">Commentaar</label>
                        <textarea class="form-control" id="comment" name="comment" rows="4">{{ old('comment', $result->comment) }}</textarea>
                        @error('comment')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Bijwerken</button>
                </form>
            @else
                <div class="alert alert-danger">
                    Resultaat informatie ontbreekt.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
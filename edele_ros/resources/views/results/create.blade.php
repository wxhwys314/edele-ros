@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Resultaat Toevoegen</h1>
        @if(isset($lesson) && $lesson->exists)
            <a href="{{ route('results.index', ['lesson_id' => $lesson->id]) }}" class="btn btn-secondary">Terug naar Resultaten</a>
        @else
            <a href="{{ url()->previous() }}" class="btn btn-secondary">Terug</a>
        @endif
    </div>

    <div class="card">
        <div class="card-body">
            @if(isset($lesson) && isset($student))
                <h5 class="card-title">Student: {{ $student->first_name }} {{ $student->last_name }}</h5>
                <p class="card-text">Les: {{ $lesson->lesson_goal }}</p>

                <form action="{{ route('results.store') }}" method="POST">
                    @csrf
                    
                    <input type="hidden" name="lesson_id" value="{{ $lesson->id }}">
                    <input type="hidden" name="student_id" value="{{ $student->id }}">
                    
                    <div class="mb-3">
                        <label for="score" class="form-label">Score (0-10)</label>
                        <input type="number" class="form-control" id="score" name="score" min="0" max="10" step="0.1" required value="{{ old('score') }}">
                        @error('score')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="comment" class="form-label">Commentaar</label>
                        <textarea class="form-control" id="comment" name="comment" rows="4">{{ old('comment') }}</textarea>
                        @error('comment')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-success">Opslaan</button>
                </form>
            @else
                <div class="alert alert-danger">
                    Les of student informatie ontbreekt.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
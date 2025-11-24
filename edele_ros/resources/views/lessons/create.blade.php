@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="mb-4">Nieuwe Les Toevoegen</h1>

        <form action="{{ route('lessons.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Datum & Tijd</label>
                <input type="datetime-local" name="datetime" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Duur (minuten)</label>
                <input type="number" name="duration" class="form-control" min="30" step="15" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Lesdoel</label>
                <textarea name="lesson_goal" class="form-control" rows="3"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Locatie</label>
                <input type="text" name="location" class="form-control" maxlength="50" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="scheduled" selected>Gepland</option>
                    <option value="completed">Voltooid</option>
                    <option value="canceled">Geannuleerd</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Is Examen</label>
                <input type="checkbox" name="is_exam" class="form-check-input" value="1">
            </div>

            <div class="mb-3">
                <label class="form-label">Studenten</label>
                <select class="form-select" name="student_ids[]" multiple size="5" required>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}">
                            {{ $student->first_name }} {{ $student->last_name }}
                        </option>
                    @endforeach
                </select>
                <small class="form-text text-muted">Gebruik Ctrl+klik om meerdere studenten te selecteren</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Instructeurs</label>
                <select class="form-select" name="instructor_ids[]" multiple size="3" required>
                    @foreach($instructors as $instructor)
                        <option value="{{ $instructor->id }}">
                            {{ $instructor->first_name }} {{ $instructor->last_name }}
                        </option>
                    @endforeach
                </select>
                <small class="form-text text-muted">Gebruik Ctrl+klik om meerdere instructeurs te selecteren</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Paarden</label>
                <select class="form-select" name="horse_ids[]" multiple size="3" required>
                    @foreach($horses as $horse)
                        <option value="{{ $horse->id }}">
                            {{ $horse->name }}
                        </option>
                    @endforeach
                </select>
                <small class="form-text text-muted">Gebruik Ctrl+klik om meerdere paarden te selecteren</small>
            </div>

            <button type="submit" class="btn btn-success">Opslaan</button>
            <a href="{{ route('lessons.index') }}" class="btn btn-secondary">Annuleren</a>
        </form>
    </div>

@endsection
<style>
    .container {
        max-width: 600px;
    }
</style>

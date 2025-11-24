@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="mb-4">Les Bewerken</h1>

        <form method="post" action="{{ route('lessons.update', $lesson->id) }}">
            @csrf
            @method('PATCH')

            <div class="mb-3">
                <label class="form-label">Datum & Tijd</label>
                <input type="datetime-local" class="form-control" name="datetime"
                       value="{{ $lesson->datetime->format('Y-m-d\TH:i') }}" required/>
            </div>

            <div class="mb-3">
                <label class="form-label">Duur (minuten)</label>
                <input type="number" class="form-control" name="duration"
                       value="{{ $lesson->duration }}" min="30" step="15" required/>
            </div>

            <div class="mb-3">
                <label class="form-label">Lesdoel</label>
                <textarea class="form-control" name="lesson_goal" rows="3">{{ $lesson->lesson_goal }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Locatie</label>
                <input type="text" class="form-control" name="location" value="{{ $lesson->location }}" maxlength="50"
                       required/>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select class="form-select" name="status" required>
                    <option value="scheduled" {{ $lesson->status == 'scheduled' ? 'selected' : '' }}>Gepland</option>
                    <option value="completed" {{ $lesson->status == 'completed' ? 'selected' : '' }}>Voltooid</option>
                    <option value="canceled" {{ $lesson->status == 'canceled' ? 'selected' : '' }}>Geannuleerd</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Is Examen</label>
                <input type="checkbox" class="form-check-input" name="is_exam"
                       value="1" {{ $lesson->is_exam ? 'checked' : '' }}/>
            </div>

            <div class="mb-3">
                <label class="form-label">Studenten</label>
                <select class="form-select" name="student_ids[]" multiple size="5" required>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}"
                            {{ in_array($student->id, $lesson->students->pluck('id')->toArray()) ? 'selected' : '' }}>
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
                        <option value="{{ $instructor->id }}"
                            {{ in_array($instructor->id, $lesson->instructors->pluck('id')->toArray()) ? 'selected' : '' }}>
                            {{ $instructor->first_name }} {{ $instructor->last_name }}
                        </option>
                    @endforeach
                </select>
                <small class="form-text text-muted">Gebruik Ctrl+klik om meerdere instructeurs te selecteren</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Paarden</label>
                <select class="form-select" name="horse_ids[]" multiple size="3" required>F
                    @foreach($horses as $horse)
                        <option value="{{ $horse->id }}"
                            {{ in_array($horse->id, $lesson->horses->pluck('id')->toArray()) ? 'selected' : '' }}>
                            {{ $horse->name }}
                        </option>
                    @endforeach
                </select>
                <small class="form-text text-muted">Gebruik Ctrl+klik om meerdere paarden te selecteren</small>
            </div>

            <button type="submit" class="btn btn-primary">Wijzigen</button>
            <a href="{{ session('previous_url_before_lessons_edit', route('lessons.index')) }}"
               class="btn btn-secondary">Terug</a>
        </form>
    </div>
@endsection

@extends('layouts.app')

@section('content')
    @php
        // Store the current full URL to return after viewing a lesson
        session(['previous_url_before_lessons_edit' => url()->full()]);
        session()->forget('came_from_agenda');
    @endphp
    <div class="p-2">
        <h1 class="mb-4">Lessen Overzicht</h1>
        <a href="{{ route('lessons.create') }}" class="btn btn-primary mb-3">Nieuwe Les</a>
        <table class="table table-striped">
            <thead>
            <tr>
                <th>Datum & Tijd</th>
                <th>Duur (min)</th>
                <th>Lesdoel</th>
                <th>Locatie</th>
                <th>Status</th>
                <th>Is Examen</th>
                <th>Studenten</th>
                <th>Instructeurs</th>
                <th>Paarden</th>
                <th>Acties</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($lessons as $lesson)
                <tr>
                    <td>{{ $lesson->datetime->format('d-m-Y H:i') }}</td>
                    <td>{{ $lesson->duration }}</td>
                    <td>{{ Str::limit($lesson->lesson_goal, 50) }}</td>
                    <td>{{ $lesson->location }}</td>
                    <td>{{ ucfirst($lesson->status) }}</td>
                    <td>{{ $lesson->is_exam ? 'Ja' : 'Nee' }}</td>
                    <td>
                        @foreach($lesson->students as $student)
                            <span class="badge bg-secondary">{{ $student->last_name }}</span>
                        @endforeach
                    </td>
                    <td>
                        @foreach($lesson->instructors as $instructor)
                            <span class="badge bg-info">{{ $instructor->last_name }}</span>
                        @endforeach
                    </td>
                    <td>
                        @foreach($lesson->horses as $horse)
                            <span class="badge bg-success">{{ $horse->name }}</span>
                        @endforeach
                    </td>
                    <td>
                        <a href="{{ route('lessons.edit', $lesson) }}" class="btn btn-warning btn-sm">Bewerken</a>
                        <form action="{{ route('lessons.destroy', $lesson) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Weet je zeker dat je deze les wilt verwijderen?')">
                                Verwijderen
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

@endsection

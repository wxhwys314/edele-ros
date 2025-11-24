@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Resultaten - {{ $lesson->lesson_goal }}</h1>
        <a href="{{ route('lessons.show', $lesson) }}" class="btn btn-secondary">Terug naar Les</a>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Studenten in deze les</h5>
        </div>
        <div class="card-body">
            @if($students->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Naam</th>
                                <th>Score</th>
                                <th>Commentaar</th>
                                <th>Acties</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $student)
                                @php
                                    $result = $lesson->results->where('student_id', $student->id)->first();
                                @endphp
                                <tr>
                                    <td>{{ $student->first_name }} {{ $student->last_name }}</td>
                                    <td>
                                        @if($result)
                                            <span class="badge 
                                                @if($result->score >= 8) bg-success
                                                @elseif($result->score >= 6) bg-warning
                                                @else bg-danger
                                                @endif">
                                                {{ $result->score }} / 10
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">Nog geen score</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($result && $result->comment)
                                            {{ Str::limit($result->comment, 50) }}
                                        @else
                                            <span class="text-muted">Geen commentaar</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($result)
                                            <a href="{{ route('results.edit', $result) }}" class="btn btn-warning btn-sm">Bewerken</a>
                                            <form action="{{ route('results.destroy', $result) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Weet je zeker dat je dit resultaat wilt verwijderen?')">Verwijderen</button>
                                            </form>
                                        @else
                                            <a href="{{ route('results.create', ['lesson_id' => $lesson->id, 'student_id' => $student->id]) }}" class="btn btn-success btn-sm">Toevoegen</a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info">
                    Er zijn geen studenten ingeschreven voor deze les.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
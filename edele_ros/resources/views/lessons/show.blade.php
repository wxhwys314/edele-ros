@extends('layouts.app')

@section('content')
    @php
        // Store the current full URL to return after viewing a lesson
        session(['previous_url_before_lessons_edit' => url()->full()]);
        session(['came_from_agenda' => true]);

        $lessonEndTime = $lesson->datetime->copy()->addMinutes($lesson->duration);
    @endphp
    <div class="container">
        <h1 class="mb-4">Les Details</h1>

        <div class="mb-3">
            <a href="{{ session('previous_url_before_lessons_show', route('lessons.index')) }}"
               class="btn btn-secondary">Terug</a>

            <!-- for instructors and owner -->
            @if(Auth::user()->role === 'instructor' || Auth::user()->role === 'owner')
                <a href="{{ route('lessons.edit', $lesson) }}" class="btn btn-warning">Bewerken</a>
                @if(now()->greaterThan($lessonEndTime))
                    <a href="{{ route('results.index', ['lesson_id' => $lesson->id]) }}" class="btn btn-primary">Beheer
                        Resultaten</a>
                @endif

                @if(!now()->greaterThan($lessonEndTime))
                    @if ($lesson->status == 'canceled')
                        <form action="{{ route('lessons.unCancel', $lesson) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success">
                                Her open les
                            </button>
                        </form>
                    @else
                        <form action="{{ route('lessons.cancel', $lesson) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger">
                                Annuleer les
                            </button>
                        </form>
                    @endif

                    <form action="{{ route('lessons.destroy', $lesson) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Weet je zeker dat je deze les wilt verwijderen?')">
                            Verwijderen
                        </button>
                    </form>
                @endif
                <!-- for students -->
            @elseif(Auth::user()->role === 'student' && $lesson->status == 'scheduled')
                @if ($lesson->students->contains(Auth::user()->id))
                    <form action="{{ route('lessons.leave', $lesson) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Weet je zeker dat je je wilt uitschrijven voor deze les?')">
                            Uitschrijven
                        </button>
                    </form>
                @else
                    <form action="{{ route('lessons.join', $lesson) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success"
                                onclick="return confirm('Weet je zeker dat je je wilt inschrijven voor deze les?')">
                            Inschrijven
                        </button>
                    </form>
                @endif
            @endif
        </div>

        <table class="table table-bordered">
            <tr>
                <th>Datum & Tijd</th>
                <td>{{ $lesson->datetime->format('d-m-Y H:i') }}</td>
            </tr>
            <tr>
                <th>Duur (minuten)</th>
                <td>{{ $lesson->duration }}</td>
            </tr>
            <tr>
                <th>Lesdoel</th>
                <td>{{ $lesson->lesson_goal }}</td>
            </tr>
            <tr>
                <th>Locatie</th>
                <td>{{ $lesson->location }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>{{ ucfirst($lesson->status) }}</td>
            </tr>
            <tr>
                <th>Is Examen</th>
                <td>{{ $lesson->is_exam ? 'Ja' : 'Nee' }}</td>
            </tr>
            <tr>
                <th>Studenten</th>
                <td>
                    @foreach($lesson->students as $student)
                        <span class="badge bg-secondary">{{ $student->first_name }} {{ $student->last_name }}</span>
                    @endforeach
                </td>
            </tr>
            <tr>
                <th>Instructeurs</th>
                <td>
                    @foreach($lesson->instructors as $instructor)
                        <span class="badge bg-info">{{ $instructor->first_name }} {{ $instructor->last_name }}</span>
                    @endforeach
                </td>
            </tr>
            <tr>
                <th>Paarden</th>
                <td>
                    @foreach($lesson->horses as $horse)
                        <span class="badge bg-success">{{ $horse->name }}</span>
                    @endforeach
                </td>
            </tr>
            @if(Auth::user()->role === 'student')
                <tr>
                    <th>Mijn resultaten</th>
                    <td>
                        @php
                            $result = $lesson->results->where('student_id', Auth::id())->first();
                        @endphp
                        @if($result)
                            <div>
                                <strong>Score:</strong>
                                <span class="badge
                                @if($result->score >= 8) bg-success
                                @elseif($result->score >= 6) bg-warning
                                @else bg-danger
                                @endif">
                                {{ $result->score }} / 10
                            </span>
                            </div>
                            <div>
                                <strong>Commentaar:</strong>
                                @if($result->comment)
                                    {{ $result->comment }}
                                @else
                                    <span class="text-muted">Geen commentaar</span>
                                @endif
                            </div>
                        @else
                            <span class="text-muted">Nog geen resultaten beschikbaar</span>
                        @endif
                    </td>
                </tr>
            @endif
        </table>

        @if(now()->greaterThan($lessonEndTime))
            <div class="comment-section">
                <h4>Reacties</h4>

                <form method="POST" action="{{ route('comments.store', $lesson) }}">
                    @csrf
                    <textarea name="content" rows="3" placeholder="Schrijf hier je suggestie..." required></textarea>
                    <button class="btn btn-primary" type="submit">Verzenden</button>
                </form>

                @foreach($lesson->comments as $comment)
                    <div class="comment-box" id="comment-{{ $comment->id }}">
                        <div>
                            <b>{{ $comment->user->first_name }} {{ $comment->user->last_name }}</b>
                            <span>
                            {{ $comment->updated_at->format('Y-m-d H:i') }}
                                @if ($comment->updated_at != $comment->created_at)
                                    (bewerkt)
                                @endif
                        </span>

                            @if ($comment->user_id === Auth::id())
                                <button onclick="enableEdit({{ $comment->id }})" class="edit_button" title="Bewerken">
                                    ✏️
                                </button>
                            @endif

                            @if (Auth::user()->role === 'instructor' || Auth::user()->role === 'owner' || $comment->user_id === Auth::id())
                                <form action="{{ route('comments.destroy', $comment) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="delete_button" title="Verwijderen"
                                            onclick="return confirm('Weet je zeker dat je deze reactie wilt verwijderen?')">
                                        🗑️
                                    </button>
                                </form>
                            @endif
                        </div>

                        <div class="comment-content">
                            <p id="content-{{ $comment->id }}">{{ $comment->content }}</p>

                            <form action="{{ route('comments.update', $comment) }}" method="POST" style="display: none;"
                                  id="form-{{ $comment->id }}">
                                @csrf
                                @method('PUT')
                                <textarea name="content" class="form-control"
                                          rows="3">{{ $comment->content }}</textarea>
                                <button type="submit" class="btn btn-success btn-sm mt-2">Opslaan</button>
                                <button type="button" class="btn btn-secondary btn-sm mt-2"
                                        onclick="cancelEdit({{ $comment->id }})">Annuleren
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <script>
            function enableEdit(id) {
                document.getElementById('content-' + id).style.display = 'none';
                document.getElementById('form-' + id).style.display = 'block';
            }

            function cancelEdit(id) {
                document.getElementById('form-' + id).style.display = 'none';
                document.getElementById('content-' + id).style.display = 'block';
            }
        </script>
    </div>
@endsection

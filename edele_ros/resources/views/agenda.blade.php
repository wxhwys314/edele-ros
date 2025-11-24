@extends('layouts.app')

@section('content')
    @php
        use Carbon\Carbon;

        // Store the current full URL to return after viewing a lesson
        session(['previous_url_before_lessons_show' => url()->full()]);

        $date = request()->query('date', now()->toDateString());
        $agendaStartTime = Carbon::createFromTime(7, 0);
        $mondayOfWeek = Carbon::parse($date)->startOfWeek(Carbon::MONDAY);

        $today = Carbon::now('Europe/Amsterdam')->format('Y-m-d');
    @endphp

    <div class="agenda_content_main">
        <div class="side_nav">
            <ul>
                <li>
                    <a href="/">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="currentColor" class="bi bi-house" viewBox="0 0 16 16">
                            <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293zM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5z"/>
                        </svg>Dashboard
                    </a>
                </li>
            </ul>
        </div>
        <div class="main_agenda">
            <div class="agenda_header"><b>Agenda</b></div>
            <div class="agenda_content">
                @php
                    $now = Carbon::now('Europe/Amsterdam');
                    $start = Carbon::createFromTime(8, 0, 0, 'Europe/Amsterdam');

                    $diffMinutes = $start->diffInMinutes($now, false);
                    $currentTimelineMarginTop = $diffMinutes * (55 / 30) + 90;
                @endphp
                <div class="current_timeline" style="margin-top: {{ $currentTimelineMarginTop }}px;"></div>

                <div class="agenda_filter">
                    <form id="dateForm" method="GET" action="{{ url()->current() }}">
                        <input type="date" name="date" value="{{ $date }}" id="date">
                    </form>
                </div>

                <div class="agenda_days_leads">
                    @for ($i = 0; $i < 7; $i++)
                        <div class="{{ $mondayOfWeek->copy()->addDays($i)->format('Y-m-d') == $today ? 'currentDate' : '' }}"><b>{{ $mondayOfWeek->copy()->addDays($i)->format('D d M') }}</b></div>
                    @endfor
                </div>

                <div class="agenda">
                    <div class="agenda_schedule">
                        @for ($i = 1; $i < 29; $i++)
                            <div>{{ $i }}</div>
                        @endfor
                    </div>
                    <div class="agenda_time">
                        @for ($i = 1; $i < 16; $i++)
                            <div>{{ $agendaStartTime->copy()->addMinutes($i * 60)->format('H:i') }}</div>
                        @endfor
                    </div>
                    <div class="agenda_days">
                        @for ($i = 0; $i < 7; $i++)
                            <div class="lesson_col">
                                @foreach ($lessons as $lesson)
                                    @php
                                        $lessonDatetime = Carbon::parse($lesson->datetime);

                                        $startTime = strtotime('8:00');
                                        $lessonTime = strtotime($lessonDatetime->format('H:i'));
                                        $diffMinutes = ($lessonTime - $startTime) / 60;
                                        $blocks = intval($diffMinutes / 30);

                                        $marginTop = $blocks * 55;
                                        $height = $lesson->duration / 30 * 55 - 1.5; // -1.5 for border bottom
                                    @endphp
                                    @if ($mondayOfWeek->copy()->addDays($i)->format('Y-m-d') == $lessonDatetime->format('Y-m-d'))
                                        <a class="lesson" href="{{ route('lessons.show', $lesson) }}" style="margin-top: {{ $marginTop }}px; height: {{ $height }}px; background-color: {{ $lesson->is_exam ? '#ffcccc' : '#f1e6ff' }}; border-left: 5px solid {{ $lesson->is_exam ? '#ff0000' : '#9b4dff' }}; background-color: {{ $lesson->status == 'canceled' ? '#7676768b' : '#f1e6ff' }};">
                                            <span><b>{{ $lesson->lesson_goal }}</b></span><br>
                                            <span>{{ $lesson->location }}</span>
                                            @if(Auth::check() && Auth::user()->role === 'student')
                                                <br>
                                                @if($lesson->students->contains(Auth::user()->id))
                                                    <span class="badge bg-success" style="margin-left: -2px;">Ingeschreven</span>
                                                @else
                                                    <span class="badge bg-secondary" style="margin-left: -2px;">Niet ingeschreven</span>
                                                @endif
                                            @endif
                                            @if ($lesson->is_exam)
                                                <br><span class="badge bg-danger" style="margin-left: -2px;">Examen</span>
                                            @endif
                                            @if ($lesson->status == 'canceled')
                                                <br><span class="badge bg-dark" style="margin-left: -2px;">Geannuleerd</span>
                                            @endif
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('date').addEventListener('change', function () {
            document.getElementById('dateForm').submit();
        });
    </script>
@endsection

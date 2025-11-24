@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Mijn Resultaten</h1>
    @php
        $results = \App\Models\Result::with('lesson')
            ->where('student_id', auth()->id())
            ->get();
    @endphp

    @if($results->isEmpty())
        <div class="alert alert-info">Je hebt nog geen resultaten.</div>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>Les</th>
                    <th>Doel</th>
                    <th>Score</th>
                    <th>Commentaar</th>
                    <th>Datum</th>
                </tr>
            </thead>
            <tbody>
                @foreach($results as $result)
                    <tr>
                        <td>{{ $result->lesson->id }}</td>
                        <td>{{ $result->lesson->lesson_goal }}</td>
                        <td>{{ $result->score }}</td>
                        <td>{{ $result->comment }}</td>
                        <td>{{ $result->created_at->format('d-m-Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection

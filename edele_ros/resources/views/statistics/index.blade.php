@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Statestieken</h1>
        <hr>

        <h2 class="text-danger">Omzet</h2>

        @if (isset($netRevenue))
            <ul>
                <li><strong>Bruto Omzet:</strong> €{{ number_format($grossRevenue, 2) }}</li>
                <li><strong>Totaal Instructeurskosten:</strong> €{{ number_format($totalInstructorCost, 2) }}</li>
                <li><strong>Netto Omzet:</strong> €{{ number_format($netRevenue, 2) }}</li>
            </ul>
        @else
            <p>Klik de knop om uit terekenen</p>
        @endif

        <hr>

        <h2 class="text-danger">Actieve leerlingen: </h2>
        <ul>
            @foreach($activeStudents as $student)
                <li>Id: {{$student->id}} | Naam: {{$student->first_name}} {{$student->last_name}}</li>
            @endforeach
        </ul>

        <a class="btn btn-primary" href="{{ route('users.index') }}">Gebruikers lijst</a>
        <hr>

        <h2 class="text-danger">Slagings percentage</h2>
        <p>Aantal examens afgenomen: {{$totalExamCount}}</p>
        <p>Aantal geslaagden: {{$passedCount}}</p>
        <p>Slagings percentage: {{$passRate}}%</p>
    </div>

@endsection

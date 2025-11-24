@extends('layouts.app')

@section('content')
    @php
        $roles = ['owner' => 'Managers', 'instructor' => 'Instructeurs', 'student' => 'Studenten'];
    @endphp
    <div class="p-2">
        <h1 class="mb-4">Gebruikers</h1>
        <a href="{{ route('users.create') }}" class="btn btn-primary mb-3">Nieuwe gebruiker</a>
        <hr>
        @foreach ($roles as $roleKey => $roleLabel)
            <h5 onclick="toggleTable(this)" style="cursor: pointer">
                {{ $roleLabel }} <span class="fw-bold">^</span>
            </h5>

            <div class="">
                <table class="table table-striped">
                    <thead>
                    <tr>
                        <th>Role</th>
                        <th>Voornaam</th>
                        <th>Achternaam</th>
                        <th>Email</th>
                        <th>Wachtwoord</th>
                        <th>Telefoonnummer</th>
                        @if ($roleKey == 'instructor')
                            <th>Ziek</th>
                        @endif
                        <th>Acties</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($users->where('role', $roleKey) as $user)
                        <tr>
                            <td>{{ $user->role }}</td>
                            <td>{{ $user->first_name }}</td>
                            <td>{{ $user->last_name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>********</td>
                            <td>{{ $user->phone_number ?? 'Geen' }}</td>


                            @if ($roleKey == 'instructor')
                                @php
                                    $sickLeave = $user->instructorSickLeaves; // could be null
                                    $date = $sickLeave ? \Carbon\Carbon::parse($sickLeave->start_date) : null;
                                @endphp

                                <td>
                                    @if ($date && $date->isToday())
                                        ja
                                    @else
                                        nee
                                    @endif
                                </td>
                            @endif

                            <td>
                                <a href="{{ route('users.edit', $user) }}" class="btn btn-sm">Bewerken</a>
                                @if ($user->role != 'owner')
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Verwijderen</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach
    </div>

    <script>
        function toggleTable(elem) {
            const table = elem.nextElementSibling;
            const arrow = elem.querySelector("span");

            table.classList.toggle("d-none");
            arrow.classList.toggle("rotate");
        }
    </script>
@endsection

@extends('layouts.app')

@section('content')
    <div class="p-2">
        <h1>Nieuwe Gebruiker Toevoegen</h1>
        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-select" required>
                    <option value="student" selected>student</option>
                    <option value="instructor">instructor</option>
                    <option value="owner">owner</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Voornaam</label>
                <input type="text" name="first_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Achternaam</label>
                <input type="text" name="last_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Wachtwoord</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Bevestig Wachtwoord</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Telefoonnummer</label>
                <input type="text" name="phone_number" class="form-control">
            </div>

            <button type="submit" class="btn btn-success">Opslaan</button>
        </form>
    </div>
@endsection

@extends('layouts.app')

@section('content')
<form method="post" action="{{ route('users.update', $user->id) }}">
    @csrf
    @method('PATCH')
    <div class="mb-3">
        <label class="form-label">Role</label>
        <select name="role" class="form-select" required>
            <option value="student" {{ $user->role == 'student' ? 'selected' : '' }}>student</option>
            <option value="instructor" {{ $user->role == 'instructor' ? 'selected' : '' }}>instructor</option>
            <option value="owner" {{ $user->role == 'owner' ? 'selected' : '' }}>owner</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Voornaam</label>
        <input type="text" class="form-control" name="first_name" value="{{$user->first_name}}"/>
    </div>

    <div class="mb-3">
        <label class="form-label">Achternaam</label>
        <input type="text" class="form-control" name="last_name" value="{{$user->last_name}}"/>
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" class="form-control" name="email" value="{{$user->email}}"/>
    </div>

    <div class="mb-3">
        <label class="form-label">Wachtwoord (leeg laten als je het wachtwoord niet wilt wijzigen)</label>
        <input type="password" class="form-control" name="password"/>
    </div>

    <div class="mb-3">
        <label class="form-label">Bevestig Wachtwoord</label>
        <input type="password" name="password_confirmation" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Telefoonnummer</label>
        <input type="text" class="form-control" name="phone_number" value="{{$user->phone_number}}"/>
    </div>

    <button type="submit" class="btn btn-primary">Wijzigen</button>
</form>
@endsection
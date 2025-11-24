@extends('layouts.app')

@section('content')
    <div class="p-2">
        <div>
            <h1>Nieuwe mededeling toevoegen</h1>
        </div>

        <hr>
        <form action="{{ route('announcements.store') }}" method="POST" class="px-5">
            @csrf
            <div class="mb-3">
                <label class="form-label">Titel</label>
                <input class="form-control border-dark" name="title" type="text" maxlength="25" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Mededeling</label>
                <textarea class="form-control border-dark" name="content" required></textarea>
            </div>
            <div class="mb-3">
                <button class="btn btn-primary d-flex align-items-center justify-content-center" type="submit">Maak aan</button>
            </div>
        </form>
    </div>

@endsection

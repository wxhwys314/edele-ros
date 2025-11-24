@extends('layouts.app')

@section('content')
    <div class="p-2">
        <div>
            <h1>Wijzig mededeling</h1>
        </div>

        <hr>
        <form action="{{ route('announcements.update', $announcement->id) }}" method="POST" class="px-5">
            @csrf
            @method('PATCH')
            <div class="mb-3">
                <label class="form-label">Titel</label>
                <input class="form-control border-dark" name="title" type="text" maxlength="25" required value="{{$announcement->title}}">
            </div>
            <div class="mb-3">
                <label class="form-label">Mededeling</label>
                <textarea class="form-control border-dark" name="content" required>{{$announcement->content}}</textarea>
            </div>
            <div class="mb-3">
                <button class="btn btn-primary d-flex align-items-center justify-content-center" type="submit">Wijzig</button>
            </div>
        </form>
    </div>

@endsection

@extends('layouts.app')

@section('content')
    @php
        $isOwner = Auth::check() && Auth::user()->role === 'owner';
    @endphp
    <div class="p-2">
        @if ($isOwner)
            <div class="d-flex align-items-center justify-content-left">
                <a class="btn btn-primary" href="{{ route('announcements.create') }}">Maak mededeling</a>
            </div>
        @endif
        <div class="d-flex align-items-center justify-content-center">
            @if (count($announcements) > 0)
                <div class="d-flex flex-column gap-2">
                    @foreach($announcements as $announcement)
                        @php
                            \Carbon\Carbon::setLocale('nl');

                            $created = new \Carbon\Carbon($announcement->created_at);
                            $now = \Carbon\Carbon::now();
                            $difference = ($created->diff($now)->days < 1) ? 'vandaag gepost' : $created->diffForHumans($now);
                        @endphp

                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-12 col-md-10 col-lg-8">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title text-capitalize">{{ $announcement->title }}</h5>
                                            <p class="card-text">{{ $announcement->content }}</p>
                                            <div class="d-flex justify-content-between">
                                                <p class="mb-0">Bedrijfs leider</p>
                                                <p class="mb-0 text-dark-emphasis">{{ $difference }}</p>
                                            </div>
                                            @if ($isOwner)
                                                <div class="d-flex justify-content-between mt-1">
                                                    <a class="btn btn-primary" href="{{ route('announcements.edit', $announcement->id) }}">Bewerken</a>
                                                    <form action="{{ route('announcements.destroy', $announcement) }}" method="POST"
                                                        onsubmit="return confirm('Weet je zeker dat je dit wilt verwijderen?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger">Verwijder</button>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-dark-emphasis">De eigenaar heeft nog geen mededelingen gemaakt</p>
            @endif
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('content')
    @php
        $isOwner = Auth::check() && Auth::user()->role === 'owner';
    @endphp

    <div class="d-flex align-items-center justify-content-center flex-column overflow-y-hidden">
        <h1>Paarden van Edele-Ros</h1>
        @if ($isOwner)
            <a href="{{ route('horses.create') }}" class="btn btn-primary">Voeg paard toe</a>
            @error('horseDelete')
            <small class="text-danger">{{$message}}</small>
            @enderror
        @endif

        @if (count($horses) > 0)
            <p>Aantal paarden: {{count($horses)}}</p>
            <div class="row justify-content-center">
                @foreach($horses as $horseData)
                    <div class="col-md-3 m-3">
                        <div class="card h-100 shadow-sm rounded">
                            <div class="position-relative">
                                <img src="{{ $horseData->image }}"
                                     alt="{{ $horseData->name }}-horse-img"
                                     class="card-img-top rounded-top"
                                     style="height: 300px; object-fit: cover;">
                                @if ($isOwner)
                                    <a href="{{ route('horses.edit', $horseData->id) }}"
                                       class="btn btn-primary position-absolute"
                                       style="top: 10px; left: 10px;">
                                        Wijzig
                                    </a>

                                    <form action="{{ route('horses.destroy', $horseData) }}" method="POST"
                                          onsubmit="return confirm('Weet je zeker dat je dit wilt verwijderen?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger position-absolute"
                                                style="top: 10px; right: 10px;">
                                            Verwijder
                                        </button>
                                    </form>
                                @endif
                            </div>

                            <div class="card-body text-center">
                                <h5 class="card-title fw-bold">{{ $horseData->name }}</h5>
                                <p><span class="fw-bold">Leeftijd: </span>{{$horseData->age}}</p>
                                <p><span class="fw-bold">Geslacht: </span>{{$horseData->gender}}</p>
                                <p><span class="fw-bold">Temperament: </span>{{$horseData->temperament}}</p>
                                <p><span class="fw-bold">Beschrijving: </span></p>
                                <p>{{$horseData->description}}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-dark-emphasis">Er zijn geen paarden</p>
        @endif
    </div>
@endsection

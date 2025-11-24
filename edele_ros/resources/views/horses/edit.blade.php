@extends('layouts.app')

@section('content')
    <div class="p-2">
        <div>
            <h1>Wijzig paard</h1>
        </div>

        <hr>
        <form action="{{ route('horses.update', $horse->id) }}" enctype="multipart/form-data" method="POST" class="px-5">
            @csrf
            @method('PATCH')
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Naam</label>
                        <input class="form-control border-dark" name="name" value="{{$horse->name}}" type="text" maxlength="50" required>
                        @error('name')
                        <small class="text-danger">{{$message}}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gender</label>
                        <select class="form-select border-dark" name="gender" required>
                            <option disabled>--Geslacht--</option>
                            <option @selected($horse->gender == "hengst") value="hengst">Hengst</option>
                            <option @selected($horse->gender == "ruin") value="ruin">Ruin</option>
                            <option @selected($horse->gender == "merrie") value="merrie">Merrie</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Leeftijd</label>
                        <input class="form-control border-dark" name="age" value="{{$horse->age}}" type="number" min="1" max="50" required>
                    </div>

                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Beschrijving</label>
                        <textarea class="form-control border-dark" name="description" maxlength="255" required>{{$horse->description}}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Temperament</label>
                        <select class="form-select border-dark" name="temperament" required>
                            <option disabled>--Temperament--</option>
                            <option @selected($horse->temperament == "wild") value="wild">Wild</option>
                            <option @selected($horse->temperament == "average") value="average">Normaal</option>
                            <option @selected($horse->temperament == "tame") value="tame">Rustig</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Afbeelding</label>
                        <input class="form-control border-dark" name="image" type="file">
                        <small class="text-danger-emphasis">Optioneel als u de afbeelding niet wilt veranderen</small>
                    </div>
                </div>

                <div class="mb-3">
                    <button class="btn btn-primary d-flex align-items-center justify-content-center" type="submit">
                        Wijzig
                    </button>
                </div>
            </div>
        </form>
    </div>

@endsection

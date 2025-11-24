@extends('layouts.app')

@section('content')
    <div class="p-2">
        <div>
            <h1>Nieuwe paard toevoegen</h1>
        </div>

        <hr>
        <form action="{{ route('horses.store') }}" enctype="multipart/form-data" method="POST" class="px-5">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Naam</label>
                        <input class="form-control border-dark" name="name" type="text" maxlength="50" required>
                        @error('name')
                        <small class="text-danger">{{$message}}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gender</label>
                        <select class="form-select border-dark" name="gender" required>
                            <option selected disabled>--Geslacht--</option>
                            <option value="hengst">Hengst</option>
                            <option value="ruin">Ruin</option>
                            <option value="merrie">Merrie</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Leeftijd</label>
                        <input class="form-control border-dark" name="age" type="number" min="1" max="50" required>
                    </div>

                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Beschrijving</label>
                        <textarea class="form-control border-dark" name="description" maxlength="255" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Temperament</label>
                        <select class="form-select border-dark" name="temperament" required>
                            <option selected disabled>--Temperament--</option>
                            <option value="wild">Wild</option>
                            <option value="average">Normaal</option>
                            <option value="tame">Rustig</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Afbeelding</label>
                        <input class="form-control border-dark" name="image" type="file" required>
                    </div>
                </div>

                <div class="mb-3">
                    <button class="btn btn-primary d-flex align-items-center justify-content-center" type="submit">
                        Maak aan
                    </button>
                </div>
            </div>
        </form>
    </div>

@endsection

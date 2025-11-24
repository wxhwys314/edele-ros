@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Gebruikersdetails</h1>
        <div class="card">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-12">
                        <p><strong>Rol:</strong> {{ ucfirst($user->role) }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Voornaam:</strong> {{ $user->first_name }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Achternaam:</strong> {{ $user->last_name }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>E-mailadres:</strong> {{ $user->email }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Telefoonnummer:</strong> {{ $user->phone_number ?? 'Niet opgegeven' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

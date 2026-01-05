@extends('back.app')

@section('title', 'Dashboard - Ajout Réseaux Sociaux')

@section('dashboard-header')
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title mt-5">
                @if (isset($social))
                    Modifier
                @else
                    Ajouter
                @endif un réseau social
            </h3>
        </div>
    </div>
@endsection

@section('dashboard-content')
    <div class="row">
        <div class="col-lg-12">
            <form action="{{ isset($social) ? route('social.update', $social) : route('social.store') }}" method="POST">
                @csrf
                @if (isset($social))
                    @method('PUT')
                @endif
                <div class="row formtype">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Nom du reseau</label>
                            <input class="form-control" type="text" name="name" value="{{ old('name', $social->name ?? '') }}" />
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Lien</label>
                        <input class="form-control" type="text" name="link" value="{{ old('link', $social->link ?? '') }}" />
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Icon</label>
                        <input class="form-control" type="text" name="icon" value="{{ old('icon', $social->icon ?? '') }}" />
                    </div>
                </div>
        </div>
        <button type="submit" class="btn btn-primary buttonedit1">
            Enregistrer
        </button>
        </form>
    </div>

@endsection

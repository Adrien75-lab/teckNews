@extends('auth.auth-layout')

@section('title', 'Mot de passe oublié')

@section('auth-form')
    <h1>Mot de passe oublié</h1>
    <p class="account-subtitle">Entrez votre adresse e-mail pour recevoir un lien de réinitialisation de mot de passe.</p>
    @if(session('status'))
       <p class="text-success">{{ session('status') }}</p>
    @endif
    <form action="{{ route('password.email') }}" method="POST">
        @csrf
        <div class="form-group">
            <input class="form-control" type="email" name="email" value="{{ old('email') }}" placeholder="Email" required autofocus>
            @error('email')
                <p class="text-red-500 mt-2">{{ $message }}</p>
            @enderror
        </div>
        <div class="form-group">
            <button class="btn btn-primary btn-block" type="submit">Envoyer le lien de réinitialisation</button>
        </div>
    </form>
    <div class="text-center dont-have">Vous avez déjà un compte? <a href="{{ route('login') }}">Se connecter</a></div>
@endsection

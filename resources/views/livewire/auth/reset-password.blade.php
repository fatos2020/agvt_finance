@extends('layouts.auth')

@section('auth-form')
    <form method="POST" action="{{ route('password.reset') }}">
        @csrf
        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}" />

        <div class="mt-4">
            <label class="mb-2 block text-sm font-bold text-gray-700">Addresse Email</label>
            <input
                class="focus:shadow-outline block w-full appearance-none rounded border border-gray-300 bg-gray-200 px-4 py-2 text-gray-700 focus:outline-none"
                type="email" name="email" value="" required autofocus />
            @error('email')
                <p class="mt-2 text-red-500">{{ $message }} </p>
            @enderror
        </div>

        <div class="mt-4">
            <label class="mb-2 block text-sm font-bold text-gray-700">Nouveau Mot passe</label>
            <input
                class="focus:shadow-outline block w-full appearance-none rounded border border-gray-300 bg-gray-200 px-4 py-2 text-gray-700 focus:outline-none"
                type="password" name="password" required autofocus />
            @error('password')
                <p class="mt-2 text-red-500">{{ $message }} </p>
            @enderror
        </div>

        <div class="mt-4">
            <label class="mb-2 block text-sm font-bold text-gray-700">Confirmer votre mot passe</label>
            <input
                class="focus:shadow-outline block w-full appearance-none rounded border border-gray-300 bg-gray-200 px-4 py-2 text-gray-700 focus:outline-none"
                type="password" name="password_confirmation" required autofocus />
            @error('password_confirmation')
                <p class="mt-2 text-red-500">{{ $message }} </p>
            @enderror
        </div>

        <div class="mt-8">
            <button class="w-full rounded bg-gray-700 px-4 py-2 font-bold text-white hover:bg-gray-600">
                Reinitialiser le mot de passe
            </button>
        </div>
    </form>
@endsection

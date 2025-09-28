@extends('components.layouts.app.sidebar')

@section('contents')
    <!-- Page Header -->
    <h1 class="mb-6 text-3xl font-bold">Profil Utilisateur</h1>

    @session('status')
        <span class="w-full justify-center rounded-md bg-green-400 p-3 text-white" id="status-message">{{ session('status') }}
        </span>
    @endsession

    <!-- Profile Section -->
    <div class="rounded-lg bg-white p-6 shadow-lg">
        <!-- Informations Utilisateur -->
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('patch')
            <!-- Photo de Profil -->
            <div class="mb-6 flex flex-col items-center">
                <div class="relative h-32 w-32">
                    <img id="profileImage" src="{{ $user->image ? $user->imageUrl() : 'https://via.placeholder.com/40' }}"
                        alt="Photo de Profil" class="h-full w-full rounded-full object-cover" />
                    <label for="uploadPhoto"
                        class="absolute bottom-0 right-0 cursor-pointer rounded-full bg-blue-600 p-2 text-white">
                        <i class="fas fa-camera"></i>
                    </label>
                    <input type="file" id="uploadPhoto" accept="image/*" class="hidden" onchange="previewPhoto(event)"
                        name="image" />
                </div>
                @error('image')
                    <p class="mt-2 text-red-500">{{ $message }}</p>
                @enderror
            </div>
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div class="mt-4">
                    <label class="mb-2 block text-sm font-bold text-gray-700">Prenom</label>
                    <input
                        class="focus:shadow-outline block w-full appearance-none rounded border border-gray-300 bg-gray-200 px-4 py-2 text-gray-700 focus:outline-none"
                        type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}" />
                    @error('first_name')
                        <p class="mt-2 text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mt-4">
                    <label class="mb-2 block text-sm font-bold text-gray-700">Nom</label>
                    <input
                        class="focus:shadow-outline block w-full appearance-none rounded border border-gray-300 bg-gray-200 px-4 py-2 text-gray-700 focus:outline-none"
                        type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}" />
                    @error('last_name')
                        <p class="mt-2 text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="mt-4">
                <label class="mb-2 block text-sm font-bold text-gray-700">Email</label>
                <input
                    class="focus:shadow-outline block w-full appearance-none rounded border border-gray-300 bg-gray-200 px-4 py-2 text-gray-700 focus:outline-none"
                    type="email" name="email" value="{{ old('email', $user->email) }}" />
                @error('email')
                    <p class="mt-2 text-red-500">{{ $message }}</p>
                @enderror
            </div>
            <!-- Bouton Enregistrer les Modifications -->
            <div class="mt-8 text-right">
                <button type="submit" class="w-full rounded bg-gray-700 px-4 py-2 font-bold text-white hover:bg-gray-600">
                    Enregistrer les Modifications
                </button>
            </div>
        </form>
    </div>
    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        @method('PUT')
        <!-- Modification de Mot de Passe -->
        <div class="mt-6 border-t pt-6">
            <h2 class="mb-4 text-xl font-semibold text-gray-700">
                Modifier le Mot de Passe
            </h2>
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div class="mt-4">
                    <label class="mb-2 block text-sm font-bold text-gray-700">Mot de passe actuel</label>
                    <input
                        class="focus:shadow-outline block w-full appearance-none rounded border border-gray-300 bg-gray-200 px-4 py-2 text-gray-700 focus:outline-none"
                        type="password" name="current_password" />
                    @error('current_password')
                        <p class="mt-2 text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-4">
                    <label class="mb-2 block text-sm font-bold text-gray-700">Nouveau mot de passe</label>
                    <input
                        class="focus:shadow-outline block w-full appearance-none rounded border border-gray-300 bg-gray-200 px-4 py-2 text-gray-700 focus:outline-none"
                        type="password" name="password" />
                    @error('password')
                        <p class="mt-2 text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-4">
                    <label class="mb-2 block text-sm font-bold text-gray-700">Confirmer le nouveau mot de passe</label>
                    <input
                        class="focus:shadow-outline block w-full appearance-none rounded border border-gray-300 bg-gray-200 px-4 py-2 text-gray-700 focus:outline-none"
                        type="password" name="password_confirmation" />
                    @error('password_confirmation')
                        <p class="mt-2 text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Bouton Enregistrer les Modifications -->
        <div class="mt-8 text-right">
            <button type="submit" class="w-full rounded bg-gray-700 px-4 py-2 font-bold text-white hover:bg-gray-600">
                Modifier le mot de passe
            </button>
        </div>
    </form>
    </div>
@endsection

@section('scripts')
    <script>
        function previewPhoto(event) {
            const reader = new FileReader();
            reader.onload = function() {
                const profileImage = document.getElementById("profileImage");
                profileImage.src = reader.result;
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
@endsection

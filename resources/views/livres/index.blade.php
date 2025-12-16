@extends('livres.layout')
@section('title', 'Liste des Livres')
@section('content')
    <h1 class="text-3xl font-bold mb-6 text-center text-blue-800">Liste des Livres</h1>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach ($livres as $livre)
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-xl font-semibold mb-2">{{ $livre->titre }}</h2>
                <p class="text-gray-700 mb-4">Auteur: {{ $livre->auteur }}</p>
                <a href="{{ route('livres.show', $livre->id) }}" class="text-blue-600 hover:underline">Voir
                    Détails</a>
                    <form action="{{ route('livres.destroy', $livre->id) }}" method="post">
                        @csrf
                        @method('delete')
                        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded float-right cursor-pointer">suppremer le produit</a>
                    </form>
            </div>
        @endforeach
    </div>
@endsection

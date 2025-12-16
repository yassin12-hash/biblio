<?php

namespace App\Http\Controllers;

use App\Models\Livre;
use Illuminate\Http\Request;

class LivreController extends Controller
{
    /**
     * Afficher une liste des ressources.
     */
    public function index()
    {
        $livres = Livre::all();
        return view('livres.index', compact('livres'));
    }
    /**
    * Afficher le formulaire permettant de créer une nouvelle ressource.
    */
    public function create()
    {
        return view('livres.create');
    }
    /**
    * Stocker une ressource nouvellement créée dans le stockage.
    */
    public function store(Request $request)
    {
        $request->validate([
        'titre' => 'required|max:255',
        'auteur' => 'required',
        'annee' => 'required|integer',
        'isbn' => 'required|unique:livres,isbn'
        ]);
        Livre::create($request->all());
        return redirect()->route('livres.index') ->with('success', 'Livre ajouté avec succès');
    }
    /**
    * Afficher la ressource spécifiée.
    */
    public function show(Livre $livre)
    {
        return view('livres.show', compact('livre'));
    }
    /**
    * Afficher le formulaire permettant de modifier la ressource spécifiée.
    */
    public function edit(Livre $livre)
    {
        return view('livres.edit', compact('livre'));
    }
    /**
    * Mettre à jour la ressource spécifiée dans le stockage.
    */
    public function update(Request $request, Livre $livre)
    {
        $request->validate([
        'titre' => 'required',
        'auteur' => 'required',
        'annee' => 'required|integer',
        'isbn' => 'required|unique:livres,isbn,' . $livre->id
            ]);

        $livre->update($request->all());

        return redirect()->route('livres.index')
            ->with('success', 'Livre modifié acvec succès');
    }

    /**
     * Supprimer la ressource spécifiée du stockage.
     */
    public function destroy(Livre $livre)
    {
        $livre->delete();
        return redirect()->route('livres.index')
            ->with('success', 'Livre supprimé avec succès');
    }
}

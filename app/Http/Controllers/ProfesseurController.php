<?php

namespace App\Http\Controllers;

use App\Models\Professeur;
use App\Models\Matiere;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Auth\Passwords\PasswordBroker;
use Throwable;

class ProfesseurController extends Controller
{
    public function index()
    {
        $professeurs = Professeur::with('matiere')->get();

        return view('professeurs.index', compact('professeurs'));
    }

    public function create()
    {
        $matieres = Matiere::orderBy('nom')->get();

        return view('professeurs.create', compact('matieres'));
    }

    public function store(Request $request)
    {
        $donnees = $request->validate([
            'prenom' => ['required', 'string', 'max:255'],
            'nom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'telephone' => ['required', 'string', 'max:255'],
            'specialite' => ['required', 'string', 'max:255'],
            'statut' => ['required', 'string', 'max:255'],
            'matiere_id' => ['nullable', 'integer', 'exists:matieres,id'],
        ], [
            'matiere_id.exists' => 'La matière sélectionnée n’existe pas.',
        ]);

        Professeur::create($donnees);

        return redirect()
            ->route('professeurs.index')
            ->with('success', 'Le professeur a été ajouté avec succès.');
    }

    public function show($id)
    {
        $professeur = Professeur::with('matiere')->findOrFail($id);
        $userIdColumnExists = Schema::hasColumn('professeurs', 'user_id');

        return view('professeurs.show', compact('professeur', 'userIdColumnExists'));
    }

    public function storeAccount(Request $request, $id)
    {
        if (! Schema::hasColumn('professeurs', 'user_id')) {
            return back()->with('error', 'La migration du compte professeur doit être appliquée avant cette opération.');
        }

        $professeur = Professeur::findOrFail($id);

        if ($professeur->user) {
            return $this->envoyerLienMotDePasse($professeur->user, 'professeurs.show', $professeur->id);
        }

        $data = $request->validate([
            'email' => 'required|email|max:255|unique:users,email',
        ], [
            'email.required' => 'Veuillez saisir une adresse e-mail.',
            'email.email' => 'Veuillez saisir une adresse e-mail valide.',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
        ]);

        $user = DB::transaction(function () use ($professeur, $data) {
            $user = User::create([
                'name' => $professeur->prenom . ' ' . $professeur->nom,
                'email' => $data['email'],
                'password' => Hash::make(Str::random(64)),
                'role' => 'professeur',
            ]);

            $professeur->user()->associate($user);
            $professeur->save();

            return $user;
        });

        return $this->envoyerLienMotDePasse($user, 'professeurs.show', $professeur->id);
    }

    private function envoyerLienMotDePasse(User $user, $route, $professeurId)
    {
        try {
            $status = Password::sendResetLink(['email' => $user->email]);
        } catch (Throwable $exception) {
            return redirect()->route($route, $professeurId)->with('error', 'Le compte existe, mais l’e-mail n’a pas pu être envoyé. Vous pouvez réessayer.');
        }

        if ($status === PasswordBroker::RESET_LINK_SENT) {
            return redirect()->route($route, $professeurId)->with('success', 'Un lien temporaire pour choisir le mot de passe a été envoyé par e-mail.');
        }

        return redirect()->route($route, $professeurId)->with('error', 'Le compte existe, mais le lien n’a pas été envoyé. Vous pouvez réessayer.');
    }

    public function edit($id)
    {
        $professeur = Professeur::findOrFail($id);
        $matieres = Matiere::orderBy('nom')->get();

        return view('professeurs.edit', compact('professeur', 'matieres'));
    }

    public function update(Request $request, $id)
    {
        $professeur = Professeur::findOrFail($id);

        $donnees = $request->validate([
            'prenom' => ['required', 'string', 'max:255'],
            'nom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'telephone' => ['required', 'string', 'max:255'],
            'specialite' => ['required', 'string', 'max:255'],
            'statut' => ['required', 'string', 'max:255'],
            'matiere_id' => ['nullable', 'integer', 'exists:matieres,id'],
        ], [
            'matiere_id.exists' => 'La matière sélectionnée n’existe pas.',
        ]);

        $professeur->update($donnees);

        return redirect()
            ->route('professeurs.index')
            ->with('success', 'Les informations du professeur ont été modifiées.');
    }

    public function destroy($id)
    {
        $professeur = Professeur::findOrFail($id);
        $professeur->delete();

        return redirect()
            ->route('professeurs.index')
            ->with('success', 'Le professeur a été supprimé.');
    }
}

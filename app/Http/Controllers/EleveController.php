<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Eleve;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Auth\Passwords\PasswordBroker;
use Throwable;

class EleveController extends Controller
{
    public function index()
    {
        $eleves = Eleve::with('classe')->get();

        return view('admin.eleves.index', compact('eleves'));
    }

    public function create()
    {
        $classes = Classe::orderBy('nom')->get();

        return view('admin.eleves.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'nullable|string|max:255',
            'genre' => 'required|string|max:255',
            'nationalite' => 'nullable|string|max:255',
            'photo' => 'nullable|image|max:2048',
            'classe_id' => 'nullable|exists:classes,id',
            'annee_scolaire' => 'required|string|max:255',
            'date_inscription' => 'required|date',
            'email' => 'nullable|email|max:255',
            'telephone' => 'nullable|string|max:255',
            'nom_responsable' => 'nullable|string|max:255',
            'lien_parente' => 'nullable|string|max:255',
            'telephone_responsable' => 'nullable|string|max:255',
        ]);

        $data['classe_id'] = $data['classe_id'] ?: null;

        $numeroActuel = Eleve::query()
            ->pluck('identifiant')
            ->map(function ($identifiant) {
                return preg_match('/^ELV-(\d+)$/', $identifiant, $correspondance)
                    ? (int) $correspondance[1]
                    : 0;
            })
            ->max() ?? 0;

        $numero = $numeroActuel + 1;

        do {
            $identifiant = sprintf('ELV-%04d', $numero);
            $numero++;
        } while (Eleve::where('identifiant', $identifiant)->exists());

        $data['identifiant'] = $identifiant;
        $data['statut'] = 'Actif';

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('eleves', 'public');
        } else {
            unset($data['photo']);
        }

        Eleve::create($data);

        return redirect()->route('admin.eleves.index')->with('success', 'Élève ajouté avec succès.');
    }

    public function show($id)
    {
        $eleve = Eleve::with('classe')->findOrFail($id);
        $userIdColumnExists = Schema::hasColumn('eleves', 'user_id');

        return view('admin.eleves.show', compact('eleve', 'userIdColumnExists'));
    }

    public function edit($id)
    {
        $eleve = Eleve::findOrFail($id);
        $classes = Classe::orderBy('nom')->get();

        return view('admin.eleves.edit', compact('eleve', 'classes'));
    }

    public function update(Request $request, $id)
    {
        $eleve = Eleve::findOrFail($id);

        $data = $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'nullable|string|max:255',
            'genre' => 'required|string|max:255',
            'nationalite' => 'nullable|string|max:255',
            'photo' => 'nullable|image|max:2048',
            'classe_id' => 'nullable|exists:classes,id',
            'annee_scolaire' => 'required|string|max:255',
            'date_inscription' => 'required|date',
            'email' => 'nullable|email|max:255',
            'telephone' => 'nullable|string|max:255',
            'nom_responsable' => 'nullable|string|max:255',
            'lien_parente' => 'nullable|string|max:255',
            'telephone_responsable' => 'nullable|string|max:255',
        ]);

        $data['classe_id'] = $data['classe_id'] ?: null;

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('eleves', 'public');
        } else {
            unset($data['photo']);
        }

        $eleve->update($data);

        return redirect()->route('admin.eleves.index')->with('success', 'Élève modifié avec succès.');
    }

    public function storeAccount(Request $request, $id)
    {
        if (! Schema::hasColumn('eleves', 'user_id')) {
            return back()->with('error', 'La migration du compte élève doit être appliquée avant cette opération.');
        }

        $eleve = Eleve::findOrFail($id);

        if ($eleve->user) {
            return $this->envoyerLienMotDePasse($eleve->user, 'admin.eleves.show', $eleve->id);
        }

        $data = $request->validate([
            'email' => 'required|email|max:255|unique:users,email',
        ], [
            'email.required' => 'Veuillez saisir une adresse e-mail.',
            'email.email' => 'Veuillez saisir une adresse e-mail valide.',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
        ]);

        $user = DB::transaction(function () use ($eleve, $data) {
            $user = User::create([
                'name' => $eleve->prenom . ' ' . $eleve->nom,
                'email' => $data['email'],
                'password' => Hash::make(Str::random(64)),
                'role' => 'eleve',
            ]);

            $eleve->user()->associate($user);
            $eleve->save();

            return $user;
        });

        return $this->envoyerLienMotDePasse($user, 'admin.eleves.show', $eleve->id);
    }

    private function envoyerLienMotDePasse(User $user, $route, $eleveId)
    {
        try {
            $status = Password::sendResetLink(['email' => $user->email]);
        } catch (Throwable $exception) {
            return redirect()->route($route, $eleveId)->with('error', 'Le compte existe, mais l’e-mail n’a pas pu être envoyé. Vous pouvez réessayer.');
        }

        if ($status === PasswordBroker::RESET_LINK_SENT) {
            return redirect()->route($route, $eleveId)->with('success', 'Un lien temporaire pour choisir le mot de passe a été envoyé par e-mail.');
        }

        return redirect()->route($route, $eleveId)->with('error', 'Le compte existe, mais le lien n’a pas été envoyé. Vous pouvez réessayer.');
    }

    public function destroy($id)
    {
        $eleve = Eleve::findOrFail($id);
        $eleve->delete();

        return redirect()->route('admin.eleves.index')->with('success', 'Élève supprimé avec succès.');
    }
}








<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ContactMessageController extends Controller
{
    public function store(Request $request)
    {
        if ($request->filled('site_web')) {
            return redirect(url('/#contact'))
                ->with('success', 'Votre message a bien été envoyé. Nous vous répondrons dans les meilleurs délais.');
        }

        $validateur = Validator::make($request->all(), [
            'nom_complet' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'sujet' => ['required', 'string', 'min:3', 'max:255'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ], [
            'nom_complet.required' => 'Veuillez saisir votre nom complet.',
            'nom_complet.min' => 'Le nom complet doit contenir au moins 2 caractères.',
            'nom_complet.max' => 'Le nom complet ne peut pas dépasser 255 caractères.',
            'email.required' => 'Veuillez saisir votre adresse e-mail.',
            'email.email' => 'Veuillez saisir une adresse e-mail valide.',
            'email.max' => 'L’adresse e-mail ne peut pas dépasser 255 caractères.',
            'sujet.required' => 'Veuillez indiquer le sujet de votre message.',
            'sujet.min' => 'Le sujet doit contenir au moins 3 caractères.',
            'sujet.max' => 'Le sujet ne peut pas dépasser 255 caractères.',
            'message.required' => 'Veuillez saisir votre message.',
            'message.min' => 'Votre message doit contenir au moins 10 caractères.',
            'message.max' => 'Votre message ne peut pas dépasser 5 000 caractères.',
        ]);

        if ($validateur->fails()) {
            return redirect(url('/#contact'))
                ->withErrors($validateur)
                ->withInput($request->only('nom_complet', 'email', 'sujet', 'message'));
        }

        $donnees = $validateur->validated();
        $donnees['email'] = Str::lower($donnees['email']);
        $donnees['statut'] = ContactMessage::STATUT_NOUVEAU;

        ContactMessage::create($donnees);

        return redirect(url('/#contact'))
            ->with('success', 'Votre message a bien été envoyé. Nous vous répondrons dans les meilleurs délais.');
    }
}

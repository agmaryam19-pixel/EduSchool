<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class AdminContactMessageController extends Controller
{
    public function index()
    {
        $messages = ContactMessage::latest()->paginate(15);

        return view('admin.messages.index', compact('messages'));
    }

    public function show($id)
{
    $contactMessage = ContactMessage::findOrFail($id);

    $statuts = ContactMessage::STATUTS;

    $emailReplyUrl = 'mailto:' . $contactMessage->email
        . '?subject=' . rawurlencode('Re: ' . $contactMessage->sujet);

    $whatsappUrl = null;

    return view('admin.messages.show', compact(
        'contactMessage',
        'statuts',
        'emailReplyUrl',
        'whatsappUrl'
    ));
}

    public function updateStatut(Request $request, $id)
    {
        $contactMessage = ContactMessage::findOrFail($id);

        $donnees = $request->validate([
            'statut' => ['required', 'string', 'in:' . implode(',', ContactMessage::STATUTS)],
        ], [
            'statut.required' => 'Veuillez sélectionner un statut.',
            'statut.in' => 'Le statut sélectionné n’est pas valide.',
        ]);

        $contactMessage->update($donnees);

        return redirect()->route('admin.messages.show', $contactMessage->id)
            ->with('success', 'Le statut du message a été mis à jour avec succès.');
    }
}

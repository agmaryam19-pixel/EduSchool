<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $utilisateur = $request->user();
        $notifications = Schema::hasTable('notifications')
            ? $utilisateur->notifications()->latest()->get()
            : collect();

        return view('notifications.index', compact('utilisateur', 'notifications'));
    }

    public function markAsRead(Request $request, $id)
    {
        if (! Schema::hasTable('notifications')) {
            return redirect()->route('notifications.index')
                ->with('error', 'La table des notifications n’est pas encore disponible.');
        }

        $notification = $request->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return back()->with('success', 'La notification a été marquée comme lue.');
    }
}

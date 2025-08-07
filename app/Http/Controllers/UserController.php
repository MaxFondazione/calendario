<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Mostra tutti gli utenti (solo per admin)
    public function index()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
    }

    // Toggle del ruolo amministratore (attiva o disattiva)
    public function toggleAdmin(User $user)
    {
        // Evita che un admin si tolga da solo il ruolo (opzionale)
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Non puoi modificare il tuo ruolo amministratore.');
        }

        $user->is_admin = !$user->is_admin; // toggla il valore booleano
        $user->save();

        $message = $user->is_admin 
            ? 'Utente promosso ad amministratore.' 
            : 'Nomina amministratore rimossa.';

        return back()->with('success', $message);
    }

    // Elimina account in dashboard
    public function destroy(User $user)
{
    // Impedisci a un admin di eliminare sé stesso
    if ($user->id === auth()->id()) {
        return back()->with('error', 'Non puoi eliminare il tuo stesso account.');
    }

    $user->delete();

    return back()->with('success', 'Utente eliminato con successo.');
}
}
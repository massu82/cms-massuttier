<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactConfirmation;
use App\Mail\ContactNotification;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email',
            'empresa' => 'nullable|string|max:255',
            'mensaje' => 'required|string|max:2000',
        ]);

        // ✉️ Enviar confirmación al usuario
        Mail::to($validated['email'])->send(new ContactConfirmation($validated));

        // 📩 Notificar al administrador (tu correo)
        Mail::to(env('MAIL_FROM_ADDRESS'))->send(new ContactNotification($validated));

        return back()->with('success', 'Tu mensaje fue enviado con éxito. Revisa tu correo para confirmar.');
    }
}

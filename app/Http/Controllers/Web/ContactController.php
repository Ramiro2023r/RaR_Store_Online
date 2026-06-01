<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\ContactRequest;
use App\Mail\ContactFormMail;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('web.contact.index');
    }

    public function send(ContactRequest $request)
    {
        $adminEmail = config('negocio.email');

        if ($adminEmail && filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
            Mail::to($adminEmail)->send(new ContactFormMail(
                $request->name,
                $request->phone,
                $request->email,
                $request->message,
            ));
        }

        return redirect()->route('contact.index')
            ->with('success', 'Mensaje enviado correctamente. Te responderemos pronto.');
    }
}

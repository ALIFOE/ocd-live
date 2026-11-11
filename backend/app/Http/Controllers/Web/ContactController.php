<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Notifications\ContactMessageReceived;
use App\Services\Booking\BookingNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('pages.contact');
    }

    public function store(Request $request, BookingNotifier $notifier): RedirectResponse
    {
        // Champ piège invisible : les robots le remplissent, les humains non.
        if (filled($request->input('website'))) {
            return back()->with('status', 'Merci, votre message a bien été envoyé.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'required_without:phone', 'email', 'max:190'],
            'phone' => ['nullable', 'required_without:email', 'string', 'max:32'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ], [], [
            'name' => 'nom', 'phone' => 'téléphone', 'subject' => 'sujet', 'message' => 'message',
        ]);

        $message = ContactMessage::create($data);
        $notifier->toStaff(new ContactMessageReceived($message));

        return back()->with('status', 'Merci '.$data['name'].', votre message a bien été envoyé. Nous vous répondons très vite.');
    }
}

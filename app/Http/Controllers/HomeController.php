<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the homepage.
     */
    public function index(): \Illuminate\View\View
    {
        return view('pages.home');
    }

    /**
     * Display the About Us page.
     */
    public function about(): \Illuminate\View\View
    {
        return view('pages.about');
    }

    /**
     * Display the Contact page.
     */
    public function contact(): \Illuminate\View\View
    {
        return view('pages.contact');
    }

    /**
     * Handle contact form submission.
     */
    public function sendContact(Request $request): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'email'   => ['required', 'email', 'max:150'],
            'phone'   => ['nullable', 'string', 'max:20'],
            'subject' => ['nullable', 'string', 'max:100'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        // TODO: Store to DB or send email notification
        // \App\Models\ContactMessage::create($validated);
        // Mail::to('info@yavasta.co.id')->send(new ContactMail($validated));

        return redirect()
            ->route('contact')
            ->with('success', 'Terima kasih! Pesan Anda telah kami terima. Tim kami akan menghubungi Anda segera.');
    }
}

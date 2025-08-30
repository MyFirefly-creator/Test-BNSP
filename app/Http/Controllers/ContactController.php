<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil semua data kontak terbaru
        $contacts = Contact::orderBy('created_at', 'desc')->get();

        // Mengirim ke view manage-reply
        return view('admin.manage-reply.manage-reply', compact('contacts'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        Contact::create($validated);

        return redirect()->back()->with('success', 'Pesan berhasil dikirim!');
    }

    /**
     * Send reply to contact via Gmail SMTP.
     */
    public function reply(Request $request, $id)
    {
        // Validasi form reply
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Ambil data contact
        $contact = Contact::findOrFail($id);

        // Kirim email balasan
        Mail::raw($request->message, function ($mail) use ($contact, $request) {
            $mail->to($contact->email)
                ->subject($request->subject);
        });

        return redirect()->back()->with('success', 'Balasan berhasil dikirim ke ' . $contact->email);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->back()->with('success', 'Pesan berhasil dihapus.');
    }
}

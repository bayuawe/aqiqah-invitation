<?php

namespace App\Http\Controllers;

use App\Http\Requests\RsvpRequest;
use App\Models\Gift;
use App\Models\Invitation;
use App\Models\Rsvp;

class InvitationController extends Controller
{
    public function index()
    {
        $invitation = Invitation::latest()->first();

        return view('index', compact('invitation'));
    }

    public function show($id)
    {
        $invitation = Invitation::findOrFail($id);
        $gift = Gift::all();

        // Ambil semua RSVP, urut terbaru
        $rsvps = \App\Models\Rsvp::orderBy('created_at', 'desc')->get();

        return view('invitation.show', [
            'invitation' => $invitation,
            'coverImage' => $invitation->getFirstMediaUrl('cover', 'large'),
            'galleryImages' => $invitation->getMedia('gallery')->map(fn ($media) => [
                'thumbnail' => $media->getUrl('thumbnail'),
                'full' => $media->getUrl('medium'),
            ]),
            'song' => $invitation->getFirstMediaUrl('song'),
            'rsvps' => $rsvps,
            'gifts' => $gift,
        ]);
    }

    public function store(RsvpRequest $request)
    {
        Rsvp::create($request->validated());

        return redirect()->back()->with('success', 'Terima kasih, RSVP kamu berhasil dikirim.');
    }

    public function create()
    {
        return view('invitation.create');
    }
}

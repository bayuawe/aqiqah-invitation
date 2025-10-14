<?php

namespace App\Http\Controllers;

use App\Http\Requests\RsvpRequest;
use App\Models\Gift;
use App\Models\Invitation;
use App\Models\Rsvp;

class InvitationController extends Controller
{
    public function index($guestName = null)
    {
        $invitation = Invitation::latest()->first();
        $guestName = str_replace('-', ' ', $guestName); // Convert URL format back to readable name

        return view('index', compact('invitation', 'guestName'));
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
            'galleryImages' => $invitation->getMedia('gallery')->map(fn($media) => [
                'thumbnail' => $media->getUrl('thumbnail'),
                'full' => $media->getUrl('medium'),
            ]),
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

    public function event($id)
    {
        $invitation = Invitation::findOrFail($id);

        return view('invitation.event', compact('invitation'));
    }

    public function rsvp($id)
    {
        $invitation = Invitation::findOrFail($id);
        $rsvps = Rsvp::orderBy('created_at', 'desc')->get();
        return view('invitation.rsvp', compact('invitation', 'rsvps'));
    }

    public function map($id)
    {
        $invitation = Invitation::findOrFail($id);
        return view('invitation.map', compact('invitation'));
    }

    public function gift($id)
    {
        $invitation = Invitation::findOrFail($id);
        $gifts = Gift::all();
        return view('invitation.gift', compact('invitation', 'gifts'));
    }

    public function thank($id)
    {
        $invitation = Invitation::findOrFail($id);
        return view('invitation.thank', compact('invitation'));
    }
}

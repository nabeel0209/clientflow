<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Customer;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function store(Request $request, Customer $customer)
    {
        $request->validate([
            'body' => 'required|string',
        ]);

        $customer->activities()->create([
            'body' => $request->body,
            'user_id' => auth()->id(),
        ]);

        return back()->with('success', 'Note added.');
    }

    public function destroy(Note $note)
    {
        $note->delete();
        return back()->with('success', 'Note deleted.');
    }
}
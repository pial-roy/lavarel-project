<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Entry;

class EntryController extends Controller
{
    public function index() {
        $entries = Entry::latest()->get();
        return view('entries.index', compact('entries'));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:entries,email'
        ]);

        Entry::create($validated);
        return redirect()->route('entries.index')->with('success', 'Entry added successfully!');
    }
}

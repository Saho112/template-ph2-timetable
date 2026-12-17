<?php

namespace App\Http\Controllers;

use App\Models\TimetableEntry;
use Illuminate\Http\Request;

class TimetableEntryController extends Controller
{
    public function index()
    {
        $entries = TimetableEntry::orderBy('day')
            ->orderBy('period')
            ->get();

        return view('entries.index', [
            'entries' => $entries,
        ]);
    }

    public function create()
    {
        return view('entries.create');
    }

    public function store(Request $request)
    {
        $entry = new TimetableEntry();
        $entry->day = $request->day;
        $entry->period = $request->period;
        $entry->title = $request->title;
        $entry->room = $request->room;
        $entry->save();

        return redirect('/entries');
    }
}
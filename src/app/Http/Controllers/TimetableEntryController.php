<?php

namespace App\Http\Controllers;

use App\Models\TimetableEntry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TimetableEntryController extends Controller
{
    public function index(): View
    {
        $entries = TimetableEntry::query()
            ->orderBy('day')
            ->orderBy('period')
            ->get();

        return view('entries.index', [
            'entries' => $entries,
        ]);
    }

    public function create(): View
    {
        return view('entries.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'day' => ['required', 'integer', 'between:1,5'],
            'period' => [
                'required',
                'integer',
                'between:1,6',
                Rule::unique('timetable_entries')->where('day', $request->input('day')),
            ],
            'title' => ['required', 'string', 'max:255'],
            'room' => ['nullable', 'string', 'max:255'],
        ]);

        TimetableEntry::create($validated);

        return redirect('/entries');
    }
}

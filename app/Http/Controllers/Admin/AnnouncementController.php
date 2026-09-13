<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = Announcement::orderByDesc('starts_at')->get();

        return view('admin.announcements.index', compact('announcements'));
    }

    public function create(): View
    {
        return view('admin.announcements.form', ['announcement' => new Announcement]);
    }

    public function store(Request $request): RedirectResponse
    {
        Announcement::create($this->validated($request));

        return redirect()->route('admin.announcements.index')->with('status', 'Anunț adăugat.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.form', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $announcement->update($this->validated($request));

        return redirect()->route('admin.announcements.index')->with('status', 'Anunț actualizat.');
    }

    /**
     * Dezactivare rapidă: mută data de sfârșit la momentul curent, fără să șteargă anunțul.
     * Rămâne vizibil în istoric, marcat automat ca „expirat".
     */
    public function endNow(Announcement $announcement): RedirectResponse
    {
        if ($announcement->ends_at === null || $announcement->ends_at->isFuture()) {
            $announcement->update(['ends_at' => now()]);
        }

        return redirect()->route('admin.announcements.index')->with('status', 'Anunț dezactivat (rămâne în istoric).');
    }

    /**
     * Ștergere definitivă - intenționat separată de dezactivare, pentru cazuri de greșeală reală.
     * Dezactivarea (endNow) e calea recomandată dacă vrei să păstrezi istoricul.
     */
    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return redirect()->route('admin.announcements.index')->with('status', 'Anunț șters definitiv.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['nullable', 'string', 'max:1000'],
            'type' => ['required', 'in:info,atentie,urgent'],
            'link_url' => ['nullable', 'url', 'max:255'],
            'link_text' => ['nullable', 'string', 'max:50'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
        ]);

        return $data;
    }
}

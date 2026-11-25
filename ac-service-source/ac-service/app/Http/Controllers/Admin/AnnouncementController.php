<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** CRUD pengumuman oleh admin. */
class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::with('author')->latest()->paginate(10);

        return view('admin.announcements.index', compact('announcements'));
    }

    public function create()
    {
        return view('admin.announcements.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        Announcement::create($data + ['user_id' => auth()->id()]);

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman ditambahkan.');
    }

    public function edit(Announcement $pengumuman)
    {
        return view('admin.announcements.edit', ['announcement' => $pengumuman]);
    }

    public function update(Request $request, Announcement $pengumuman): RedirectResponse
    {
        $pengumuman->update($this->validated($request));

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman diubah.');
    }

    public function destroy(Announcement $pengumuman): RedirectResponse
    {
        $pengumuman->delete();

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'content' => ['required', 'string', 'max:2000'],
        ]);
    }
}

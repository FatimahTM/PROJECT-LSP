<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('pengumuman', 'public');
        }

        Announcement::create($data + ['user_id' => auth()->id()]);

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman ditambahkan.');
    }

    public function edit(Announcement $pengumuman)
    {
        return view('admin.announcements.edit', ['announcement' => $pengumuman]);
    }

    public function update(Request $request, Announcement $pengumuman): RedirectResponse
    {
        $data = $this->validated($request);
        $oldImage = $pengumuman->image;

        if ($request->hasFile('image')) {
            // Ganti gambar lama dengan yang baru
            $data['image'] = $request->file('image')->store('pengumuman', 'public');
        } elseif ($request->boolean('remove_image')) {
            $data['image'] = null;
        }

        $pengumuman->update($data);

        if ($oldImage && $oldImage !== $pengumuman->image) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman diubah.');
    }

    public function destroy(Announcement $pengumuman): RedirectResponse
    {
        if ($pengumuman->image) {
            Storage::disk('public')->delete($pengumuman->image);
        }

        $pengumuman->delete();

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'content' => ['required', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Gambar harus berformat JPG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }
}

<?php

namespace App\Http\Controllers\Community;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CommunityGalleryController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $community = $user->community()->firstOrFail();
        $documentations = $community->documentations()->with('activity')->latest()->paginate(18);
        $activities = $community->activities()->orderBy('judul')->get(['id', 'judul']);

        return view('community.gallery.index', compact('user', 'community', 'documentations', 'activities'));
    }

    public function store(Request $request): RedirectResponse
    {
        $community = $request->user()->community()->firstOrFail();
        $data = $request->validate([
            'file_dokumentasi' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'keterangan' => ['nullable', 'string', 'max:2000'],
            'activity_id' => ['nullable', 'integer', 'exists:activities,id'],
        ]);

        if (! empty($data['activity_id'])) {
            $community->activities()->findOrFail($data['activity_id']);
        }

        $path = $request->file('file_dokumentasi')->store('galleries', 'public');
        $community->documentations()->create([
            'activity_id' => $data['activity_id'] ?? null,
            'file_dokumentasi' => $path,
            'keterangan' => $data['keterangan'] ?? null,
        ]);

        return redirect()->route('community.gallery.index')->with('success', 'Foto berhasil ditambahkan ke galeri komunitas.');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $community = $request->user()->community()->firstOrFail();
        $documentation = $community->documentations()->findOrFail($id);

        Storage::disk('public')->delete($documentation->file_dokumentasi);
        $documentation->delete();

        return redirect()->route('community.gallery.index')->with('success', 'Foto berhasil dihapus dari galeri komunitas.');
    }
}

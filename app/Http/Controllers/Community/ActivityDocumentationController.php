<?php

namespace App\Http\Controllers\Community;

use App\Http\Controllers\Controller;
use App\Models\ActivityDocumentation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ActivityDocumentationController extends Controller
{
    public function index(Request $request, int $activityId): View
    {
        $community = $request->user()->community()->firstOrFail();
        $activity = $community->activities()->findOrFail($activityId);
        $documentations = $activity->documentations()->latest()->paginate(12);
        $user = $request->user();

        return view('community.activities.documentations', compact('activity', 'documentations', 'user'));
    }

    public function store(Request $request, int $activityId): RedirectResponse
    {
        $community = $request->user()->community()->firstOrFail();
        $activity = $community->activities()->findOrFail($activityId);
        $data = $request->validate([
            'file_dokumentasi' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);
        $path = $request->file('file_dokumentasi')->store('galleries', 'public');

        $activity->documentations()->create([
            'community_id' => $community->id,
            'file_dokumentasi' => $path,
            'keterangan' => $data['keterangan'] ?? null,
        ]);

        return redirect()->route('community.activities.documentations.index', $activity)
            ->with('success', 'Foto dokumentasi berhasil ditambahkan ke galeri.');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $community = $request->user()->community()->firstOrFail();
        $documentation = ActivityDocumentation::query()
            ->where('community_id', $community->id)
            ->findOrFail($id);
        $activityId = $documentation->activity_id;

        Storage::disk('public')->delete($documentation->file_dokumentasi);
        $documentation->delete();

        return redirect()->route('community.activities.documentations.index', $activityId)
            ->with('success', 'Foto dokumentasi dihapus dari galeri.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $community = $request->user()->community()->firstOrFail();
        $documentation = $community->documentations()->findOrFail($id);
        $data = $request->validate([
            'file_dokumentasi' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($request->hasFile('file_dokumentasi')) {
            $newPath = $request->file('file_dokumentasi')->store('galleries', 'public');
            Storage::disk('public')->delete($documentation->file_dokumentasi);
            $documentation->file_dokumentasi = $newPath;
        }

        $documentation->keterangan = $data['keterangan'] ?? null;
        $documentation->save();

        return redirect()->route('community.activities.documentations.index', $documentation->activity_id)
            ->with('success', 'Dokumentasi aktivitas berhasil diperbarui.');
    }
}

<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessPublicationModeration;
use App\Models\Category;
use App\Models\Publication;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PublicationController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user         = Auth::user();
        $publications = $user->providerProfile
                            ->publications()
                            ->with('category')
                            ->latest()
                            ->paginate(12);

        return view('provider.publications.index', compact('publications'));
    }

    public function create()
    {
        /** @var \App\Models\User $user */
        $user       = Auth::user();
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        $services   = $user->providerProfile->services()->where('is_active', true)->get();

        return view('provider.publications.create', compact('categories', 'services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'caption'     => ['nullable', 'string', 'max:2000'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'service_id'  => ['nullable', 'exists:services,id'],
            'media_type'  => ['required', 'in:image,video,carousel'],
            'media.*'     => ['required', 'file', 'max:10240'],
        ]);

        /** @var \App\Models\User $user */
        $user    = Auth::user();
        $profile = $user->providerProfile;

        $mediaFiles = [];
        if ($request->hasFile('media')) {
            foreach ($request->file('media') as $file) {
                $mediaFiles[] = $file->store('publications', 'public');
            }
        }

        $publication = Publication::create([
            'provider_profile_id' => $profile->id,
            'category_id'         => $request->category_id,
            'service_id'          => $request->service_id,
            'caption'             => $request->caption,
            'media'               => $mediaFiles,
            'media_type'          => $request->media_type,
            'status'              => 'pending',
            'ai_moderated'        => false,
        ]);

        // Lancer modération IA (sync en dev)
        ProcessPublicationModeration::dispatch($publication);

        return redirect()->route('provider.publications.index')
            ->with('success', '📸 Publication submitted!');
    }

    public function show(Publication $publication)
    {
        $this->authorizePublication($publication);
        return view('provider.publications.show', compact('publication'));
    }

    public function edit(Publication $publication)
    {
        $this->authorizePublication($publication);

        /** @var \App\Models\User $user */
        $user       = Auth::user();
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        $services   = $user->providerProfile->services()->where('is_active', true)->get();

        return view('provider.publications.edit', compact('publication', 'categories', 'services'));
    }

    public function update(Request $request, Publication $publication)
    {
        $this->authorizePublication($publication);

        $request->validate([
            'caption'     => ['nullable', 'string', 'max:2000'],
            'category_id' => ['nullable', 'exists:categories,id'],
        ]);

        $publication->update([
            'caption'      => $request->caption,
            'category_id'  => $request->category_id,
            'status'       => 'pending',
            'ai_moderated' => false,
        ]);

        ProcessPublicationModeration::dispatch($publication);

        return redirect()->route('provider.publications.show', $publication)
            ->with('success', 'Publication updated and resubmitted for review!');
    }

    public function destroy(Publication $publication)
    {
        $this->authorizePublication($publication);

        if ($publication->media) {
            foreach ($publication->media as $file) {
                Storage::disk('public')->delete($file);
            }
        }

        $publication->delete();

        return redirect()->route('provider.publications.index')
            ->with('success', 'Publication deleted.');
    }

    private function authorizePublication(Publication $publication): void
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($publication->provider_profile_id !== $user->providerProfile->id) {
            abort(403);
        }
    }
}
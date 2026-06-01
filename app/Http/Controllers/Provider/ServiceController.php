<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Http\Requests\Provider\StoreServiceRequest;
use App\Http\Requests\Provider\UpdateServiceRequest;
use App\Models\Category;
use App\Models\Service;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user     = Auth::user();
        $services = $user->providerProfile
                        ->services()
                        ->with('category')
                        ->latest()
                        ->paginate(10);

        return view('provider.services.index', compact('services'));
    }

   public function create()
{
    $categories = \App\Models\Category::where('is_active', true)
                    ->orderBy('sort_order')
                    ->get();

    return view('provider.services.create', compact('categories'));
}

    public function store(StoreServiceRequest $request)
    {
        /** @var \App\Models\User $user */
        $user    = Auth::user();
        $profile = $user->providerProfile;

        // Handle gallery uploads
        $gallery = [];
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $image) {
                $gallery[] = $image->store('services/gallery', 'public');
            }
        }

        // Handle tags
        $tags = $request->tags
            ? array_map('trim', explode(',', $request->tags))
            : [];

        $service = Service::create([
            'provider_profile_id' => $profile->id,
            'category_id'         => $request->category_id,
            'title'               => $request->title,
            'description'         => $request->description,
            'price'               => $request->price,
            'pricing_type'        => $request->pricing_type,
            'duration_hours'      => $request->duration_hours,
            'max_guests'          => $request->max_guests,
            'cancellation_policy' => $request->cancellation_policy,
            'gallery'             => $gallery,
            'tags'                => $tags,
            'is_active'           => true,

        ]);

        return redirect()->route('provider.services.show', $service)
            ->with('success', 'Service created successfully!');
    }

    public function show(Service $service)
    {
        $this->authorizeService($service);
        return view('provider.services.show', compact('service'));
    }

   public function edit(Service $service)
{
    $this->authorizeService($service);

    $categories = \App\Models\Category::where('is_active', true)
                    ->orderBy('sort_order')
                    ->get();

    return view('provider.services.edit', compact('service', 'categories'));
}

    public function update(UpdateServiceRequest $request, Service $service)
    {
        $this->authorizeService($service);

        $gallery = $service->gallery ?? [];
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $image) {
                $gallery[] = $image->store('services/gallery', 'public');
            }
        }

        $tags = $request->tags
            ? array_map('trim', explode(',', $request->tags))
            : [];

        $service->update([
            'category_id'         => $request->category_id,
            'title'               => $request->title,
            'description'         => $request->description,
            'price'               => $request->price,
            'pricing_type'        => $request->pricing_type,
            'duration_hours'      => $request->duration_hours,
            'max_guests'          => $request->max_guests,
            'cancellation_policy' => $request->cancellation_policy,
            'gallery'             => $gallery,
            'tags'                => $tags,
            'is_active'           => $request->boolean('is_active', true),
        ]);

        return redirect()->route('provider.services.show', $service)
            ->with('success', 'Service updated successfully!');
    }

    public function destroy(Service $service)
    {
        $this->authorizeService($service);

        // Delete gallery images
        if ($service->gallery) {
            foreach ($service->gallery as $img) {
                Storage::disk('public')->delete($img);
            }
        }

        $service->delete();

        return redirect()->route('provider.services.index')
            ->with('success', 'Service deleted!');
    }

    private function authorizeService(Service $service): void
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($service->provider_profile_id !== $user->providerProfile->id) {
            abort(403);
        }
    }
}
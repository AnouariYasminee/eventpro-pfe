<?php

namespace App\Http\Controllers;

use App\Models\ProviderProfile;

class ProviderPublicController extends Controller
{
    public function show($id)
    {
        $provider = ProviderProfile::with([
            'user',
            'services.category',
            'verificationDocs',
        ])->findOrFail($id);

        return view('providers.show', compact('provider'));
    }
}
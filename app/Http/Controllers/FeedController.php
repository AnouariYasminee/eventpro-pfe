<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Publication;

class FeedController extends Controller
{
    public function index()
    {
        $query = Publication::with(['provider.user', 'provider', 'category', 'service'])
            ->approved()
            ->latest();

        // Filtre par catégorie (étape 6 diagramme 2)
        if (request('category')) {
            $query->where('category_id', request('category'));
        }

        $publications = $query->paginate(12);
        $categories   = Category::active()->get();

        return view('feed.index', compact('publications', 'categories'));
    }
}
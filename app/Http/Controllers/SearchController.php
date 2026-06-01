<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ProviderProfile;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = ProviderProfile::with(['user', 'services.category'])
            ->where('status', 'verified');

        // ── Recherche texte ───────────────────────────────
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sq) use ($q) {
                $sq->where('business_name', 'LIKE', "%{$q}%")
                   ->orWhere('bio', 'LIKE', "%{$q}%")
                   ->orWhere('city', 'LIKE', "%{$q}%")
                   ->orWhereHas('services', fn($s) =>
                       $s->where('title', 'LIKE', "%{$q}%")
                         ->orWhere('description', 'LIKE', "%{$q}%")
                   );
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('services', fn($s) =>
                $s->where('category_id', $request->category)->where('is_active', true)
            );
        }

        if ($request->filled('city')) {
            $query->where('city', 'LIKE', '%' . $request->city . '%');
        }

        if ($request->filled('budget_max')) {
            $query->whereHas('services', fn($s) =>
                $s->where('price', '<=', $request->budget_max)
            );
        }

        if ($request->filled('budget_min')) {
            $query->whereHas('services', fn($s) =>
                $s->where('price', '>=', $request->budget_min)
            );
        }

        if ($request->filled('min_rating')) {
            $query->where('rating_avg', '>=', $request->min_rating);
        }

        $sort = $request->get('sort', 'rating_avg');
        $allowedSorts = ['rating_avg', 'review_count', 'created_at', 'min_price'];
        if (!in_array($sort, $allowedSorts)) $sort = 'rating_avg';
        $query->orderBy($sort, 'desc');

        $providers  = $query->paginate(12)->withQueryString();

        $categories = Cache::remember('categories', 3600, function () {
            return Category::where('is_active', true)->orderBy('sort_order')->get();
        });

        // ── Recommandations IA ────────────────────────────
        $recommended    = [];
        $suggestedPacks = [];

        /** @var \App\Models\User|null $authUser */
        $authUser = Auth::user();

        if ($authUser && $authUser->role === 'client') {
            $recommended    = $this->getRecommendations($authUser->id);
            $suggestedPacks = $this->getSuggestedPacks($request);
        }

        return view('search.index', compact(
            'providers', 'categories',
            'recommended', 'suggestedPacks'
        ));
    }

    private function getRecommendations(int $userId): array
    {
        $bookedCategoryIds = Reservation::where('client_id', $userId)
            ->with('service.category')
            ->get()
            ->pluck('service.category_id')
            ->filter()
            ->unique()
            ->toArray();

        if (empty($bookedCategoryIds)) {
            return ProviderProfile::with(['user', 'services.category'])
                ->where('status', 'verified')
                ->where('rating_avg', '>=', 4)
                ->orderBy('rating_avg', 'desc')
                ->take(4)
                ->get()
                ->toArray();
        }

        return ProviderProfile::with(['user', 'services.category'])
            ->where('status', 'verified')
            ->whereHas('services', fn($s) =>
                $s->whereIn('category_id', $bookedCategoryIds)
                  ->where('is_active', true)
            )
            ->orderBy('rating_avg', 'desc')
            ->take(4)
            ->get()
            ->toArray();
    }

    private function getSuggestedPacks(Request $request): array
    {
        $packs = [
            'wedding' => [
                'name'       => '💍 Wedding Pack',
                'categories' => ['Photography', 'Catering', 'Decoration', 'DJ'],
                'description'=> 'Everything you need for your perfect wedding',
            ],
            'birthday' => [
                'name'       => '🎂 Birthday Pack',
                'categories' => ['Catering', 'Decoration', 'Photography'],
                'description'=> 'Make your birthday unforgettable',
            ],
            'corporate' => [
                'name'       => '💼 Corporate Pack',
                'categories' => ['Catering', 'Photography', 'Decoration'],
                'description'=> 'Professional services for business events',
            ],
            'engagement' => [
                'name'       => '💒 Engagement Pack',
                'categories' => ['Photography', 'Decoration', 'Catering'],
                'description'=> 'Celebrate your engagement in style',
            ],
        ];

        $q = strtolower($request->q ?? '');
        foreach ($packs as $key => $pack) {
            if (str_contains($q, $key)) {
                return [$pack];
            }
        }

        return array_values($packs);
    }
}
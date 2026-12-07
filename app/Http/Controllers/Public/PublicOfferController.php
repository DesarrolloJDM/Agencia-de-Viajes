<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Enums\OfferScope;
use Illuminate\Http\Request;

class PublicOfferController extends Controller
{
    public function show(int $offer): View
    {
        $offer = Offer::query()->visible()->findOrFail($offer);

        return view('public.offers-show', compact('offer'));
    }

    public function image(int $offer): StreamedResponse
    {
        $offer = Offer::query()->visible()->findOrFail($offer);
        $disk = Storage::disk('offer_images');

        abort_unless($offer->image_path && $disk->exists($offer->image_path), 404);

        return $disk->response($offer->image_path, null, [
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function index(Request $request): View
    {
        $order = $request->query('orden') === 'nombre' ? 'nombre' : 'fecha';

        $scopes = OfferScope::cases();
        $nationalScope = OfferScope::Domestic;

        $scopeValue = $request->query('alcance');
        $scope = is_string($scopeValue) ? OfferScope::tryFrom($scopeValue) : null;

        $continentEnum = (new Offer())->getCasts()['continent'];
        $continents = $continentEnum::cases();

        $continentValue = $request->query('continente'); 
        $continent = $scope !== $nationalScope && is_string($continentValue)
            ? $continentEnum::tryFrom($continentValue)
            : null;

        $query = Offer::query()->visible();

        if ($scope !== null) {
            $query->where('scope', $scope->value);
        }

        if ($continent !== null) {
            $query->where('continent', $continent->value);
        }

        if ($order === 'nombre') {
            $query->orderBy('title');
        } else {
            $query->orderBy('expires_on', 'asc');
        }

        $filters = array_filter([
            'orden' => $order,
            'alcance' => $scope?->value,
            'continente' => $continent?->value,
        ], static fn ($value) => $value !== null);

        $offers = $query->orderBy('id')->paginate(9)->appends($filters);

        return view('public.offers', compact(
            'offers', 'order', 'scopes', 'scope', 'nationalScope',
            'continents', 'continent', 'filters',
        ));
    }
}
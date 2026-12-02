<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OfferMediaType;
use App\Enums\OfferScope;
use App\Enums\OfferStatus;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\SaveOfferRequest;
use App\Models\Offer;
use App\Support\YouTubeVideo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class OfferController extends Controller
{
    public function index(Request $request): View
    {
        $filtros = [
            'todas' => 'Todas las ofertas',
            'por-vencer' => 'Por vencer',
            'vencidas' => 'Vencidas',
            'publicadas' => 'Publicadas',
            'borrador' => 'En borrador',
        ];

        $filtro = $request->query('estado', 'todas');

        if (! is_string($filtro) || ! array_key_exists($filtro, $filtros)) {
            $filtro = 'todas';
        }

        $query = Offer::query()->with('creator');

        match ($filtro) {
            'por-vencer' => $query->expiringSoon(),
            'vencidas' => $query->expired(),
            'publicadas' => $query->visible(),
            'borrador' => $query->where('status', OfferStatus::Draft->value),
            default => $query,
        };

        $offers = $query->latest('id')->paginate(10);

        if ($filtro !== 'todas') {
            $offers->appends(['estado' => $filtro]);
        }

        return view('admin.offers', compact('offers', 'filtros', 'filtro'));
    }

    public function create(): View
    {
        return view('admin.offers-add', ['offer' => new Offer()]);
    }

    public function store(SaveOfferRequest $request): RedirectResponse
    {
        $offer = new Offer();
        $offer->created_by = $request->user()->getKey();

        $this->saveOffer($request, $offer);

        return to_route('admin.ofertas.index')
            ->with('success', 'Oferta creada correctamente.');
    }

    public function edit(Offer $offer): View
    {
        return view('admin.offers-add', compact('offer'));
    }

    public function update(SaveOfferRequest $request, Offer $offer): RedirectResponse
    {
        $this->saveOffer($request, $offer);

        return to_route('admin.ofertas.index')
            ->with('success', 'Oferta actualizada correctamente.');
    }

    public function destroy(Offer $offer): RedirectResponse
    {
        $path = $offer->image_path;

        abort_unless($offer->delete(), 500);
        $this->deleteImage($path);

        return to_route('admin.ofertas.index')
            ->with('success', 'Oferta eliminada correctamente.');
    }

    public function image(Offer $offer): StreamedResponse
    {
        $disk = Storage::disk('offer_images');
        $path = $offer->image_path;

        abort_unless($path && $disk->exists($path), 404);

        return $disk->response($path, null, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function saveOffer(SaveOfferRequest $request, Offer $offer): void
    {
        $data = $request->validated();
        $isImage = $data['media_type'] === OfferMediaType::Image->value;
        $previousImage = $offer->image_path;
        $newImage = null;

        $data['image_path'] = $isImage ? $previousImage : null;
        $data['youtube_video_id'] = $isImage
            ? null
            : YouTubeVideo::idFromUrl($data['youtube_url']);

        if ($data['scope'] === OfferScope::Domestic->value) {
            $data['continent'] = null;
        }

        unset($data['image'], $data['youtube_url']);

        try {
            if ($isImage && $request->hasFile('image')) {
                $path = $request->file('image')->store('flyers', 'offer_images');

                if ($path === false) {
                    throw ValidationException::withMessages([
                        'image' => 'No se pudo guardar la imagen.',
                    ]);
                }

                $newImage = $path;
                $data['image_path'] = $newImage;
            }

            abort_unless($offer->fill($data)->save(), 500);
        } catch (Throwable $exception) {
            $this->deleteImage($newImage);
            throw $exception;
        }

        if ($previousImage !== $offer->image_path) {
            $this->deleteImage($previousImage);
        }
    }

    private function deleteImage(?string $path): void
    {
        if ($path === null) {
            return;
        }

        try {
            if (! Storage::disk('offer_images')->delete($path)) {
                report(new RuntimeException('No se pudo limpiar la imagen de una oferta.'));
            }
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
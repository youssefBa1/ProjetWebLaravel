<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Media;
use App\Models\Product;
use App\Services\MusicBrainzService;
use App\Services\TmdbService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products.index', ['products' => Product::with('media')->latest()->paginate(20)]);
    }

    public function create(Request $request, TmdbService $tmdb, MusicBrainzService $musicbrainz): View
    {
        $this->authorize('manage', new Product);

        $query = trim((string) $request->query('media_search', ''));
        $type = (string) $request->query('media_type', 'all');

        return view('admin.products.create', [
            'medias' => Media::orderBy('title')->get(),
            'externalResults' => $query === '' ? [] : $this->searchExternal($query, $type, $tmdb, $musicbrainz),
            'mediaTypeLabels' => $this->mediaTypeLabels(),
            'mediaSearch' => $query,
            'mediaSearchType' => $type,
        ]);
    }

    public function store(ProductRequest $request, TmdbService $tmdb, MusicBrainzService $musicbrainz): RedirectResponse
    {
        $this->authorize('manage', new Product);
        $data = $request->validated();
        $media = $this->resolveMedia($data, $request->input('external_selection'), $tmdb, $musicbrainz);
        $data['media_id'] = $media->id;
        unset($data['external_selection']);
        $this->validateFormat($media->id, $data['format']);
        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Produit créé.');
    }

    public function edit(Product $product): View
    {
        $this->authorize('manage', $product);

        return view('admin.products.edit', [
            'product' => $product,
            'medias' => Media::orderBy('title')->get(),
            'mediaTypeLabels' => $this->mediaTypeLabels(),
        ]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $this->authorize('manage', $product);
        $data = $request->validated();
        $this->validateFormat($data['media_id'], $data['format']);
        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Produit mis à jour.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->authorize('manage', $product);
        if ($product->orderItems()->exists()) {
            return back()->withErrors(['product' => 'Un produit commandé ne peut pas être supprimé.']);
        }
        $product->delete();

        return back()->with('success', 'Produit supprimé.');
    }

    private function validateFormat(int $mediaId, string $format): void
    {
        $media = Media::findOrFail($mediaId);
        abort_if($format === 'vinyl' && $media->type !== 'album', 422, 'Un vinyle doit être associé à un album.');
        abort_if($format === 'bluray' && ! in_array($media->type, ['movie', 'tv_show'], true), 422, 'Un Blu-ray doit être associé à un film ou une série.');
    }

    private function searchExternal(string $query, string $type, TmdbService $tmdb, MusicBrainzService $musicbrainz): array
    {
        return match ($type) {
            'album' => $musicbrainz->searchAlbums($query),
            'movie', 'tv_show', 'all' => $tmdb->search($query, $type),
            default => [],
        };
    }

    private function resolveMedia(array $data, ?string $selection, TmdbService $tmdb, MusicBrainzService $musicbrainz): Media
    {
        if (! empty($data['media_id'])) {
            return Media::findOrFail($data['media_id']);
        }

        if (! $selection || count($parts = explode('|', $selection, 3)) !== 3) {
            throw ValidationException::withMessages(['media_id' => 'Sélectionnez un média local ou un résultat externe.']);
        }

        [$source, $type, $externalId] = $parts;
        abort_unless(in_array($source, ['tmdb', 'musicbrainz'], true) && in_array($type, ['movie', 'tv_show', 'album'], true), 422);

        $normalized = match ([$source, $type]) {
            ['tmdb', 'movie'] => $tmdb->movie($externalId),
            ['tmdb', 'tv_show'] => $tmdb->tvShow($externalId),
            ['musicbrainz', 'album'] => $musicbrainz->album($externalId),
            default => null,
        };

        if (! $normalized || ($normalized['external_id'] ?? '') !== $externalId) {
            throw ValidationException::withMessages(['media_id' => 'Le média externe sélectionné est indisponible.']);
        }

        return Media::updateOrCreate(
            ['api_source' => $normalized['api_source'], 'type' => $normalized['type'], 'external_id' => $normalized['external_id']],
            collect($normalized)->only(['title', 'description', 'image_url', 'release_date'])->all(),
        );
    }

    private function mediaTypeLabels(): array
    {
        return ['movie' => 'Film', 'tv_show' => 'Série', 'album' => 'Album'];
    }
}

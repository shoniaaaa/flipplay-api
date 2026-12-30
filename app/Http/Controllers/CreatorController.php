<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CreatorController extends Controller
{
    // Menampilkan media milik creator yang sedang login
    public function index(Request $request)
    {
        $media = Media::where('creator_id', $request->user()->id)
            ->withCount('users')
            ->orderByDesc('created_at')
            ->paginate(10);

        return MediaResource::collection($media);
    }

    // Menambahkan media baru
    public function store(StoreMediaRequest $request)
    {
        $media = new Media($request->validated());
        $media->creator()->associate($request->user());
        $media->save();

        return (new MediaResource($media))
            ->response()
            ->setStatusCode(201);
    }

    // Menampilkan detail media
    public function show(Request $request, Media $media)
    {
        abort_unless($media->creator_id === $request->user()->id, 403);

        return new MediaResource($media->load('users'));
    }

    // Mengubah data media
    public function update(StoreMediaRequest $request, Media $media)
    {
        abort_unless($media->creator_id === $request->user()->id, 403);

        $media->update($request->validated());

        return new MediaResource($media->fresh());
    }

    // Menghapus media
    public function destroy(Request $request, Media $media)
    {
        abort_unless($media->creator_id === $request->user()->id, 403);

        if ($media->thumbnail) {
            Storage::disk('public')->delete($media->thumbnail);
        }

        $media->delete();

        return response()->json([
            'success' => true,
            'message' => 'Media berhasil dihapus.',
        ]);
    }

    // Upload thumbnail
    public function uploadThumbnail(Request $request, Media $media)
    {
        abort_unless($media->creator_id === $request->user()->id, 403);

        $request->validate([
            'thumbnail' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $path = $request->file('thumbnail')
            ->store('thumbnails', 'public');

        if (!$path) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan thumbnail.',
            ], 500);
        }

        if ($media->thumbnail) {
            Storage::disk('public')->delete($media->thumbnail);
        }

        $media->thumbnail = $path;
        $media->save();

        return response()->json([
            'success' => true,
            'message' => 'Thumbnail berhasil diunggah.',
            'thumbnail_path' => $media->thumbnail,
            'thumbnail_url' => Storage::disk('public')
                ->url($media->thumbnail),
        ], 201);
    }
}

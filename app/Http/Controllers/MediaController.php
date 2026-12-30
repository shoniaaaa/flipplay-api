<?php

namespace App\Http\Controllers;

use App\Models\Media;
use App\Http\Requests\StoreMediaRequest;
use App\Http\Requests\UpdateMediaRequest;
use App\Http\Resources\MediaResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    // ======================================
    // PUBLIC: MENAMPILKAN SEMUA MEDIA
    // ======================================

    public function index()
    {
        $media = Media::with('users')->get();

        return MediaResource::collection($media)
            ->additional([
                'success' => true
            ]);
    }

    // ======================================
    // CREATOR: MENAMPILKAN MEDIA MILIKNYA
    // ======================================

    public function creatorIndex(Request $request)
    {
        $media = Media::with('users')
            ->where('creator_id', $request->user()->id)
            ->get();

        return MediaResource::collection($media)
            ->additional([
                'success' => true
            ]);
    }

    // ======================================
    // CREATOR: MENAMBAHKAN MEDIA
    // ======================================

    public function store(StoreMediaRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            $data['cover_url'] = $request->file('cover_image')
                ->store('covers', 'public');
        }

        unset($data['cover_image']);

        $media = new Media();
        $media->fill($data);
        $media->creator_id = $request->user()->id;
        $media->save();

        return (new MediaResource($media))
            ->additional([
                'success' => true,
                'message' => 'Media berhasil ditambahkan'
            ])
            ->response()
            ->setStatusCode(201);
    }

    // ======================================
    // PUBLIC: MENAMPILKAN SATU MEDIA
    // ======================================

    public function show(string $id)
    {
        $media = Media::with('users')->findOrFail($id);

        return (new MediaResource($media))
            ->additional([
                'success' => true
            ]);
    }

    // ======================================
    // CREATOR: MENGEDIT MEDIA MILIKNYA
    // ======================================

    public function update(UpdateMediaRequest $request, string $id)
    {
        $media = Media::where('creator_id', $request->user()->id)
            ->findOrFail($id);

        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            if (
                $media->cover_url &&
                !str_starts_with($media->cover_url, 'http://') &&
                !str_starts_with($media->cover_url, 'https://')
            ) {
                Storage::disk('public')->delete($media->cover_url);
            }

            $data['cover_url'] = $request->file('cover_image')
                ->store('covers', 'public');

        } elseif (array_key_exists('cover_url', $data)) {
            if (
                $media->cover_url &&
                !str_starts_with($media->cover_url, 'http://') &&
                !str_starts_with($media->cover_url, 'https://')
            ) {
                Storage::disk('public')->delete($media->cover_url);
            }
        }

        unset($data['cover_image']);

        $media->update($data);

        return (new MediaResource($media))
            ->additional([
                'success' => true,
                'message' => 'Media berhasil diperbarui'
            ]);
    }

    // ======================================
    // CREATOR: MENGHAPUS MEDIA MILIKNYA
    // ======================================

    public function destroy(Request $request, string $id)
    {
        $media = Media::where('creator_id', $request->user()->id)
            ->findOrFail($id);

        if (
            $media->cover_url &&
            !str_starts_with($media->cover_url, 'http://') &&
            !str_starts_with($media->cover_url, 'https://')
        ) {
            Storage::disk('public')->delete($media->cover_url);
        }

        $media->delete();

        return response()->json([
            'success' => true,
            'message' => 'Media berhasil dihapus'
        ]);
    }
}

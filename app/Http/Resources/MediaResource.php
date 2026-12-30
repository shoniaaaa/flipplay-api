<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $coverUrl = $this->cover_url;

        if ($coverUrl && !str_starts_with($coverUrl, 'http://') &&
            !str_starts_with($coverUrl, 'https://')) {
            $coverUrl = url(Storage::disk('public')->url($coverUrl));
        }

        // Perbaiki URL localhost lama
        if ($coverUrl) {
            $coverUrl = str_replace(
                'http://localhost/storage/',
                url('/storage/') . '/',
                $coverUrl
            );
        }

        return [
            'id' => $this->id,
            'title' => $this->title,
            'type' => $this->type,
            'genre' => $this->genre,
            'synopsis' => $this->synopsis,
            'cover_url' => $coverUrl,
            'release_year' => $this->release_year,
            'users' => UserResource::collection(
                $this->whenLoaded('users')
            ),
        ];
    }
}

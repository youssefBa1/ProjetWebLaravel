<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MediaResource;
use App\Models\Media;

class MediaController extends Controller
{
    public function index()
    {
        return MediaResource::collection(Media::latest()->paginate(20));
    }

    public function show(Media $media): MediaResource
    {
        return new MediaResource($media);
    }
}

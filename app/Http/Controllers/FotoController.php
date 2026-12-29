<?php

namespace App\Http\Controllers;

use App\Support\PhotoSizes;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class FotoController extends Controller
{
    /**
     * Only the first request for a size arrives here; after that the web server finds the file in public/storage.
     */
    public function __invoke(int $width, string $path): BinaryFileResponse|RedirectResponse
    {
        $original = Str::beforeLast($path, '.webp');

        abort_unless(Storage::disk('public')->exists($original), 404);

        $copy = PhotoSizes::make($original, $width);

        return $copy === null
            ? redirect('/storage/'.$original)
            : response()->file(Storage::disk('public')->path($copy), ['Content-Type' => 'image/webp']);
    }
}

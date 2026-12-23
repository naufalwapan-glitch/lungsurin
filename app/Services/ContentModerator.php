<?php
namespace App\Services;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use Throwable;
class ContentModerator {
    // Melempar ValidationException kalau konten NSFW atau tidak bisa diperiksa.
    public function check(string $text, ?UploadedFile $photo = null): void {
        $input = [['type' => 'text', 'text' => $text]];
        if ($photo) {
            $url = 'data:'.$photo->getMimeType().';base64,'.base64_encode($photo->get());
            $input[] = ['type' => 'image_url', 'image_url' => ['url' => $url]];
        }
        try {
            $categories = Http::withToken((string) config('moderation.key'))
                ->timeout(20)
                ->post('https://api.openai.com/v1/moderations', ['model' => config('moderation.model'), 'input' => $input])
                ->throw()
                ->json('results.0.categories');
        } catch (Throwable $e) {
            report($e);
            $categories = null;
        }
        // Gagal periksa = tolak, supaya konten tidak lolos saat API bermasalah.
        if (!is_array($categories)) {
            throw ValidationException::withMessages(['moderation' => 'Pemeriksaan konten sedang gagal. Coba lagi nanti.']);
        }
        foreach (config('moderation.blocked') as $name) {
            if ($categories[$name] ?? false) {
                throw ValidationException::withMessages(['moderation' => 'Ditolak: foto atau teks terdeteksi mengandung konten tidak pantas.']);
            }
        }
    }
}

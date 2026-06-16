<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Link;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ApiController extends Controller
{
    // Создание короткой ссылки
    public function store(Request $request) {

        $validated = $request->validate([
            'url' => ['required', 'url:http,https'],
        ]);

        // Если URL уже сокращали, возвращаем существующий код
        $existLink = Link::where('url', $validated['url'])->first();
        if ($existLink) {
            return response()->json([
                'code' => $existLink->code,
                'short_url' => url($existLink->code),
            ]);
        }

        $code = $this->generateCode();

        $link = Link::create([
            'code' => $code,
            'url' => $validated['url'],
        ]);

        return response()->json([
            'code' => $link->code,
            'short_url' => url($link->code),
        ], 201);
    }

    // Получение статистики
    public function stats (string $code) {

        $link = Link::where('code', $code)->firstOrFail();

        return response()->json([
            'url' => $link->url,
            'code' => $link->code,
            'clicks' => $link->clicks,
            'created_at' => $link->created_at->format('Y-m-d\TH:i:s\Z'),
        ]);

    }

    // Генерация уникального кода
    private function generateCode() {
        do {
            $code = Str::random(6);
        } while (Link::where('code', $code)->exists());

        return $code;
    }

}

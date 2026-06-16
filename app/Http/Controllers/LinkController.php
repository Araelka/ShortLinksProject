<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\Request;

class LinkController extends Controller
{
    // Редирект по короткому коду
    public function redirect(string $code) {
        $link = Link::where('code', $code)->firstOrFail();

        $link->increment('clicks');

        return redirect($link->url);
    }
}

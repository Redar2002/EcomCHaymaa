<?php

namespace App\Http\Controllers;

use App\Http\Requests\NewsletterRequest;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class NewsletterController extends Controller
{
    public function store(NewsletterRequest $request): JsonResponse|RedirectResponse
    {
        NewsletterSubscriber::firstOrCreate(
            ['email' => mb_strtolower($request->validated('email'))],
            ['ip_address' => $request->ip()],
        );

        // Même réponse qu'il s'agisse d'une nouvelle inscription ou non (pas de fuite d'information).
        $message = 'Merci ! Vous êtes bien inscrit(e) à notre newsletter.';

        return $request->expectsJson()
            ? response()->json(['ok' => true, 'message' => $message])
            : back()->with('newsletter_success', $message);
    }
}

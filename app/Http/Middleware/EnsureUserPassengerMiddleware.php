<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Only the "user" (penumpang) role may access booking / payment / user transactions.
 * Admins manage flights and monitor transactions from the admin panel.
 */
class EnsureUserPassengerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user) {
            abort(401);
        }

        $slug = $user->role?->slug;

        if ($slug === 'admin') {
            return redirect()
                ->route('admin.transactions.index')
                ->with(
                    'error',
                    'Akun admin tidak dapat memesan tiket. Gunakan menu Monitoring Transaksi untuk memantau pemesanan penumpang.'
                );
        }

        if ($slug !== 'user') {
            abort(403);
        }

        return $next($request);
    }
}

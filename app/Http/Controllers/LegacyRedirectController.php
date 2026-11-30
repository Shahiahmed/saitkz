<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Старые адреса вида /kz/services → /services (301).
 *
 * Контроллер, а не замыкание в routes/web.php: замыкания не попадают
 * в route:cache, а на сервере маршруты кэшируются.
 */
class LegacyRedirectController extends Controller
{
    public function __invoke(Request $request, ?string $path = null): RedirectResponse
    {
        $url = '/'.ltrim((string) $path, '/');
        $query = $request->getQueryString();

        return redirect()->to($query ? $url.'?'.$query : $url, 301);
    }
}

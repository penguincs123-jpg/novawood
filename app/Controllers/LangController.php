<?php
/**
 * Nova Wood — Language Switcher Controller
 *
 * Handles POST /lang/switch to change the active locale.
 * Stores the choice in the session and redirects back.
 */

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Libraries\Lang;

class LangController extends Controller
{
    public function switch(Request $request, Response $response): void
    {
        $locale = trim((string) $request->post('locale', 'ar'));

        // Validate against supported locales
        if (!array_key_exists($locale, Lang::$supported)) {
            $locale = 'ar';
        }

        // Persist in session
        $this->session->set('locale', $locale);

        // Also set a 30-day cookie for guest persistence
        setcookie('nw_locale', $locale, [
            'expires'  => time() + (30 * 24 * 3600),
            'path'     => '/',
            'httponly' => false,
            'samesite' => 'Lax',
        ]);

        // Redirect back to the referring page
        $this->back();
    }
}

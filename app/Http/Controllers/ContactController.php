<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\View\View;

/**
 * Страница «Байланыс»: адрес, телефоны и та же форма заявки, что на главной.
 */
class ContactController extends Controller
{
    public function __invoke(): View
    {
        return view('contacts', [
            'services' => Lead::SERVICES,
            'budgets' => Lead::BUDGETS,
        ]);
    }
}

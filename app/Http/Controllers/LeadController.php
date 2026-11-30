<?php

namespace App\Http\Controllers;

use App\Enums\Locale;
use App\Http\Requests\StoreLeadRequest;
use App\Models\Lead;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class LeadController extends Controller
{
    /**
     * Форма отправляется через fetch и ждёт JSON. Если JS не загрузился,
     * браузер шлёт обычный POST — тогда возвращаем на страницу с flash.
     */
    public function store(StoreLeadRequest $request): JsonResponse|RedirectResponse
    {
        // Ловушка для ботов: поле «website» скрыто от людей. Заполнили —
        // значит бот. Отвечаем «успехом», чтобы он не пробовал снова.
        if ($request->filled('website')) {
            return $this->sent($request->expectsJson());
        }

        Lead::query()->create([
            ...$request->safe()->only(['name', 'phone', 'email', 'task', 'service', 'budget']),
            'estimate' => $request->estimate(),
            'locale' => Locale::current()->value,
            'page' => $request->validated('page'),
            'ip' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 250, ''),
        ]);

        return $this->sent($request->expectsJson());
    }

    private function sent(bool $asJson): JsonResponse|RedirectResponse
    {
        $message = __('site.form.sent');

        if ($asJson) {
            return response()->json(['message' => $message], 201);
        }

        // Без JS возвращаем туда, откуда отправили форму (главная, услуга,
        // контакты), — на том же языке.
        return redirect()->to(url()->previous(lroute('home')).'#contacts')->with('lead_sent', $message);
    }
}

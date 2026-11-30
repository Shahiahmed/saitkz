<?php

namespace App\Http\Requests;

use App\Models\Addon;
use App\Models\Lead;
use App\Models\SiteType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Заявка из формы «Байланыс». Сообщения об ошибках — на казахском,
 * потому что их видит посетитель сайта, а не менеджер.
 */
class StoreLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Телефон приводим к виду без пробелов и скобок ещё до проверки —
     * так в базе все номера одного формата и по ним удобно искать.
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('phone'))) {
            $this->merge([
                'phone' => preg_replace('/[^\d+]/', '', $this->input('phone')),
            ]);
        }

        // Пустые чипсы и чекбоксы приходят пустой строкой — это «не выбрано».
        $this->merge([
            'service' => $this->filled('service') ? $this->input('service') : null,
            'budget' => $this->filled('budget') ? $this->input('budget') : null,
            'site_type_id' => $this->filled('site_type_id') ? $this->input('site_type_id') : null,
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'regex:/^\+?\d{10,15}$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'task' => ['nullable', 'string', 'max:2000'],
            'service' => ['nullable', Rule::in(array_keys(Lead::SERVICES))],
            'budget' => ['nullable', Rule::in(array_keys(Lead::BUDGETS))],

            // Поля калькулятора приходят, только если клиент нажал
            // «Форманы толтыру» после расчёта.
            'site_type_id' => ['nullable', 'integer', Rule::exists('site_types', 'id')->where('is_active', true)],
            'addons' => ['nullable', 'array', 'max:20'],
            'addons.*' => ['integer', Rule::exists('addons', 'id')->where('is_active', true)],
            'express' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Атыңызды жазыңыз.',
            'name.max' => 'Аты тым ұзын.',
            'phone.required' => 'Телефон нөміріңізді жазыңыз.',
            'phone.regex' => 'Телефон нөмірі дұрыс емес. Мысалы: +7 777 123 45 67',
            'email.email' => 'Email дұрыс емес.',
            'task.max' => 'Сипаттама 2000 таңбадан аспауы керек.',
            'service.in' => 'Қызметті тізімнен таңдаңыз.',
            'budget.in' => 'Бюджетті тізімнен таңдаңыз.',
            'site_type_id.*' => 'Калькулятор есебін қайта жасаңыз.',
            'addons.*' => 'Калькулятор есебін қайта жасаңыз.',
            'addons.*.*' => 'Калькулятор есебін қайта жасаңыз.',
        ];
    }

    /**
     * Расчёт калькулятора, пересчитанный на сервере.
     *
     * Сумме из браузера не доверяем: её легко подменить. Берём только id
     * тарифа и опций и считаем по той же формуле, что и app.js:
     * срочно — цена ×1.3 и срок ×0.6 (но не меньше 3 дней), цена
     * округляется вверх до 5 000 ₸.
     *
     * @return array{
     *     site_type: array{id: int, name: string, price: int, days: int},
     *     addons: list<array{id: int, name: string, price: int, days: int}>,
     *     express: bool,
     *     total: int,
     *     days: int
     * }|null
     */
    public function estimate(): ?array
    {
        $siteTypeId = $this->validated('site_type_id');

        if ($siteTypeId === null) {
            return null;
        }

        $siteType = SiteType::query()->findOrFail($siteTypeId);
        $addons = Addon::query()
            ->whereIn('id', $this->validated('addons') ?? [])
            ->active()
            ->get();
        $isExpress = $this->boolean('express');

        $price = $siteType->price + $addons->sum('price');
        $days = $siteType->days + $addons->sum('days');

        if ($isExpress) {
            $price = (int) round($price * 1.3);
            $days = max(3, (int) round($days * 0.6));
        }

        return [
            'site_type' => $siteType->only(['id', 'name', 'price', 'days']),
            'addons' => $addons->map->only(['id', 'name', 'price', 'days'])->values()->all(),
            'express' => $isExpress,
            'total' => (int) (ceil($price / 5000) * 5000),
            'days' => $days,
        ];
    }
}

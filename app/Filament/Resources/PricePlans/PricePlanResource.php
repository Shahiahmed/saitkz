<?php

namespace App\Filament\Resources\PricePlans;

use App\Enums\Locale;
use App\Filament\Resources\PricePlans\Pages\ManagePricePlans;
use App\Filament\Support\HasTranslatedRecordTitle;
use App\Filament\Support\LocaleTabs;
use App\Models\PricePlan;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

/**
 * Пакеты страницы «Бағалар» (/prices): сайты, поддержка, SEO, реклама,
 * SMM, дизайн. Порядок внутри раздела — перетаскиванием в таблице.
 */
class PricePlanResource extends Resource
{
    use HasTranslatedRecordTitle;

    /**
     * Подписи разделов и периодов для админки (она на русском).
     */
    private const CATEGORY_LABELS = [
        'website' => 'Разработка сайтов',
        'support' => 'Техподдержка',
        'seo' => 'SEO',
        'ads' => 'Реклама (контекст и таргет)',
        'smm' => 'SMM',
        'design' => 'Дизайн и бренд',
    ];

    private const PERIOD_LABELS = [
        'once' => 'разово',
        'month' => 'в месяц',
        'year' => 'в год',
    ];

    protected static ?string $model = PricePlan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static string|UnitEnum|null $navigationGroup = 'Цены и калькулятор';

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $modelLabel = 'пакет';

    protected static ?string $pluralModelLabel = 'Пакеты (страница цен)';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                LocaleTabs::make(fn (string $locale, bool $isDefault): array => [
                    TextInput::make("name.{$locale}")
                        ->label('Название пакета')
                        ->required($isDefault)
                        ->maxLength(255),
                    TextInput::make("term.{$locale}")
                        ->label('Срок / условие')
                        ->helperText('Строка под ценой, например «10 жұмыс күні» или «Ай сайын есеп».')
                        ->maxLength(255),
                    Textarea::make("features.{$locale}")
                        ->label('Что входит')
                        ->helperText('Каждый пункт — с новой строки.')
                        ->rows(6),
                ]),
                Select::make('category')
                    ->label('Раздел')
                    ->options(self::CATEGORY_LABELS)
                    ->required(),
                TextInput::make('price')
                    ->label('Цена от')
                    ->required()
                    ->integer()
                    ->minValue(0)
                    ->suffix('₸'),
                Select::make('period')
                    ->label('Оплата')
                    ->options(self::PERIOD_LABELS)
                    ->default('once')
                    ->required(),
                Toggle::make('is_popular')
                    ->label('Выделить как популярный'),
                Toggle::make('is_active')
                    ->label('Показывать на сайте')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->paginated(false)
            ->columns([
                TextColumn::make('name')
                    ->label('Пакет')
                    ->state(fn (PricePlan $record): string => $record->t('name', Locale::Default))
                    ->description(fn (PricePlan $record): string => $record->t('term', Locale::Default)),
                TextColumn::make('category')
                    ->label('Раздел')
                    ->formatStateUsing(fn (string $state): string => self::CATEGORY_LABELS[$state] ?? $state)
                    ->badge(),
                TextColumn::make('price')
                    ->label('Цена от')
                    ->formatStateUsing(fn (PricePlan $record): string => number_format($record->price, 0, '', ' ').' ₸ '.self::PERIOD_LABELS[$record->period]),
                ToggleColumn::make('is_popular')
                    ->label('Популярный'),
                ToggleColumn::make('is_active')
                    ->label('На сайте'),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Раздел')
                    ->options(self::CATEGORY_LABELS),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManagePricePlans::route('/'),
        ];
    }
}

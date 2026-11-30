<?php

namespace App\Filament\Resources\SiteTypes;

use App\Enums\Locale;
use App\Filament\Resources\SiteTypes\Pages\ManageSiteTypes;
use App\Filament\Support\HasTranslatedRecordTitle;
use App\Filament\Support\LocaleTabs;
use App\Models\SiteType;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

/**
 * Тарифы из блока «Бағалар». Это же первый шаг калькулятора, так что
 * цена и срок отсюда сразу участвуют в расчёте.
 */
class SiteTypeResource extends Resource
{
    use HasTranslatedRecordTitle;

    protected static ?string $model = SiteType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static string|UnitEnum|null $navigationGroup = 'Цены и калькулятор';

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $modelLabel = 'тариф';

    protected static ?string $pluralModelLabel = 'Тарифы';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                LocaleTabs::make(fn (string $locale, bool $isDefault): array => [
                    TextInput::make("name.{$locale}")
                        ->label('Название')
                        ->required($isDefault)
                        ->maxLength(255),
                    TextInput::make("description.{$locale}")
                        ->label('Описание')
                        ->helperText('Одна строка под названием на плитке.')
                        ->required($isDefault)
                        ->maxLength(255),
                ]),
                TextInput::make('price')
                    ->label('Цена от')
                    ->required()
                    ->integer()
                    ->minValue(0)
                    ->suffix('₸'),
                TextInput::make('days')
                    ->label('Срок')
                    ->required()
                    ->integer()
                    ->minValue(1)
                    ->suffix('дней'),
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
                    ->label('Название')
                    ->state(fn (SiteType $record): string => $record->t('name', Locale::Default))
                    ->description(fn (SiteType $record): string => $record->t('description', Locale::Default)),
                TextColumn::make('price')
                    ->label('Цена от')
                    ->formatStateUsing(fn (int $state): string => number_format($state, 0, '', ' ').' ₸'),
                TextColumn::make('days')
                    ->label('Срок')
                    ->suffix(' дн.'),
                ToggleColumn::make('is_active')
                    ->label('На сайте'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageSiteTypes::route('/'),
        ];
    }
}

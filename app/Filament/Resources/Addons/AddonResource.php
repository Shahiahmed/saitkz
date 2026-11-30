<?php

namespace App\Filament\Resources\Addons;

use App\Enums\Locale;
use App\Filament\Resources\Addons\Pages\ManageAddons;
use App\Filament\Support\HasTranslatedRecordTitle;
use App\Filament\Support\LocaleTabs;
use App\Models\Addon;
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
 * Дополнительные функции — второй шаг калькулятора.
 */
class AddonResource extends Resource
{
    use HasTranslatedRecordTitle;

    protected static ?string $model = Addon::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPuzzlePiece;

    protected static string|UnitEnum|null $navigationGroup = 'Цены и калькулятор';

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $modelLabel = 'доп. функция';

    protected static ?string $pluralModelLabel = 'Доп. функции';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                LocaleTabs::make(fn (string $locale, bool $isDefault): array => [
                    TextInput::make("name.{$locale}")
                        ->label('Название')
                        ->required($isDefault)
                        ->maxLength(255),
                    TextInput::make("hint.{$locale}")
                        ->label('Подсказка')
                        ->helperText('Серая строка под названием, например «Google және Yandex».')
                        ->maxLength(255),
                ]),
                TextInput::make('price')
                    ->label('Цена')
                    ->required()
                    ->integer()
                    ->minValue(0)
                    ->suffix('₸'),
                TextInput::make('days')
                    ->label('Добавляет к сроку')
                    ->required()
                    ->integer()
                    ->minValue(0)
                    ->default(0)
                    ->suffix('дней'),
                Toggle::make('is_active')
                    ->label('Показывать в калькуляторе')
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
                    ->state(fn (Addon $record): string => $record->t('name', Locale::Default))
                    ->description(fn (Addon $record): string => $record->t('hint', Locale::Default)),
                TextColumn::make('price')
                    ->label('Цена')
                    ->formatStateUsing(fn (int $state): string => '+'.number_format($state, 0, '', ' ').' ₸'),
                TextColumn::make('days')
                    ->label('Срок')
                    ->formatStateUsing(fn (int $state): string => '+'.$state.' дн.'),
                ToggleColumn::make('is_active')
                    ->label('Активна'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageAddons::route('/'),
        ];
    }
}

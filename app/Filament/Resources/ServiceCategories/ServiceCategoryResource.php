<?php

namespace App\Filament\Resources\ServiceCategories;

use App\Enums\Locale;
use App\Filament\Resources\ServiceCategories\Pages\ManageServiceCategories;
use App\Filament\Support\HasTranslatedRecordTitle;
use App\Filament\Support\LocaleTabs;
use App\Models\ServiceCategory;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

/**
 * Разделы услуг: /services/website, /services/design… Порядок здесь —
 * порядок фильтров на странице /services.
 */
class ServiceCategoryResource extends Resource
{
    use HasTranslatedRecordTitle;

    protected static ?string $model = ServiceCategory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFolder;

    protected static string|UnitEnum|null $navigationGroup = 'Услуги';

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $modelLabel = 'раздел услуг';

    protected static ?string $pluralModelLabel = 'Разделы услуг';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('slug')
                    ->label('Адрес')
                    ->prefix('sait.kz/services/')
                    ->helperText('Латиницей. Меняйте осторожно: старый адрес перестанет открываться, а поисковики его уже знают.')
                    ->required()
                    ->alphaDash()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                LocaleTabs::make(fn (string $locale, bool $isDefault): array => [
                    TextInput::make("name.{$locale}")
                        ->label('Название')
                        ->required($isDefault)
                        ->maxLength(255),
                    Textarea::make("description.{$locale}")
                        ->label('Описание')
                        ->helperText('Подзаголовок страницы раздела и meta description.')
                        ->rows(3),
                ]),
            ])
            ->columns(1);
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
                    ->state(fn (ServiceCategory $record): string => $record->t('name', Locale::Default))
                    ->description(fn (ServiceCategory $record): string => '/services/'.$record->slug),
                TextColumn::make('services_count')
                    ->label('Услуг')
                    ->counts('services'),
            ])
            ->recordActions([
                Action::make('open')
                    ->label('На сайте')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->color('gray')
                    ->url(fn (ServiceCategory $record): string => Locale::Default->route('services.category', $record), shouldOpenInNewTab: true),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageServiceCategories::route('/'),
        ];
    }
}

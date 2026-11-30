<?php

namespace App\Filament\Resources\Services;

use App\Enums\Locale;
use App\Filament\Resources\Services\Pages\CreateService;
use App\Filament\Resources\Services\Pages\EditService;
use App\Filament\Resources\Services\Pages\ListServices;
use App\Filament\Support\HasTranslatedRecordTitle;
use App\Filament\Support\LocaleTabs;
use App\Models\Service;
use App\Models\ServiceCategory;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

/**
 * Страницы услуг: /service/website-development и т.д. Адреса перенесены со
 * старого sait.kz — по ним сайт годами собирал позиции в поиске.
 *
 * У каждой услуги на странице есть форма заявки; в ней заранее выбрана
 * услуга по разделу (см. ServiceController::FORM_SERVICES).
 */
class ServiceResource extends Resource
{
    use HasTranslatedRecordTitle;

    protected static ?string $model = Service::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|UnitEnum|null $navigationGroup = 'Услуги';

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $modelLabel = 'услуга';

    protected static ?string $pluralModelLabel = 'Услуги';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)->schema([
                    Group::make()
                        ->columnSpan(2)
                        ->schema([
                            Section::make()->schema([
                                TextInput::make('slug')
                                    ->label('Адрес')
                                    ->prefix('sait.kz/service/')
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
                                        ->label('Краткое описание')
                                        ->helperText('Под заголовком страницы, на карточке услуги и в meta description.')
                                        ->rows(2),
                                    RichEditor::make("body.{$locale}")
                                        ->label('Текст страницы')
                                        ->helperText('Пусто — покажем казахский текст.')
                                        ->fileAttachmentsDisk('public')
                                        ->fileAttachmentsDirectory('services/attachments')
                                        ->fileAttachmentsVisibility('public'),
                                ]),
                            ]),
                        ]),
                    Group::make()
                        ->columnSpan(1)
                        ->schema([
                            Section::make('Публикация')->schema([
                                Select::make('service_category_id')
                                    ->label('Раздел')
                                    ->relationship('category', 'slug')
                                    ->getOptionLabelFromRecordUsing(fn (ServiceCategory $record): string => $record->t('name', Locale::Default))
                                    ->required()
                                    ->native(false),
                                Toggle::make('is_published')
                                    ->label('Показывать на сайте')
                                    ->default(true),
                            ]),
                            Section::make('Картинки')->schema([
                                FileUpload::make('image')
                                    ->label('Большая')
                                    ->helperText('Наверху страницы услуги и в превью для соцсетей.')
                                    ->image()
                                    ->imageEditor()
                                    ->automaticallyResizeImagesMode('contain')
                                    ->automaticallyResizeImagesToWidth('1600')
                                    ->disk('public')
                                    ->directory('services')
                                    ->maxSize(4096),
                                FileUpload::make('thumb')
                                    ->label('Для карточки')
                                    ->helperText('Пусто — возьмём большую.')
                                    ->image()
                                    ->automaticallyResizeImagesMode('contain')
                                    ->automaticallyResizeImagesToWidth('800')
                                    ->disk('public')
                                    ->directory('services/thumbs')
                                    ->maxSize(2048),
                            ]),
                        ]),
                ]),
            ])
            ->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with('category'))
            ->reorderable('sort')
            ->defaultSort('sort')
            ->columns([
                ImageColumn::make('thumb')
                    ->label('')
                    ->disk('public')
                    ->imageSize(48),
                TextColumn::make('name')
                    ->label('Название')
                    ->state(fn (Service $record): string => $record->t('name', Locale::Default))
                    ->description(fn (Service $record): string => '/service/'.$record->slug)
                    ->searchable(query: LocaleTabs::search('name'))
                    ->wrap(),
                TextColumn::make('category')
                    ->label('Раздел')
                    ->badge()
                    ->state(fn (Service $record): ?string => $record->category?->t('name', Locale::Default)),
                ToggleColumn::make('is_published')
                    ->label('На сайте'),
            ])
            ->filters([
                SelectFilter::make('service_category_id')
                    ->label('Раздел')
                    ->relationship('category', 'slug')
                    ->getOptionLabelFromRecordUsing(fn (ServiceCategory $record): string => $record->t('name', Locale::Default)),
            ])
            ->recordActions([
                Action::make('open')
                    ->label('На сайте')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->color('gray')
                    ->url(fn (Service $record): string => Locale::Default->route('services.show', $record), shouldOpenInNewTab: true)
                    ->visible(fn (Service $record): bool => $record->is_published),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListServices::route('/'),
            'create' => CreateService::route('/create'),
            'edit' => EditService::route('/{record}/edit'),
        ];
    }
}

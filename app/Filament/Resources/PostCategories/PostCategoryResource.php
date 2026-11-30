<?php

namespace App\Filament\Resources\PostCategories;

use App\Enums\Locale;
use App\Filament\Resources\PostCategories\Pages\ManagePostCategories;
use App\Filament\Support\HasTranslatedRecordTitle;
use App\Filament\Support\LocaleTabs;
use App\Models\PostCategory;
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
 * Рубрики блога: /blogs/codes, /blogs/wordpress… Порядок здесь — порядок
 * фильтров на странице /blogs.
 */
class PostCategoryResource extends Resource
{
    use HasTranslatedRecordTitle;

    protected static ?string $model = PostCategory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFolder;

    protected static string|UnitEnum|null $navigationGroup = 'Контент';

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $modelLabel = 'рубрика';

    protected static ?string $pluralModelLabel = 'Рубрики блога';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('slug')
                    ->label('Адрес')
                    ->prefix('sait.kz/blogs/')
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
                        ->helperText('Подзаголовок страницы рубрики и meta description.')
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
                    ->state(fn (PostCategory $record): string => $record->t('name', Locale::Default))
                    ->description(fn (PostCategory $record): string => '/blogs/'.$record->slug),
                TextColumn::make('posts_count')
                    ->label('Статей')
                    ->counts('posts'),
            ])
            ->recordActions([
                Action::make('open')
                    ->label('На сайте')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->color('gray')
                    ->url(fn (PostCategory $record): string => Locale::Default->route('blog.category', $record), shouldOpenInNewTab: true),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManagePostCategories::route('/'),
        ];
    }
}

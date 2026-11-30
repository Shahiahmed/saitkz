<?php

namespace App\Filament\Resources\Reviews;

use App\Enums\Locale;
use App\Filament\Resources\Reviews\Pages\ManageReviews;
use App\Filament\Support\LocaleTabs;
use App\Models\Review;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class ReviewResource extends Resource
{
    protected static ?string $model = Review::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static string|UnitEnum|null $navigationGroup = 'Контент';

    protected static ?string $recordTitleAttribute = 'author';

    protected static ?string $modelLabel = 'отзыв';

    protected static ?string $pluralModelLabel = 'Отзывы';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('author')
                    ->label('Автор')
                    ->helperText('Имя не переводится — одинаково на всех языках.')
                    ->required()
                    ->maxLength(255),
                LocaleTabs::make(fn (string $locale, bool $isDefault): array => [
                    Textarea::make("quote.{$locale}")
                        ->label('Текст отзыва')
                        ->required($isDefault)
                        ->rows(5),
                    TextInput::make("role.{$locale}")
                        ->label('Должность / компания')
                        ->maxLength(255),
                ]),
                // Фото выводится кружком 88×88, поэтому сразу режем в квадрат.
                FileUpload::make('photo')
                    ->label('Фото')
                    ->image()
                    ->avatar()
                    ->imageEditor()
                    ->imageCropAspectRatio('1:1')
                    ->automaticallyCropImagesToAspectRatio()
                    ->automaticallyResizeImagesToWidth('300')
                    ->automaticallyResizeImagesToHeight('300')
                    ->disk('public')
                    ->directory('reviews')
                    ->maxSize(2048),
                Toggle::make('is_published')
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
                ImageColumn::make('photo')
                    ->label('')
                    ->disk('public')
                    ->circular()
                    ->imageSize(40),
                TextColumn::make('author')
                    ->label('Автор')
                    ->description(fn (Review $record): string => $record->t('role', Locale::Default)),
                TextColumn::make('quote')
                    ->label('Отзыв')
                    ->state(fn (Review $record): string => $record->t('quote', Locale::Default))
                    ->limit(80)
                    ->wrap(),
                ToggleColumn::make('is_published')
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
            'index' => ManageReviews::route('/'),
        ];
    }
}

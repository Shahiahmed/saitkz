<?php

namespace App\Filament\Resources\Projects;

use App\Filament\Resources\Projects\Pages\CreateProject;
use App\Filament\Resources\Projects\Pages\EditProject;
use App\Filament\Resources\Projects\Pages\ListProjects;
use App\Models\Project;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

/**
 * Кейсы блока «Жұмыстар». Скриншот показывается в рамке браузера,
 * поэтому кроме картинки есть «адрес» для строки браузера.
 */
class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'Контент';

    protected static ?string $recordTitleAttribute = 'title';

    protected static ?string $modelLabel = 'кейс';

    protected static ?string $pluralModelLabel = 'Портфолио';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Текст')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label('Название')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('tag')
                            ->label('Метка над названием')
                            ->placeholder('+120 000 айлық оқырман')
                            ->maxLength(255),
                        Textarea::make('description')
                            ->label('Описание')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull(),
                        TextInput::make('url')
                            ->label('Ссылка на сайт')
                            ->helperText('Пусто — кнопки «Сайтқа өту» не будет (например, для брендинга).')
                            ->url()
                            ->maxLength(255),
                        TextInput::make('address_label')
                            ->label('Текст в адресной строке')
                            ->helperText('Пусто — возьмём домен из ссылки.')
                            ->placeholder('myd.kz / branding')
                            ->maxLength(255),
                    ]),
                Section::make('Скриншот')
                    ->columns(2)
                    ->schema([
                        FileUpload::make('image')
                            ->label('Картинка')
                            ->helperText('Квадрат, от 600×600. Сожмём до 1200 px по ширине.')
                            ->image()
                            ->imageEditor()
                            ->automaticallyResizeImagesMode('contain')
                            ->automaticallyResizeImagesToWidth('1200')
                            ->disk('public')
                            ->directory('projects')
                            ->maxSize(4096)
                            ->required(),
                        TextInput::make('image_alt')
                            ->label('Alt-текст')
                            ->helperText('Что на картинке — для поисковиков и скринридеров.')
                            ->maxLength(255),
                        Toggle::make('image_centered')
                            ->label('Логотип по центру')
                            ->helperText('Для картинок-логотипов: вписать по центру, а не на всю рамку.'),
                        Toggle::make('is_published')
                            ->label('Показывать на сайте')
                            ->default(true),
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
                ImageColumn::make('image')
                    ->label('')
                    ->disk('public')
                    ->imageSize(56),
                TextColumn::make('title')
                    ->label('Название')
                    ->description(fn (Project $record): ?string => $record->tag),
                TextColumn::make('url')
                    ->label('Сайт')
                    ->formatStateUsing(fn (Project $record): ?string => $record->host())
                    ->url(fn (Project $record): ?string => $record->url, shouldOpenInNewTab: true)
                    ->placeholder('—'),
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
            'index' => ListProjects::route('/'),
            'create' => CreateProject::route('/create'),
            'edit' => EditProject::route('/{record}/edit'),
        ];
    }
}

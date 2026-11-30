<?php

namespace App\Filament\Resources\Posts;

use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Posts\Pages\EditPost;
use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Models\Post;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static string|UnitEnum|null $navigationGroup = 'Контент';

    protected static ?string $recordTitleAttribute = 'title';

    protected static ?string $modelLabel = 'статья';

    protected static ?string $pluralModelLabel = 'Блог';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)->schema([
                    Group::make()
                        ->columnSpan(2)
                        ->schema([
                            Section::make()->schema([
                                // Пока статья новая, slug повторяет заголовок.
                                // У опубликованной его не трогаем: ссылка уже
                                // могла разойтись по соцсетям и поисковикам.
                                TextInput::make('title')
                                    ->label('Заголовок')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state, string $operation): void {
                                        // Если slug вписали руками — он уже не равен
                                        // slug старого заголовка, и мы его не перезапишем.
                                        $slugFollowsTitle = blank($get('slug')) || $get('slug') === Str::slug((string) $old);

                                        if ($operation === 'create' && $slugFollowsTitle) {
                                            $set('slug', Str::slug((string) $state));
                                        }
                                    }),
                                TextInput::make('slug')
                                    ->label('Адрес')
                                    ->prefix('sait.kz/blog/')
                                    ->required()
                                    ->alphaDash()
                                    ->maxLength(255)
                                    ->unique(ignoreRecord: true),
                                Textarea::make('excerpt')
                                    ->label('Краткое описание')
                                    ->helperText('Для списка статей и meta description. До 500 символов.')
                                    ->rows(2)
                                    ->maxLength(500),
                                RichEditor::make('body')
                                    ->label('Текст')
                                    ->fileAttachmentsDisk('public')
                                    ->fileAttachmentsDirectory('posts/attachments')
                                    ->fileAttachmentsVisibility('public'),
                            ]),
                        ]),
                    Group::make()
                        ->columnSpan(1)
                        ->schema([
                            Section::make('Публикация')->schema([
                                Toggle::make('is_published')
                                    ->label('Опубликовано'),
                                DatePicker::make('published_at')
                                    ->label('Дата')
                                    ->helperText('Будущая дата — статья появится в этот день.')
                                    ->native(false)
                                    ->displayFormat('d.m.Y')
                                    ->default(now())
                                    ->required(fn (Get $get): bool => (bool) $get('is_published')),
                            ]),
                            Section::make('Обложка')->schema([
                                FileUpload::make('cover')
                                    ->hiddenLabel()
                                    ->image()
                                    ->imageEditor()
                                    ->automaticallyResizeImagesMode('contain')
                                    ->automaticallyResizeImagesToWidth('1600')
                                    ->disk('public')
                                    ->directory('posts')
                                    ->maxSize(4096),
                            ]),
                        ]),
                ]),
            ])
            ->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                TextColumn::make('title')
                    ->label('Заголовок')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('published_at')
                    ->label('Дата')
                    ->date('d.m.Y')
                    ->sortable()
                    ->placeholder('—'),
                ToggleColumn::make('is_published')
                    ->label('Опубликовано'),
            ])
            ->filters([
                TernaryFilter::make('is_published')->label('Опубликовано'),
            ])
            ->recordActions([
                Action::make('open')
                    ->label('На сайте')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->color('gray')
                    ->url(fn (Post $record): string => route('blog.show', $record), shouldOpenInNewTab: true)
                    ->visible(fn (Post $record): bool => $record->isVisible()),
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
            'index' => ListPosts::route('/'),
            'create' => CreatePost::route('/create'),
            'edit' => EditPost::route('/{record}/edit'),
        ];
    }
}

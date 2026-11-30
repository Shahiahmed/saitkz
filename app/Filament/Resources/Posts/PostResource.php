<?php

namespace App\Filament\Resources\Posts;

use App\Enums\Locale;
use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Posts\Pages\EditPost;
use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Filament\Support\HasTranslatedRecordTitle;
use App\Filament\Support\LocaleTabs;
use App\Models\Post;
use App\Models\PostCategory;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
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
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use UnitEnum;

class PostResource extends Resource
{
    use HasTranslatedRecordTitle;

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
                                // Адрес один на все языки: /blog/slug, /ru/blog/slug…
                                // Пока статья новая, он повторяет английский
                                // заголовок (латиница — читаемый адрес), а если
                                // его нет — казахский. У сохранённой статьи slug
                                // не трогаем: ссылка уже могла разойтись по
                                // соцсетям и поисковикам.
                                TextInput::make('slug')
                                    ->label('Адрес')
                                    ->prefix('sait.kz/blog/')
                                    ->required()
                                    ->alphaDash()
                                    ->maxLength(255)
                                    ->unique(ignoreRecord: true),
                                LocaleTabs::make(fn (string $locale, bool $isDefault): array => [
                                    TextInput::make("title.{$locale}")
                                        ->label('Заголовок')
                                        ->required($isDefault)
                                        ->maxLength(255)
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state, string $operation) use ($locale): void {
                                            if ($operation !== 'create' || ! in_array($locale, ['en', Locale::Default->value], true)) {
                                                return;
                                            }

                                            // Казахский заголовок не перебивает уже введённый английский.
                                            if ($locale !== 'en' && filled($get('title.en'))) {
                                                return;
                                            }

                                            // Если slug вписали руками — он уже не равен
                                            // slug старого заголовка, и мы его не перезапишем.
                                            $slugFollowsTitle = blank($get('slug')) || $get('slug') === Str::slug((string) $old);

                                            if ($slugFollowsTitle) {
                                                $set('slug', Str::slug((string) $state));
                                            }
                                        }),
                                    Textarea::make("excerpt.{$locale}")
                                        ->label('Краткое описание')
                                        ->helperText('Для списка статей и meta description. До 500 символов.')
                                        ->rows(2)
                                        ->maxLength(500),
                                    RichEditor::make("body.{$locale}")
                                        ->label('Текст')
                                        ->fileAttachmentsDisk('public')
                                        ->fileAttachmentsDirectory('posts/attachments')
                                        ->fileAttachmentsVisibility('public'),
                                ]),
                            ]),
                        ]),
                    Group::make()
                        ->columnSpan(1)
                        ->schema([
                            Section::make('Публикация')->schema([
                                Select::make('post_category_id')
                                    ->label('Рубрика')
                                    ->relationship('category', 'slug')
                                    ->getOptionLabelFromRecordUsing(fn (PostCategory $record): string => $record->t('name', Locale::Default))
                                    ->native(false),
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
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with('category'))
            ->columns([
                TextColumn::make('title')
                    ->label('Заголовок')
                    ->state(fn (Post $record): string => $record->t('title', Locale::Default))
                    ->description(fn (Post $record): string => $record->category?->t('name', Locale::Default) ?? '')
                    ->searchable(query: LocaleTabs::search('title'))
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
                SelectFilter::make('post_category_id')
                    ->label('Рубрика')
                    ->relationship('category', 'slug')
                    ->getOptionLabelFromRecordUsing(fn (PostCategory $record): string => $record->t('name', Locale::Default)),
                TernaryFilter::make('is_published')->label('Опубликовано'),
            ])
            ->recordActions([
                Action::make('open')
                    ->label('На сайте')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->color('gray')
                    ->url(fn (Post $record): string => Locale::Default->route('blog.show', $record), shouldOpenInNewTab: true)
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

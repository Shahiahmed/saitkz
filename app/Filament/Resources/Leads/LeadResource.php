<?php

namespace App\Filament\Resources\Leads;

use App\Enums\LeadStatus;
use App\Enums\Locale;
use App\Filament\Resources\Leads\Pages\EditLead;
use App\Filament\Resources\Leads\Pages\ListLeads;
use App\Filament\Resources\Leads\Pages\ViewLead;
use App\Models\Lead;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\ToggleButtons;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

/**
 * Заявки с сайта. Создавать их в админке незачем — они приходят только
 * из формы, поэтому страницы create нет. Менеджер меняет лишь статус и
 * внутреннюю заметку; то, что прислал клиент, остаётся как было.
 */
class LeadResource extends Resource
{
    protected static ?string $model = Lead::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInboxArrowDown;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $modelLabel = 'заявка';

    protected static ?string $pluralModelLabel = 'Заявки';

    protected static ?int $navigationSort = 0;

    /** Бейдж в меню: сколько заявок ещё никто не взял в работу. */
    public static function getNavigationBadge(): ?string
    {
        $count = Lead::query()->where('status', LeadStatus::New)->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                ToggleButtons::make('status')
                    ->label('Статус')
                    ->options(LeadStatus::class)
                    ->inline()
                    ->required(),
                Textarea::make('note')
                    ->label('Заметка менеджера')
                    ->helperText('Видна только в админке: о чём договорились, когда перезвонить.')
                    ->rows(4)
                    ->columnSpanFull(),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Клиент')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('name')->label('Имя'),
                        TextEntry::make('phone')
                            ->label('Телефон')
                            ->url(fn (Lead $record): string => 'tel:'.preg_replace('/[^\d+]/', '', $record->phone))
                            ->copyable(),
                        TextEntry::make('email')
                            ->label('Email')
                            ->placeholder('—')
                            ->copyable(),
                        TextEntry::make('service')->label('Услуга')->placeholder('—'),
                        TextEntry::make('budget')->label('Бюджет')->placeholder('—'),
                        TextEntry::make('created_at')->label('Пришла')->dateTime('d.m.Y H:i'),
                        // С какой страницы и на каком языке писал клиент —
                        // чтобы ответить ему на том же языке и понимать,
                        // какие страницы приводят заявки.
                        TextEntry::make('page')
                            ->label('Страница')
                            ->url(fn (?string $state): ?string => $state ? url($state) : null, shouldOpenInNewTab: true)
                            ->placeholder('—'),
                        TextEntry::make('locale')
                            ->label('Язык')
                            ->formatStateUsing(fn (?string $state): string => Locale::tryFrom((string) $state)?->label() ?? '—')
                            ->placeholder('—'),
                        TextEntry::make('task')
                            ->label('Задача')
                            ->placeholder('—')
                            ->columnSpanFull(),
                    ]),
                Section::make('Расчёт калькулятора')
                    ->description('Пересчитан на сервере по ценам на момент заявки.')
                    ->visible(fn (Lead $record): bool => filled($record->estimate))
                    ->schema([
                        TextEntry::make('estimate_lines')
                            ->hiddenLabel()
                            ->state(fn (Lead $record): array => $record->estimateLines())
                            ->listWithLineBreaks()
                            ->bulleted(),
                        TextEntry::make('estimate_total')
                            ->label('Итого')
                            ->state(fn (Lead $record): string => $record->estimateTotalLabel())
                            ->weight('bold'),
                    ]),
                Section::make('Обработка')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('status')->label('Статус')->badge(),
                        TextEntry::make('updated_at')->label('Изменена')->dateTime('d.m.Y H:i'),
                        TextEntry::make('note')
                            ->label('Заметка')
                            ->placeholder('—')
                            ->columnSpanFull(),
                    ]),
                Section::make('Техническое')
                    ->collapsed()
                    ->columns(2)
                    ->schema([
                        TextEntry::make('ip')->label('IP')->placeholder('—'),
                        TextEntry::make('user_agent')->label('Браузер')->placeholder('—'),
                    ]),
            ])
            ->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Дата')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Имя')
                    ->description(fn (Lead $record): ?string => $record->email)
                    ->searchable(),
                TextColumn::make('phone')
                    ->label('Телефон')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('service')
                    ->label('Услуга')
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('budget')
                    ->label('Бюджет')
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('task')
                    ->label('Задача')
                    ->limit(50)
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),
                // Статус меняется прямо из списка — самое частое действие,
                // не стоит ради него открывать карточку.
                SelectColumn::make('status')
                    ->label('Статус')
                    ->options(LeadStatus::class)
                    ->selectablePlaceholder(false),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Статус')
                    ->options(LeadStatus::class),
            ])
            ->recordActions([
                ViewAction::make(),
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
            'index' => ListLeads::route('/'),
            'view' => ViewLead::route('/{record}'),
            'edit' => EditLead::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Seller\Resources;

use App\Filament\Seller\Resources\PayoutResource\Pages;
use App\Models\Payout;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class PayoutResource extends Resource
{
    protected static ?string $model = Payout::class;

    protected static ?string $navigationIcon = "heroicon-o-banknotes";

    protected static ?string $navigationLabel = "Payout";

    protected static ?string $modelLabel = "Payout";

    protected static ?string $pluralModelLabel = "Payout";

protected static ?int $navigationSort = 3;

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $sellerId = Auth::user()?->seller?->id;

        return parent::getEloquentQuery()->where('seller_id', $sellerId);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make("seller_id")
                    ->label("Penjual")
                    ->relationship("seller", "user.name")
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\TextInput::make("amount")
                    ->label("Jumlah")
                    ->required()
                    ->numeric()
                    ->prefix("Rp"),
                Forms\Components\Select::make("status")
                    ->label("Status")
                    ->options([
                        "pending" => "Menunggu",
                        "paid" => "Dibayar",
                        "failed" => "Gagal",
                    ])
                    ->required()
                    ->default("pending"),
                Forms\Components\TextInput::make("reference_number")
                    ->label("No Referensi")
                    ->maxLength(255),
                Forms\Components\Textarea::make("notes")
                    ->label("Catatan")
                    ->rows(3)
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make("seller.user.name")
                    ->label("Penjual")
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make("amount")
                    ->label("Jumlah")
                    ->money("idr")
                    ->sortable(),
                Tables\Columns\TextColumn::make("status")
                    ->label("Status")
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        "paid" => "success",
                        "pending" => "warning",
                        "failed" => "danger",
                        default => "gray",
                    }),
                Tables\Columns\TextColumn::make("reference_number")
                    ->label("No Referensi")
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make("created_at")
                    ->label("Tanggal")
                    ->date("d M Y")
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make("status")
                    ->label("Status")
                    ->options([
                        "pending" => "Menunggu",
                        "paid" => "Dibayar",
                        "failed" => "Gagal",
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort("created_at", "desc");
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            "index" => Pages\ListPayouts::route("/"),
            "view" => Pages\ViewPayout::route("/{record}"),
            "edit" => Pages\EditPayout::route("/{record}/edit"),
        ];
    }
}


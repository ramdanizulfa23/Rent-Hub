<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\PaymentResource\Pages;
use App\Models\Payment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static ?string $navigationIcon = "heroicon-o-credit-card";

    protected static ?string $navigationLabel = "Pembayaran";

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make("rental_id")
                    ->label("Sewaan")
                    ->relationship("rental", "id")
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\TextInput::make("amount")
                    ->label("Jumlah")
                    ->required()
                    ->numeric()
                    ->prefix("Rp"),
                Forms\Components\Select::make("method")
                    ->label("Metode")
                    ->options([
                        "midtrans" => "Midtrans",
                        "bank_transfer" => "Transfer Bank",
                        "cash" => "Tunai",
                    ])
                    ->required(),
                Forms\Components\Select::make("status")
                    ->label("Status")
                    ->options([
                        "pending" => "Menunggu",
                        "paid" => "Lunas",
                        "failed" => "Gagal",
                        "refunded" => "Refund",
                    ])
                    ->required()
                    ->default("pending"),
                Forms\Components\TextInput::make("transaction_id")
                    ->label("ID Transaksi")
                    ->maxLength(255),
                Forms\Components\DateTimePicker::make("paid_at")
                    ->label("Tanggal Bayar"),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make("rental.id")
                    ->label("Sewaan #")
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make("amount")
                    ->label("Jumlah")
                    ->money("idr")
                    ->sortable(),
                Tables\Columns\TextColumn::make("method")
                    ->label("Metode")
                    ->badge(),
                Tables\Columns\TextColumn::make("status")
                    ->label("Status")
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        "paid" => "success",
                        "pending" => "warning",
                        "failed" => "danger",
                        "refunded" => "info",
                        default => "gray",
                    }),
                Tables\Columns\TextColumn::make("transaction_id")
                    ->label("ID Transaksi")
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make("paid_at")
                    ->label("Tanggal Bayar")
                    ->dateTime("d M Y H:i")
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make("status")
                    ->label("Status")
                    ->options([
                        "pending" => "Menunggu",
                        "paid" => "Lunas",
                        "failed" => "Gagal",
                        "refunded" => "Refund",
                    ]),
            ])
->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            "index" => Pages\ListPayments::route("/"),
            "create" => Pages\CreatePayment::route("/create"),
            "edit" => Pages\EditPayment::route("/{record}/edit"),
            "view" => Pages\ViewPayment::route("/{record}"),
        ];
    }
}


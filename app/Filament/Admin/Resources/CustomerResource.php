<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\CustomerResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CustomerResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = "heroicon-o-users";

    protected static ?string $navigationLabel = "Pelanggan";

    protected static ?string $pluralModelLabel = "Pelanggan";

    protected static ?string $modelLabel = "Pelanggan";

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make("name")
                    ->label("Nama")
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make("email")
                    ->label("Email")
                    ->email()
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make("role")
                    ->label("Peran")
                    ->options([
                        "customer" => "Pelanggan",
                        "vendor" => "Vendor",
                        "admin" => "Admin",
                    ])
                    ->default("customer")
                    ->required(),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make("name")
                    ->label("Nama")
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make("email")
                    ->label("Email")
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make("role")
                    ->label("Peran")
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        "admin" => "danger",
                        "vendor" => "warning",
                        default => "success",
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make("seller.store_name")
                    ->label("Nama Toko")
                    ->placeholder("-")
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make("rentals_count")
                    ->label("Total Sewa")
                    ->counts("rentals")
                    ->sortable(),
                Tables\Columns\TextColumn::make("created_at")
                    ->label("Bergabung")
                    ->date("d M Y")
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make("role")
                    ->label("Peran")
                    ->options([
                        "customer" => "Pelanggan",
                        "vendor" => "Vendor",
                        "admin" => "Admin",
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
            "index" => Pages\ListCustomers::route("/"),
            "create" => Pages\CreateCustomer::route("/create"),
            "edit" => Pages\EditCustomer::route("/{record}/edit"),
            "view" => Pages\ViewCustomer::route("/{record}"),
        ];
    }
}
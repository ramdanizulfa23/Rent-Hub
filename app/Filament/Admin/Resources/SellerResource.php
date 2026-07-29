<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\SellerResource\Pages;
use App\Models\Seller;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SellerResource extends Resource
{
    protected static ?string $model = Seller::class;

    protected static ?string $navigationIcon = "heroicon-o-user-group";

    protected static ?string $navigationLabel = "Penjual";

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make("user_id")
                    ->label("User")
                    ->relationship("user", "name")
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\Textarea::make("description")
                    ->label("Deskripsi Toko")
                    ->rows(3),
                Forms\Components\TextInput::make("phone")
                    ->label("Telepon")
                    ->tel(),
                Forms\Components\TextInput::make("address")
                    ->label("Alamat")
                    ->columnSpanFull(),
                Forms\Components\Toggle::make("is_verified")
                    ->label("Terverifikasi")
                    ->default(false),
                Forms\Components\Select::make("tier")
                    ->label("Paket Tier")
                    ->options([
                        "free" => "Free",
                        "starter" => "Starter",
                        "bronze" => "Bronze",
                        "silver" => "Silver",
                        "premium" => "Premium",
                    ])
                    ->default("free"),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make("user.name")
                    ->label("Nama")
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make("phone")
                    ->label("Telepon"),
                Tables\Columns\IconColumn::make("is_verified")
                    ->label("Terverifikasi")
                    ->boolean(),
                Tables\Columns\TextColumn::make("tier")
                    ->label("Tier")
                    ->badge(),
                Tables\Columns\TextColumn::make("created_at")
                    ->label("Bergabung")
                    ->date("d M Y")
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make("tier")
                    ->label("Tier")
                    ->options([
                        "free" => "Free",
                        "starter" => "Starter",
                        "bronze" => "Bronze",
                        "silver" => "Silver",
                        "premium" => "Premium",
                    ]),
Tables\Filters\SelectFilter::make("is_verified")
                    ->label("Terverifikasi")
                    ->options([
                        1 => "Ya",
                        0 => "Tidak",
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
            "index" => Pages\ListSellers::route("/"),
            "view" => Pages\ViewSeller::route("/{record}"),
            "edit" => Pages\EditSeller::route("/{record}/edit"),
        ];
    }
}


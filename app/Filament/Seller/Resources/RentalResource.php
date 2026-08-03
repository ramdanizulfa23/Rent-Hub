<?php

namespace App\Filament\Seller\Resources;

use App\Filament\Seller\Resources\RentalResource\Pages;
use App\Models\Rental;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class RentalResource extends Resource
{
    protected static ?string $model = Rental::class;

    protected static ?string $navigationIcon = "heroicon-o-arrow-path";

    protected static ?string $navigationLabel = "Sewa Masuk";

    protected static ?string $modelLabel = "Penyewaan";

    protected static ?string $pluralModelLabel = "Penyewaan";

protected static ?int $navigationSort = 2;

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $sellerId = Auth::user()?->seller?->id;

        return parent::getEloquentQuery()->whereHas('item', fn ($q) => $q->where('seller_id', $sellerId));
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make("item_id")
                    ->label("Barang")
                    ->relationship("item", "name")
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\Select::make("user_id")
                    ->label("Penyewa")
                    ->relationship("user", "name")
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\TextInput::make("rental_start")
                    ->label("Tanggal Mulai")
                    ->required()
                    ->date(),
                Forms\Components\TextInput::make("rental_end")
                    ->label("Tanggal Selesai")
                    ->required()
                    ->date(),
                Forms\Components\TextInput::make("duration_days")
                    ->label("Durasi (Hari)")
                    ->required()
                    ->numeric()
                    ->default(1),
                Forms\Components\TextInput::make("total_amount")
                    ->label("Total")
                    ->required()
                    ->numeric()
                    ->prefix("Rp"),
                Forms\Components\Select::make("status")
                    ->label("Status")
                    ->options([
                        "pending" => "Menunggu",
                        "confirmed" => "Dikonfirmasi",
                        "completed" => "Selesai",
                        "cancelled" => "Dibatalkan",
                    ])
                    ->required()
                    ->default("pending"),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make("item.name")
                    ->label("Barang")
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make("user.name")
                    ->label("Penyewa")
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make("rental_start")
                    ->label("Tanggal Mulai")
                    ->date("d M Y")
                    ->sortable(),
                Tables\Columns\TextColumn::make("duration_days")
                    ->label("Durasi")
                    ->alignCenter(),
                Tables\Columns\TextColumn::make("total_amount")
                    ->label("Total")
                    ->money("idr")
                    ->sortable(),
                Tables\Columns\TextColumn::make("status")
                    ->label("Status")
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        "confirmed" => "info",
                        "completed" => "success",
                        "cancelled" => "danger",
                        default => "warning",
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make("status")
                    ->label("Status")
                    ->options([
                        "pending" => "Menunggu",
                        "confirmed" => "Dikonfirmasi",
                        "completed" => "Selesai",
                        "cancelled" => "Dibatalkan",
                    ]),
            ])
            ->headerActions([
                Tables\Actions\Action::make('export_csv')
                    ->label('Export CSV')
                    ->form([
                        Forms\Components\DatePicker::make('start_date')
                            ->label('Start Date'),
                        Forms\Components\DatePicker::make('end_date')
                            ->label('End Date'),
                    ])
                    ->action(function (array $data) {
                        $sellerId = auth()->user()?->seller?->id;

                        $query = \App\Models\Rental::with(['item.seller.user', 'user', 'item.category'])
                            ->whereHas('item', fn ($q) => $q->where('seller_id', $sellerId));

                        if (!empty($data['start_date']) && !empty($data['end_date'])) {
                            $query->whereBetween('start_date', [
                                $data['start_date']->startOfDay()->toDateTimeString(),
                                $data['end_date']->endOfDay()->toDateTimeString(),
                            ]);
                        } elseif (!empty($data['start_date'])) {
                            $query->where('start_date', '>=', $data['start_date']->startOfDay()->toDateTimeString());
                        } elseif (!empty($data['end_date'])) {
                            $query->where('start_date', '<=', $data['end_date']->endOfDay()->toDateTimeString());
                        }

                        $rows = $query->orderBy('start_date', 'desc')->get();

                        $filename = 'rentals_export_' . now()->format('Ymd_His') . '.csv';

                        $callback = function () use ($rows) {
                            $handle = fopen('php://output', 'w');
                            fputcsv($handle, [
                                'ID',
                                'Item',
                                'Vendor',
                                'Renter',
                                'Renter Email',
                                'Category',
                                'Start Date',
                                'End Date',
                                'Duration (days)',
                                'Total',
                                'Payment Method',
                                'Status',
                                'Payment Status',
                                'Late Fee',
                            ]);

                            foreach ($rows as $r) {
                                $vendorName = $r->item->seller->store_name ?? ($r->item->seller->user->name ?? '');
                                $category = $r->item->category->name ?? '';
                                $duration = $r->start_date && $r->end_date ? $r->start_date->diffInDays($r->end_date) : ($r->getDurationDaysAttribute() ?? 1);

                                fputcsv($handle, [
                                    $r->id,
                                    $r->item->name ?? '',
                                    $vendorName,
                                    $r->user->name ?? '',
                                    $r->user->email ?? '',
                                    $category,
                                    $r->start_date?->format('Y-m-d') ?? '',
                                    $r->end_date?->format('Y-m-d') ?? '',
                                    $duration,
                                    $r->total_price,
                                    $r->payment_method ?? '',
                                    $r->status,
                                    $r->payment_status,
                                    $r->late_fee ?? 0,
                                ]);
                            }

                            fclose($handle);
                        };

                        return response()->streamDownload($callback, $filename, ['Content-Type' => 'text/csv']);
                    })
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('return')
                    ->label('Tandai Dikembalikan')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->color('success')
                    ->form([
                        Forms\Components\Select::make('return_condition')
                            ->label('Kondisi Barang')
                            ->options([
                                'good' => 'Baik',
                                'damaged' => 'Rusak',
                                'lost' => 'Hilang',
                            ])
                            ->required(),
                        Forms\Components\TextInput::make('late_fee')
                            ->label('Denda Keterlambatan (Rp)')
                            ->numeric()
                            ->default(0)
                            ->prefix('Rp'),
                    ])
                    ->action(function (array $data, Rental $record): void {
                        $record->update([
                            'status' => 'completed',
                            'returned_at' => now(),
                            'return_condition' => $data['return_condition'],
                            'late_fee' => $data['late_fee'] ?? 0,
                        ]);
                    })
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort("rental_start", "desc");
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            "index" => Pages\ListRentals::route("/"),
            "view" => Pages\ViewRental::route("/{record}"),
            "edit" => Pages\EditRental::route("/{record}/edit"),
        ];
    }
}


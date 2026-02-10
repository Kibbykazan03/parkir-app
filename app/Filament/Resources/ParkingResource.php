<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ParkingResource\Pages;
use App\Filament\Resources\ParkingResource\RelationManagers;
use App\Models\Parking;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ParkingResource extends Resource
{
    protected static ?string $model = Parking::class;

    protected static ?string $navigationIcon = 'heroicon-o-collection';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                forms\components\TextInput::make('plate_number')
                    ->label('Plat Nomor')
                    ->required(),

                Forms\Components\Select::make('vehicle_type')
                    ->label('Jenis Kendaraan')
                    ->options([
                        'motor' => 'Motor',
                        'mobil' => 'Mobil',
                    ])
                    ->required(),

                Forms\Components\DateTimePicker::make('time_in')
                    ->label('Waktu Masuk')
                    ->default(now())
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('plate_number')
                    ->label('Plat Nomor'),

                Tables\Columns\TextColumn::make('vehicle_type')
                    ->label('Jenis'),

                Tables\Columns\TextColumn::make('time_in')
                    ->label('Masuk')
                    ->dateTime(),

                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'success' => 'in',
                        'danger' => 'out',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('keluar')
                    ->label('Keluar')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn($record) => $record->status === 'in')
                    ->action(function (Parking $record) {

                        $timeIn = \Carbon\Carbon::parse($record->time_in);
                        $timeOut = now();

                        $durasi = $timeIn->diffInHours($timeOut);
                        $durasi = max(1, $durasi);

                        $tarif = $record->vehicle_type === 'motor' ? 2000 : 5000;

                        $record->update([
                            'time_out' => $timeOut,
                            'price' => $durasi * $tarif,
                            'status' => 'out',
                        ]);
                    }),
            ])
        ;
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListParkings::route('/'),
            'create' => Pages\CreateParking::route('/create'),
            'edit' => Pages\EditParking::route('/{record}/edit'),
        ];
    }
}

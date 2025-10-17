<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PrescriptionResource\Pages;
use App\Models\Analyse;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;

class PrescriptionResource extends Resource
{
    protected static ?string $model = Prescription::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
              Select::make('patient_id')
    ->label('Patient')
    ->searchable()
    ->preload()
    ->options(
        Patient::all()->mapWithKeys(fn ($patient) => [
            $patient->id => "{$patient->prenom} {$patient->nom}",
        ])->toArray()
    )
    ->formatStateUsing(fn ($state) => $state ? (Patient::find($state)?->prenom . ' ' . Patient::find($state)?->nom) : 'Patient supprimé')
    ->required()
    ->placeholder('Sélectionner un patient'),


                Select::make('prescripteur_id')
    ->label('Prescripteur')
    ->searchable()
    ->preload()
    ->options(
        User::whereHas('roles', fn ($q) => $q->whereIn('name', ['Technicien', 'Biologiste']))
            ->pluck('name', 'id')
            ->toArray()
    )
    ->formatStateUsing(fn ($state) => $state ? (User::find($state)?->name ?? 'Prescripteur supprimé') : 'Prescripteur supprimé')
    ->required()
    ->placeholder('Sélectionner un prescripteur'),


                Repeater::make('analyses')
                    ->relationship('analyses')
                    ->schema([
                        Select::make('analyse_id')
                            ->label('Analyse')
                            ->searchable()
                            ->options(Analyse::pluck('nom', 'id')->toArray())
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                $analyse = Analyse::find($state);
                                $set('pivot.prix', $analyse?->prix ?? 0);
                            })
                            ->required(),

                        TextInput::make('pivot.prix')
                            ->label('Prix (FCFA)')
                            ->numeric()
                            ->disabled(),
                    ])
                    ->columns(2)
                    ->createItemButtonLabel('Ajouter une analyse')
                    ->reactive()
                    ->afterStateUpdated(function (callable $set, callable $get) {
                        $analyses = $get('analyses') ?? [];
                        $total = collect($analyses)->sum(fn ($item) => $item['pivot']['prix'] ?? 0);
                        $set('montant_total', $total);
                    }),

                TextInput::make('montant_total')
                    ->label('Montant total (FCFA)')
                    ->numeric()
                    ->disabled()
                    ->dehydrated(),

                Toggle::make('paye')->label('Payé'),
                Toggle::make('valide')->label('Validé'),
                Toggle::make('archivee')->label('Archivée'),
            ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                TextColumn::make('patient.nom')
                    ->label('Nom')
                    ->formatStateUsing(fn ($state, $record) => "{$record->patient->prenom} {$record->patient->nom}")
                    ->searchable()
                    ->sortable(),
                TextColumn::make('prescripteur.name')->label('Prescripteur')->searchable()->sortable(),
                TextColumn::make('montant_total')
                    ->label('Montant total (FCFA)')
                    ->sortable()
                    ->formatStateUsing(fn ($state) => number_format($state, 0, ',', ' ') . ' FCFA'),
                Tables\Columns\IconColumn::make('paye')->boolean()->label('Payé'),
                Tables\Columns\IconColumn::make('valide')->boolean()->label('Validé'),
                Tables\Columns\IconColumn::make('archivee')->boolean()->label('Archivée'),
                TextColumn::make('created_at')->dateTime('d/m/Y H:i')->label('Créée le')->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPrescriptions::route('/'),
            'create' => Pages\CreatePrescription::route('/create'),
            'edit' => Pages\EditPrescription::route('/{record}/edit'),
        ];
    }
}

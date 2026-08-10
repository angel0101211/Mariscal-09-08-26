<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AsistenciaResource\Pages;
use App\Models\Alumno;
use App\Models\Asistencia;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AsistenciaResource extends Resource
{
    protected static ?string $model = Asistencia::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationLabel = 'Reportes';

    protected static ?string $modelLabel = 'Asistencia';

    protected static ?string $pluralModelLabel = 'Reportes de asistencia';

    protected static ?string $navigationGroup = 'Control Escolar';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('alumno_id')
                    ->label('Alumno')
                    ->options(fn () => Alumno::query()
                        ->get()
                        ->mapWithKeys(fn ($a) => [$a->id => "{$a->matricula} - {$a->nombre} {$a->apellido_paterno}"]))
                    ->searchable()
                    ->required(),

                Forms\Components\DatePicker::make('fecha')
                    ->required()
                    ->default(now()),

                Forms\Components\TimePicker::make('hora_entrada'),

                Forms\Components\TimePicker::make('hora_salida'),

                Forms\Components\Select::make('estado')
                    ->options([
                        'Presente' => 'Presente',
                        'Retardo' => 'Retardo',
                        'Falta' => 'Falta',
                    ])
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('alumno.matricula')
                    ->label('Matrícula')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('alumno.nombre')
                    ->label('Alumno')
                    ->formatStateUsing(fn ($record) => "{$record->alumno->nombre} {$record->alumno->apellido_paterno} {$record->alumno->apellido_materno}")
                    ->searchable(query: fn ($query, $search) => $query->orWhereHas('alumno', fn ($q) => $q
                        ->where('nombre', 'like', "%{$search}%")
                        ->orWhere('apellido_paterno', 'like', "%{$search}%")
                        ->orWhere('apellido_materno', 'like', "%{$search}%"))),

                Tables\Columns\TextColumn::make('alumno.grupo')
                    ->label('Grupo')
                    ->badge(),

                Tables\Columns\TextColumn::make('fecha')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('hora_entrada')
                    ->label('Entrada')
                    ->time('H:i'),

                Tables\Columns\TextColumn::make('hora_salida')
                    ->label('Salida')
                    ->time('H:i'),

                Tables\Columns\TextColumn::make('estado')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Presente' => 'success',
                        'Retardo' => 'warning',
                        'Falta' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('estado')
                    ->options([
                        'Presente' => 'Presente',
                        'Retardo' => 'Retardo',
                        'Falta' => 'Falta',
                    ]),

                Tables\Filters\SelectFilter::make('grupo')
                    ->label('Grupo')
                    ->relationship('alumno', 'grupo'),

                Tables\Filters\Filter::make('fecha')
                    ->form([
                        Forms\Components\DatePicker::make('desde'),
                        Forms\Components\DatePicker::make('hasta'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['desde'] ?? null, fn ($q, $date) => $q->whereDate('fecha', '>=', $date))
                            ->when($data['hasta'] ?? null, fn ($q, $date) => $q->whereDate('fecha', '<=', $date));
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('fecha', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAsistencias::route('/'),
            'create' => Pages\CreateAsistencia::route('/create'),
            'edit' => Pages\EditAsistencia::route('/{record}/edit'),
        ];
    }
}

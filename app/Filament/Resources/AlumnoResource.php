<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AlumnoResource\Pages;
use App\Models\Alumno;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AlumnoResource extends Resource
{
    protected static ?string $model = Alumno::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Alumnos';

    protected static ?string $modelLabel = 'Alumno';

    protected static ?string $pluralModelLabel = 'Alumnos';

    protected static ?string $navigationGroup = 'Control Escolar';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Datos del alumno')
                    ->columns(2)
                    ->schema([
                        Forms\Components\FileUpload::make('foto')
                            ->label('Fotografía')
                            ->image()
                            ->avatar()
                            ->directory('alumnos')
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('matricula')
                            ->label('Matrícula')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        Forms\Components\TextInput::make('nombre')
                            ->label('Nombre(s)')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('apellido_paterno')
                            ->label('Apellido paterno')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('apellido_materno')
                            ->label('Apellido materno')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('correo')
                            ->label('Correo electrónico')
                            ->email()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('correo_tutor')
                            ->label('Correo del tutor')
                            ->helperText('Se le notificará cada vez que el alumno registre entrada o salida.')
                            ->email()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('telefono')
                            ->label('Teléfono')
                            ->tel()
                            ->maxLength(255),
                    ]),

                Forms\Components\Section::make('Datos escolares')
                    ->columns(3)
                    ->schema([
                        Forms\Components\TextInput::make('grupo')
                            ->label('Grupo')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Ej. 1°A'),

                        Forms\Components\Select::make('semestre')
                            ->label('Semestre')
                            ->options(collect(range(1, 6))->mapWithKeys(fn ($n) => [$n => $n]))
                            ->required(),

                        Forms\Components\Select::make('turno')
                            ->label('Turno')
                            ->options([
                                'Matutino' => 'Matutino',
                                'Vespertino' => 'Vespertino',
                            ])
                            ->required(),

                        Forms\Components\Toggle::make('estado')
                            ->label('Alumno activo')
                            ->default(true)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('foto')
                    ->label('')
                    ->circular()
                    ->defaultImageUrl(fn ($record) => 'https://ui-avatars.com/api/?name=' . urlencode($record->nombre . ' ' . $record->apellido_paterno)),

                Tables\Columns\TextColumn::make('matricula')
                    ->label('Matrícula')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('nombre')
                    ->label('Nombre')
                    ->formatStateUsing(fn ($record) => "{$record->nombre} {$record->apellido_paterno} {$record->apellido_materno}")
                    ->searchable(['nombre', 'apellido_paterno', 'apellido_materno'])
                    ->sortable(),

                Tables\Columns\TextColumn::make('grupo')
                    ->label('Grupo')
                    ->badge()
                    ->sortable(),

                Tables\Columns\TextColumn::make('semestre')
                    ->label('Semestre')
                    ->sortable(),

                Tables\Columns\TextColumn::make('turno')
                    ->label('Turno')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'Matutino' ? 'warning' : 'info'),

                Tables\Columns\TextColumn::make('correo')
                    ->label('Correo')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('correo_tutor')
                    ->label('Correo del tutor')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('telefono')
                    ->label('Teléfono')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\IconColumn::make('estado')
                    ->label('Activo')
                    ->boolean(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Registrado')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('grupo')
                    ->label('Grupo')
                    ->options(fn () => Alumno::query()->distinct()->pluck('grupo', 'grupo')->toArray()),

                Tables\Filters\SelectFilter::make('semestre')
                    ->label('Semestre')
                    ->options(collect(range(1, 6))->mapWithKeys(fn ($n) => [$n => $n])),

                Tables\Filters\SelectFilter::make('turno')
                    ->label('Turno')
                    ->options([
                        'Matutino' => 'Matutino',
                        'Vespertino' => 'Vespertino',
                    ]),

                Tables\Filters\TernaryFilter::make('estado')
                    ->label('Estado')
                    ->placeholder('Todos')
                    ->trueLabel('Activos')
                    ->falseLabel('Inactivos'),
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
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListAlumnos::route('/'),
            'create' => Pages\CreateAlumno::route('/create'),
            'edit' => Pages\EditAlumno::route('/{record}/edit'),
        ];
    }
}

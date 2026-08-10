<?php

namespace App\Filament\Pages;

use App\Models\Configuracion as ConfiguracionModel;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class Configuracion extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'Configuración';

    protected static ?string $navigationGroup = 'Control Escolar';

    protected static ?int $navigationSort = 4;

    protected static string $view = 'filament.pages.configuracion';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(ConfiguracionModel::actual()->toArray());
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Datos de la institución')
                    ->columns(2)
                    ->schema([
                        TextInput::make('nombre_institucion')
                            ->label('Nombre de la institución')
                            ->required(),

                        TextInput::make('correo_contacto')
                            ->label('Correo de contacto')
                            ->email(),
                    ]),

                Section::make('Horarios escolares')
                    ->columns(3)
                    ->schema([
                        TimePicker::make('hora_entrada')->label('Hora de entrada'),
                        TimePicker::make('hora_limite')->label('Hora límite'),
                        TimePicker::make('hora_salida')->label('Hora de salida'),
                    ]),

                Section::make('Configuración QR')
                    ->columns(3)
                    ->schema([
                        Toggle::make('qr_mostrar_nombre')->label('Mostrar nombre del alumno'),
                        Toggle::make('qr_mostrar_grupo')->label('Mostrar grupo'),
                        Toggle::make('qr_mostrar_foto')->label('Mostrar fotografía'),
                    ]),
            ])
            ->statePath('data');
    }

    public function guardar(): void
    {
        ConfiguracionModel::actual()->update($this->form->getState());

        Notification::make()
            ->title('Configuración guardada')
            ->success()
            ->send();
    }
}

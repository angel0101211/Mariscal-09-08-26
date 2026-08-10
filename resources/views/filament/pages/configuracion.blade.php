<x-filament-panels::page>
    <form wire:submit="guardar">
        {{ $this->form }}

        <x-filament::button type="submit" class="mt-6">
            Guardar cambios
        </x-filament::button>
    </form>
</x-filament-panels::page>

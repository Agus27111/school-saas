<x-filament-panels::page>
    <div class="max-w-4xl space-y-6">
        {{ $this->form }}

        <div class="flex justify-end">
            <x-filament::button wire:click="save">
                Simpan Perubahan
            </x-filament::button>
        </div>
    </div>
</x-filament-panels::page>

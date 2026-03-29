<x-filament-panels::page>
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-filament::section>
                <x-slot name="heading">
                    Estadísticas Generales
                </x-slot>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Asistencias a Eventos</h3>
                        <p class="text-3xl font-bold text-blue-600">{{ $this->getTotalAsistenciasEventos() }}</p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Asistencias a Grupos</h3>
                        <p class="text-3xl font-bold text-green-600">{{ $this->getTotalAsistenciasGrupos() }}</p>
                    </div>
                </div>
            </x-filament::section>

            <x-filament::section>
                <x-slot name="heading">
                    Asistencias por Evento
                </x-slot>

                <div class="space-y-2">
                    @foreach($this->getAsistenciasPorEvento() as $evento)
                        <div class="flex justify-between items-center p-2 bg-gray-50 dark:bg-gray-700 rounded">
                            <span class="font-medium">{{ $evento->evento }}</span>
                            <span class="text-lg font-bold text-blue-600">{{ $evento->total }}</span>
                        </div>
                    @endforeach
                </div>
            </x-filament::section>

            <x-filament::section>
                <x-slot name="heading">
                    Asistencias por Grupo
                </x-slot>

                <div class="space-y-2">
                    @foreach($this->getAsistenciasPorGrupo() as $grupo)
                        <div class="flex justify-between items-center p-2 bg-gray-50 dark:bg-gray-700 rounded">
                            <span class="font-medium">{{ $grupo->grupo }}</span>
                            <span class="text-lg font-bold text-green-600">{{ $grupo->total }}</span>
                        </div>
                    @endforeach
                </div>
            </x-filament::section>
        </div>
    </div>
</x-filament-panels::page>
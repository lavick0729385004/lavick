<div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Dashboard Builder</h1>
        <button wire:click="$toggle('isEditing')" class="px-4 py-2 {{ $isEditing ? 'bg-gray-600' : 'bg-blue-600' }} text-white rounded-lg hover:bg-opacity-90">
            {{ $isEditing ? 'Done Editing' : 'Edit Dashboard' }}
        </button>
    </div>

    @if($isEditing)
        <div class="mb-6 bg-blue-50 rounded-lg p-4">
            <h3 class="font-bold mb-3">Available Widgets</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                @foreach($availableWidgets as $type => $label)
                    <button wire:click="addWidget('{{ $type }}')" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm">
                        + {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Dashboard Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach($widgets as $widget)
            <div class="col-span-{{ $widget->width }} relative {{ $isEditing ? 'ring-2 ring-blue-400' : '' }}">
                <div class="bg-white rounded-lg shadow p-6 h-full">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="font-bold">{{ $widget->title }}</h3>
                        @if($isEditing)
                            <button wire:click="removeWidget({{ $widget->id }})" class="text-red-600 hover:text-red-900">×</button>
                        @endif
                    </div>
                    <div class="bg-gray-100 rounded h-48 flex items-center justify-center">
                        <p class="text-gray-500 text-sm">{{ $widget->widget_type }} widget</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if($isEditing)
        <div class="mt-6 flex justify-end">
            <button wire:click="saveDashboard" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                Save Dashboard
            </button>
        </div>
    @endif
</div>

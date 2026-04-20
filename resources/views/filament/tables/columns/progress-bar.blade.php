@php
    $state = $getState();
    $color = match (true) {
        $state >= 100 => 'rgb(34, 197, 94)', // success (green-500)
        $state >= 50 => 'rgb(234, 179, 8)',  // warning (yellow-500)
        default => 'rgb(239, 68, 68)',       // danger (red-500)
    };
@endphp

<div class="flex items-center w-full gap-x-3">
    <div class="flex-1 h-2 bg-gray-200 rounded-full dark:bg-gray-700 overflow-hidden">
        <div 
            class="h-full transition-all duration-500 ease-out rounded-full" 
            style="width: {{ $state }}%; background-color: {{ $color }}; box-shadow: 0 0 10px {{ $color }}44;"
        ></div>
    </div>
    <span class="text-xs font-semibold text-gray-500 dark:text-gray-400">
        {{ $state }}%
    </span>
</div>

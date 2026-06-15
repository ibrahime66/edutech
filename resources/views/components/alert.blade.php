@props([
    'type' => 'info', // info, success, warning, error
    'message' => '',
    'icon' => null,
    'dismissible' => true,
    'autoClose' => 5000
])

@php
    $colors = [
        'info' => ['bg' => 'bg-blue-50', 'darkBg' => 'dark:bg-blue-900/20', 'border' => 'border-blue-200', 'darkBorder' => 'dark:border-blue-800', 'text' => 'text-blue-800', 'darkText' => 'dark:text-blue-100', 'icon' => '📘'],
        'success' => ['bg' => 'bg-green-50', 'darkBg' => 'dark:bg-green-900/20', 'border' => 'border-green-200', 'darkBorder' => 'dark:border-green-800', 'text' => 'text-green-800', 'darkText' => 'dark:text-green-100', 'icon' => '✅'],
        'warning' => ['bg' => 'bg-amber-50', 'darkBg' => 'dark:bg-amber-900/20', 'border' => 'border-amber-200', 'darkBorder' => 'dark:border-amber-800', 'text' => 'text-amber-800', 'darkText' => 'dark:text-amber-100', 'icon' => '⚠️'],
        'error' => ['bg' => 'bg-red-50', 'darkBg' => 'dark:bg-red-900/20', 'border' => 'border-red-200', 'darkBorder' => 'dark:border-red-800', 'text' => 'text-red-800', 'darkText' => 'dark:text-red-100', 'icon' => '❌'],
    ];
    
    $config = $colors[$type] ?? $colors['info'];
    $displayIcon = $icon ?? $config['icon'];
@endphp

<div x-data="{ show: true }" 
     x-show="show"
     @if($autoClose)
         x-init="setTimeout(() => show = false, {{ $autoClose }})"
     @endif
     x-transition:enter="transform ease-out duration-300"
     x-transition:enter-start="translate-y-2 opacity-0"
     x-transition:enter-end="translate-y-0 opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed top-4 right-4 z-50 max-w-md">
    
    <div class="{{ $config['bg'] }} {{ $config['darkBg'] }} border-l-4 {{ $config['border'] }} {{ $config['darkBorder'] }} rounded-lg shadow-lg p-4">
        <div class="flex items-start gap-3">
            <div class="flex-shrink-0 text-xl">
                {{ $displayIcon }}
            </div>
            <div class="flex-1">
                <p class="text-sm font-medium {{ $config['text'] }} {{ $config['darkText'] }}">
                    {{ $message ?? $slot }}
                </p>
            </div>
            @if($dismissible)
                <button @click="show = false" class="ml-3 inline-flex {{ $config['text'] }} {{ $config['darkText'] }} hover:opacity-70 transition-opacity">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                    </svg>
                </button>
            @endif
        </div>
    </div>
</div>

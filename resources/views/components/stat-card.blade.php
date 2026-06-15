@props([
    'icon' => '📊',
    'title' => 'Statistique',
    'value' => '0',
    'subtitle' => 'Info',
    'change' => '+0%',
    'color' => 'blue' // blue, purple, amber, green, red
])

<div class="group bg-gradient-to-br 
    @if($color === 'blue') from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-900/10 border-blue-200 dark:border-blue-800
    @elseif($color === 'purple') from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-900/10 border-purple-200 dark:border-purple-800
    @elseif($color === 'amber') from-amber-50 to-amber-100 dark:from-amber-900/20 dark:to-amber-900/10 border-amber-200 dark:border-amber-800
    @elseif($color === 'green') from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-900/10 border-green-200 dark:border-green-800
    @else from-red-50 to-red-100 dark:from-red-900/20 dark:to-red-900/10 border-red-200 dark:border-red-800
    @endif
    rounded-xl p-6 border hover:shadow-lg transition-all duration-300 cursor-pointer">
    
    <div class="flex items-center justify-between mb-4">
        <div class="w-12 h-12 
            @if($color === 'blue') bg-blue-500
            @elseif($color === 'purple') bg-purple-500
            @elseif($color === 'amber') bg-amber-500
            @elseif($color === 'green') bg-green-500
            @else bg-red-500
            @endif
            rounded-lg flex items-center justify-center text-white text-xl group-hover:scale-110 transition-transform">
            {{ $icon }}
        </div>
        
        @if(str_starts_with($change, '+'))
            <span class="text-xs font-semibold px-2 py-1 
                @if($color === 'blue') bg-blue-500/10 text-blue-600 dark:text-blue-300
                @elseif($color === 'purple') bg-purple-500/10 text-purple-600 dark:text-purple-300
                @elseif($color === 'amber') bg-amber-500/10 text-amber-600 dark:text-amber-300
                @elseif($color === 'green') bg-green-500/10 text-green-600 dark:text-green-300
                @else bg-red-500/10 text-red-600 dark:text-red-300
                @endif
                rounded-full">
                {{ $change }}
            </span>
        @else
            <span class="text-xs font-semibold px-2 py-1 bg-red-500/10 text-red-600 dark:text-red-300 rounded-full">
                {{ $change }}
            </span>
        @endif
    </div>
    
    <h3 class="text-sm text-gray-600 dark:text-gray-400 font-medium mb-1">{{ $title }}</h3>
    <p class="text-3xl font-bold text-gray-900 dark:text-white mb-2">{{ $value }}</p>
    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $subtitle }}</p>
</div>

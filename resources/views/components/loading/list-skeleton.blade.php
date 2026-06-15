{{-- Skeleton Loader pour listes --}}
<div class="space-y-3">
    @for($i = 0; $i < ($count ?? 3); $i++)
        <div class="p-3 bg-gray-50 rounded-lg animate-pulse">
            <div class="flex items-center space-x-3">
                <div class="h-10 w-10 bg-gray-200 rounded-full"></div>
                <div class="flex-1 space-y-2">
                    <div class="h-3 bg-gray-300 rounded w-1/2"></div>
                    <div class="h-2 bg-gray-200 rounded w-3/4"></div>
                </div>
            </div>
        </div>
    @endfor
</div>

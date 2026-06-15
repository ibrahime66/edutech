{{-- Component pour afficher les images de cours avec gestion d'erreur --}}
@props([
    'src',
    'alt' => 'Image du cours',
    'class' => 'w-full h-full object-cover',
    'fallback' => null
])

@php
    // Si pas de src, utiliser un placeholder basé sur le alt
    $imageUrl = $src ?? 'https://ui-avatars.com/api/?name=' . urlencode($alt) . '&size=800&background=4f46e5&color=fff&bold=true&format=svg';
    
    // Fallback personnalisé
    $fallbackUrl = $fallback ?? 'https://ui-avatars.com/api/?name=' . urlencode($alt) . '&size=800&background=6b7280&color=fff&bold=true&format=svg';
@endphp

<img 
    src="{{ $imageUrl }}" 
    alt="{{ $alt }}"
    {{ $attributes->merge(['class' => $class]) }}
    onerror="this.onerror=null; this.src='{{ $fallbackUrl }}';"
    loading="lazy"
>

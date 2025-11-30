@php
    $variant = $variant ?? 'badge';

    $styles = [
        'easy' => [
            'badge' => 'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400',
            'text' => 'text-green-600 dark:text-green-400 text-xs font-semibold uppercase'
        ],
        'medium' => [
            'badge' => 'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400',
            'text' => 'text-amber-600 dark:text-amber-400 text-xs font-semibold uppercase'
        ],
        'hard' => [
            'badge' => 'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400',
            'text' => 'text-red-600 dark:text-red-400 text-xs font-semibold uppercase'
        ],
    ];

    $difficultyKey = $difficulty ?? 'medium';
    $difficultyKey = array_key_exists($difficultyKey, $styles) ? $difficultyKey : 'medium';

    $class = $styles[$difficultyKey][$variant] ?? $styles[$difficultyKey]['badge'];
@endphp

<span class="{{ $class }}">
    {{ ucfirst($difficultyKey) }}
</span>

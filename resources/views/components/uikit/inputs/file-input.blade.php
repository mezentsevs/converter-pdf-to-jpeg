@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-gray-100 dark:bg-gray-900 dark:text-gray-300 rounded-xs shadow-xs file:mr-4 file:py-2 file:px-4 file:rounded-xs file:border-0 file:bg-gray-200 dark:file:bg-gray-700 file:text-sm file:font-medium file:text-gray-700 dark:file:text-gray-300 file:cursor-pointer']) }}>

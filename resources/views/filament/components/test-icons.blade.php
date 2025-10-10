@php
    use Filament\Support\Icons\Heroicon;
@endphp

<div class="p-6 space-y-6">
    <div class="text-center mb-8">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-2">Icon Test</h2>
        <p class="text-sm text-gray-600 dark:text-gray-400">Testing various Heroicons rendering</p>
    </div>

    {{-- Testing Filament Icon Component --}}
    <div class="mt-8 border-t border-gray-200 dark:border-gray-700 pt-8">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Filament Icon Component Test</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            {{-- Test x-filament::icon with solid variant --}}
            <div class="flex flex-col items-center gap-3 p-4 bg-gray-50 dark:bg-gray-800 rounded-lg">
                <div
                    class="w-12 h-12 bg-purple-500/10 dark:bg-purple-500/20 rounded-full flex items-center justify-center">
                    {{-- <x-filament::icon icon="heroicon-s-clock" class="w-8 h-8 text-purple-600 dark:text-purple-400" /> --}}
                    <x-filament::badge :icon="Heroicon::Star">
                        Star
                    </x-filament::badge>
                </div>
                <span class="text-xs font-medium text-gray-700 dark:text-gray-300">Filament solid</span>
            </div>

            {{-- Test x-filament::icon with outline variant --}}
            <div class="flex flex-col items-center gap-3 p-4 bg-gray-50 dark:bg-gray-800 rounded-lg">
                <div class="w-12 h-12 bg-blue-500/10 dark:bg-blue-500/20 rounded-full flex items-center justify-center">
                    <x-filament::icon icon="heroicon-o-heart" class="w-8 h-8 text-blue-600 dark:text-blue-400" />
                </div>
                <span class="text-xs font-medium text-gray-700 dark:text-gray-300">Filament outline</span>
            </div>

            {{-- Test x-filament::icon with mini variant --}}
            <div class="flex flex-col items-center gap-3 p-4 bg-gray-50 dark:bg-gray-800 rounded-lg">
                <div
                    class="w-12 h-12 bg-amber-500/10 dark:bg-amber-500/20 rounded-full flex items-center justify-center">
                    <x-filament::icon icon="heroicon-m-star" class="w-8 h-8 text-amber-600 dark:text-amber-400" />
                </div>
                <span class="text-xs font-medium text-gray-700 dark:text-gray-300">Filament mini</span>
            </div>

            {{-- Test x-filament::icon with attributes --}}
            <div class="flex flex-col items-center gap-3 p-4 bg-gray-50 dark:bg-gray-800 rounded-lg">
                <div class="w-12 h-12 bg-rose-500/10 dark:bg-rose-500/20 rounded-full flex items-center justify-center">
                    <x-filament::icon icon="heroicon-s-fire" class="w-8 h-8 text-rose-600 dark:text-rose-400"
                        data-test="custom-attr" />
                </div>
                <span class="text-xs font-medium text-gray-700 dark:text-gray-300">Filament custom</span>
            </div>
        </div>
    </div>

    <div class="mt-8 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
        <div class="flex items-center gap-3">
            <x-heroicon-o-check-badge class="w-6 h-6 text-green-600 dark:text-green-400" />
            <p class="text-sm text-green-800 dark:text-green-200 font-medium">
                If you can see all icons above (Filament icon component), the icon rendering is working correctly! ✓
            </p>
        </div>
    </div>

    <div class="mt-4 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
        <div class="flex items-start gap-3">
            <x-heroicon-o-information-circle class="w-5 h-5 text-blue-600 dark:text-blue-400 mt-0.5" />
            <div class="text-xs text-blue-800 dark:text-blue-200">
                <p class="font-semibold mb-1">How to check the HTML:</p>
                <ol class="list-decimal list-inside space-y-1">
                    <li>Right-click on any icon above</li>
                    <li>Select "Inspect" or "Inspect Element"</li>
                    <li>Look for <code class="px-1 py-0.5 bg-blue-100 dark:bg-blue-800 rounded">&lt;svg&gt;</code> tags
                        in the developer tools</li>
                    <li>Verify the classes and SVG paths are present</li>
                </ol>
            </div>
        </div>
    </div>
</div>

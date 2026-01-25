<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="antialiased bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200 min-h-screen flex items-center justify-center">
        <div class="max-w-6xl w-full p-6">
            <header class="mb-8 text-center">
                <h1 class="text-4xl font-bold mb-2">{{ config('app.name', 'Library System') }}</h1>
                <p class="text-lg opacity-75">Modular Monolith Foundation</p>
            </header>

            <main>
                @yield('content')
                
                @if(!View::hasSection('content'))
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @php
                        $navigation = app(\App\Modules\Core\Support\ModuleManager::class)->navigation();
                    @endphp

                    @forelse($navigation as $nav)
                        <a href="{{ $nav['path'] }}" class="block p-6 bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-lg transition duration-200">
                            <h2 class="text-2xl font-semibold mb-2">{{ $nav['label'] }}</h2>
                            <span class="text-blue-500 hover:underline">Access Module &rarr;</span>
                        </a>
                    @empty
                        <div class="col-span-full text-center p-12 bg-white dark:bg-gray-800 rounded-lg shadow border-2 border-dashed border-gray-300 dark:border-gray-700">
                            <h3 class="text-xl font-medium mb-2">No UI Modules Enabled</h3>
                            <p class="opacity-75">Create and enable a UI module to see it here.</p>
                            <div class="mt-4 text-sm font-mono bg-gray-100 dark:bg-gray-900 p-2 rounded inline-block">
                                php artisan make:module
                            </div>
                        </div>
                    @endforelse
                </div>
                @endif
            </main>

            <footer class="mt-12 text-center text-sm opacity-50">
                <p>Powered by Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})</p>
                <p class="mt-1">Core Module Status: <span class="text-green-500">Active</span></p>
            </footer>
        </div>
    </body>
</html>

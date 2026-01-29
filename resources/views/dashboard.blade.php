<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">

                <!-- Header -->
                <div class="flex items-center mb-4">
                    <!-- Jetstream Logo -->
                      <img src="js.png" class="w-8 mr-2">
                    <h1 class="text-2xl font-bold">
                        Laravel <span class="text-gray-500 font-normal">Jetstream</span>
                    </h1>
                </div>

                <p class="text-gray-700 text-lg mb-2">
                    Welcome to your Jetstream application!
                </p>

                <p class="text-gray-500 mb-8 text-sm">
                    Laravel Jetstream provides a beautiful, robust starting point for your next Laravel application.
                    Laravel is designed to help you build your application using a development environment that is simple,
                    powerful, and enjoyable.
                </p>

                <!-- Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- Documentation -->
                    <div class="border rounded-lg p-4">
                        <div class="flex items-center mb-2">
                            <svg class="w-6 h-6 text-gray-500 mr-2" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="1.5"
                                      d="M12 6.253v13m0-13
                                      C10.832 5.477 9.246 5 7.5 5
                                      S4.168 5.477 3 6.253v13
                                      C4.168 18.477 5.754 18 7.5 18
                                      s3.332.477 4.5 1.253m0-13
                                      C13.168 5.477 14.754 5 16.5 5
                                      s3.332.477 4.5 1.253v13
                                      C19.832 18.477 18.246 18 16.5 18
                                      s-3.332.477-4.5 1.253"/>
                            </svg>
                            <h3 class="font-semibold">Documentation</h3>
                        </div>

                        <p class="text-sm text-gray-500 mb-2">
                            Laravel has wonderful documentation covering every aspect of the framework.
                        </p>

                        <a href="https://laravel.com/docs" target="_blank"
                           class="text-indigo-600 text-sm hover:underline">
                            Explore the documentation →
                        </a>
                    </div>

                    <!-- Laracasts -->
                    <div class="border rounded-lg p-4">
                        <div class="flex items-center mb-2">
                            <svg class="w-6 h-6 text-gray-500 mr-2" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="1.5"
                                      d="M15 10l4.553-2.276
                                      A1 1 0 0121 8.618v6.764
                                      a1 1 0 01-1.447.894L15 14
                                      M4 6h8a2 2 0 012 2v8
                                      a2 2 0 01-2 2H4
                                      a2 2 0 01-2-2V8
                                      a2 2 0 012-2z"/>
                            </svg>
                            <h3 class="font-semibold">Laracasts</h3>
                        </div>

                        <p class="text-sm text-gray-500 mb-2">
                            Laracasts offers thousands of video tutorials on Laravel, PHP, and JavaScript development.
                        </p>

                        <a href="https://laracasts.com" target="_blank"
                           class="text-indigo-600 text-sm hover:underline">
                            Start watching Laracasts →
                        </a>
                    </div>

                </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

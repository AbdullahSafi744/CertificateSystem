<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

<div class="flex min-h-screen bg-gray-100 dark:bg-gray-900">
    
    <aside class="w-500 bg-white dark:bg-gray-800 shadow-md flex flex-col">
        <div class="h-16 flex items-center justify-center border-b dark:border-gray-700">
            <span class="text-xl font-bold text-gray-800 dark:text-gray-200">Certify App</span>
        </div>
        
        <nav class="flex-1 p-4 space-y-2">
            <a href="#" class="block px-4 py-2 rounded-lg bg-indigo-500 text-white font-medium">Dashboard</a>
            <a href="{{route('templates.create')}}" class="block px-4 py-2 rounded-lg text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Templates</a>
            <a href="{{route('students.create')}}" class="block px-4 py-2 rounded-lg text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Students</a>
            
        </nav>
    </aside>

    <div class="flex-1 flex flex-col">
        
        <header class="h-16 bg-white dark:bg-gray-800 shadow-sm flex items-center justify-end px-6">
            <span class="text-gray-600 dark:text-gray-300">Welcome, Admin!</span>
        </header>

        <main class="flex-1 overflow-y-auto p-6">
            <div class="max-w-7xl mx-auto">
                
                <div class="py-6">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            {{ __("You're logged in Welcom to The Dashboard !") }}
                        </div>
                    </div>
                </div>

               

            </div>
        </main>
        
    </div>
</div>

</x-app-layout>

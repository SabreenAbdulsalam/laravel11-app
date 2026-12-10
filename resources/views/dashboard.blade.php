<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                   <div dir="rtl">
    <p class="font-bold text-lg">
        أهلاً بكِ، {{ Auth::user()->name }}
    </p>
    <p class="text-sm text-gray-400">
        البريد المسجّل: {{ Auth::user()->email }}
    </p>
</div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

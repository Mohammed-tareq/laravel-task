<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
      

    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg flex align-center">
                <div class="  w-80 h-80">
                    <img src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : asset('build/assets/images/male-default.webp') }}"
                        alt="User Avatar" class="w-80 h-80 object-cover rounded-full border border-gray-300 shadow-sm">
                </div>
                <div class="p-6 text-gray-900 dark:text-gray-100 flex items-center ">
                    {{ __("You're logged in ") . ' ' . Auth::user()->name }}
                </div>
            </div>
        </div>
    </div>

</x-app-layout>

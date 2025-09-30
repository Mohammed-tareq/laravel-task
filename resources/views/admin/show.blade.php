<x-app-layout>


    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg flex align-center">
                <div class="  w-80 h-80">
                    <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('build/assets/images/male-default.webp') }}"
                        alt="User Avatar" class="w-80 h-80 object-cover rounded-full border border-gray-300 shadow-sm">
                </div>
                <div class= " mx-auto text-gray-900 dark:text-gray-100 ">
                    <div class="mt-8 mx-auto text-center text-gray-900 dark:text-gray-100">
                        <p class="text-m block">User name is {{ $user->name}}</p>
                        <p class="text-m block">User email is {{ $user->email }}</p>
                      </div>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-neutral-900 text-gray-100 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex items-center gap-8">
                    <div class="w-80 h-80">
                        <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('build/assets/images/male-default.webp') }}"
                            alt="User Avatar" class="w-80 h-80 object-cover rounded-full border border-neutral-800 shadow-sm">
                    </div>
                    <div class="mx-auto">
                        <div class="mt-8 mx-auto text-center">
                            <p class="text-m block">User name is {{ $user->name}}</p>
                            <p class="text-m block">User email is {{ $user->email }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex justify-end">
                    <a href="{{ route('users.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-neutral-800 hover:bg-neutral-700 text-gray-100">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 19l-7-7 7-7"/>
                        </svg>
                        Back
                    </a>
                </div>

            </div>

        </div>

    </div>
</x-app-layout>

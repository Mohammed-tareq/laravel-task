<x-app-layout>
    <table class="min-w-full bg-neutral-900 text-gray-100 border border-neutral-800 rounded-lg overflow-hidden">
        <thead class="bg-neutral-950">
          <tr>
            <th class="text-left py-2 px-4">Name</th>
            <th class="text-left py-2 px-4">Email</th>
            <th class="text-left py-2 px-4">Role</th>
            <th class="text-left py-2 px-4">Action</th>
          </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr class="border-t border-neutral-800 hover:bg-neutral-800/50">
              <td class="py-2 px-4">{{ $user->name }}</td>
              <td class="py-2 px-4">{{ $user->email }}</td>
              <td class="py-2 px-4">{{ $user->role }}</td>
              <td class="py-2 px-4 flex space-x-2">
                <a href="{{ route('users.show', $user->id) }}" class="text-green-400 hover:text-green-300" title="show" aria-label="show">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" class="w-5 h-5">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.25 12s3.75-6.75 9.75-6.75 9.75 6.75 9.75 6.75-3.75 6.75-9.75 6.75S2.25 12 2.25 12z"/>
                      <circle cx="12" cy="12" r="3.25" stroke-width="1.8" />
                    </svg>
                </a>
                  <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="flex space-x-2">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-400 hover:text-red-300" type="submit" title="delete" aria-label="delete" onclick="return confirm('Are you sure you want to delete this user?');">
                      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 7h12m-9 0V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2m-1 0v12a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2V7h10z"/>
                      </svg>
                    </button>


                </form>
              </td>
            </tr>
            @endforeach
        </tbody>
      </table>
</x-app-layout>

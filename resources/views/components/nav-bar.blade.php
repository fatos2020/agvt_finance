<button class="mb-4 rounded-lg bg-blue-600 p-2 text-white lg:hidden" onclick="toggleSidebar()" aria-label="Open Sidebar">
    <i class="fas fa-bars"></i>
</button>

<div class="mb-6 flex flex-col items-center justify-between lg:flex-row">
    <input type="text" placeholder="Rechercher" class="w-full rounded-lg border border-gray-300 p-2 lg:w-1/3" />
    <div class="mt-4 flex items-center space-x-4 lg:mt-0">
        <div class="flex items-center space-x-2">
            <img src="{{ Auth::user()->image ? Auth::user()->imageUrl() : 'https://via.placeholder.com/40' }}"
                alt="Profile"class="h-10 w-10 rounded-full" />
            <a href="{{ route('profile.edit') }}">
                <h3 class="text-gray-800">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</h3>
                <p class="text-sm text-gray-500">{{ Auth::user()->email }}</p>
            </a>
            @if (Auth::user()->role != 'admin')
                <span class="rounded-lg bg-yellow-800 p-2 text-sm text-white">
                    {{ $activeSubscription->plan->name }}</span>
            @endif
        </div>
    </div>
</div>

<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('books.index') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('books.index')" :active="request()->routeIs('books.*')">
                        Catalogue
                    </x-nav-link>

                    @auth
                        <x-nav-link :href="route('loans.my')" :active="request()->routeIs('loans.my')">
                            My Loans
                        </x-nav-link>
                    @endauth

                    @can('access-desk')
                        <x-nav-link :href="route('desk.index')" :active="request()->routeIs('desk.*')">
                            Circulation Desk
                        </x-nav-link>
                    @endcan

                    @can('manage-users')
                        <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.*')">
                            Admin Users
                        </x-nav-link>
                    @endcan
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="px-3 py-2 text-sm font-medium text-gray-500">
                                {{ Auth::user()->name }} ({{ Auth::user()->role }})
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">Profile</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    Log Out
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @endauth

                @guest
                    <a href="{{ route('login') }}" class="text-sm text-gray-700">Log in</a>
                    <a href="{{ route('register') }}" class="ms-4 text-sm text-gray-700">Register</a>
                @endguest
            </div>
        </div>
    </div>
</nav>

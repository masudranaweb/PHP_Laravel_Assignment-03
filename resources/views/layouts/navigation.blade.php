<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- LEFT SIDE -->
            <div class="flex items-center space-x-6">

                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('books.index') }}">
                        <img src="{{ asset('storage/images/books_logo.jpg') }}"
                             alt="Logo"
                             class="h-10 w-auto">
                    </a>
                </div>

                <!-- Role Display -->
                <div class="text-lg font-semibold text-gray-700">
                    @guest
                        Guest
                    @endguest

                    @auth
                        @if(auth()->user()->role === 'admin')
                            Admin
                        @else
                            User
                        @endif
                    @endauth
                </div>

            </div>

            <!-- RIGHT SIDE DROPDOWN -->
            <div class="flex sm:flex sm:items-center sm:ms-6">
                <div class="relative" x-data="{ dropdownOpen: false }">

                    <!-- Button -->
                    <button @click="dropdownOpen = ! dropdownOpen"
                        class="px-4 py-2 bg-indigo-600 text-black rounded-md hover:bg-indigo-700">
                        Menu
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="dropdownOpen"
                        @click.away="dropdownOpen = false"
                        class="absolute right-0 mt-2 w-40 bg-white border rounded-md shadow-lg py-2">

                        @guest
                            <a href="{{ route('login') }}"
                               class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                Login
                            </a>

                            <a href="{{ route('register') }}"
                               class="block px-4 py-2 text-black-700 hover:bg-gray-100">
                                Register
                            </a>
                        @endguest

                        @auth
                            <a href="{{ route('user') }}"
                               class="block px-4 py-2 text-black-700 hover:bg-gray-100">
                               User Panel
                            </a>

                            @if(auth()->user()->role === 'admin')
                                <a href="{{ route('admin') }}"
                                   class="block px-4 py-2 text-black-700 hover:bg-gray-100">
                                    Admin Panel
                                </a>
                            @endif

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="w-full text-left px-4 py-2 text-black-700 hover:bg-gray-100">
                                    Logout
                                </button>
                            </form>
                        @endauth

                    </div>

                </div>
            </div>

        </div>
    </div>
</nav>
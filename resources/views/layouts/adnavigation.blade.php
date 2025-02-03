<nav  x-data="{ open: false }" class="bg-greenprimary border-b border-greenprimary">
    <!-- Primary Navigation Menu -->
    <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a
                        @if (Auth::user()->admin_type_id == 3)
                            href="{{ route('map') }}"
                        @else
                            href="{{ route('users') }}"
                        @endif>
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-200" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    @if (Auth::user()->admin_type_id == 3)
                        <x-nav-link class="font-semibold font-arial" :href="route('map')" :active="request()->routeIs('map')">
                            {{ __('navigation.map') }}
                        </x-nav-link>
                    @else
                        <x-nav-link class="font-semibold font-arial" :href="route('users')" :active="request()->routeIs('users')">
                            {{ __('navigation.users') }}
                        </x-nav-link>
                        @if (auth()->user()->admin_type_id == 1 || auth()->user()->admin_type_id == 2 || auth()->user()->admin_type_id == 4)
                            <x-nav-link class="font-semibold font-arial" :href="route('admins')" :active="request()->routeIs('admins')">
                                {{ __('navigation.admins') }}
                            </x-nav-link>
                        @endif
                        <x-nav-link class="font-semibold font-arial" :href="route('admindashboard')" :active="request()->routeIs('admindashboard')">
                            {{ __('navigation.dash') }}
                        </x-nav-link>
                        <x-nav-link class="font-semibold font-arial" :href="route('map')" :active="request()->routeIs('map')">
                            {{ __('navigation.map') }}
                        </x-nav-link>
                        <x-nav-link class="font-semibold font-arial" :href="route('userdata.index')" :active="request()->routeIs('userdata.index')">
                            {{ __('navigation.userdata') }}
                        </x-nav-link>
                        <x-nav-link class="font-semibold font-arial" :href="route('sector')" :active="request()->routeIs('sector')">
                            {{ __('navigation.sector') }}
                        </x-nav-link>
                        <x-nav-link class="font-semibold font-arial" :href="route('investorprofile')" :active="request()->routeIs('investorprofile')">
                            {{ __('navigation.inv_profile') }}
                        </x-nav-link>
                        <x-nav-link class="font-semibold font-arial" :href="route('ad_issue')" :active="request()->routeIs('ad_issue')">
                            {{ __('navigation.issue') }}
                            @if (Auth::user()->id == 9)
                                <p><span class="ml-0.5 bg-blue-500 text-white text-sm font-semibold me-2 py-1 px-2 rounded-full">{{$d_issue_count}}</span></p>
                            {{-- @elseif (Auth::user()->id != 9 && Auth::user()->id != 10)
                                <p><span class="bg-blue-500 text-white text-sm font-semibold me-2 p-1.5 rounded-full">{{$o_issue_count}}</span></p> --}}
                            @endif
                        </x-nav-link>
                        <div class="m-4">
                            @include('components.localization')
                        </div>
                    @endif
                    @if (Auth::user()->admin_type_id != 3)
                        <div class="px-1 pt-1 items-center inline-flex">
                            <button id="alert_btn" type="button" class="bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 text-white hover:shadow-md transform hover:scale-105 transition duration-300 ease-in-out focus:ring-2 focus:outline-none focus:ring-green-200 font-medium rounded-full text-sm p-2.5 text-center inline-flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-white">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0M3.124 7.5A8.969 8.969 0 015.292 3m13.416 0a8.969 8.969 0 012.168 4.5" />
                                </svg>
                                <span class="inline-flex font-arial items-center justify-center w-4 h-4 ml-2 text-xs font-semibold text-blue-800 bg-white rounded-full">
                                    {{$remark_counts}}
                                </span>
                            </button>
                        </div>
                        <div class="px-1 pt-1 items-center inline-flex">
                            <a href="{{ route('downloadSql') }}" id="download_db" type="button" class="bg-gradient-to-r from-yellow-500 via-yellow-600 to-yellow-700 text-white hover:shadow-md transform hover:scale-105 transition duration-300 ease-in-out focus:ring-2 focus:outline-none focus:ring-green-200 font-medium rounded-full text-sm p-2.5 text-center inline-flex items-center gap-1">
                                <p class="font-arial text-sm text-white">
                                    Data
                                </p>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-white">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                </svg>
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ml-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-green-400 bg-greenprimary hover:text-green-300 focus:outline-none transition ease-in-out duration-150">
                            <div>
                                @if (Auth::user()->avatar)
                                    <img class="w-10 h-10 rounded-full ring-2 ring-gray-300" src="{{asset('storage/'.Auth::user()?->avatar)}}" alt="">
                                @elseif(!Auth::user()->avatar)
                                    <img class="w-10 h-10 rounded-full ring-1 ring-greenprimary" src="{{asset('img/user.png')}}" alt="">
                                @endif
                            </div>

                            <div class="ml-1">
                                <svg class="fill-white h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('navigation.profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('navigation.logout') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-500 hover:text-gray-400 hover:bg-green-500 focus:outline-none focus:bg-green-500 focus:text-gray-400 transition duration-150 ease-in-out">
                    <svg class="h-5 w-5" stroke="white" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden fixed w-full bg-greenprimary" style="z-index: 9999;">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('users')" :active="request()->routeIs('users')">
                {{ __('navigation.users') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('admindashboard')" :active="request()->routeIs('admindashboard')">
                {{ __('navigation.dash') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('map')" :active="request()->routeIs('map')">
                {{ __('navigation.map') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('userdata.index')" :active="request()->routeIs('userdata.index')">
                {{ __('navigation.userdata') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('sector')" :active="request()->routeIs('sector')">
                {{ __('navigation.sector') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('investorprofile')" :active="request()->routeIs('investorprofile')">
                {{ __('navigation.inv_profile') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('ad_issue')" :active="request()->routeIs('ad_issue')">
                {{ __('navigation.issue') }}
                @if (Auth::user()->id == 9)
                    <p><span class="ml-0.5 bg-blue-500 text-white text-sm font-semibold me-2 py-1 px-2 rounded-full">{{$d_issue_count}}</span></p>
                {{-- @elseif (Auth::user()->id != 9 && Auth::user()->id != 10)
                    <p><span class="bg-blue-500 text-white text-sm font-semibold me-2 p-1.5 rounded-full">{{$o_issue_count}}</span></p> --}}
                @endif
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-600">
            <div class="px-4">
                <div class="font-arial text-base font-semibold text-white">{{ Auth::user()?->name }}</div>
                <div class="font-arial text-sm font-semibold text-gray-300">{{ Auth::user()?->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('navigation.profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                         {{ __('navigation.logout') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>

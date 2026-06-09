<nav class="bg-white dark:bg-gray-800 antialiased">
  <div class="max-w-screen-xl px-4 mx-auto 2xl:px-0 py-4">
    <div class="flex items-center justify-between">

      <div class="flex items-center space-x-8">
        <div class="shrink-0">
          <a href="{{ route('dashboard') }}" title="" class="">
            <img class="block w-auto h-8 dark:hidden" src="/storage/logo1.png" alt="">
            <img class="hidden w-auto h-8 dark:block" src="/storage/logo.png" alt="">
          </a>
        </div>

        <ul class="hidden lg:flex items-center justify-start gap-6 md:gap-8 py-3 sm:justify-center">
          <li>
            <x-link-nav :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Home') }}
            </x-link-nav>
          </li>
          <li class="shrink-0">
            <x-link-nav :href="route('user.item')" :active="request()->routeIs('user.item')">
                {{ __('Items') }}
            </x-link-nav>
          </li>
          <li class="shrink-0">
            <x-link-nav :href="route('user.about')" :active="request()->routeIs('user.about')">
                {{ __('About us') }}
            </x-link-nav>
          </li>
          <li class="shrink-0">
            <x-link-nav :href="route('user.contact')" :active="request()->routeIs('user.contact')">
                {{ __('Contact us') }}
            </x-link-nav>
          </li>
        </ul>
      </div>

      <div class="flex items-center lg:space-x-2">

        <button id="userDropdownButton1" data-dropdown-toggle="userDropdown1" type="button" class="inline-flex items-center rounded-lg justify-center p-2 hover:bg-gray-100 dark:hover:bg-gray-700 text-sm font-medium leading-none text-gray-900 dark:text-white">
          <svg class="w-5 h-5 me-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-width="2" d="M7 17v1a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1v-1a3 3 0 0 0-3-3h-4a3 3 0 0 0-3 3Zm8-9a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
          </svg>              
          {{ Auth::user()->name }}
          <svg class="w-4 h-4 text-gray-900 dark:text-white ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7"/>
          </svg> 
        </button>

        <div id="userDropdown1" class="hidden z-40 w-56 divide-y divide-gray-100 overflow-hidden overflow-y-auto rounded-lg bg-white antialiased shadow dark:divide-gray-600 dark:bg-gray-700">
          <ul class="p-2 text-start text-sm font-medium text-gray-900 dark:text-white">
            <x-dropdown-link :href="route('profile.edit')">
                {{ __('Profile') }}
            </x-dropdown-link>
            <x-dropdown-link :href="route('user.transaction')">
                {{ __('Transaction') }}
            </x-dropdown-link>
            <x-dropdown-link :href="route('user.overdue')">
                {{ __('Overdue') }}
            </x-dropdown-link>
          </ul>
      
          <div class="p-2 text-sm font-medium text-gray-900 dark:text-white">
            <!-- Authentication -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <x-dropdown-link :href="route('logout')"
                        onclick="event.preventDefault();
                                    this.closest('form').submit();">
                    {{ __('Log Out') }}
                </x-dropdown-link>
            </form>
          </div>
        </div>

        <button type="button" data-collapse-toggle="ecommerce-navbar-menu-1" aria-controls="ecommerce-navbar-menu-1" aria-expanded="false" class="inline-flex lg:hidden items-center justify-center hover:bg-gray-100 rounded-md dark:hover:bg-gray-700 p-2 text-gray-900 dark:text-white">
          <span class="sr-only">
            Open Menu
          </span>
          <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M5 7h14M5 12h14M5 17h14"/>
          </svg>                
        </button>
      </div>
    </div>

    <div id="ecommerce-navbar-menu-1" class="bg-gray-50 dark:bg-gray-700 dark:border-gray-600 border border-gray-200 rounded-lg py-3 hidden px-4 mt-4">
      <ul class="text-gray-900 dark:text-white text-sm font-medium space-y-3">
        <li>
          <x-link-nav :href="route('dashboard')" :active="request()->routeIs('dashboard')">
              {{ __('Home') }}
          </x-link-nav>
        </li>
        <li class="shrink-0">
          <x-link-nav :href="route('user.item')" :active="request()->routeIs('user.item')">
              {{ __('Items') }}
          </x-link-nav>
        </li>
        <li class="shrink-0">
          <x-link-nav :href="route('user.about')" :active="request()->routeIs('user.about')">
              {{ __('About us') }}
          </x-link-nav>
        </li>
        <li class="shrink-0">
          <x-link-nav :href="route('user.contact')" :active="request()->routeIs('user.contact')">
              {{ __('Contact us') }}
          </x-link-nav>
        </li>
      </ul>
    </div>
  </div>
</nav>
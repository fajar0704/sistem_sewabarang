<x-app-layout>

    {{-- Product Start --}}
    <section class="bg-white mt-10 rounded-lg shadow py-8 antialiased dark:bg-gray-900 md:py-12 mb-10">
        <div class="mx-auto md:mx-6 max-w-screen-xl px-4 2xl:px-0 flex justify-between justify-items-center">
            <header class="mb-4">
                <h2 class="text-xl font-bold text-gray-900 sm:text-3xl dark:text-white">Product Collection</h2>
            </header>
            {{-- Search Bar Start --}}
            <div class="w-full md:w-1/4 mb-10">
                <form class="flex items-center">
                    @if (request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <label for="simple-search" class="sr-only">Search</label>
                    <div class="relative w-full">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <svg aria-hidden="true" class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor"
                                viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input type="text" id="simple-search"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                            placeholder="Search" name="search">
                    </div>
                </form>
            </div>
            {{-- Search Bar End --}}
        </div>

        <section>
            <div class="mx-auto max-w-screen-xl px-4 py-4 sm:px-6 sm:py-6 lg:px-8">

                <div class="mt-8 block lg:hidden">
                    <button
                        class="flex cursor-pointer items-center gap-2 border-b border-gray-400 pb-1 text-gray-900 transition hover:border-gray-600">
                        <span class="text-sm font-medium"> Filters & Sorting </span>

                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-4 rtl:rotate-180">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                        </svg>
                    </button>
                </div>

                <div class="mt-4 lg:mt-8 lg:grid lg:grid-cols-4 lg:items-start lg:gap-8">
                    <div class="hidden space-y-4 lg:block">
                        <div>
                            <h6 for="SortBy" class="text-xs font-medium text-gray-700 dark:text-gray-400 mb-4"> Sort
                                By Category </h6>
                            <div class="grid gap-4 grid-cols-2">
                                @forelse ($categories as $category)
                                    {{-- <a href="/barang?category={{ $category->slug }}" class="items-center rounded-lg border border-gray-200 bg-white px-4 py-2 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700"> --}}
                                    <x-category-link href="/barang?category={{ $category->slug }}" :active="request()->query('category') == $category->slug">
                                        <span
                                            class="text-xs md:text-sm font-medium text-gray-900 dark:text-white">{{ $category->name }}</span>
                                    </x-category-link>

                                    {{-- </a> --}}
                                @empty
                                @endforelse
                            </div>
                            <div class="my-4 text-gray-600 dark:text-white bg-blue-400 py-2 rounded-md">
                                <a href="{{ route('user.item') }}" class="gap-2 w-full text-center">
                                    <svg class="w-6 h-6 mx-auto" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M17.651 7.65a7.131 7.131 0 0 0-12.68 3.15M18.001 4v4h-4m-7.652 8.35a7.13 7.13 0 0 0 12.68-3.15M6 20v-4h4" />
                                    </svg>
                                </a>
                            </div>

                        </div>
                    </div>

                    <div class="lg:col-span-3 border-l px-4">
                        <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            @forelse ($items as $item)
                                <li>
                                    <a href="{{ route('user.item.detail', $item) }}"
                                        class="group relative block overflow-hidden rounded-md">

                                        <img src="{{ url('storage/' . $item->foto) }}" alt=""
                                            class="h-64 w-full object-cover transition duration-500 group-hover:scale-105 sm:h-72" />

                                        <div
                                            class="relative border border-gray-100 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                                            {{-- <span class="whitespace-nowrap bg-blue-400 px-3 py-1.5 text-xs font-medium rounded-md"> New </span> --}}

                                            <h3 class="my-4 text-lg font-medium text-gray-900 dark:text-white text-center">
                                                {{ $item->name }}</h3>

                                            <div class="flex justify-between">
                                                <p class="mt-1.5 text-sm text-gray-700 dark:text-gray-300">
                                                    Rp.{{ number_format($item->price) }}<span
                                                        class="text-gray-500">/hari</span></p>
                                                <p class="mt-1.5 text-sm text-gray-700 dark:text-gray-300">Stok :
                                                    {{ $item->quantity }}</p>
                                            </div>

                                            @if ($item->quantity != 0)    
                                            <form class="mt-4" action="{{ route('user.item.detail', $item) }}">
                                                <button type="submit"
                                                    class="block w-full rounded bg-blue-400 p-4 text-sm font-medium transition hover:scale-105 dark:text-white">
                                                    Details
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                    </a>
                                </li>
                            @empty
                            @endforelse
                        </ul>
                    </div>
                </div>
                <div class="mt-10">
                  {{ $items->links() }}
                </div>
            </div>
        </section>
    </section>
    {{-- Product End --}}

</x-app-layout>

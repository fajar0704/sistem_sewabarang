<x-admin>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('List Items') }}
        </h2>
    </x-slot>

    @if ($message = Session::get('success'))
        <div id="alert-3"
            class="flex items-center p-4 mb-4 text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400"
            role="alert">
            <svg class="flex-shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                viewBox="0 0 20 20">
                <path
                    d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
            </svg>
            <span class="sr-only">Info</span>
            <div class="ms-3 text-sm font-medium">
                {{ $message }}
            </div>
            <button type="button"
                class="ms-auto -mx-1.5 -my-1.5 bg-green-50 text-green-500 rounded-lg focus:ring-2 focus:ring-green-400 p-1.5 hover:bg-green-200 inline-flex items-center justify-center h-8 w-8 dark:bg-gray-800 dark:text-green-400 dark:hover:bg-gray-700"
                data-dismiss-target="#alert-3" aria-label="Close">
                <span class="sr-only">Close</span>
                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 14 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                </svg>
            </button>
        </div>
    @endif

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg dark:bg-gray-800">
                <div class="p-6">
                    <section>
                        <div class="mx-auto max-w-screen-xl px-4 py-8 sm:px-6 sm:py-12 lg:px-8">
                            <header class="text-center">
                                <h2
                                    class="text-xl font-bold text-gray-900 sm:text-3xl justify-items-center dark:text-white">
                                    <a href="{{ route('admin.item.create') }}">
                                        <button
                                            class="bg-gray-400 px-4 py-1 rounded-md text-sm text-gray-900">Add</button>
                                    </a> Product Collection
                                </h2>
                            </header>

                            <ul class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                                @forelse ($items as $item)
                                    <li>
                                        <a href="{{ route('admin.item.edit', $item) }}"
                                            class="group block overflow-hidden">
                                            <img src="{{ url('storage/' . $item->foto) }}" alt=""
                                                class="h-[350px] w-full object-cover transition duration-500 group-hover:scale-105 sm:h-[450px] rounded-t-md" />

                                            <div
                                                class="relative bg-white pt-3 border p-4 rounded-b-md dark:bg-gray-900">
                                                <h3
                                                    class="text-base text-center text-gray-700 group-hover:underline group-hover:underline-offset-4 mb-4 dark:text-white font-semibold">
                                                    {{ $item->name }}
                                                </h3>
                                                <div class="flex justify-between">
                                                    <h3 class="text-xs text-gray-700 dark:text-white">
                                                        Stok: {{ $item->quantity }}
                                                    </h3>
                                                    <h3 class="text-xs text-gray-700 dark:text-white">
                                                        Category: {{ $item->category->name }}
                                                    </h3>
                                                </div>

                                                <p class="mt-2">
                                                    <span class="text-black text-xs dark:text-white">Deskripsi : </span>
                                                    <span
                                                        class="tracking-wider text-gray-600 text-xs dark:text-gray-400">
                                                        {{ $item->description }} </span>
                                                </p>

                                                <p class="mt-2 flex justify-between">

                                                    <span class="tracking-wider text-gray-900 dark:text-white">
                                                        Rp.{{ number_format($item->price) }} </span>
                                                    <span class="tracking-wider group-hover:underline"> <a
                                                            href="{{ route('admin.item.edit', $item) }}"
                                                            class="text-blue-500 ">Edit</a> </span>
                                                </p>
                                            </div>
                                        </a>
                                    </li>
                                @empty
                                @endforelse
                            </ul>
                        </div>
                    </section>
                    <div class="">
                        {{ $items->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin>

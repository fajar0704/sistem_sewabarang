<x-app-layout>

    {{-- Carousel Start --}}
    <div class="h-80 rounded-lg bg-center bg-cover overflow-hidden" style="background-image: url(/storage/download.png);">
        <div class="backdrop-contrast-200 bg-black/50 h-full p-6">
            <span class="text-white font-semibold text-3xl italic">Why U Buy? When U Can</span>
            <p class="text-white font-bold text-5xl italic">Rent</p>
        </div>
    </div>
    {{-- Carousel End --}}

    {{-- Categories Start --}}
    {{-- <section class="bg-white py-8 antialiased dark:bg-gray-900 md:py-16 mt-10 rounded-lg shadow">
    <div class="mx-auto max-w-screen-xl px-4 2xl:px-0">
      <div class="mb-4 items-center md:mb-8">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white sm:text-4xl text-center uppercase">Kategori</h2>
      </div>
  
      <div class="grid gap-4 grid-cols-2 md:grid-cols-5 lg:grid-cols-7">
        @forelse ($categories as $category)
        <x-category-link href="/barang?category={{ $category->slug }}" :active="request()->query('category') == $category->slug">
          <span class="text-xs md:text-sm font-medium text-gray-900 dark:text-white">{{ $category->name }}</span>
        </x-category-link>
        @empty
          
        @endforelse
      </div>
    </div>
  </section> --}}
    {{-- Categories End --}}

    {{-- Product Start --}}
    <div class="mt-10 mb-2 ">
        <div>
            <h2 class="text-base font-bold text-gray-900 dark:text-white sm:text-lg sm:ml-4 ">
                a Few Items</h2>
        </div>
    </div>
    <section class="bg-white rounded-lg shadow py-8 antialiased dark:bg-gray-900 md:py-12 mb-10">
        <div class="mx-auto max-w-screen-xl px-4 2xl:px-0">
            <!-- Heading & Filters -->
            <div class="mb-4 flex gap-6 ">

                @forelse ($items as $item)
                    <div
                        class="w-60 bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700 hover:scale-110 hover:rotate-3 group overflow-hidden transition-all">
                        <a href="{{ route('user.item.detail', $item) }}"
                            class="block h-40 overflow-hidden object-center rounded-t-lg bg-cover bg-center"
                            style="background-image: url({{ 'storage/' . $item->foto }})">
                        </a>
                        <div class="px-5 pb-5">
                            <a href="{{ route('user.item.detail', $item) }}" class="p-4">
                                <h5
                                    class="text-base font-bold tracking-tight text-gray-900 dark:text-white text-center ">
                                    {{ $item->name }}
                                </h5>
                            </a>
                            <div class="flex items-center justify-between gap-4">
                                <span
                                    class="text-sm font-bold text-gray-900 dark:text-gray-300">Rp.{{ number_format($item->price) }}<span
                                        class="text-xs text-gray-500">/hari</span></span>
                                <span
                                    class="text-xs font-bold text-gray-900 dark:text-gray-300 border rounded-md p-2">{{ $item->category->name }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                @endforelse
            </div>
        </div>
        <div class="w-full text-center mt-10">
            <a href="{{ route('user.item') }}">
                <button type="button"
                    class="rounded-lg border border-gray-200 bg-white px-5 py-2.5 text-sm font-medium text-gray-900 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:outline-none focus:ring-4 focus:ring-gray-100 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white dark:focus:ring-gray-700">Show
                    more</button>
            </a>
        </div>
        <!-- Filter modal -->
    </section>
    {{-- Product End --}}

    {{-- Categories Start --}}
    <div class="mt-10 mb-2 ">
        <div>
            <h2 class="text-base font-bold text-gray-900 dark:text-white sm:text-lg sm:ml-4 ">
                Item Categories</h2>
        </div>
    </div>
    <section class="bg-white py-4 antialiased dark:bg-gray-900 md:py-8 rounded-lg shadow mb-10">
        <div class="mx-auto max-w-screen-xl px-4 2xl:px-0">
            <div class="grid gap-4 grid-cols-3 md:grid-cols-5 lg:grid-cols-7">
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
        </div>
    </section>
    {{-- Categories End --}}

    {{-- FAQ --}}
    <div class="mt-10 mb-2 ">
      <div>
          <h2 class="text-base font-bold text-gray-900 dark:text-white sm:text-lg sm:ml-4 ">
              Frequently Asked Questions (FAQ)</h2>
      </div>
  </div>
    <div class="dark:bg-gray-900 rounded-lg p-4 transition-all mb-20">

    <div id="accordion-collapse" data-accordion="collapse">
        <h2 id="accordion-collapse-heading-1">
            <button type="button"
                class="flex items-center justify-between w-full p-5 font-medium rtl:text-right text-gray-500 border border-b-0 border-gray-200 rounded-t-xl focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-800 dark:border-gray-700 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 gap-3 bg-slate-800"
                data-accordion-target="#accordion-collapse-body-1" aria-expanded="true"
                aria-controls="accordion-collapse-body-1">
                <span>Apa itu layanan sewa barang?</span>
                <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true"
                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5 5 1 1 5" />
                </svg>
            </button>
        </h2>
        <div id="accordion-collapse-body-1" class="hidden" aria-labelledby="accordion-collapse-heading-1">
            <div class="p-5 border border-b-0 border-gray-200 dark:border-gray-700 dark:bg-gray-900">
                <p class="mb-2 text-gray-500 dark:text-gray-400">Layanan sewa barang adalah platform yang memungkinkan Anda untuk menyewa berbagai jenis barang seperti elektronik, perlengkapan rumah tangga, alat olahraga, dan lainnya untuk jangka waktu tertentu, tanpa harus membelinya.</p>
            </div>
        </div>
        <h2 id="accordion-collapse-heading-2">
            <button type="button"
                class="flex items-center justify-between w-full p-5 font-medium rtl:text-right text-gray-500 border border-b-0 border-gray-200 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-800 dark:border-gray-700 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 gap-3 bg-slate-800"
                data-accordion-target="#accordion-collapse-body-2" aria-expanded="false"
                aria-controls="accordion-collapse-body-2">
                <span>Berapa lama durasi sewa yang tersedia?</span>
                <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true"
                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5 5 1 1 5" />
                </svg>
            </button>
        </h2>
        <div id="accordion-collapse-body-2" class="hidden" aria-labelledby="accordion-collapse-heading-2">
            <div class="p-5 border border-b-0 border-gray-200 dark:border-gray-700">
                <p class="mb-2 text-gray-500 dark:text-gray-400">Durasi sewa bervariasi mulai dari harian, mingguan, hingga bulanan. Anda dapat memilih sesuai kebutuhan Anda.</p>
            </div>
        </div>
        <h2 id="accordion-collapse-heading-3">
            <button type="button"
                class="flex items-center justify-between w-full p-5 font-medium rtl:text-right text-gray-500 border border-gray-200 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-800 dark:border-gray-700 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 gap-3 bg-slate-800"
                data-accordion-target="#accordion-collapse-body-3" aria-expanded="false"
                aria-controls="accordion-collapse-body-3">
                <span>Bagaimana cara membayar sewa?</span>
                <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true"
                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5 5 1 1 5" />
                </svg>
            </button>
        </h2>
        <div id="accordion-collapse-body-3" class="hidden" aria-labelledby="accordion-collapse-heading-3">
            <div class="p-5 border border-t-0 border-gray-200 dark:border-gray-700">
                <p class="mb-2 text-gray-500 dark:text-gray-400">Kami menerima pembayaran melalui transfer bank, kartu kredit, e-wallet, dan metode pembayaran lainnya.</p>
            </div>
        </div>
    </div>
  </div>

</x-app-layout>

<x-app-layout>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg dark:bg-gray-900">
                <div class="p-6">

                    <section class="py-8 bg-white md:py-16 dark:bg-gray-900 antialiased">
                        <div class="max-w-screen-xl px-4 mx-auto 2xl:px-0">
                          <div class="lg:grid lg:grid-cols-3 lg:gap-8 xl:gap-16">
                            <div class="shrink-0 max-w-md lg:max-w-lg mx-auto w-full h-80 bg-cover bg-center rounded-md" style="background-image: url({{ url('storage/'. $item->foto) }})">
                                {{-- <img src="{{ url('storage/'. $item->foto) }}" alt="" class="mx-auto object-cover w-full object-center"> --}}
                            </div>
                    
                            <div class="mt-6 sm:mt-8 lg:mt-0">
                              <h1
                                class="text-xl font-semibold text-gray-900 sm:text-2xl dark:text-white"
                              >
                                {{$item->name}}
                              </h1>
                              <p class="font-semibold text-slate-600 dark:text-gray-400">Stok : {{ $item->quantity }}</p>
                              <div class="mt-4 sm:items-center sm:gap-4 sm:flex">
                                <p
                                  class="text-2xl font-extrabold text-gray-900 sm:text-3xl dark:text-white"
                                >
                                  Rp.{{ number_format($item->price) }}<span class="text-sm font-light">/hari</span>
                                </p>
                              </div>
                              <hr class="my-2 md:my-4 border-gray-200 dark:border-gray-800" />
                            
                              <span class="text-xl font-semibold dark:text-white">Deskripsi</span>
                              <p class="mb-6">
                                <span class="text-gray-800 dark:text-gray-400">{{$item->description}}</span>
                              </p>
                    
                              
                              
                            </div>
                            <div>
                            <form class="sm:gap-4 sm:items-center border dark:border-gray-500 rounded-md p-4" method="post" action="{{ route('user.item.update', $item) }}">
                              @csrf
                              @method('PUT')
                              <div class="justify-between gap-4">
                                  <div class="mb-4">
                                      <label for="start" class="font-semibold dark:text-white">Start Date</label>
                                      <input name="start" id="start" type="date" class="w-full rounded-lg dark:bg-gray-900 dark:text-white" required>
                                  </div>
                                  <div class="mb-4">
                                      <label for="end" class="font-semibold dark:text-white">End Date</label>
                                      <input name="end" id="end" type="date" class="w-full rounded-lg dark:bg-gray-900 dark:text-white" required>
                                  </div>
                              </div>
                              <label for="amount" class="font-semibold dark:text-white">Amount</label>
                              <input name="amount" id="amount" type="number" class="w-full rounded-lg dark:bg-gray-900 dark:text-white mb-4">
                              @if ($item->quantity != 0)  
                              <button type="submit"
                                class="w-full text-white mt-4 sm:mt-0 bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800 flex items-center justify-center"
                                role="button"
                              >
                  
                                Go to Payment Page &raquo;
                              </button>
                              @else
                              <button type="submit"
                                class="w-full text-white mt-4 sm:mt-0 bg-red-700 hover:bg-red-800 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-red-600 dark:hover:bg-red-700 focus:outline-none dark:focus:ring-red-800 flex items-center justify-center"
                                role="button"
                                disabled
                              >
                  
                                Out of Stock
                              </button>
                              @endif
                          </form>
                        </div>
                          </div>
                        </div>
                      </section>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

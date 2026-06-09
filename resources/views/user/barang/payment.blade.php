<x-app-layout>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg dark:bg-gray-900">
                <div class="p-6">

                    <section class="bg-white py-8 antialiased dark:bg-gray-900 md:py-16" >
                        <div class="mx-auto max-w-screen-xl px-4 2xl:px-0">
                          <div class="mx-auto max-w-5xl">
                            <h2 class="text-xl font-semibold text-gray-900 dark:text-white sm:text-2xl">Payment</h2>
                      
                            <div class="mt-6 sm:mt-8 lg:flex lg:items-start lg:gap-12">
                              <div action="#" class="w-full rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800 sm:p-6 lg:max-w-xl lg:p-8">
                                <div class="mb-6 grid grid-cols-2 gap-4">
                                  <div class="col-span-2 sm:col-span-1">
                                    <label for="full_name" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white"> Nama Lengkap (Penyewa) </label>
                                    <input type="text" id="full_name" class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-primary-500 dark:focus:ring-primary-500" placeholder="Bonnie Green" value="{{ Auth::user()->name }}" disabled/>
                                  </div>
                      
                                  <div class="col-span-2 sm:col-span-1">
                                    <label for="card-number-input" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white"> Nama Barang </label>
                                    <input type="text" id="card-number-input" class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 pe-10 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500  dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-primary-500 dark:focus:ring-primary-500" pattern="^4[0-9]{12}(?:[0-9]{3})?$" value="{{ $transaction->item->name }}" disabled />
                                  </div>
                      
                                  <div>
                                    <label for="card-expiration-input" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Start Date</label>
                                    <div class="relative">
                                      <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3.5">
                                        <svg class="h-4 w-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                          <path
                                            fill-rule="evenodd"
                                            d="M5 5a1 1 0 0 0 1-1 1 1 0 1 1 2 0 1 1 0 0 0 1 1h1a1 1 0 0 0 1-1 1 1 0 1 1 2 0 1 1 0 0 0 1 1h1a1 1 0 0 0 1-1 1 1 0 1 1 2 0 1 1 0 0 0 1 1 2 2 0 0 1 2 2v1a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V7a2 2 0 0 1 2-2ZM3 19v-7a1 1 0 0 1 1-1h16a1 1 0 0 1 1 1v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Zm6.01-6a1 1 0 1 0-2 0 1 1 0 0 0 2 0Zm2 0a1 1 0 1 1 2 0 1 1 0 0 1-2 0Zm6 0a1 1 0 1 0-2 0 1 1 0 0 0 2 0Zm-10 4a1 1 0 1 1 2 0 1 1 0 0 1-2 0Zm6 0a1 1 0 1 0-2 0 1 1 0 0 0 2 0Zm2 0a1 1 0 1 1 2 0 1 1 0 0 1-2 0Z"
                                            clip-rule="evenodd"
                                          />
                                        </svg>
                                      </div>
                                      <input id="card-expiration-input" type="text" class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 ps-9 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-blue-500 dark:focus:ring-blue-500" value="{{ $transaction->start_date }}" disabled />
                                    </div>
                                  </div>
                                  <div>
                                    <label for="card-expiration-input" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">End Date</label>
                                    <div class="relative">
                                      <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3.5">
                                        <svg class="h-4 w-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                          <path
                                            fill-rule="evenodd"
                                            d="M5 5a1 1 0 0 0 1-1 1 1 0 1 1 2 0 1 1 0 0 0 1 1h1a1 1 0 0 0 1-1 1 1 0 1 1 2 0 1 1 0 0 0 1 1h1a1 1 0 0 0 1-1 1 1 0 1 1 2 0 1 1 0 0 0 1 1 2 2 0 0 1 2 2v1a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V7a2 2 0 0 1 2-2ZM3 19v-7a1 1 0 0 1 1-1h16a1 1 0 0 1 1 1v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Zm6.01-6a1 1 0 1 0-2 0 1 1 0 0 0 2 0Zm2 0a1 1 0 1 1 2 0 1 1 0 0 1-2 0Zm6 0a1 1 0 1 0-2 0 1 1 0 0 0 2 0Zm-10 4a1 1 0 1 1 2 0 1 1 0 0 1-2 0Zm6 0a1 1 0 1 0-2 0 1 1 0 0 0 2 0Zm2 0a1 1 0 1 1 2 0 1 1 0 0 1-2 0Z"
                                            clip-rule="evenodd"
                                          />
                                        </svg>
                                      </div>
                                      <input id="card-expiration-input" type="text" class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 ps-9 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-blue-500 dark:focus:ring-blue-500" value="{{ $transaction->end_date }}" disabled />
                                    </div>
                                  </div>
                                </div>
                      
                                <button id="pay-button" class="flex w-full items-center justify-center rounded-lg bg-primary-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-primary-800 focus:outline-none focus:ring-4  focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">Pay now</button>
                                

                                <!-- TODO: Remove ".sandbox" from script src URL for production environment. Also input your client key in "data-client-key" -->
                                    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
                                    <script type="text/javascript">
                                    document.getElementById('pay-button').onclick = function(){
                                        // SnapToken acquired from previous step
                                        snap.pay('{{ $transaction->snap_token }}', {
                                        // Optional
                                        onSuccess: function(result){
                                            // /* You may add your own js here, this is just example */ document.getElementById('result-json').innerHTML += JSON.stringify(result, null, 2);

                                            window.location.href="{{ route('user.item.payment.success', [$transaction,$item]) }}"
                                        },
                                        // Optional
                                        onPending: function(result){
                                            /* You may add your own js here, this is just example */ document.getElementById('result-json').innerHTML += JSON.stringify(result, null, 2);
                                        },
                                        // Optional
                                        onError: function(result){
                                            /* You may add your own js here, this is just example */ document.getElementById('result-json').innerHTML += JSON.stringify(result, null, 2);
                                        }
                                        });
                                    };
                                    </script>
                            </div>
                      
                              <div class="mt-6 grow sm:mt-8 lg:mt-0">
                                <div class="space-y-4 rounded-lg border border-gray-100 bg-gray-50 p-6 dark:border-gray-700 dark:bg-gray-800">
                                  <div class="space-y-2">
                                    <dl class="flex items-center justify-between gap-4">
                                      <dt class="text-base font-normal text-gray-500 dark:text-gray-400">Harga Sewa/Hari</dt>
                                      <dd class="text-base font-medium text-gray-900 dark:text-white">Rp.{{ number_format($transaction->item->price) }}</dd>
                                    </dl>
                      
                                    <dl class="flex items-center justify-between gap-4">
                                      <dt class="text-base font-normal text-gray-500 dark:text-gray-400">Lama Sewa</dt>
                                      <dd class="text-base font-medium text-green-500">{{ $totalDays }} Hari</dd>
                                    </dl>
                                    <dl class="flex items-center justify-between gap-4">
                                      <dt class="text-base font-normal text-gray-500 dark:text-gray-400">Jumlah</dt>
                                      <dd class="text-base font-medium text-green-500">{{ $transaction->amount }} Pcs</dd>
                                    </dl>
                                  </div>
                      
                                  <dl class="flex items-center justify-between gap-4 border-t border-gray-200 pt-2 dark:border-gray-700">
                                    <dt class="text-base font-bold text-gray-900 dark:text-white">Total</dt>
                                    <dd class="text-base font-bold text-gray-900 dark:text-white">Rp.{{ number_format($transaction->price) }}</dd>
                                  </dl>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </section>
                      
                      <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/datepicker.min.js"></script>
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

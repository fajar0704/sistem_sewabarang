<x-admin>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Products') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg dark:bg-gray-800">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <span class="font-semibold text-xl dark:text-white">Edit Product</span>
                        @include('admin.item.partials.delete-item')
                    </div>

                    <div class="mt-4" x-data="{ imageUrl: '/storage/{{ $item->foto }}' }">
                        <form enctype="multipart/form-data" action="{{ route('admin.item.update', $item) }}" method="post" class="flex gap-4">
                            @csrf
                            @method('PUT')

                            <div class="w-1/2">
                                <img :src="imageUrl" alt="" class="rounded-md mx-auto">
                                
                            </div>
                            
                            <div class="w-1/2">
                                <div class="mt-2">
                                    <x-input-label for="foto" :value="__('Foto')" />
                                    <x-text-input accept="image/*"
                                        id="foto" 
                                        class="block mt-1 w-full border" 
                                        type="file" 
                                        name="foto" 
                                        :value="$item->foto" 
                                        @change="imageUrl = URL.createObjectURL($event.target.files[0])"
                                    />
                                    <x-input-error :messages="$errors->get('foto')" class="mt-2" />
                                </div>
                                <div class="mt-2">
                                    <x-input-label for="name" :value="__('Nama Barang')" />
                                    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="$item->name" required/>
                                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                </div>
                                <div class="mt-2">
                                    <x-input-label for="category" :value="__('Kategori Barang')" />
                                    <select name="category" id="category" class="w-full rounded-md dark:bg-gray-900 dark:text-white">
                                        <option selected value="{{ $item->category_id }}">{{ $item->category->name }}</option>
                                        @foreach ($categories as $category)
                                            @if ($category->id != $item->category_id)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mt-2">
                                    <x-input-label for="quantity" :value="__('QTY')" />
                                    <x-text-input id="quantity" class="block mt-1 w-full" type="text" name="quantity" :value="$item->quantity" required/>
                                    <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                                </div>
                                <div class="mt-2">
                                    <x-input-label for="price" :value="__('Harga Sewa')" />
                                    <x-text-input id="price" class="block mt-1 w-full" type="text" name="price" :value="$item->price" x-mask:dynamic="$money($input, ',')" required/>
                                    <x-input-error :messages="$errors->get('price')" class="mt-2" />
                                </div>
                                <div class="mt-2">
                                    <x-input-label for="description" :value="__('Deskripsi')" />
                                    <x-textarea id="description" class="block mt-1 w-full dark:bg-gray-900 dark:text-white" type="text" name="description">{{ $item->description }}
                                    </x-textarea>
                                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                                </div>
    
                                <x-primary-button class="justify-center w-full mt-3">
                                    {{ __('Submit') }}
                                </x-primary-button>
                            </div>

                        </form>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</x-admin>

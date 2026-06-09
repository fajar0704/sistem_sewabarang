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
                    <div class="flex justify-between">
                        <span class="font-semibold text-xl dark:text-white">Update Category</span>
                        @include('admin.category.partials.delete-category')
                    </div>

                    <div class="mt-4">
                        <form enctype="multipart/form-data" action="{{ route('admin.category.update', $category) }}" method="post">
                            @csrf
                            @method('PUT')

                                <div class="mt-2">
                                    <x-input-label for="name" :value="__('Nama Category')" />
                                    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" value="{{ $category->name }}" required/>
                                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                </div>
    
                                <x-primary-button class="justify-center w-full mt-3">
                                    {{ __('Submit') }}
                                </x-primary-button>
                            

                        </form>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</x-admin>

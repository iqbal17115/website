<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Certificate & Clients') }}
        </h2>
    </x-slot>

    <div class="container card mt-5">
        <h1>Create Product</h1>
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group" hidden>
                <label for="type">Type</label>
                <select class="form-control" name="type" id="type" required>
                    <option value="">-- Select One --</option>
                    <option value="product" selected>Product</option>
                    <option value="goods">Goods</option>
                    <option value="accessory">Accessory</option>
                </select>
            </div>

            <div class="form-group">
                <label for="category_id">Category</label>
                <select class="form-control" name="category_id" id="category_id">
                    <option value="">-- Select One --</option>
                    @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" class="form-control" required>
            </div>
            <div class="form-group" hidden>
                <label for="capacity">Capacity</label>
                <input type="text" name="capacity" id="capacity" class="form-control" value="1">
            </div>
            <div class="form-group">
                <label for="image">Image</label>
                <input type="file" name="image[]" id="image" class="form-control" multiple required>
            </div>
            <div class="form-group">
                <label for="short_description">Short Description</label>
                <textarea name="short_description" id="short_description" class="form-control"></textarea>
            </div>
            <div class="form-group">
                <label for="details">Description</label>
                <textarea name="details" id="details" class="form-control"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Create</button>
        </form>
    </div>
    @push('scripts')
        <script>
             $('#short_description').summernote({
                height: 120
            });
            
            $('#details').summernote({
                height: 120
            });
        </script>
    @endpush
</x-app-layout>

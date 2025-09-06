<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Product') }}
        </h2>
    </x-slot>

    <div class="container mt-5">
        <div class="card">
            <div class="card-body">
                <h5>Edit Product</h5>
            </div>
        </div>
        <div class="card mt-2">
            <div class="card-body">
                <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group" hidden>
                        <label for="type">Type</label>
                        <select class="form-control" name="type" id="type" required>
                            <option value="">-- Select One --</option>
                            <option value="product" selected>Product</option>
                            <option value="goods">Goods</option>
                            <option value="accessory">Accessory
                            </option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="category_id">Category</label>
                        <select class="form-control" name="category_id" id="category_id">
                            <option value="">-- Select One --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" name="name" id="name" class="form-control"
                            value="{{ $product->name }}" required>
                    </div>
                    <div class="form-group" hidden>
                        <label for="capacity">Capacity</label>
                        <input type="text" name="capacity" id="capacity" class="form-control"
                            value="{{ $product->capacity }}" required>
                    </div>
                    <div class="form-group">
                        <label for="image">Image</label>
                        <input type="file" name="image[]" id="image" class="form-control" multiple>
                    </div>

                    <div class="form-group">
                        <label for="short_description">Short Description</label>
                        <textarea name="short_description" id="short_description" class="form-control">{{ $product->short_description }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="details">Description</label>
                        <textarea name="details" id="details" class="form-control">{{ $product->details }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    @if ($product->media)
                        <span class="float-right">
                            @foreach ($product->media as $media)
                                <img src="{{ asset('storage/' . $media->file_path) }}" class="rounded"
                                    style="width: 40px; height: 40px; display:inline-block;" />
                            @endforeach
                        </span>
                    @endif
                </form>
            </div>
        </div>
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

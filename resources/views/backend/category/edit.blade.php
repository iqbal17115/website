<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Category') }}
        </h2>
    </x-slot>

    <div class="container mt-5">
        <div class="card">
            <div class="card-body">
                <h5>Edit Category</h5>
            </div>
        </div>
        <div class="card mt-2">
            <div class="card-body">
                <form action="{{ route('categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="parent_id">Category</label>
                        <select class="form-control" name="parent_id" id="parent_id">
                            <option value="">-- Select One --</option>
                            @foreach ($parentCategories as $parentCategory)
                            <option value="{{ $parentCategory->id }}" {{ $parentCategory->id == $category->parent_id ? 'selected' : '' }}>{{ $parentCategory->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ $category->name }}"
                            required>
                    </div>
                    
                    <div class="form-group">
                        <label for="display_order">Display Order</label>
                        <input type="number" name="display_order" id="display_order" placeholder="Enter Display Order"
                            class="form-control" value="{{ $category->display_order }}" required>
                    </div>

                    <div class="form-group">
                        <label for="image">Image</label>
                        <input type="file" name="image" id="image" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    @if ($category->media)
                    <img src="{{ asset('storage/' . $category->media->file_path) }}" class="rounded float-right"
                        style="width: 40px; height: 40px;" />
                    @endif
                </form>
            </div>
        </div>
    </div>
    @push('scripts')
    <script>
    $('#details').summernote({
        height: 120
    });
    </script>
    @endpush
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Product') }}
        </h2>
    </x-slot>

    <div class="container mt-5">
        <div class="card">
            <div class="card-body">
                <h5 style="display: inline-block;">Product</h5>
                <a href="{{ route('products.create') }}" class="btn btn-sm btn-primary float-right">
                    Create
                </a>
                @if (session('success'))
                <div class="alert alert-success text-center">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                <div class="alert alert-danger text-center">{{ session('error') }}</div>
                @endif
            </div>
        </div>
        <div class="card mt-2">
            <div class="card-body">
                <table class="table" id="productsTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Type</th>
                            <th>Category</th>
                            <th>Name</th>
                            <th>Image</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $i = 0;
                        @endphp
                        @foreach ($all_products as $product)
                        <tr>
                            <td>{{ ++$i }}</td>
                            <td>{{ $product->type }}</td>
                            <td>{{ $product?->category?->name }}</td>
                            <td>{{ $product->name }}</td>
                            <td>
                            @if ($product->media->isNotEmpty())
                                <img src="{{ asset('storage/' . $product->media->first()->file_path) }}" class="rounded"
                                    style="width: 40px; height: 40px;" />
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('products.show', $product) }}" class="btn btn-info">View</a>
                                <a href="{{ route('products.edit', $product) }}" class="btn btn-primary">Edit</a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this certificate client?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
    $(document).ready(function() {
        $('#productsTable').DataTable();
    });
    </script>
</x-app-layout>
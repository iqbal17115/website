<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Category') }}
        </h2>
    </x-slot>

    <div class="container mt-5">
        <div class="card">
            <div class="card-body">
                <h5 style="display: inline-block;">Category</h5>
                <a href="{{ route('categories.create') }}" class="btn btn-sm btn-primary float-right">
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
                <table class="table" id="sliderTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Parent</th>
                            <th>Category</th>
                            <th>Display Order</th>
                            <th>Image</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $i = 0;
                        @endphp
                        @foreach ($categories as $category)
                        <tr>
                            <td>{{ ++$i }}</td>
                            <td>{{ $category?->parent?->name }}</td>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->display_order }}</td>
                            <td>
                            @if ($category->media)
                                <img src="{{ asset('storage/' . $category->media->file_path) }}" class="rounded"
                                    style="width: 40px; height: 40px;" />
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('categories.show', $category) }}" class="btn btn-info">View</a>
                                <a href="{{ route('categories.edit', $category) }}" class="btn btn-primary">Edit</a>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this category?')">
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
        $('#sliderTable').DataTable();
    });
    </script>
</x-app-layout>
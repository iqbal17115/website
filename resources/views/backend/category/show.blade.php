<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Category') }}
        </h2>
    </x-slot>

    <div class="container mt-5">
        <div class="card">
            <div class="card-body">
                <h5 style="display: inline-block;">View Category</h5>
                <a href="{{ route('categories.index') }}" class="btn btn-sm btn-primary float-right">Back</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <table class="table">
                    <tbody>
                        <tr>
                            <th>Parent</th>
                            <th>Name</th>
                            <th>Display Order</th>
                            <td>Image</td>
                        </tr>
                        <tr>
                            <th>{{ $category?->parent?->name }}</th>
                            <th>{{ $category->name }}</th>
                            <th>{{ $category->display_order }}</th>
                            <td>
                                @if ($category->media)
                                    <img src="{{ asset('storage/' . $category->media->file_path) }}" class="rounded"
                                        style="width: 40px; height: 40px;" />
                                @endif
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

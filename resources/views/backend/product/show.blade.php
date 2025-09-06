<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Product') }}
        </h2>
    </x-slot>

    <div class="container card mt-5">
        <div class="card">
            <div class="card-body">
                <h5 style="display: inline-block;">View Product</h5>
                <a href="{{ route('products.index') }}" class="btn btn-sm btn-primary float-right">Back</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <table class="table">
                    <tbody>
                        <tr>
                            <th>Type</th>
                            <td>{{ $product->type }}</td>
                        </tr>
                        <tr>
                            <th>Name</th>
                            <td>{{ $product->name }}</td>
                        </tr>
                        <tr>
                            <th>Capacity</th>
                            <td>{{ $product->capacity }}</td>
                        </tr>
                        <tr>
                            <th>Details</th>
                            <td>{!! $product->details !!}</td>
                        </tr>
                        <tr>
                            <th>Image</th>
                            <td>
                                @if ($product->media)
                                @foreach($product->media as $media)
                                <img src="{{ asset('storage/' . $media->file_path) }}" class="rounded"
                                    style="width: 40px; height: 40px; display:inline-block;" />
                                    @endforeach
                                @endif
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
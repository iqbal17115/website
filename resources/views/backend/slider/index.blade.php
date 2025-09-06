<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Slider') }}
        </h2>
    </x-slot>

    <div class="container mt-5">
        <div class="card">
            <div class="card-body">
                <h5 style="display: inline-block;">Slider</h5>
                <a href="{{ route('sliders.create') }}" class="btn btn-sm btn-primary float-right">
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
                            <th>Title</th>
                            <th>Image</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $i = 0;
                        @endphp
                        @foreach ($sliders as $slider)
                        <tr>
                            <td>{{ ++$i }}</td>
                            <td>{{ $slider->title }}</td>
                            <td>
                            @if ($slider->media)
                                <img src="{{ asset('storage/' . $slider->media->file_path) }}" class="rounded"
                                    style="width: 40px; height: 40px;" />
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('sliders.show', $slider) }}" class="btn btn-info">View</a>
                                <a href="{{ route('sliders.edit', $slider) }}" class="btn btn-primary">Edit</a>
                                <form action="{{ route('sliders.destroy', $slider) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this slider?')">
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
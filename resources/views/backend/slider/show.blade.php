<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Slider') }}
        </h2>
    </x-slot>

    <div class="container mt-5">
        <div class="card">
            <div class="card-body">
                <h5 style="display: inline-block;">View Slider</h5>
                <a href="{{ route('sliders.index') }}" class="btn btn-sm btn-primary float-right">Back</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <table class="table">
                    <tbody>
                        <tr>
                            <th>Title</th>
                            <td>{{ $slider->title }}</td>
                        </tr>
                        <tr>
                            <th>Image</th>
                            <td>
                            @if ($slider->media)
                                <img src="{{ asset('storage/' .  $slider->media->file_path) }}" class="rounded"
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
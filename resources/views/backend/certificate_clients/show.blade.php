<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Certificate & Clients') }}
        </h2>
    </x-slot>

    <div class="container mt-5">
        <div class="card">
            <div class="card-body">
                <h5 style="display: inline-block;">View Certificate Client</h5>
                <a href="{{ route('certificate_clients.index') }}" class="btn btn-sm btn-primary float-right">Back</a>
            </div>
        </div>
        <div class="card mt-2">
            <div class="card-body">
                <table class="table">
                    <tbody>
                        <tr>
                            <th>Type</th>
                            <td>{{ $certificateClient->type }}</td>
                        </tr>
                        <tr>
                            <th>Name</th>
                            <td>{{ $certificateClient->name }}</td>
                        </tr>
                        <tr>
                            <th>Details</th>
                            <td>{!! $certificateClient->details !!}</td>
                        </tr>
                        <tr>
                            <th>Image</th>
                            <td>
                                @if ($certificateClient->media)
                                <img src="{{ asset('storage/' . $certificateClient->media->file_path) }}"
                                    class="rounded" style="width: 40px; height: 40px;" />
                                @endif
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
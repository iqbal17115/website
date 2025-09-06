<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Certificate & Client') }}
        </h2>
    </x-slot>

    <div class="container mt-5">
        <div class="card">
            <div class="card-body">
                <h5 style="display: inline-block;">Certificate Client</h5>
                <a href="{{ route('certificate_clients.create') }}"
                    class="btn btn-sm btn-primary float-right">Create</a>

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
                <table class="table" id="certificateClientTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Type</th>
                            <th>Name</th>
                            <th>Image</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $i = 0;
                        @endphp
                        @foreach ($certificateClients as $certificateClient)
                        <tr>
                            <td>{{ ++$i }}</td>
                            <td>{{ $certificateClient->type }}</td>
                            <td>{{ $certificateClient->name }}</td>
                            <td>
                                @if ($certificateClient->media)
                                <img src="{{ asset('storage/' . $certificateClient->media->file_path) }}"
                                    class="rounded" style="width: 40px; height: 40px;" />
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('certificate_clients.show', $certificateClient) }}"
                                    class="btn btn-info">View</a>
                                <a href="{{ route('certificate_clients.edit', $certificateClient) }}"
                                    class="btn btn-primary">Edit</a>
                                <form action="{{ route('certificate_clients.destroy', $certificateClient) }}"
                                    method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this certificate client?')">Delete</button>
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
        $('#certificateClientTable').DataTable();
    });
    </script>
</x-app-layout>
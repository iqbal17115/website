<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Team') }}
        </h2>
    </x-slot>

    <div class="container mt-5">
        <div class="card">
            <div class="card-body">
                <h5 style="display: inline-block;">Team</h5>
                <a href="{{ route('teams.create') }}" class="btn btn-sm btn-primary float-right">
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
                <table class="table" id="teamTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Designation</th>
                            <th>Image</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $i = 0;
                        @endphp
                        @foreach ($teams as $team)
                        <tr>
                            <td>{{ ++$i }}</td>
                            <td>{{ $team->name }}</td>
                            <td>{{ $team->designation }}</td>
                            <td>
                                @if ($team->media)
                                <img src="{{ asset('storage/' . $team->media->file_path) }}" class="rounded"
                                    style="width: 40px; height: 40px;" />
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('teams.show', $team) }}" class="btn btn-info">View</a>
                                <a href="{{ route('teams.edit', $team) }}" class="btn btn-primary">Edit</a>
                                <form action="{{ route('teams.destroy', $team) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this team?')">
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
        $('#teamTable').DataTable();
    });
    </script>
</x-app-layout>
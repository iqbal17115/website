<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Team') }}
        </h2>
    </x-slot>

    <div class="container mt-5">
        <div class="card">
            <div class="card-body">
                <h5 style="display: inline-block;">View Team</h5>
                <a href="{{ route('teams.index') }}" class="btn btn-sm btn-primary float-right">Back</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <table class="table">
                    <tbody>
                        <tr>
                            <th>Name</th>
                            <td>{{ $team->name }}</td>
                        </tr>
                        <tr>
                            <th>Designation</th>
                            <td>{{ $team->designation }}</td>
                        </tr>
                        <tr>
                            <th>Details</th>
                            <td>{!! $team->details !!}</td>
                        </tr>
                        <tr>
                            <th>Image</th>
                            <td>
                                @if ($team->media)
                                <img src="{{ asset('storage/' . $team->media->file_path) }}" class="rounded"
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
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Team') }}
        </h2>
    </x-slot>

    <div class="container mt-5">
        <div class="card">
            <div class="card-body">
                <h5>Edit Team</h5>
            </div>
        </div>
        <div class="card mt-2">
            <div class="card-body">
                <form action="{{ route('teams.update', $team->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ $team->name }}"
                            required>
                    </div>
                    <div class="form-group">
                        <label for="capacity">Designation</label>
                        <input type="text" name="designation" id="designation" class="form-control"
                            value="{{ $team->designation }}" required>
                    </div>
                    <div class="form-group">
                        <label for="image">Image</label>
                        <input type="file" name="image" id="image" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="details">Details</label>
                        <textarea name="details" id="details" class="form-control">{{ $team->details }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    @if ($team->media)
                    <img src="{{ asset('storage/' . $team->media->file_path) }}" class="rounded float-right"
                        style="width: 40px; height: 40px;" />
                    @endif
                </form>
            </div>
        </div>
    </div>
    @push('scripts')
    <script>
    $('#details').summernote({
        height: 120
    });
    </script>
    @endpush
</x-app-layout>
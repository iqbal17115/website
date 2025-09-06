<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Certificate & Clients') }}
        </h2>
    </x-slot>

    <div class="container mt-5">
        <div class="card">
            <div class="card-body">
                <h5>Edit Certificate Client</h5>
            </div>
        </div>
        <div class="card mt-2">
            <div class="card-body">
                <form action="{{ route('certificate_clients.update', $certificateClient->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="type">Type</label>
                        <select class="form-control" name="type" id="type" required>
                            <option value="">-- Select One --</option>
                            <option @if ($certificateClient->type == 'certificate') selected @endif
                                value="certificate">Certificate</option>
                            <option @if ($certificateClient->type == 'client') selected @endif value="client">Client
                            </option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" name="name" id="name" class="form-control"
                            value="{{ $certificateClient->name }}" required>
                    </div>
                    <div class="form-group">
                        <label for="image">Image</label>
                        <input type="file" name="image" id="image" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="details">Details</label>
                        <textarea name="details" id="details"
                            class="form-control">{{ $certificateClient->details }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    @if ($certificateClient->media)
                    <img src="{{ asset('storage/' . $certificateClient->media->file_path) }}"
                        class="rounded float-right" style="width: 40px; height: 40px;" />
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
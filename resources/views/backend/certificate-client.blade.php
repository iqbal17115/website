<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Certificate & Clients') }}
        </h2>
    </x-slot>

    <div class="container card mt-5">
        <div class="container">
            <button type="button" class="btn btn-primary my-1 float-right" data-toggle="modal" data-target="#clientCertificateModal"
                data-whatever="@fat">
                Add Client
            </button>

            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Type</th>
                        <th>Name</th>
                        <th>Details</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="clientTableBody">
                    <!-- Table rows will be populated dynamically using AJAX -->
                </tbody>
            </table>

            <!-- Create Client Modal -->
            <div class="modal fade" id="clientCertificateModal" tabindex="-1" role="dialog" aria-labelledby="clientCertificateModalLabel"
                aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="createModalLabel">Add Client</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="createClientForm">
                                <input type="hidden" id="editClientId" name="editClientId">
                                <div class="form-group">
                                    <label for="type">Type</label>
                                    <select name="type" id="type" class="form-control" required>
                                        <option value="">Select</option>
                                        <option value="certificate">Certificate</option>
                                        <option value="client">Client</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="name">Name</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                                <div class="form-group">
                                    <label for="name">Image</label>
                                    <input type="file" class="form-control" id="image" name="image" required>
                                </div>
                                <div class="form-group">
                                    <label for="details">Details</label>
                                    <textarea class="form-control" id="details" name="details"></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                // Load existing clients on page load
                loadClients();

                // Handle form submission for creating a client
                $('#createClientForm').submit(function(e) {
                    e.preventDefault();

                    var formData = new FormData(this);

                    $.ajax({
                        url: '/certificate-clients',
                        method: 'POST',
                        processData: false,
                        contentType: false,
                        data: formData,
                        success: function(response) {
                            $('#clientCertificateModal').modal('hide');
                            $('#createClientForm')[0].reset();
                            loadClients();
                        }
                    });
                });

                // Handle form submission for editing a client
                $('#editClientForm').submit(function(e) {
                    e.preventDefault();

                    var clientId = $('#editClientId').val();
                    var formData = new FormData(this);

                    $.ajax({
                        url: '/certificate-clients/' + clientId,
                        method: 'PUT',
                        processData: false,
                        contentType: false,
                        data: formData,
                        success: function(response) {
                            $('#editModal').modal('hide');
                            loadClients();
                        }
                    });
                });
            });

            function loadClients() {
                $.ajax({
                    url: '/certificate-clients-data',
                    method: 'GET',
                    success: function(response) {
                        var html = '';
                        id = 1;
                        console.log(response);

                        response.forEach(function(client) {

                            html += '<tr>';
                            html += '<td>' + id++ + '</td>';
                            html += '<td>' + client.type + '</td>';
                            html += '<td>' + client.name + '</td>';
                            html += '<td>' + client.details + '</td>';
                            html += '<td>Image</td>';
                            html += '<td>';
                            html +=
                                '<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#clientCertificateModal" onclick="editClient(\'' +
    client.id + '\')">Edit</button>';
                            html += '<button type="button" class="btn btn-danger" onclick="deleteClient(' +
                                client.id + ')">Delete</button>';
                            html += '</td>';
                            html += '</tr>';
                        });

                        $('#clientTableBody').html(html);
                    }
                });
            }

            function editClient(clientId) {
                $.ajax({
                    url: '/certificate-client/' + clientId,
                    method: 'GET',
                    success: function(response) {
                        console.log(response);
                        $('#editClientId').val(response.id);
                        $('#type').val(response.type);
                        $('#name').val(response.name);
                        $('#details').val(response.details);
                    }
                });
            }

            function deleteClient(clientId) {
                if (confirm('Are you sure you want to delete this client?')) {
                    $.ajax({
                        url: '/certificate-clients/' + clientId,
                        method: 'DELETE',
                        success: function(response) {
                            loadClients();
                        }
                    });
                }
            }
        </script>
    @endpush

</x-app-layout>

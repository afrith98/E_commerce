<x-app-layout>
    <div class="p-6">
        <h2 class="text-2xl font-bold mb-4">Manage Products</h2>

        <table class="table-auto w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Price</th>
                    <th class="px-4 py-2">Stock</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr class="border-b">
                    <td class="px-4 py-2">{{ $product->name }}</td>
                    <td class="px-4 py-2">${{ number_format($product->price, 2) }}</td>
                    <td class="px-4 py-2">{{ $product->stock }}</td>
                    <td class="px-4 py-2">
                        <button class="bg-blue-600 text-white px-3 py-1 rounded editBtn" data-id="{{ $product->id }}"
                            data-name="{{ $product->name }}" data-description="{{ $product->description }}"
                            data-price="{{ $product->price }}" data-stock="{{ $product->stock }}">
                            Edit
                        </button>
                        <button class="bg-red-600 text-white px-3 py-1 rounded deleteBtn" data-id="{{ $product->id }}">
                            Delete
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>


    <div id="editModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center">
        <div class="bg-white p-6 rounded-lg w-1/3">
            <h3 class="text-lg font-bold mb-4">Edit Product</h3>
            <form id="updateForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="edit_id">

                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" id="edit_name" name="name" class="w-full border rounded p-2">
                </div>
                <div class="mb-3">
                    <label>Description</label>
                    <textarea id="edit_description" name="description" class="w-full border rounded p-2"></textarea>
                </div>
                <div class="mb-3">
                    <label>Price</label>
                    <input type="number" id="edit_price" name="price" class="w-full border rounded p-2">
                </div>
                <div class="mb-3">
                    <label>Stock</label>
                    <input type="number" id="edit_stock" name="stock" class="w-full border rounded p-2">
                </div>
                <div class="mb-3">
                    <label>Image</label>
                    <input type="file" id="edit_image" name="image" class="w-full">
                </div>

                <div class="flex justify-end space-x-2">
                    <button type="button" id="closeModal"
                        class="bg-gray-400 text-white px-3 py-1 rounded">Cancel</button>
                    <button type="submit" class="bg-green-600 text-white px-3 py-1 rounded">Update</button>
                </div>
            </form>
        </div>
    </div>



    <script>
    $(document).ready(function() {

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        $('.editBtn').click(function() {
            $('#edit_id').val($(this).data('id'));
            $('#edit_name').val($(this).data('name'));
            $('#edit_description').val($(this).data('description'));
            $('#edit_price').val($(this).data('price'));
            $('#edit_stock').val($(this).data('stock'));
            $('#editModal').removeClass('hidden');
        });


        $('#closeModal').click(function() {
            $('#editModal').addClass('hidden');
        });


        $('#updateForm').submit(function(e) {
            e.preventDefault();

            let id = $('#edit_id').val();
            let formData = new FormData(this);

            $.ajax({
                url: "{{ url('product/update') }}/" + id,
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    Swal.fire({
                        title: 'Updating...',
                        text: 'Please wait a moment',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Updated!',
                        text: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        location.reload();
                    });
                },
                error: function(xhr) {
                    let msg = xhr.responseJSON?.message || 'Something went wrong.';
                    Swal.fire({
                        icon: 'error',
                        title: 'Update Failed',
                        text: msg,
                    });
                }
            });
        });
    });
    </script>

    <script>
    $(document).ready(function() {


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).on('click', '.deleteBtn', function() {
            let id = $(this).data('id');

            Swal.fire({
                title: 'Are you sure?',
                text: "This product will be permanently deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `{{ url('product/delete') }}/${id}`,
                        type: 'DELETE',
                        beforeSend: function() {
                            Swal.fire({
                                title: 'Deleting...',
                                allowOutsideClick: false,
                                didOpen: () => Swal.showLoading()
                            });
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message ??
                                    'Product deleted successfully!',
                                showConfirmButton: false,
                                timer: 1500
                            });
                            setTimeout(() => location.reload(), 1500);
                        },
                        error: function(xhr) {
                            let errorMessage = xhr.responseJSON?.message ||
                                'Something went wrong.';
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: errorMessage
                            });
                        }
                    });
                }
            });
        });
    });
    </script>


</x-app-layout>
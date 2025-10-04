@extends('admin.layouts.adminapp')

@section('admin-content')
    <div class="container p-4 mx-auto mt-16">
        <h1 class="mb-4 text-2xl font-bold">DONATIONS</h1>

        <!-- Search Bar -->
        <div class="relative w-full max-w-xs mb-4">
            <input type="text" id="searchInput" placeholder="Search Messages..."
                class="w-full py-2 pl-10 pr-4 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="absolute w-5 h-5 text-gray-400 left-3 top-2.5" fill="none"
                viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1110.5 3a7.5 7.5 0 016.15 13.65z" />
            </svg>
        </div>

        <div class="border max-h-[40rem] overflow-y-auto">
            <table class="w-full text-white bg-gray-800">
                <thead class="sticky top-0 z-10 bg-gray-800">
                    <tr>
                        <th class="p-2">ID</th>
                        <th class="p-2">Name</th>
                        <th class="p-2">Email</th>
                        <th class="p-2">Contact Number</th>
                        <th class="p-2">Purpose</th>
                        <th class="p-2">Payment Method</th>
                        <th class="p-2">Receipt</th>
                        <th class="p-2">Action</th>
                    </tr>
                </thead>
                <tbody id="messagesTable" class="text-center text-gray-800">
                    @foreach ($donations as $item)
                        <tr class="bg-white">
                            <td class="p-2">{{ $item->id }}</td>
                            <td class="p-2">{{ $item->full_name }}</td>
                            <td class="p-2">{{ $item->email }}</td>
                            <td class="p-2">{{ $item->contact_num }}</td>
                            <td class="p-2">{{ $item->purpose }}</td>
                            <td class="p-2">{{ $item->payment_method }}</td>

                            <td class="p-2">
                                <div class="flex items-center justify-center">
                                    <img src="{{ asset($item->images->files->image_path ?? 'assets/main-logo.png') }}"
                                        alt="receipt" class="w-auto h-16">
                                </div>
                            </td>
                            <td class="flex items-center justify-center p-2 space-x-2">
                                <!-- View Button -->
                                <button type="button" class="px-4 py-2 text-white bg-[#830800] rounded view-btn"
                                    data-id="{{ $item->id }}" data-name="{{ $item->full_name }}"
                                    data-email="{{ $item->email }}" data-contact="{{ $item->contact_num }}"
                                    data-purpose="{{ $item->purpose }}" data-payment="{{ $item->payment_method }}"
                                    data-image="{{ asset($item->images->files->image_path ?? 'assets/main-logo.png') }}">
                                    View
                                </button>
                                {{-- Delete Button --}}
                                {{-- <form id="delete-form-{{ $item->id }}"
                                    action="{{ route('delete.donations', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="px-4 py-2 text-white bg-red-600 rounded delete-btn"
                                        data-id="{{ $item->id }}">
                                        Delete
                                    </button>
                                </form> --}}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <!-- Modal -->
        <div id="viewModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-black bg-opacity-50">
            <div class="flex items-center justify-center min-h-screen">
                <div class="relative w-full max-w-2xl p-6 mx-auto bg-white rounded-lg shadow-xl">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-bold">Donation Details</h2>
                        <button id="closeModal" class="text-gray-500 hover:text-gray-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <div class="grid grid-cols-1 gap-4">
                        <p><strong>ID:</strong> <span id="modalId"></span></p>
                        <p><strong>Name:</strong> <span id="modalName"></span></p>
                        <p><strong>Email:</strong> <span id="modalEmail"></span></p>
                        <p><strong>Contact Number:</strong> <span id="modalContact"></span></p>
                        <p><strong>Purpose:</strong> <span id="modalPurpose"></span></p>
                        <p><strong>Payment Method:</strong> <span id="modalPayment"></span></p>
                        <div class="flex justify-center">
                            <img id="modalImage" src="" alt="Receipt" class="w-full max-w-md h-auto rounded">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SweetAlert2 --}}
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // Delete Confirmation
                const deleteButtons = document.querySelectorAll(".delete-btn");
                deleteButtons.forEach(button => {
                    button.addEventListener("click", function() {
                        let id = this.getAttribute("data-id");
                        Swal.fire({
                            title: "Are you sure?",
                            text: "This will permanently delete the message.",
                            icon: "warning",
                            showCancelButton: true,
                            confirmButtonColor: "#d33",
                            cancelButtonColor: "#3085d6",
                            confirmButtonText: "Yes, delete it!"
                        }).then((result) => {
                            if (result.isConfirmed) {
                                document.getElementById("delete-form-" + id).submit();
                            }
                        });
                    });
                });

                // Search Filter
                const searchInput = document.getElementById("searchInput");
                const tableRows = document.querySelectorAll("#messagesTable tr");

                searchInput.addEventListener("keyup", function() {
                    const searchText = this.value.toLowerCase();
                    tableRows.forEach(row => {
                        const rowText = row.innerText.toLowerCase();
                        row.style.display = rowText.includes(searchText) ? "" : "none";
                    });
                });

            });

            // View Modal
            const viewButtons = document.querySelectorAll(".view-btn");
            const modal = document.getElementById("viewModal");
            const closeModal = document.getElementById("closeModal");
            const modalId = document.getElementById("modalId");
            const modalName = document.getElementById("modalName");
            const modalEmail = document.getElementById("modalEmail");
            const modalContact = document.getElementById("modalContact");
            const modalPurpose = document.getElementById("modalPurpose");
            const modalPayment = document.getElementById("modalPayment");
            const modalImage = document.getElementById("modalImage");

            viewButtons.forEach(button => {
                button.addEventListener("click", function() {
                    modalId.textContent = this.getAttribute("data-id");
                    modalName.textContent = this.getAttribute("data-name");
                    modalEmail.textContent = this.getAttribute("data-email");
                    modalContact.textContent = this.getAttribute("data-contact");
                    modalPurpose.textContent = this.getAttribute("data-purpose");
                    modalPayment.textContent = this.getAttribute("data-payment");
                    modalImage.src = this.getAttribute("data-image");
                    modal.classList.remove("hidden");
                });
            });

            closeModal.addEventListener("click", function() {
                modal.classList.add("hidden");
            });

            // Close modal when clicking outside
            modal.addEventListener("click", function(e) {
                if (e.target === modal) {
                    modal.classList.add("hidden");
                }
            });
        </script>
    @endsection

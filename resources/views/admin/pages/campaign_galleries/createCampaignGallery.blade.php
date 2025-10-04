@extends('admin.layouts.adminapp')

@section('admin-content')
    <div class="max-w-4xl p-6 mx-auto">
        <h1 class="mb-6 text-2xl font-bold">ADD CAMPAIGN GALLERY</h1>

        <form action="{{ route('store.campaign-gallery') }}" method="POST" enctype="multipart/form-data"
            class="flex flex-col gap-6 p-6 bg-white shadow rounded-2xl">
            @csrf

            {{-- Title --}}
            <div>
                <label class="block mb-2 font-medium">Title</label>
                <input type="text" id="title" name="title" placeholder="Campaign title"
                    class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30" required>
            </div>

            {{-- Slug --}}
            <div>
                <label class="block mb-2 font-medium">Slug</label>
                <input type="text" id="slug" name="slug" placeholder="Campaign slug"
                    class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30" required>
            </div>

            {{-- Category Name --}}
            <div>
                <label class="block mb-2 font-medium">Category Name</label>
                <select name="category" class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30"
                    required>
                    <option value="" disabled selected>Select Category</option>
                    <option value="supplies">Supplies</option>
                    <option value="education">Education</option>
                    <option value="events">Events</option>
                </select>
            </div>


            {{-- Type --}}
            <div>
                <label class="block mb-2 font-medium">Type</label>
                <select id="typeSelect" name="type"
                    class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30" required>
                    <option value="" disabled selected>Select Campaign Type</option>
                    <option value="blog">Blog</option>
                    <option value="vlog">Vlog</option>
                </select>
            </div>

            {{-- Description --}}
            <div>
                <label class="block mb-2 font-medium">Description</label>
                <input type="text" name="description" placeholder="Campaign description"
                    class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30" required>
            </div>


            {{-- Context (Campaign content with CKEditor) --}}
            <div>
                <label class="block mb-2 font-medium">Context</label>
                <textarea id="context" name="context" rows="6"
                    class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30"></textarea>
            </div>

            {{-- Cover Image --}}
            <div class="p-6 text-center border-2 border-dashed rounded-lg">
                {{-- Image Preview --}}
                <div class="mt-4">
                    <img id="preview" class="hidden object-cover mx-auto border rounded-lg max-h-48" />
                </div>

                <p class="mb-1 font-medium">Cover Image</p>

                <label
                    class="flex flex-col items-center justify-center w-full h-40 transition border border-gray-300 rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                    <svg class="w-12 h-12 mb-2 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M12 12V4m0 8l-4-4m4 4l4-4" />
                    </svg>
                    <span class="text-sm text-gray-600">Click to upload</span>
                    <input type="file" name="cover_image" id="fileInput" class="hidden" accept="image/*">
                </label>
            </div>

            {{-- Content Image --}}
            <div id="contentImageField" class="p-6 text-center border-2 border-dashed rounded-lg">
                {{-- Image Preview --}}
                <div class="mt-4">
                    <img id="preview2" class="hidden object-cover mx-auto border rounded-lg max-h-48" />
                </div>

                <p class="mb-1 font-medium">Content Image</p>

                <label
                    class="flex flex-col items-center justify-center w-full h-40 transition border border-gray-300 rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                    <svg class="w-12 h-12 mb-2 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M12 12V4m0 8l-4-4m4 4l4-4" />
                    </svg>
                    <span class="text-sm text-gray-600">Click to upload</span>
                    <input type="file" name="content_image" id="fileInput2" class="hidden" accept="image/*">
                </label>
            </div>

            {{-- Youtube Embed --}}
            <div id="youtubeField">
                <label class="block mb-2 font-medium">Youtube Embed</label>
                <textarea name="youtube_embed" placeholder="Campaign youtube embed"
                    class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30"></textarea>
            </div>

            {{-- Buttons --}}
            <div class="flex justify-between mt-4">
                <a href="{{ route('show.blogs') }}" class="px-6 py-2 border rounded-lg hover:bg-gray-100">Back</a>
                <button type="submit" class="px-6 py-2 text-white bg-black rounded-lg hover:bg-gray-800">Save</button>
            </div>
        </form>
    </div>


    {{-- swal --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- CKEditor Script --}}
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script>
        ClassicEditor
            .create(document.querySelector('#context'))
            .catch(error => {
                console.error(error);
            });
    </script>
    {{-- Preview Script --}}
    <script>
        document.getElementById('fileInput').addEventListener('change', function(e) {
            const [file] = e.target.files;
            if (file) {
                const preview = document.getElementById('preview');
                preview.src = URL.createObjectURL(file);
                preview.classList.remove('hidden');
            }
        });
        document.getElementById('fileInput2').addEventListener('change', function(e) {
            const [file] = e.target.files;
            if (file) {
                const preview = document.getElementById('preview2');
                preview.src = URL.createObjectURL(file);
                preview.classList.remove('hidden');
            }
        });
        const fileInput = document.getElementById("fileInput");
        const fileInput2 = document.getElementById("fileInput2");
        const previewContainer = document.getElementById("previewContainer");
        const previewContainer = document.getElementById("previewContainer");

        fileInput.addEventListener("change", function() {
            previewContainer.innerHTML = ""; // clear old previews

            Array.from(fileInput.files).forEach(file => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement("img");
                    img.src = e.target.result;
                    img.classList = "border rounded-lg max-h-32 object-cover";
                    previewContainer.appendChild(img);
                };
                reader.readAsDataURL(file);
            });
        });
        fileInput2.addEventListener("change", function() {
            previewContainer.innerHTML = ""; // clear old previews

            Array.from(fileInput.files).forEach(file => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement("img");
                    img.src = e.target.result;
                    img.classList = "border rounded-lg max-h-32 object-cover";
                    previewContainer.appendChild(img);
                };
                reader.readAsDataURL(file);
            });
        });
    </script>

    <script>
        const titleInput = document.getElementById('title');
        const slugInput = document.getElementById('slug');
        let slugManuallyEdited = false;

        // Detect manual edits
        slugInput.addEventListener('input', () => {
            slugManuallyEdited = true;
        });

        // Auto-generate slug from title
        titleInput.addEventListener('input', () => {
            if (!slugManuallyEdited) {
                slugInput.value = titleInput.value
                    .toLowerCase()
                    .replace(/[^a-z0-9\s-]/g, '') // remove invalid chars
                    .trim()
                    .replace(/\s+/g, '-') // replace spaces with dashes
                    .replace(/-+/g, '-'); // remove multiple dashes
            }
        });
    </script>


    <script>
        function previewImage(inputId, previewId) {
            const input = document.getElementById(inputId);
            const preview = document.getElementById(previewId);

            input.addEventListener('change', function(e) {
                const [file] = e.target.files;
                if (file) {
                    preview.src = URL.createObjectURL(file);
                    preview.classList.remove('hidden');
                } else {
                    preview.classList.add('hidden');
                    preview.src = "";
                }
            });
        }

        // Attach preview to both inputs
        previewImage('fileInput', 'preview');
        previewImage('fileInput2', 'preview2');
    </script>

    <script>
        const typeSelect = document.getElementById('typeSelect');
        const youtubeField = document.getElementById('youtubeField');
        const contentImageField = document.getElementById('contentImageField');

        function toggleFields() {
            if (typeSelect.value === 'vlog') {
                youtubeField.style.display = 'block';
                contentImageField.style.display = 'none';
            } else if (typeSelect.value === 'blog') {
                youtubeField.style.display = 'none';
                contentImageField.style.display = 'block';
            } else {
                youtubeField.style.display = 'none';
                contentImageField.style.display = 'none';
            }
        }

        // Run on change
        typeSelect.addEventListener('change', toggleFields);

        // Run on page load in case of edit mode
        document.addEventListener('DOMContentLoaded', toggleFields);
    </script>




    @if (isset($error))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ $error }}'
            });
        </script>
    @endif

    @if (isset($success))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: '{{ $success }}'
            });
        </script>
    @endif
@endsection

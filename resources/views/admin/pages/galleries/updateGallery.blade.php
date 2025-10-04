@extends('admin.layouts.adminapp')

@section('admin-content')
    <div class="max-w-4xl p-6 mx-auto">
        <h1 class="mb-6 text-2xl font-bold">EDIT GALLERY</h1>

        <form action="{{ route('update.gallery', ['id' => $gallery->id]) }}" method="POST" enctype="multipart/form-data"
            class="flex flex-col gap-6 p-6 bg-white shadow rounded-2xl">
            @csrf
            @method('PUT')

            {{-- Title --}}
            <div>
                <label class="block mb-2 font-medium">Title</label>
                <input type="text" id="titleInput" name="title" value="{{ old('title', $gallery->title) }}"
                    class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30" required>
                @error('title')
                    <span class="text-sm text-red-500">{{ $message }}</span>
                @enderror
            </div>

            {{-- Thumbnail Image Upload with Preview --}}
            <div class="p-6 text-center border-2 border-dashed rounded-lg">
                <div class="mt-4">
                    <img id="preview"
                        src="{{ $gallery->image_id && $gallery->images && $gallery->images->files ? asset($gallery->images->files->image_path) : '' }}"
                        class="{{ $gallery->image_id && $gallery->images && $gallery->images->files ? '' : 'hidden' }} mx-auto border rounded-lg max-h-48" />
                </div>
                <p class="mb-1 font-medium">Gallery Thumbnail Image</p>
                <label
                    class="flex flex-col items-center justify-center w-full h-40 transition border border-gray-300 rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                    <svg id="uploadIcon" class="w-12 h-12 mb-2 text-gray-400" fill="none" stroke="currentColor"
                        stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M12 12V4m0 8l-4-4m4 4l4-4" />
                    </svg>
                    <span class="text-sm text-gray-600">Click to upload an image</span>
                    <input type="file" name="file" id="fileInput" class="hidden" accept="image/*">
                </label>
            </div>

            {{-- Related Images Upload with Preview --}}
            <div class="p-6 text-center border-2 border-dashed rounded-lg">
                <p class="mb-1 font-medium">Related Images</p>
                <div class="grid grid-cols-3 gap-4 mt-4" id="relatedImagesPreview">
                    @foreach ($gallery->galleryImages as $index => $item)
                        <div class="relative w-fit">
                            <img src="{{ $item->images && $item->images->files ? asset($item->images->files->image_path) : '' }}"
                                class="border rounded-lg max-h-48 mx-auto {{ $item->images && $item->images->files ? '' : 'hidden' }}"
                                data-existing-image="{{ $item->images && $item->images->files ? $item->images->files->image_path : '' }}" />
                            <button type="button"
                                class="absolute top-0 right-0 px-3 py-1 text-white bg-red-500 rounded-full remove-existing-image"
                                data-index="{{ $index }}">x</button>
                        </div>
                    @endforeach
                </div>

                <label
                    class="flex flex-col items-center justify-center w-full h-40 mt-4 transition border border-gray-300 rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                    <svg class="w-12 h-12 mb-2 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M12 12V4m0 8l-4-4m4 4l4-4" />
                    </svg>
                    <span class="text-sm text-gray-600">Click to upload images</span>
                    <input type="file" name="files[]" id="fileInput2" class="hidden" accept="image/*" multiple>
                </label>

                <input type="hidden" name="existing_images" id="existingImagesInput"
                    value="{{ json_encode($gallery->galleryImages->pluck('images.files.image_path')->filter()->map(fn($path) => asset($path))->toArray()) }}">
            </div>

            {{-- Buttons --}}
            <div class="flex justify-between mt-4">
                <a href="{{ route('show.gallery') }}" class="px-6 py-2 border rounded-lg hover:bg-gray-100">Cancel</a>
                <button type="submit" class="px-6 py-2 text-white bg-black rounded-lg hover:bg-gray-800">Update
                    Gallery</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Thumbnail Image preview
        document.getElementById('fileInput').addEventListener('change', function(e) {
            const [file] = e.target.files;
            const preview = document.getElementById('preview');
            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.classList.remove('hidden');
            } else {
                preview.src =
                    '{{ $gallery->image_id && $gallery->images && $gallery->images->files ? asset($gallery->images->files->image_path) : '' }}';
                preview.classList.toggle('hidden', !
                    '{{ $gallery->image_id && $gallery->images && $gallery->images->files ? 'true' : '' }}'
                );
            }
        });

        // Related Images handling
        const fileInput2 = document.getElementById('fileInput2');
        const previewContainer = document.getElementById('relatedImagesPreview');
        const existingImagesInput = document.getElementById('existingImagesInput');
        let existingImages = JSON.parse(existingImagesInput.value || '[]');

        // Handle removal of existing images
        document.querySelectorAll('.remove-existing-image').forEach(button => {
            button.addEventListener('click', function() {
                const index = this.getAttribute('data-index');
                const imgElement = this.parentElement.querySelector('img');
                const imagePath = imgElement.getAttribute('data-existing-image');
                existingImages = existingImages.filter(img => img !== imagePath);
                existingImagesInput.value = JSON.stringify(existingImages);
                this.parentElement.remove();
            });
        });

        // Handle new image uploads and previews
        fileInput2.addEventListener('change', function(e) {
            const files = Array.from(e.target.files);
            files.forEach(file => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const imgContainer = document.createElement('div');
                    imgContainer.className = 'relative';
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'border rounded-lg max-h-48 mx-auto';
                    const removeButton = document.createElement('button');
                    removeButton.type = 'button';
                    removeButton.className =
                        'absolute top-0 right-0 px-3 py-1 text-white bg-red-500 rounded-full';
                    removeButton.textContent = 'x';
                    removeButton.addEventListener('click', function() {
                        imgContainer.remove();
                    });
                    imgContainer.appendChild(img);
                    imgContainer.appendChild(removeButton);
                    previewContainer.appendChild(imgContainer);
                };
                reader.readAsDataURL(file);
            });
        });

        // Ensure existing images are sent to backend
        document.querySelector('form').addEventListener('submit', function(e) {
            existingImagesInput.value = JSON.stringify(existingImages);
        });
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

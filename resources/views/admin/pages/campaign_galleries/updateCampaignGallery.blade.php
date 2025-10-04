@extends('admin.layouts.adminapp')

@section('admin-content')
    <div class="max-w-4xl p-6 mx-auto">
        <h1 class="mb-6 text-2xl font-bold">EDIT CAMPAIGN GALLERY</h1>

        <form action="{{ route('update.campaign-gallery', $campaignGallery->id) }}" method="POST"
            enctype="multipart/form-data" class="flex flex-col gap-6 p-6 bg-white shadow rounded-2xl">
            @csrf
            @method('PUT')

            {{-- Title --}}
            <div>
                <label class="block mb-2 font-medium">Title</label>
                <input type="text" id="title" name="title"
                    value="{{ old('title', $campaignGallery->campaigns->title) }}" placeholder="Campaign title"
                    class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30" required>
            </div>

            {{-- Slug --}}
            <div>
                <label class="block mb-2 font-medium">Slug</label>
                <input type="text" id="slug" name="slug"
                    value="{{ old('slug', $campaignGallery->campaigns->slug) }}" placeholder="Campaign slug"
                    class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30" required>
            </div>

            {{-- Category --}}
            <div>
                <label class="block mb-2 font-medium">Category Name</label>
                <select name="category" class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30"
                    required>
                    <option value="supplies"
                        {{ old('category', $campaignGallery->campaigns->category_name) == 'supplies' ? 'selected' : '' }}>
                        Supplies
                    </option>
                    <option value="education"
                        {{ old('category', $campaignGallery->campaigns->category_name) == 'education' ? 'selected' : '' }}>
                        Education
                    </option>
                    <option value="events"
                        {{ old('category', $campaignGallery->campaigns->category_name) == 'events' ? 'selected' : '' }}>
                        Events</option>
                </select>
            </div>

            {{-- Type --}}
            <div>
                <label class="block mb-2 font-medium">Type</label>
                <select id="typeSelect" name="type"
                    class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30" required>
                    <option value="blog" {{ old('type', $campaignGallery->type ?? '') == 'blog' ? 'selected' : '' }}>Blog
                    </option>
                    <option value="vlog" {{ old('type', $campaignGallery->type ?? '') == 'vlog' ? 'selected' : '' }}>Vlog
                    </option>
                </select>
            </div>

            {{-- Description --}}
            <div>
                <label class="block mb-2 font-medium">Description</label>
                <input type="text" name="description"
                    value="{{ old('description', $campaignGallery->campaigns->description) }}"
                    placeholder="Campaign description"
                    class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30" required>
            </div>

            {{-- Context --}}
            <div>
                <label class="block mb-2 font-medium">Context</label>
                <textarea id="context" name="context" rows="6"
                    class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30">{{ old('context', $campaignGallery->campaigns->context) }}</textarea>
            </div>


            {{-- Cover Image --}}
            <div class="p-6 text-center border-2 border-dashed rounded-lg">
                {{-- Show Existing --}}
                @if ($campaignGallery->campaigns && $campaignGallery->campaigns->images->files)
                    <div class="mt-4">
                        <img src="{{ asset($campaignGallery->campaigns->images->files->image_path) }}"
                            class="object-cover mx-auto mb-2 border rounded-lg max-h-48" />
                    </div>
                @endif
                <div class="mt-4">
                    <img id="preview" class="hidden object-cover mx-auto border rounded-lg max-h-48" />
                </div>

                <p class="mb-1 font-medium">Change Cover Image</p>
                <label
                    class="flex flex-col items-center justify-center w-full h-40 transition border border-gray-300 rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                    <span class="text-sm text-gray-600">Click to upload new cover</span>
                    <input type="file" name="cover_image" id="fileInput" class="hidden" accept="image/*">
                </label>
            </div>

            {{-- Content Image --}}
            <div id="contentImageField" class="p-6 text-center border-2 border-dashed rounded-lg">
                {{-- Show Existing --}}
                @if ($campaignGallery && $campaignGallery->contentImage && $campaignGallery->contentImage->files)
                    <div class="mt-4">
                        <img src="{{ asset($campaignGallery->contentImage->files->image_path) }}"
                            class="object-cover mx-auto mb-2 border rounded-lg max-h-48" />
                    </div>
                @endif
                <div class="mt-4">
                    <img id="preview2" class="hidden object-cover mx-auto border rounded-lg max-h-48" />
                </div>

                <p class="mb-1 font-medium">Change Content Image</p>
                <label
                    class="flex flex-col items-center justify-center w-full h-40 transition border border-gray-300 rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                    <span class="text-sm text-gray-600">Click to upload new content</span>
                    <input type="file" name="content_image" id="fileInput2" class="hidden" accept="image/*">
                </label>
            </div>

            {{-- Youtube Embed --}}
            <div id="youtubeField">
                <label class="block mb-2 font-medium">Youtube Embed</label>
                <textarea name="youtube_embed" placeholder="Campaign youtube embed"
                    class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30">{{ old('youtube_embed', $campaignGallery->youtube_embed ?? '') }}</textarea>
            </div>

            {{-- Buttons --}}
            <div class="flex justify-between mt-4">
                <a href="{{ route('show.campaign-gallery') }}"
                    class="px-6 py-2 border rounded-lg hover:bg-gray-100">Back</a>
                <button type="submit" class="px-6 py-2 text-white bg-black rounded-lg hover:bg-gray-800">Update</button>
            </div>
        </form>
    </div>

    {{-- CKEditor Script --}}
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script>
        ClassicEditor.create(document.querySelector('#context')).catch(error => {
            console.error(error);
        });
    </script>

    {{-- Preview Script --}}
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

        previewImage('fileInput', 'preview');
        previewImage('fileInput2', 'preview2');
    </script>

    {{-- Toggle Youtube vs Content --}}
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

        typeSelect.addEventListener('change', toggleFields);
        document.addEventListener('DOMContentLoaded', toggleFields);
    </script>
@endsection

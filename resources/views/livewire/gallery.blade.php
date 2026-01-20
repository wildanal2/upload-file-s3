<?php

use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\{Layout, Title};

new #[Layout('layouts.gallery')]
#[Title('Image Gallery')]
class extends Component {
    use WithFileUploads;

    public $photo;
    public $uploadedImages = [];

    public function mount()
    {
        $this->loadImages();
    }

    public function loadImages()
    {
        $files = Storage::disk('s3')->files('uploads');
        $this->uploadedImages = collect($files)->map(function ($file) {
            return [
                'path' => Storage::disk('s3')->url($file),
                'name' => basename($file),
                'size' => Storage::disk('s3')->size($file)
            ];
        })->toArray();
    }

    public function uploadPhoto()
    {
        $this->validate([
            'photo' => 'required|image|max:2048',
        ]);

        try {
            $path = $this->photo->storePublicly('uploads', 's3');
            $url = Storage::disk('s3')->url($path);

            Log::info('Image uploaded to S3', [
                'path' => $path,
                'url' => $url,
                'filename' => $this->photo->getClientOriginalName()
            ]);

            $this->reset('photo');
            $this->loadImages();

            session()->flash('message', 'Photo uploaded successfully!');
        } catch (\Exception $e) {
            Log::error('Upload failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            session()->flash('error', 'Upload failed: ' . $e->getMessage());
        }
    }

    public function deleteImage($imageName)
    {
        Storage::disk('s3')->delete('uploads/' . $imageName);
        $this->loadImages();

        session()->flash('message', 'Image deleted successfully!');
    }
};

?>

<div class="min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Image Gallery</h1>
            <p class="mt-2 text-gray-600">Upload and manage your images</p>
        </div>

        <!-- Upload Section -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h2 class="text-xl font-semibold mb-4">Upload Images</h2>

            @if (session()->has('message'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('message') }}
                </div>
            @endif

            @if (session()->has('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <form wire:submit="uploadPhoto" x-data="{ preview: null, hasFile: false }">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Select Image
                    </label>
                    <input
                        type="file"
                        wire:model="photo"
                        accept="image/*"
                        x-ref="fileInput"
                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                        @change="
                            const file = $event.target.files[0];
                            if (file) {
                                hasFile = true;
                                const reader = new FileReader();
                                reader.onload = (e) => preview = e.target.result;
                                reader.readAsDataURL(file);
                            } else {
                                hasFile = false;
                                preview = null;
                            }
                        "
                    >
                    <div wire:loading wire:target="photo" class="text-sm text-blue-600 mt-1">
                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-blue-600 inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Preparing file... (this may take a moment for large files)
                    </div>
                    @error('photo')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div x-show="preview" x-cloak class="mb-4">
                    <h3 class="text-sm font-medium text-gray-700 mb-2">Preview:</h3>
                    <div class="w-32 h-32">
                        <img :src="preview" class="w-full h-full object-cover rounded-lg" alt="Preview">
                    </div>
                </div>

                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg disabled:opacity-50 disabled:cursor-not-allowed"
                    x-bind:disabled="!hasFile"
                    wire:loading.attr="disabled"
                    wire:target="uploadPhoto,photo"
                >
                    <span wire:loading.remove wire:target="uploadPhoto">Upload Image</span>
                    <span wire:loading wire:target="uploadPhoto">Uploading to S3...</span>
                </button>
            </form>
        </div>

        <!-- Gallery Section -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold mb-4">Gallery ({{ count($uploadedImages) }} images)</h2>

            @if (empty($uploadedImages))
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No images</h3>
                    <p class="mt-1 text-sm text-gray-500">Get started by uploading some images.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach ($uploadedImages as $image)
                        <div class="relative group">
                            <div class="aspect-square overflow-hidden rounded-lg bg-gray-100">
                                <img
                                    src="{{ $image['path'] }}"
                                    alt="{{ $image['name'] }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200"
                                >
                            </div>
                            <div class="absolute inset-0 rounded-lg flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-200" style="background-color: rgba(0, 0, 0, 0.3);">
                                <div class="flex space-x-2">
                                    <button
                                        onclick="window.open('{{ $image['path'] }}', '_blank')"
                                        class="bg-white text-gray-900 p-2 rounded-full hover:bg-gray-100"
                                        title="View full size"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </button>
                                    <button
                                        wire:click="deleteImage('{{ $image['name'] }}')"
                                        wire:confirm="Are you sure you want to delete this image?"
                                        class="bg-red-600 text-white p-2 rounded-full hover:bg-red-700"
                                        title="Delete image"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div class="mt-2">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $image['name'] }}</p>
                                <p class="text-xs text-gray-500">{{ number_format($image['size'] / 1024, 1) }} KB</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
            </div>
        </div>
</div>

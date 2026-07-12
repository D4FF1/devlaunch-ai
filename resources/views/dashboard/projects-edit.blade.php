@extends('layouts.dashboard')

@section('title', 'Edit Project')

@section('content')
<div x-data="projectForm()">
    {{-- Header --}}
    <div class="gradient-border rounded-2xl p-6 lg:p-8 mb-6 bg-surface/50 backdrop-blur-sm">
        <div class="flex items-center gap-4 mb-4">
            <a href="{{ route('dashboard.projects.index') }}" class="p-2 hover:bg-surface/30 rounded-lg transition-colors">
                <i data-lucide="arrow-left" class="h-5 w-5 text-text"></i>
            </a>
            <div>
                <h1 class="text-2xl lg:text-3xl font-bold text-text">Edit Project</h1>
                <p class="text-muted">Update your project information</p>
            </div>
        </div>
    </div>

    {{-- Form --}}
    <form action="{{ route('dashboard.projects.update', $project) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Main Content --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Basic Information --}}
                <div class="bg-surface/50 backdrop-blur-sm rounded-xl border border-border/30 p-6">
                    <h2 class="text-lg font-semibold text-text mb-4">Basic Information</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-text mb-2">Project Title *</label>
                            <input type="text" 
                                   name="title" 
                                   value="{{ old('title', $project->title) }}"
                                   required
                                   placeholder="Enter project title"
                                   class="w-full px-4 py-2.5 bg-background border border-border/30 rounded-lg text-text placeholder:text-muted focus:outline-none focus:border-primary/50 transition-colors">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-text mb-2">Slug</label>
                            <input type="text" 
                                   name="slug" 
                                   value="{{ old('slug', $project->slug) }}"
                                   placeholder="project-slug"
                                   class="w-full px-4 py-2.5 bg-background border border-border/30 rounded-lg text-text placeholder:text-muted focus:outline-none focus:border-primary/50 transition-colors">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-text mb-2">Short Description *</label>
                            <input type="text" 
                                   name="short_description" 
                                   value="{{ old('short_description', $project->short_description) }}"
                                   required
                                   maxlength="500"
                                   placeholder="Brief description (max 500 characters)"
                                   class="w-full px-4 py-2.5 bg-background border border-border/30 rounded-lg text-text placeholder:text-muted focus:outline-none focus:border-primary/50 transition-colors">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-text mb-2">Full Description *</label>
                            <textarea name="full_description" 
                                      required
                                      rows="8"
                                      placeholder="Describe your project in detail..."
                                      class="w-full px-4 py-2.5 bg-background border border-border/30 rounded-lg text-text placeholder:text-muted focus:outline-none focus:border-primary/50 transition-colors resize-none">{{ old('full_description', $project->full_description) }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Media --}}
                <div class="bg-surface/50 backdrop-blur-sm rounded-xl border border-border/30 p-6">
                    <h2 class="text-lg font-semibold text-text mb-4">Media</h2>
                    
                    <div class="space-y-4">
                        {{-- Thumbnail --}}
                        <div>
                            <label class="block text-sm font-medium text-text mb-2">Thumbnail</label>
                            <div x-data="imageUpload('thumbnail', '{{ $project->thumbnail ? asset('storage/' . $project->thumbnail) : '' }}')" class="border-2 border-dashed border-border/30 rounded-lg p-6 text-center hover:border-primary/50 transition-colors">
                                <input type="file" name="thumbnail" accept="image/*" @change="handleFileUpload($event)" class="hidden" x-ref="fileInput">
                                <div x-show="!preview" class="cursor-pointer" @click="$refs.fileInput.click()">
                                    <i data-lucide="upload" class="h-12 w-12 text-muted mx-auto mb-3"></i>
                                    <p class="text-sm text-muted">Click to upload or drag and drop</p>
                                    <p class="text-xs text-muted mt-1">PNG, JPG, GIF up to 5MB</p>
                                </div>
                                <div x-show="preview" class="relative">
                                    <img :src="preview" alt="Thumbnail preview" class="max-h-48 mx-auto rounded-lg">
                                    <button type="button" @click="removeImage()" class="absolute top-2 right-2 p-2 bg-red-500 text-white rounded-full hover:bg-red-600 transition-colors">
                                        <i data-lucide="x" class="h-4 w-4"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Gallery --}}
                        <div>
                            <label class="block text-sm font-medium text-text mb-2">Gallery Images</label>
                            <div x-data="galleryUpload()" class="border-2 border-dashed border-border/30 rounded-lg p-6 text-center hover:border-primary/50 transition-colors">
                                <input type="file" name="gallery[]" accept="image/*" multiple @change="handleFileUpload($event)" class="hidden" x-ref="fileInput">
                                <div class="cursor-pointer" @click="$refs.fileInput.click()">
                                    <i data-lucide="images" class="h-12 w-12 text-muted mx-auto mb-3"></i>
                                    <p class="text-sm text-muted">Click to upload multiple images</p>
                                    <p class="text-xs text-muted mt-1">PNG, JPG, GIF up to 5MB each</p>
                                </div>
                                
                                {{-- Existing Gallery --}}
                                @if($project->images->count() > 0)
                                    <div class="grid grid-cols-3 gap-3 mt-4">
                                        @foreach($project->images as $image)
                                            <div class="relative aspect-square">
                                                <img src="{{ asset('storage/' . $image->image_path) }}" alt="Gallery image" class="w-full h-full object-cover rounded-lg">
                                                <button type="button" onclick="deleteGalleryImage({{ $image->id }})" class="absolute top-1 right-1 p-1 bg-red-500 text-white rounded-full hover:bg-red-600 transition-colors">
                                                    <i data-lucide="x" class="h-3 w-3"></i>
                                                </button>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                <div x-show="previews.length > 0" class="grid grid-cols-3 gap-3 mt-4">
                                    <template x-for="(preview, index) in previews" :key="index">
                                        <div class="relative aspect-square">
                                            <img :src="preview" alt="Gallery preview" class="w-full h-full object-cover rounded-lg">
                                            <button type="button" @click="removeImage(index)" class="absolute top-1 right-1 p-1 bg-red-500 text-white rounded-full hover:bg-red-600 transition-colors">
                                                <i data-lucide="x" class="h-3 w-3"></i>
                                            </button>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Links --}}
                <div class="bg-surface/50 backdrop-blur-sm rounded-xl border border-border/30 p-6">
                    <h2 class="text-lg font-semibold text-text mb-4">Links</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-text mb-2">GitHub URL</label>
                            <div class="relative">
                                <i data-lucide="github" class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted"></i>
                                <input type="url" 
                                       name="github_url" 
                                       value="{{ old('github_url', $project->github_url) }}"
                                       placeholder="https://github.com/username/repo"
                                       class="w-full pl-10 pr-4 py-2.5 bg-background border border-border/30 rounded-lg text-text placeholder:text-muted focus:outline-none focus:border-primary/50 transition-colors">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-text mb-2">Live Demo URL</label>
                            <div class="relative">
                                <i data-lucide="external-link" class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted"></i>
                                <input type="url" 
                                       name="live_demo_url" 
                                       value="{{ old('live_demo_url', $project->live_demo_url) }}"
                                       placeholder="https://your-project.com"
                                       class="w-full pl-10 pr-4 py-2.5 bg-background border border-border/30 rounded-lg text-text placeholder:text-muted focus:outline-none focus:border-primary/50 transition-colors">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-text mb-2">Video URL</label>
                            <div class="relative">
                                <i data-lucide="video" class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted"></i>
                                <input type="url" 
                                       name="video_url" 
                                       value="{{ old('video_url', $project->video_url) }}"
                                       placeholder="https://youtube.com/watch?v=..."
                                       class="w-full pl-10 pr-4 py-2.5 bg-background border border-border/30 rounded-lg text-text placeholder:text-muted focus:outline-none focus:border-primary/50 transition-colors">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                {{-- Category & Technologies --}}
                <div class="bg-surface/50 backdrop-blur-sm rounded-xl border border-border/30 p-6">
                    <h2 class="text-lg font-semibold text-text mb-4">Organization</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-text mb-2">Category</label>
                            <select name="category_id" class="w-full px-4 py-2.5 bg-background border border-border/30 rounded-lg text-text focus:outline-none focus:border-primary/50 transition-colors">
                                <option value="">Select category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $project->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-text mb-2">Technologies</label>
                            <div class="space-y-2 max-h-48 overflow-y-auto">
                                @foreach($technologies as $technology)
                                    <label class="flex items-center gap-3 p-2 hover:bg-surface/30 rounded-lg cursor-pointer transition-colors">
                                        <input type="checkbox" 
                                               name="technologies[]" 
                                               value="{{ $technology->id }}" 
                                               {{ in_array($technology->id, old('technologies', $project->technologies->pluck('id')->toArray())) ? 'checked' : '' }}
                                               class="rounded border-border/30 text-primary focus:ring-primary">
                                        <x-portfolio.technology-badge :technology="$technology" :clickable="false" />
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div x-data="tagInput({{ json_encode(old('tags', $project->tags->pluck('name')->toArray())) }})">
                            <label class="block text-sm font-medium text-text mb-2">Tags</label>
                            <div class="flex flex-wrap gap-2 mb-2">
                                <template x-for="(tag, index) in tags" :key="index">
                                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-primary/20 text-primary rounded-full text-sm">
                                        <span x-text="tag"></span>
                                        <button type="button" @click="removeTag(index)" class="hover:text-primary/80">
                                            <i data-lucide="x" class="h-3 w-3"></i>
                                        </button>
                                    </span>
                                </template>
                            </div>
                            <input type="text" 
                                   x-model="newTag"
                                   @keydown.enter.prevent="addTag()"
                                   @keydown.backspace.prevent="removeLastTag()"
                                   placeholder="Type and press Enter to add tags"
                                   class="w-full px-4 py-2.5 bg-background border border-border/30 rounded-lg text-text placeholder:text-muted focus:outline-none focus:border-primary/50 transition-colors">
                            <input type="hidden" name="tags[]" :value="tag" x-for="tag in tags">
                        </div>
                    </div>
                </div>

                {{-- Settings --}}
                <div class="bg-surface/50 backdrop-blur-sm rounded-xl border border-border/30 p-6">
                    <h2 class="text-lg font-semibold text-text mb-4">Settings</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-text mb-2">Status</label>
                            <select name="status" class="w-full px-4 py-2.5 bg-background border border-border/30 rounded-lg text-text focus:outline-none focus:border-primary/50 transition-colors">
                                <option value="draft" {{ old('status', $project->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="published" {{ old('status', $project->status) === 'published' ? 'selected' : '' }}>Published</option>
                                <option value="archived" {{ old('status', $project->status) === 'archived' ? 'selected' : '' }}>Archived</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-text mb-2">Visibility</label>
                            <select name="visibility" class="w-full px-4 py-2.5 bg-background border border-border/30 rounded-lg text-text focus:outline-none focus:border-primary/50 transition-colors">
                                <option value="public" {{ old('visibility', $project->visibility) === 'public' ? 'selected' : '' }}>Public</option>
                                <option value="private" {{ old('visibility', $project->visibility) === 'private' ? 'selected' : '' }}>Private</option>
                            </select>
                        </div>

                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" 
                                   name="is_featured" 
                                   {{ old('is_featured', $project->is_featured) ? 'checked' : '' }}
                                   class="rounded border-border/30 text-primary focus:ring-primary">
                            <span class="text-sm text-text">Featured Project</span>
                        </label>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex gap-3">
                    <button type="submit" class="flex-1 px-4 py-2.5 bg-gradient-to-r from-primary to-secondary text-white text-sm font-medium rounded-xl shadow-lg shadow-primary/25 hover:shadow-primary/40 hover:scale-[1.02] transition-all">
                        Update Project
                    </button>
                    <a href="{{ route('dashboard.projects.index') }}" class="px-4 py-2.5 bg-surface/50 border border-border/30 text-text text-sm font-medium rounded-xl hover:bg-surface/80 transition-colors">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function imageUpload(type, existingPreview = '') {
        return {
            type: type,
            preview: existingPreview,
            handleFileUpload(event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.preview = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            },
            removeImage() {
                this.preview = null;
                this.$refs.fileInput.value = '';
            }
        }
    }

    function galleryUpload() {
        return {
            previews: [],
            handleFileUpload(event) {
                const files = event.target.files;
                for (let i = 0; i < files.length; i++) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.previews.push(e.target.result);
                    };
                    reader.readAsDataURL(files[i]);
                }
            },
            removeImage(index) {
                this.previews.splice(index, 1);
            }
        }
    }

    function tagInput(existingTags = []) {
        return {
            tags: existingTags,
            newTag: '',
            addTag() {
                if (this.newTag.trim() && !this.tags.includes(this.newTag.trim())) {
                    this.tags.push(this.newTag.trim());
                    this.newTag = '';
                }
            },
            removeTag(index) {
                this.tags.splice(index, 1);
            },
            removeLastTag() {
                if (!this.newTag && this.tags.length > 0) {
                    this.tags.pop();
                }
            }
        }
    }

    function deleteGalleryImage(imageId) {
        if (confirm('Are you sure you want to delete this image?')) {
            // Implement delete functionality
            console.log('Delete image:', imageId);
        }
    }
</script>
@endsection

@extends('layouts.dashboard')

@section('title', 'Profile Settings')

@section('content')
<div x-data="profileSettings()" class="w-full">
    {{-- Settings Layout Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 lg:gap-8">
        
        {{-- Settings Navigation Sidebar --}}
        <aside class="lg:col-span-1 order-2 lg:order-1">
            <nav class="glass rounded-2xl p-4">
                <h2 class="text-sm font-semibold text-muted uppercase tracking-wider mb-4 px-3">Settings</h2>
                <ul class="space-y-1">
                    <li>
                        <a href="{{ route('dashboard.settings.profile') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 bg-primary/10 text-primary">
                            <i data-lucide="user" class="h-4 w-4 flex-shrink-0"></i>
                            <span>Profile</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('dashboard.settings.appearance') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 text-muted hover:text-text hover:bg-surface/50">
                            <i data-lucide="palette" class="h-4 w-4 flex-shrink-0"></i>
                            <span>Appearance</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('dashboard.settings.billing') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 text-muted hover:text-text hover:bg-surface/50">
                            <i data-lucide="credit-card" class="h-4 w-4 flex-shrink-0"></i>
                            <span>Billing</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        {{-- Main Content --}}
        <div class="lg:col-span-3 space-y-6 order-1 lg:order-2">
            {{-- Header --}}
            <div class="gradient-border rounded-2xl p-5 sm:p-6 lg:p-8 bg-surface/50 backdrop-blur-sm">
                <h1 class="text-xl sm:text-2xl font-bold text-text mb-2">Profile Settings</h1>
                <p class="text-muted">Update your profile information and preferences.</p>
            </div>

            {{-- Profile Form --}}
            <form @submit.prevent="submitForm" class="space-y-6">
                @csrf

                {{-- Profile Overview Card --}}
                <div class="glass rounded-2xl overflow-hidden">
                    {{-- Banner --}}
                    <div class="relative h-40 sm:h-48 bg-gradient-to-br from-primary/20 to-secondary/20">
                        @if(auth()->user()->banner)
                            <img
                                :src="bannerPreview || '{{ asset('storage/' . auth()->user()->banner) }}'"
                                alt="Banner"
                                class="w-full h-full object-cover"
                            />
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <i data-lucide="image" class="h-12 w-12 sm:h-16 sm:w-16 text-muted/30"></i>
                            </div>
                        @endif
                        <label class="absolute top-3 right-3 h-9 w-9 rounded-lg bg-surface/80 backdrop-blur-sm text-text flex items-center justify-center cursor-pointer hover:bg-surface transition-colors shadow-lg border border-border/30">
                            <i data-lucide="camera" class="h-4 w-4"></i>
                            <input
                                type="file"
                                @change="handleBannerUpload"
                                accept="image/*"
                                class="hidden"
                            />
                        </label>
                    </div>
                    
                    {{-- Avatar and Info --}}
                    <div class="px-6 pb-6 sm:px-8 sm:pb-8 pt-4">
                        <div class="flex flex-col sm:flex-row items-start sm:items-end gap-4 sm:gap-6 -mt-16 sm:-mt-20">
                            <div class="relative flex-shrink-0">
                                <img
                                    :src="avatarPreview || '{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) }}'"
                                    alt="{{ auth()->user()->name }}"
                                    class="h-28 w-28 sm:h-36 sm:w-36 rounded-2xl object-cover border-4 border-surface shadow-lg"
                                />
                                <label class="absolute bottom-2 right-2 h-8 w-8 rounded-lg bg-primary text-white flex items-center justify-center cursor-pointer hover:bg-primary/80 transition-colors shadow-lg">
                                    <i data-lucide="camera" class="h-4 w-4"></i>
                                    <input
                                        type="file"
                                        @change="handleAvatarUpload"
                                        accept="image/*"
                                        class="hidden"
                                    />
                                </label>
                            </div>
                            <div class="flex-1 min-w-0 pt-2 sm:pt-0">
                                <h2 class="text-xl sm:text-2xl font-bold text-text truncate">{{ auth()->user()->name }}</h2>
                                <p class="text-sm text-muted truncate">@{{ auth()->user()->username }}</p>
                                <p class="text-sm text-muted/70 truncate">{{ auth()->user()->email }}</p>
                            </div>
                        </div>
                    </div>
                </div>

        {{-- Basic Information --}}
        <div class="glass rounded-2xl p-5 sm:p-6">
            <h3 class="font-semibold text-text mb-5 flex items-center gap-2">
                <i data-lucide="user" class="h-5 w-5 text-primary"></i>
                Basic Information
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                <div class="min-w-0">
                    <label class="block text-sm font-medium text-text mb-2">Display Name</label>
                    <input
                        type="text"
                        name="name"
                        value="{{ auth()->user()->name }}"
                        class="w-full px-4 py-2.5 bg-background border border-border/30 rounded-lg text-text focus:outline-none focus:border-primary/50 focus:ring-2 focus:ring-primary/10 transition-all"
                        required
                    />
                </div>
                <div class="min-w-0">
                    <label class="block text-sm font-medium text-text mb-2">Username</label>
                    <input
                        type="text"
                        name="username"
                        value="{{ auth()->user()->username }}"
                        class="w-full px-4 py-2.5 bg-background border border-border/30 rounded-lg text-text focus:outline-none focus:border-primary/50 focus:ring-2 focus:ring-primary/10 transition-all"
                        required
                    />
                </div>
                <div class="md:col-span-2 min-w-0">
                    <label class="block text-sm font-medium text-text mb-2">Email</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ auth()->user()->email }}"
                        class="w-full px-4 py-2.5 bg-background border border-border/30 rounded-lg text-text focus:outline-none focus:border-primary/50 focus:ring-2 focus:ring-primary/10 transition-all"
                        required
                    />
                </div>
                <div class="md:col-span-2 min-w-0">
                    <label class="block text-sm font-medium text-text mb-2">Bio</label>
                    <textarea
                        name="bio"
                        rows="3"
                        class="w-full px-4 py-2.5 bg-background border border-border/30 rounded-lg text-text focus:outline-none focus:border-primary/50 focus:ring-2 focus:ring-primary/10 transition-all resize-none"
                        placeholder="Tell us about yourself..."
                    >{{ auth()->user()->bio }}</textarea>
                </div>
            </div>
        </div>

        {{-- Professional Information --}}
        <div class="glass rounded-2xl p-5 sm:p-6">
            <h3 class="font-semibold text-text mb-5 flex items-center gap-2">
                <i data-lucide="briefcase" class="h-5 w-5 text-primary"></i>
                Professional Information
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                <div class="min-w-0">
                    <label class="block text-sm font-medium text-text mb-2">Occupation</label>
                    <input
                        type="text"
                        name="occupation"
                        value="{{ auth()->user()->occupation }}"
                        class="w-full px-4 py-2.5 bg-background border border-border/30 rounded-lg text-text focus:outline-none focus:border-primary/50 focus:ring-2 focus:ring-primary/10 transition-all"
                        placeholder="e.g., Full Stack Developer"
                    />
                </div>
                <div class="min-w-0">
                    <label class="block text-sm font-medium text-text mb-2">Company</label>
                    <input
                        type="text"
                        name="company"
                        value="{{ auth()->user()->company }}"
                        class="w-full px-4 py-2.5 bg-background border border-border/30 rounded-lg text-text focus:outline-none focus:border-primary/50 focus:ring-2 focus:ring-primary/10 transition-all"
                        placeholder="Your current company"
                    />
                </div>
                <div class="min-w-0">
                    <label class="block text-sm font-medium text-text mb-2">Location</label>
                    <input
                        type="text"
                        name="location"
                        value="{{ auth()->user()->location }}"
                        class="w-full px-4 py-2.5 bg-background border border-border/30 rounded-lg text-text focus:outline-none focus:border-primary/50 focus:ring-2 focus:ring-primary/10 transition-all"
                        placeholder="City, Country"
                    />
                </div>
                <div class="min-w-0">
                    <label class="block text-sm font-medium text-text mb-2">Availability Status</label>
                    <select
                        name="availability_status"
                        class="w-full px-4 py-2.5 bg-background border border-border/30 rounded-lg text-text focus:outline-none focus:border-primary/50 focus:ring-2 focus:ring-primary/10 transition-all"
                    >
                        <option value="available" {{ auth()->user()->availability_status === 'available' ? 'selected' : '' }}>Available for work</option>
                        <option value="open_to_opportunities" {{ auth()->user()->availability_status === 'open_to_opportunities' ? 'selected' : '' }}>Open to opportunities</option>
                        <option value="unavailable" {{ auth()->user()->availability_status === 'unavailable' ? 'selected' : '' }}>Not available</option>
                        <option value="freelance" {{ auth()->user()->availability_status === 'freelance' ? 'selected' : '' }}>Freelance only</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Social Links --}}
        <div class="glass rounded-2xl p-5 sm:p-6">
            <h3 class="font-semibold text-text mb-5 flex items-center gap-2">
                <i data-lucide="link" class="h-5 w-5 text-primary"></i>
                Social Links
            </h3>
            <div class="space-y-4 sm:space-y-5">
                <div class="min-w-0">
                    <label class="block text-sm font-medium text-text mb-2">Website</label>
                    <input
                        type="url"
                        name="website_url"
                        value="{{ auth()->user()->website_url }}"
                        class="w-full px-4 py-2.5 bg-background border border-border/30 rounded-lg text-text focus:outline-none focus:border-primary/50 focus:ring-2 focus:ring-primary/10 transition-all"
                        placeholder="https://your-website.com"
                    />
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
                    <div class="min-w-0">
                        <label class="block text-sm font-medium text-text mb-2">GitHub</label>
                        <input
                            type="url"
                            name="github_url"
                            value="{{ auth()->user()->github_url }}"
                            class="w-full px-4 py-2.5 bg-background border border-border/30 rounded-lg text-text focus:outline-none focus:border-primary/50 focus:ring-2 focus:ring-primary/10 transition-all"
                            placeholder="https://github.com/username"
                        />
                    </div>
                    <div class="min-w-0">
                        <label class="block text-sm font-medium text-text mb-2">LinkedIn</label>
                        <input
                            type="url"
                            name="linkedin_url"
                            value="{{ auth()->user()->linkedin_url }}"
                            class="w-full px-4 py-2.5 bg-background border border-border/30 rounded-lg text-text focus:outline-none focus:border-primary/50 focus:ring-2 focus:ring-primary/10 transition-all"
                            placeholder="https://linkedin.com/in/username"
                        />
                    </div>
                    <div class="min-w-0">
                        <label class="block text-sm font-medium text-text mb-2">Twitter / X</label>
                        <input
                            type="url"
                            name="twitter_url"
                            value="{{ auth()->user()->twitter_url }}"
                            class="w-full px-4 py-2.5 bg-background border border-border/30 rounded-lg text-text focus:outline-none focus:border-primary/50 focus:ring-2 focus:ring-primary/10 transition-all"
                            placeholder="https://twitter.com/username"
                        />
                    </div>
                </div>
            </div>
        </div>

        {{-- Skills and Tech Stack --}}
        <div class="glass rounded-2xl p-5 sm:p-6">
            <h3 class="font-semibold text-text mb-5 flex items-center gap-2">
                <i data-lucide="zap" class="h-5 w-5 text-primary"></i>
                Skills & Tech Stack
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                <div class="min-w-0">
                    <label class="block text-sm font-medium text-text mb-2">Skills</label>
                    <textarea
                        name="skills_text"
                        rows="3"
                        class="w-full px-4 py-2.5 bg-background border border-border/30 rounded-lg text-text focus:outline-none focus:border-primary/50 focus:ring-2 focus:ring-primary/10 transition-all resize-none"
                        placeholder="Enter skills separated by commas&#10;e.g., Laravel, React, Vue.js"
                    >{{ implode(', ', auth()->user()->skills ?? []) }}</textarea>
                    <p class="text-xs text-muted/60 mt-2">Separate skills with commas</p>
                </div>
                <div class="min-w-0">
                    <label class="block text-sm font-medium text-text mb-2">Tech Stack</label>
                    <textarea
                        name="tech_stack_text"
                        rows="3"
                        class="w-full px-4 py-2.5 bg-background border border-border/30 rounded-lg text-text focus:outline-none focus:border-primary/50 focus:ring-2 focus:ring-primary/10 transition-all resize-none"
                        placeholder="Enter technologies separated by commas&#10;e.g., Laravel, React, PostgreSQL"
                    >{{ implode(', ', auth()->user()->tech_stack ?? []) }}</textarea>
                    <p class="text-xs text-muted/60 mt-2">Separate technologies with commas</p>
                </div>
            </div>
        </div>

        {{-- Preferences --}}
        <div class="glass rounded-2xl p-5 sm:p-6">
            <h3 class="font-semibold text-text mb-5 flex items-center gap-2">
                <i data-lucide="settings" class="h-5 w-5 text-primary"></i>
                Preferences
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                <div class="min-w-0">
                    <label class="block text-sm font-medium text-text mb-2">Language</label>
                    <select
                        name="language"
                        class="w-full px-4 py-2.5 bg-background border border-border/30 rounded-lg text-text focus:outline-none focus:border-primary/50 focus:ring-2 focus:ring-primary/10 transition-all"
                    >
                        <option value="en" {{ auth()->user()->language === 'en' ? 'selected' : '' }}>English</option>
                        <option value="es" {{ auth()->user()->language === 'es' ? 'selected' : '' }}>Spanish</option>
                        <option value="fr" {{ auth()->user()->language === 'fr' ? 'selected' : '' }}>French</option>
                        <option value="de" {{ auth()->user()->language === 'de' ? 'selected' : '' }}>German</option>
                    </select>
                </div>
                <div class="min-w-0">
                    <label class="block text-sm font-medium text-text mb-2">Timezone</label>
                    <input
                        type="text"
                        name="timezone"
                        value="{{ auth()->user()->timezone }}"
                        class="w-full px-4 py-2.5 bg-background border border-border/30 rounded-lg text-text focus:outline-none focus:border-primary/50 focus:ring-2 focus:ring-primary/10 transition-all"
                        placeholder="UTC"
                    />
                </div>
            </div>
        </div>

            {{-- Submit --}}
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 p-5 sm:p-6 glass rounded-2xl">
                <p x-show="successMessage" class="text-sm text-success flex items-center gap-2">
                    <i data-lucide="check-circle" class="h-5 w-5"></i>
                    <span x-text="successMessage" class="max-w-full break-words"></span>
                </p>
                <div class="flex gap-3 w-full sm:w-auto">
                    <button
                        type="button"
                        class="flex-1 sm:flex-none px-6 py-2.5 bg-surface border border-border/30 text-text font-medium rounded-xl hover:bg-surface/80 transition-colors"
                    >
                        Cancel
                    </button>
                    <button
                        type="submit"
                        :disabled="submitting"
                        class="flex-1 sm:flex-none px-6 sm:px-8 py-2.5 bg-gradient-to-r from-primary to-secondary text-white font-medium rounded-xl shadow-lg shadow-primary/25 hover:shadow-primary/40 hover:scale-[1.02] transition-all disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100"
                    >
                        <span x-show="!submitting">Save Changes</span>
                        <span x-show="submitting" class="flex items-center gap-2">
                            <i data-lucide="loader" class="h-4 w-4 animate-spin"></i>
                            Saving...
                        </span>
                    </button>
                </div>
            </div>

            {{-- End of form --}}
            </form>
        </div>
    </div>
</div>


<script>
function profileSettings() {
    return {
        submitting: false,
        successMessage: '',
        avatarPreview: null,
        bannerPreview: null,

        async handleAvatarUpload(event) {
            const file = event.target.files[0];
            if (!file) return;

            // Show preview
            const reader = new FileReader();
            reader.onload = (e) => {
                this.avatarPreview = e.target.result;
            };
            reader.readAsDataURL(file);

            // Upload
            const formData = new FormData();
            formData.append('avatar', file);

            try {
                const response = await fetch("{{ route('dashboard.settings.avatar.upload') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    },
                    body: formData,
                });

                if (response.ok) {
                    this.successMessage = 'Avatar uploaded successfully';
                    setTimeout(() => this.successMessage = '', 3000);
                }
            } catch (error) {
                console.error('Upload error:', error);
            }
        },

        async handleBannerUpload(event) {
            const file = event.target.files[0];
            if (!file) return;

            // Show preview
            const reader = new FileReader();
            reader.onload = (e) => {
                this.bannerPreview = e.target.result;
            };
            reader.readAsDataURL(file);

            // Upload
            const formData = new FormData();
            formData.append('banner', file);

            try {
                const response = await fetch("{{ route('dashboard.settings.banner.upload') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    },
                    body: formData,
                });

                if (response.ok) {
                    this.successMessage = 'Banner uploaded successfully';
                    setTimeout(() => this.successMessage = '', 3000);
                }
            } catch (error) {
                console.error('Upload error:', error);
            }
        },

        async submitForm() {
            this.submitting = true;

            // Process arrays for skills and tech_stack
            const form = document.querySelector('form');
            const skillsText = form.elements.skills_text.value;
            const techStackText = form.elements.tech_stack_text.value;

            const skills = skillsText ? skillsText.split(',').map(s => s.trim()).filter(s => s) : [];
            const techStack = techStackText ? techStackText.split(',').map(t => t.trim()).filter(t => t) : [];

            const formData = new FormData(form);
            formData.delete('skills_text');
            formData.delete('tech_stack_text');

            // Append as JSON arrays
            formData.append('skills', JSON.stringify(skills));
            formData.append('tech_stack', JSON.stringify(techStack));

            try {
                const response = await fetch("{{ route('dashboard.settings.profile.update') }}", {
                    method: 'POST',
                    body: formData,
                });

                const data = await response.json();

                if (data.success) {
                    this.successMessage = data.message;
                    setTimeout(() => this.successMessage = '', 3000);
                }
            } catch (error) {
                console.error('Error:', error);
            } finally {
                this.submitting = false;
            }
        },
    };
}
</script>

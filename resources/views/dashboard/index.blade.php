@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
<div x-init="$dispatch('toggle-sidebar', { open: false })">
    {{-- Welcome Card --}}
    <div class="gradient-border rounded-2xl p-5 sm:p-6 lg:p-8 mb-6 sm:mb-8 bg-surface/50 backdrop-blur-sm" data-aos="fade-up">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 sm:gap-6">
            <div class="min-w-0">
                <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-text mb-2 truncate">
                    Welcome back, {{ auth()->user()->name }}! 👋
                </h1>
                <p class="text-muted">Here's what's happening with your projects today.</p>
            </div>
            <div class="flex items-center gap-3 flex-shrink-0">
                <button class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-primary to-secondary text-white text-sm font-medium rounded-xl shadow-lg shadow-primary/25 hover:shadow-primary/40 hover:scale-[1.02] transition-all whitespace-nowrap">
                    <i data-lucide="plus" class="h-4 w-4"></i>
                    New Project
                </button>
            </div>
        </div>
    </div>

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6 sm:mb-8">
        <x-dashboard.stat-card
            title="Total Projects"
            :value="auth()->user()->projects()->count()"
            :change="auth()->user()->projects()->where('updated_at', '>=', now()->subMonth())->count() . ' this month'"
            changeType="positive"
            icon="rocket"
            color="primary"
            :delay="0"
        />
        <x-dashboard.stat-card
            title="Followers"
            value="0"
            change="Coming soon"
            changeType="neutral"
            icon="users"
            color="secondary"
            :delay="100"
        />
        <x-dashboard.stat-card
            title="Total Views"
            value="0"
            change="Coming soon"
            changeType="neutral"
            icon="eye"
            color="accent"
            :delay="200"
        />
        <x-dashboard.stat-card
            title="Downloads"
            value="0"
            change="Coming soon"
            changeType="neutral"
            icon="download"
            color="success"
            :delay="300"
        />
    </div>

    {{-- Quick Actions --}}
    <div class="mb-6 sm:mb-8" data-aos="fade-up" data-aos-delay="400">
        <h2 class="text-lg font-semibold text-text mb-4">Quick Actions</h2>
        <x-dashboard.quick-actions />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6 mb-6 sm:mb-8">
        {{-- Recent Activity --}}
        <div class="lg:col-span-2" data-aos="fade-up" data-aos-delay="500">
            <x-dashboard.card title="Recent Activity" icon="activity">
                <div class="space-y-4">
                    {{-- Activity Item 1 --}}
                    <div class="flex items-start gap-4 p-3 rounded-xl hover:bg-surface/30 transition-colors">
                        <div class="h-10 w-10 rounded-full bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white text-sm font-semibold flex-shrink-0">
                            AS
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm text-text">
                                <span class="font-medium">Alex Smith</span> liked your project
                                <span class="text-primary">AI Dashboard Template</span>
                            </p>
                            <p class="text-xs text-muted mt-1">2 minutes ago</p>
                        </div>
                    </div>

                    {{-- Activity Item 2 --}}
                    <div class="flex items-start gap-4 p-3 rounded-xl hover:bg-surface/30 transition-colors">
                        <div class="h-10 w-10 rounded-full bg-gradient-to-br from-secondary to-accent flex items-center justify-center text-white text-sm font-semibold flex-shrink-0">
                            MJ
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm text-text">
                                <span class="font-medium">Maria Johnson</span> commented on your blog post
                            </p>
                            <p class="text-xs text-muted mt-1">15 minutes ago</p>
                        </div>
                    </div>

                    {{-- Activity Item 3 --}}
                    <div class="flex items-start gap-4 p-3 rounded-xl hover:bg-surface/30 transition-colors">
                        <div class="h-10 w-10 rounded-full bg-gradient-to-br from-accent to-primary flex items-center justify-center text-white text-sm font-semibold flex-shrink-0">
                            DW
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm text-text">
                                <span class="font-medium">David Wilson</span> started following you
                            </p>
                            <p class="text-xs text-muted mt-1">1 hour ago</p>
                        </div>
                    </div>

                    {{-- Activity Item 4 --}}
                    <div class="flex items-start gap-4 p-3 rounded-xl hover:bg-surface/30 transition-colors">
                        <div class="h-10 w-10 rounded-full bg-gradient-to-br from-success to-success/80 flex items-center justify-center text-white text-sm font-semibold flex-shrink-0">
                            <i data-lucide="check" class="h-5 w-5"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm text-text">
                                Your project <span class="text-primary">E-commerce Starter</span> has been approved
                            </p>
                            <p class="text-xs text-muted mt-1">3 hours ago</p>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t border-border/30">
                    <a href="#" class="inline-flex items-center gap-2 text-sm text-primary hover:text-primary/80 transition-colors">
                        View all activity
                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                </div>
            </x-dashboard.card>
        </div>

        {{-- Trending Projects --}}
        <div data-aos="fade-up" data-aos-delay="600">
            <x-dashboard.card title="Trending Projects" icon="trending-up">
                <div class="space-y-4">
                    {{-- Project 1 --}}
                    <a href="#" class="block group">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="h-10 w-10 rounded-lg bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white">
                                <i data-lucide="rocket" class="h-5 w-5"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-text group-hover:text-primary transition-colors truncate">AI Dashboard Template</p>
                                <p class="text-xs text-muted">2.4K views</p>
                            </div>
                        </div>
                    </a>

                    {{-- Project 2 --}}
                    <a href="#" class="block group">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="h-10 w-10 rounded-lg bg-gradient-to-br from-secondary to-accent flex items-center justify-center text-white">
                                <i data-lucide="shopping-bag" class="h-5 w-5"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-text group-hover:text-primary transition-colors truncate">E-commerce Starter</p>
                                <p class="text-xs text-muted">1.8K views</p>
                            </div>
                        </div>
                    </a>

                    {{-- Project 3 --}}
                    <a href="#" class="block group">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="h-10 w-10 rounded-lg bg-gradient-to-br from-accent to-primary flex items-center justify-center text-white">
                                <i data-lucide="palette" class="h-5 w-5"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-text group-hover:text-primary transition-colors truncate">Portfolio Template</p>
                                <p class="text-xs text-muted">1.2K views</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="mt-4 pt-4 border-t border-border/30">
                    <a href="{{ route('dashboard.projects.index') }}" class="inline-flex items-center gap-2 text-sm text-primary hover:text-primary/80 transition-colors">
                        View all projects
                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                </div>
            </x-dashboard.card>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 mb-6 sm:mb-8">
        {{-- Latest Blog Posts --}}
        <div data-aos="fade-up" data-aos-delay="700">
            <x-dashboard.card title="Latest Blog Posts" icon="book-open">
                <div class="space-y-4">
                    {{-- Blog 1 --}}
                    <a href="#" class="block group">
                        <div class="flex items-start gap-4">
                            <div class="h-16 w-16 rounded-xl bg-gradient-to-br from-primary/20 to-secondary/20 flex items-center justify-center flex-shrink-0">
                                <i data-lucide="file-text" class="h-8 w-8 text-primary"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-text group-hover:text-primary transition-colors mb-1">Getting Started with AI Development</p>
                                <p class="text-xs text-muted line-clamp-2">Learn the fundamentals of AI development and how to integrate AI into your projects...</p>
                                <p class="text-xs text-muted/60 mt-2">2 days ago</p>
                            </div>
                        </div>
                    </a>

                    {{-- Blog 2 --}}
                    <a href="#" class="block group">
                        <div class="flex items-start gap-4">
                            <div class="h-16 w-16 rounded-xl bg-gradient-to-br from-secondary/20 to-accent/20 flex items-center justify-center flex-shrink-0">
                                <i data-lucide="file-text" class="h-8 w-8 text-secondary"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-text group-hover:text-primary transition-colors mb-1">Building Modern UI with Tailwind CSS</p>
                                <p class="text-xs text-muted line-clamp-2">Discover how to create beautiful, responsive interfaces using Tailwind CSS...</p>
                                <p class="text-xs text-muted/60 mt-2">5 days ago</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="mt-4 pt-4 border-t border-border/30">
                    <a href="{{ route('dashboard.blog') }}" class="inline-flex items-center gap-2 text-sm text-primary hover:text-primary/80 transition-colors">
                        View all posts
                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                </div>
            </x-dashboard.card>
        </div>

        {{-- Marketplace Highlights --}}
        <div data-aos="fade-up" data-aos-delay="800">
            <x-dashboard.card title="Marketplace Highlights" icon="shopping-bag">
                <div class="space-y-4">
                    {{-- Item 1 --}}
                    <a href="#" class="block group">
                        <div class="flex items-start gap-4">
                            <div class="h-16 w-16 rounded-xl bg-gradient-to-br from-accent/20 to-primary/20 flex items-center justify-center flex-shrink-0">
                                <i data-lucide="zap" class="h-8 w-8 text-accent"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-1">
                                    <p class="text-sm font-medium text-text group-hover:text-primary transition-colors">Premium UI Kit</p>
                                    <span class="px-2 py-0.5 text-xs font-medium bg-success/20 text-success rounded-full">New</span>
                                </div>
                                <p class="text-xs text-muted line-clamp-2">Complete UI kit with 50+ components and dark mode support...</p>
                                <p class="text-xs text-muted/60 mt-2">$29</p>
                            </div>
                        </div>
                    </a>

                    {{-- Item 2 --}}
                    <a href="#" class="block group">
                        <div class="flex items-start gap-4">
                            <div class="h-16 w-16 rounded-xl bg-gradient-to-br from-success/20 to-success/10 flex items-center justify-center flex-shrink-0">
                                <i data-lucide="layers" class="h-8 w-8 text-success"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-text group-hover:text-primary transition-colors mb-1">Prompt Templates Pack</p>
                                <p class="text-xs text-muted line-clamp-2">100+ AI prompt templates for various use cases...</p>
                                <p class="text-xs text-muted/60 mt-2">$19</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="mt-4 pt-4 border-t border-border/30">
                    <a href="{{ route('dashboard.marketplace') }}" class="inline-flex items-center gap-2 text-sm text-primary hover:text-primary/80 transition-colors">
                        Browse marketplace
                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                </div>
            </x-dashboard.card>
        </div>
    </div>

    {{-- Community Feed --}}
    <div data-aos="fade-up" data-aos-delay="900">
        <x-dashboard.card title="Community Feed" icon="users">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
                {{-- Feed Item 1 --}}
                <a href="#" class="block p-4 rounded-xl bg-surface/30 border border-border/30 hover:border-primary/50 transition-colors group">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="h-8 w-8 rounded-full bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white text-xs font-semibold">
                            AS
                        </div>
                        <div>
                            <p class="text-sm font-medium text-text">Alex Smith</p>
                            <p class="text-xs text-muted">2 hours ago</p>
                        </div>
                    </div>
                    <p class="text-sm text-muted line-clamp-2">Just published my new AI project! Check it out and let me know what you think.</p>
                    <div class="flex items-center gap-4 mt-3">
                        <span class="text-xs text-muted flex items-center gap-1">
                            <i data-lucide="heart" class="h-3 w-3"></i> 24
                        </span>
                        <span class="text-xs text-muted flex items-center gap-1">
                            <i data-lucide="message-circle" class="h-3 w-3"></i> 8
                        </span>
                    </div>
                </a>

                {{-- Feed Item 2 --}}
                <a href="#" class="block p-4 rounded-xl bg-surface/30 border border-border/30 hover:border-primary/50 transition-colors group">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="h-8 w-8 rounded-full bg-gradient-to-br from-secondary to-accent flex items-center justify-center text-white text-xs font-semibold">
                            MJ
                        </div>
                        <div>
                            <p class="text-sm font-medium text-text">Maria Johnson</p>
                            <p class="text-xs text-muted">4 hours ago</p>
                        </div>
                    </div>
                    <p class="text-sm text-muted line-clamp-2">Looking for collaborators on my open-source project. DM if interested!</p>
                    <div class="flex items-center gap-4 mt-3">
                        <span class="text-xs text-muted flex items-center gap-1">
                            <i data-lucide="heart" class="h-3 w-3"></i> 18
                        </span>
                        <span class="text-xs text-muted flex items-center gap-1">
                            <i data-lucide="message-circle" class="h-3 w-3"></i> 12
                        </span>
                    </div>
                </a>

                {{-- Feed Item 3 --}}
                <a href="#" class="block p-4 rounded-xl bg-surface/30 border border-border/30 hover:border-primary/50 transition-colors group">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="h-8 w-8 rounded-full bg-gradient-to-br from-accent to-primary flex items-center justify-center text-white text-xs font-semibold">
                            DW
                        </div>
                        <div>
                            <p class="text-sm font-medium text-text">David Wilson</p>
                            <p class="text-xs text-muted">6 hours ago</p>
                        </div>
                    </div>
                    <p class="text-sm text-muted line-clamp-2">Just hit 1000 followers! Thank you all for the support. 🎉</p>
                    <div class="flex items-center gap-4 mt-3">
                        <span class="text-xs text-muted flex items-center gap-1">
                            <i data-lucide="heart" class="h-3 w-3"></i> 56
                        </span>
                        <span class="text-xs text-muted flex items-center gap-1">
                            <i data-lucide="message-circle" class="h-3 w-3"></i> 24
                        </span>
                    </div>
                </a>
            </div>

            <div class="mt-4 pt-4 border-t border-border/30">
                <a href="{{ route('dashboard.community') }}" class="inline-flex items-center gap-2 text-sm text-primary hover:text-primary/80 transition-colors">
                    View community
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
            </div>
        </x-dashboard.card>
    </div>
</div>
@endsection

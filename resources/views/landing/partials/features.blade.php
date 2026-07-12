<section id="features" class="section-padding relative">
    <div class="container-landing">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="inline-block text-sm font-medium text-primary mb-4" data-aos="fade-up">Features</span>
            <h2 class="font-display text-3xl md:text-5xl font-bold mb-6" data-aos="fade-up" data-aos-delay="100">
                Everything you need to
                <span class="text-gradient">succeed as a developer</span>
            </h2>
            <p class="text-muted text-lg" data-aos="fade-up" data-aos-delay="200">
                From portfolio creation to monetization, DevLaunch AI provides the complete toolkit for building your developer brand.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <x-landing.feature-card
                icon="layers"
                title="Portfolio Builder"
                description="Create stunning, professional portfolios with drag-and-drop simplicity. Showcase your best work with custom domains and SEO optimization."
                :delay="0"
            />
            <x-landing.feature-card
                icon="sparkles"
                title="AI Prompt Marketplace"
                description="Monetize your expertise by selling AI prompts. Set your prices, track sales, and reach developers looking for quality prompts."
                :delay="100"
            />
            <x-landing.feature-card
                icon="pen-tool"
                title="Developer Blog"
                description="Publish technical articles with a beautiful reading experience. Built-in syntax highlighting, MDX support, and newsletter integration."
                :delay="200"
            />
            <x-landing.feature-card
                icon="bar-chart-3"
                title="Analytics Dashboard"
                description="Track portfolio views, blog engagement, and marketplace sales with real-time analytics and actionable insights."
                :delay="300"
            />
            <x-landing.feature-card
                icon="users"
                title="Developer Community"
                description="Connect with fellow developers, share knowledge, collaborate on projects, and grow your professional network."
                :delay="400"
            />
            <x-landing.feature-card
                icon="palette"
                title="Custom Themes"
                description="Choose from premium themes or create your own. Full customization with CSS variables and component libraries."
                :delay="500"
            />
        </div>
    </div>
</section>

<section class="section-padding bg-surface/20">
    <div class="container-landing">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="inline-block text-sm font-medium text-primary mb-4" data-aos="fade-up">FAQ</span>
            <h2 class="font-display text-3xl md:text-5xl font-bold mb-6" data-aos="fade-up" data-aos-delay="100">
                Frequently asked questions
            </h2>
            <p class="text-muted text-lg" data-aos="fade-up" data-aos-delay="200">
                Everything you need to know about DevLaunch AI.
            </p>
        </div>

        <div class="max-w-3xl mx-auto space-y-4" data-aos="fade-up" data-aos-delay="300">
            <x-landing.faq-item
                question="What is DevLaunch AI?"
                answer="DevLaunch AI is an all-in-one platform designed for developers to build professional portfolios, showcase projects, publish technical blogs, sell AI prompts and templates, connect with the developer community, and track analytics to grow their personal brand."
                :index="0"
            />
            <x-landing.faq-item
                question="Is there a free plan available?"
                answer="Yes! Our Free plan includes one portfolio site, basic analytics, community access, and up to 5 blog posts per month. It's perfect for developers just getting started with building their online presence."
                :index="1"
            />
            <x-landing.faq-item
                question="How does the AI Prompt Marketplace work?"
                answer="You can create, list, and sell your AI prompts on our marketplace. Set your own prices, and we handle payments and delivery. Pro users pay a 5% platform fee, while Enterprise users get reduced fees based on volume."
                :index="2"
            />
            <x-landing.faq-item
                question="Can I use my own custom domain?"
                answer="Custom domains are available on Pro and Enterprise plans. Simply point your DNS to our servers, and we'll automatically provision SSL certificates. Setup takes less than 5 minutes."
                :index="3"
            />
            <x-landing.faq-item
                question="What analytics are included?"
                answer="Free users get basic page views and visitor counts. Pro users unlock advanced analytics including traffic sources, engagement metrics, conversion tracking, and revenue analytics for marketplace sales."
                :index="4"
            />
            <x-landing.faq-item
                question="Can I cancel my subscription anytime?"
                answer="Absolutely. There are no long-term contracts. You can upgrade, downgrade, or cancel your subscription at any time from your account settings. Your data remains accessible for 30 days after cancellation."
                :index="5"
            />
        </div>
    </div>
</section>

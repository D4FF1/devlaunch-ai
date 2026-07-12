<section id="pricing" class="section-padding relative">
    <div class="absolute inset-0 aurora-bg opacity-50 pointer-events-none"></div>

    <div class="container-landing relative">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="inline-block text-sm font-medium text-primary mb-4" data-aos="fade-up">Pricing</span>
            <h2 class="font-display text-3xl md:text-5xl font-bold mb-6" data-aos="fade-up" data-aos-delay="100">
                Simple, transparent pricing
            </h2>
            <p class="text-muted text-lg" data-aos="fade-up" data-aos-delay="200">
                Start free and upgrade as you grow. No hidden fees, cancel anytime.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-6 lg:gap-8 max-w-5xl mx-auto items-start">
            <div data-aos="fade-up" data-aos-delay="0">
                <x-landing.pricing-card
                    name="Free"
                    price="$0"
                    period="/forever"
                    description="Perfect for getting started"
                    :features="[
                        '1 Portfolio site',
                        'Basic analytics',
                        'Community access',
                        '5 blog posts/month',
                        'DevLaunch branding',
                    ]"
                    cta="Start Free"
                />
            </div>

            <div data-aos="fade-up" data-aos-delay="100">
                <x-landing.pricing-card
                    name="Pro"
                    price="$19"
                    description="For serious developers"
                    :highlighted="true"
                    :features="[
                        'Unlimited portfolios',
                        'Advanced analytics',
                        'Custom domain',
                        'Unlimited blog posts',
                        'Marketplace access (5% fee)',
                        'Priority support',
                        'Remove branding',
                    ]"
                    cta="Start Pro Trial"
                />
            </div>

            <div data-aos="fade-up" data-aos-delay="200">
                <x-landing.pricing-card
                    name="Enterprise"
                    price="Custom"
                    period=""
                    description="For teams and organizations"
                    :features="[
                        'Everything in Pro',
                        'Team collaboration',
                        'SSO & SAML',
                        'Dedicated account manager',
                        'Custom integrations',
                        'SLA guarantee',
                        'Volume discounts',
                    ]"
                    cta="Contact Sales"
                />
            </div>
        </div>
    </div>
</section>

import Alpine from 'alpinejs';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import AOS from 'aos';
import { Chart, registerables } from 'chart.js';
import {
    createIcons,
    LayoutDashboard,
    Sparkles,
    BookOpen,
    BarChart3,
    Users,
    Palette,
    Rocket,
    Upload,
    DollarSign,
    TrendingUp,
    ChevronDown,
    ChevronRight,
    Sun,
    Moon,
    Menu,
    X,
    Play,
    Star,
    Check,
    ArrowRight,
    Code2,
    Layers,
    ShoppingBag,
    PenTool,
    Globe,
    Zap,
    Shield,
    Heart,
    Search,
    Bell,
    MessageCircle,
    Settings,
    HelpCircle,
    LogOut,
    User,
    CreditCard,
    Activity,
    Eye,
    Download,
    Plus,
    FileText,
    Inbox,
    TrendingDown,
} from 'lucide';

Chart.register(...registerables);
gsap.registerPlugin(ScrollTrigger);

window.Alpine = Alpine;
window.gsap = gsap;
window.ScrollTrigger = ScrollTrigger;
window.Chart = Chart;

document.addEventListener('DOMContentLoaded', () => {
    createIcons({
        icons: {
            LayoutDashboard,
            Sparkles,
            BookOpen,
            BarChart3,
            Users,
            Palette,
            Rocket,
            Upload,
            DollarSign,
            TrendingUp,
            ChevronDown,
            ChevronRight,
            Sun,
            Moon,
            Menu,
            X,
            Play,
            Star,
            Check,
            ArrowRight,
            Code2,
            Layers,
            ShoppingBag,
            PenTool,
            Globe,
            Zap,
            Shield,
            Heart,
            Search,
            Bell,
            MessageCircle,
            Settings,
            HelpCircle,
            LogOut,
            User,
            CreditCard,
            Activity,
            Eye,
            Download,
            Plus,
            FileText,
            Inbox,
            TrendingDown,
        },
    });

    AOS.init({
        duration: 800,
        easing: 'ease-out-cubic',
        once: true,
        offset: 80,
        disable: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
    });

    initTheme();
    initNavbar();
    initCounters();
    initHeroChart();
    initFloatingElements();
    initParallax();
    initTestimonialCarousel();
    initDashboard();

    window.initPreviewChart = initPreviewChart;
});

function initTheme() {
    const stored = localStorage.getItem('devlaunch-theme');
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const theme = stored || (prefersDark ? 'dark' : 'dark');

    document.documentElement.classList.remove('dark', 'light');
    document.documentElement.classList.add(theme);
}

window.toggleTheme = function () {
    const html = document.documentElement;
    const next = html.classList.contains('dark') ? 'light' : 'dark';
    html.classList.remove('dark', 'light');
    html.classList.add(next);
    localStorage.setItem('devlaunch-theme', next);
};

function initNavbar() {
    const navbar = document.getElementById('navbar');
    if (!navbar) return;

    const onScroll = () => {
        if (window.scrollY > 40) {
            navbar.classList.add('nav-scrolled', 'glass-strong');
            navbar.classList.remove('py-5');
            navbar.classList.add('py-3');
        } else {
            navbar.classList.remove('nav-scrolled', 'glass-strong');
            navbar.classList.remove('py-3');
            navbar.classList.add('py-5');
        }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
}

function initCounters() {
    const counters = document.querySelectorAll('[data-counter]');
    if (!counters.length) return;

    counters.forEach((counter) => {
        const target = parseInt(counter.dataset.counter, 10);
        const suffix = counter.dataset.suffix || '';

        ScrollTrigger.create({
            trigger: counter,
            start: 'top 85%',
            once: true,
            onEnter: () => {
                gsap.to({ val: 0 }, {
                    val: target,
                    duration: 2,
                    ease: 'power2.out',
                    onUpdate: function () {
                        const current = Math.floor(this.targets()[0].val);
                        counter.textContent = formatNumber(current) + suffix;
                    },
                });
            },
        });
    });
}

function formatNumber(num) {
    if (num >= 1000000) return (num / 1000000).toFixed(0) + 'M';
    if (num >= 1000) return (num / 1000).toFixed(0) + 'K';
    return num.toString();
}

function initHeroChart() {
    const canvas = document.getElementById('heroAnalyticsChart');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 120);
    gradient.addColorStop(0, 'rgba(99, 102, 241, 0.4)');
    gradient.addColorStop(1, 'rgba(99, 102, 241, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{
                data: [1200, 1900, 1600, 2400, 2100, 2800, 3200],
                borderColor: '#6366F1',
                backgroundColor: gradient,
                fill: true,
                tension: 0.4,
                borderWidth: 2,
                pointRadius: 0,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { display: false },
                y: { display: false },
            },
            animation: { duration: 1500, easing: 'easeOutQuart' },
        },
    });
}

function initPreviewChart() {
    const canvas = document.getElementById('previewAnalyticsChart');
    if (!canvas || canvas.dataset.initialized) return;

    canvas.dataset.initialized = 'true';
    const ctx = canvas.getContext('2d');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                data: [4200, 5100, 4800, 6200, 5800, 7400],
                backgroundColor: [
                    'rgba(99, 102, 241, 0.6)',
                    'rgba(99, 102, 241, 0.7)',
                    'rgba(139, 92, 246, 0.6)',
                    'rgba(139, 92, 246, 0.8)',
                    'rgba(6, 182, 212, 0.6)',
                    'rgba(6, 182, 212, 0.9)',
                ],
                borderRadius: 8,
                borderSkipped: false,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: '#A1A1AA', font: { size: 11 } },
                },
                y: {
                    grid: { color: 'rgba(255,255,255,0.05)' },
                    ticks: { color: '#A1A1AA', font: { size: 11 } },
                },
            },
        },
    });
}

function initFloatingElements() {
    gsap.utils.toArray('.float-element').forEach((el, i) => {
        gsap.to(el, {
            y: -15,
            duration: 3 + i * 0.5,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut',
        });
    });
}

function initParallax() {
    const hero = document.getElementById('hero');
    if (!hero) return;

    hero.addEventListener('mousemove', (e) => {
        const { clientX, clientY } = e;
        const x = (clientX / window.innerWidth - 0.5) * 20;
        const y = (clientY / window.innerHeight - 0.5) * 20;

        gsap.to('.parallax-layer', {
            x: x * 0.5,
            y: y * 0.5,
            duration: 0.8,
            ease: 'power2.out',
        });
    });
}

function initTestimonialCarousel() {
    const track = document.getElementById('testimonialTrack');
    if (!track) return;

    const cards = track.children;
    if (cards.length <= 1) return;

    let index = 0;

    setInterval(() => {
        index = (index + 1) % cards.length;
        gsap.to(track, {
            x: -index * (cards[0].offsetWidth + 24),
            duration: 0.6,
            ease: 'power2.inOut',
        });
    }, 5000);
}

function initDashboard() {
    // Dashboard-specific initialization
    const dashboard = document.querySelector('[x-data="dashboardLayout()"]');
    if (!dashboard) return;

    // Initialize counters on dashboard
    const counters = document.querySelectorAll('[data-counter]');
    if (counters.length > 0) {
        counters.forEach((counter) => {
            const target = parseInt(counter.dataset.counter, 10);
            const suffix = counter.dataset.suffix || '';

            gsap.to({ val: 0 }, {
                val: target,
                duration: 2,
                ease: 'power2.out',
                onUpdate: function () {
                    const current = Math.floor(this.targets()[0].val);
                    counter.textContent = formatNumber(current) + suffix;
                },
            });
        });
    }

    // Keyboard shortcut for search (Ctrl+K)
    document.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            const searchInput = document.querySelector('input[placeholder*="Search"]');
            if (searchInput) {
                searchInput.focus();
            }
        }
    });
}

// Alpine data for dashboard layout
Alpine.data('dashboardLayout', () => ({
    sidebarOpen: false,

    init() {
        this.$el.addEventListener('toggle-sidebar', (e) => {
            this.sidebarOpen = e.detail.open !== undefined ? e.detail.open : !this.sidebarOpen;
        });
    },
}));

// Handle section scrolling with tab activation for marketplace and blog
window.scrollToSection = function (sectionName) {
    const previewSection = document.querySelector('#preview');
    if (!previewSection) return;

    const tabButtons = previewSection.querySelectorAll('[x-data*="activeTab"]');
    const tabButton = Array.from(previewSection.querySelectorAll('button[type="button"]')).find(
        btn => btn.textContent.toLowerCase().includes(sectionName)
    );

    if (tabButton) {
        tabButton.click();
    }

    // Scroll to preview section
    previewSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
};

Alpine.start();

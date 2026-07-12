<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - DevLaunch AI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-text antialiased min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="gradient-border rounded-2xl p-8 bg-surface/50 backdrop-blur-sm">
            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold text-text mb-2">Create Account</h1>
                <p class="text-muted">Join DevLaunch AI and start building</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-text mb-2">Name</label>
                    <input id="name" 
                           type="text" 
                           name="name" 
                           value="{{ old('name') }}"
                           required
                           autocomplete="name"
                           placeholder="John Doe"
                           class="w-full px-4 py-3 bg-background border border-border/30 rounded-lg text-text placeholder:text-muted focus:outline-none focus:border-primary/50 transition-colors">
                    @error('name')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-text mb-2">Email</label>
                    <input id="email" 
                           type="email" 
                           name="email" 
                           value="{{ old('email') }}"
                           required
                           autocomplete="email"
                           placeholder="your@email.com"
                           class="w-full px-4 py-3 bg-background border border-border/30 rounded-lg text-text placeholder:text-muted focus:outline-none focus:border-primary/50 transition-colors">
                    @error('email')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-text mb-2">Password</label>
                    <input id="password" 
                           type="password" 
                           name="password" 
                           required
                           autocomplete="new-password"
                           placeholder="••••••••"
                           class="w-full px-4 py-3 bg-background border border-border/30 rounded-lg text-text placeholder:text-muted focus:outline-none focus:border-primary/50 transition-colors">
                    @error('password')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-text mb-2">Confirm Password</label>
                    <input id="password_confirmation" 
                           type="password" 
                           name="password_confirmation" 
                           required
                           autocomplete="new-password"
                           placeholder="••••••••"
                           class="w-full px-4 py-3 bg-background border border-border/30 rounded-lg text-text placeholder:text-muted focus:outline-none focus:border-primary/50 transition-colors">
                </div>

                <button type="submit" 
                        class="w-full px-4 py-3 bg-gradient-to-r from-primary to-secondary text-white text-sm font-medium rounded-xl shadow-lg shadow-primary/25 hover:shadow-primary/40 hover:scale-[1.02] transition-all">
                    Create Account
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-muted">
                    Already have an account? 
                    <a href="{{ route('login') }}" class="text-primary hover:text-primary/80 font-medium">
                        Sign in
                    </a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verify Email - DevLaunch AI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-text antialiased min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="gradient-border rounded-2xl p-8 bg-surface/50 backdrop-blur-sm">
            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold text-text mb-2">Verify Email</h1>
                <p class="text-muted">Please verify your email address</p>
            </div>

            <div class="text-center space-y-4">
                <p class="text-muted">
                    Before proceeding, please check your email for a verification link.
                </p>

                @if (session('resent'))
                    <p class="text-sm text-success">
                        A new verification link has been sent to your email address.
                    </p>
                @endif

                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" 
                            class="w-full px-4 py-3 bg-gradient-to-r from-primary to-secondary text-white text-sm font-medium rounded-xl shadow-lg shadow-primary/25 hover:shadow-primary/40 hover:scale-[1.02] transition-all">
                        Resend Verification Email
                    </button>
                </form>

                <div>
                    <a href="{{ route('logout') }}" 
                       method="POST"
                       class="text-sm text-muted hover:text-text">
                        Log Out
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

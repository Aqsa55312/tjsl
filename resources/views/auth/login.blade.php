<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Login</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">

    <!-- Styles -->
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f3f4f6;
            color: #1f2937;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            width: 100%;
            max-width: 450px;
            margin-top: 24px;
            padding: 24px;
            background-color: #ffffff;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            border-radius: 8px;
        }
        .logo-container {
            display: flex;
            justify-content: center;
            margin-bottom: 24px;
        }
        .form-group {
            margin-bottom: 16px;
        }
        label {
            display: block;
            font-weight: 500;
            font-size: 0.875rem;
            color: #374151;
            margin-bottom: 4px;
        }
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            box-shadow: sm;
            box-sizing: border-box; /* Ensures padding doesn't affect width */
        }
        .error-message {
            margin-top: 8px;
            font-size: 0.875rem;
            color: #ef4444;
        }
        .remember-me {
            display: block;
            margin-top: 16px;
        }
        .form-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            margin-top: 16px;
        }
        .forgot-password {
            font-size: 0.875rem;
            color: #6b7280;
            text-decoration: underline;
        }
        .login-button {
            margin-left: 12px;
            padding: 8px 16px;
            background-color: #1f2937;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.75rem;
            color: #ffffff;
            text-transform: uppercase;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo-container">
            <a href="/">
                <svg class="w-20 h-20" style="width: 80px; height: 80px; color: #6b7280;" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                </svg>
            </a>
        </div>
        
        <!-- Session Status -->
        @if (session('status'))
            <div style="margin-bottom: 16px; font-weight: 500; font-size: 0.875rem; color: #16a34a;">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" />
                @error('email')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password" />
                @error('password')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="remember-me">
                <label for="remember_me" style="display: inline-flex; align-items: center;">
                    <input id="remember_me" type="checkbox" name="remember" style="border-radius: 4px; border: 1px solid #d1d5db; box-shadow: sm;">
                    <span style="margin-left: 8px; font-size: 0.875rem; color: #4b5563;">{{ __('Remember me') }}</span>
                </label>
            </div>

            <div class="form-footer">
                @if (Route::has('password.request'))
                    <a class="forgot-password" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif

                <button type="submit" class="login-button">
                    {{ __('Log in') }}
                </button>
            </div>
        </form>
    </div>
</body>
</html>

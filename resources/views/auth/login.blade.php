        {{-- <x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout> --}}
<x-guest-layout>
    <style>
        .login-container {
            max-width: 400px;
            margin: 50px auto;
            border: 1px solid #ddd;
            border-radius: 4px;
            overflow: hidden;
        }
        .header {
            background-color: #5b9bd5;
            color: #333;
            padding: 15px;
            text-align: center;
            font-size: 18px;
        }
        .form-container {
            padding: 20px;
        }
        .buttons-container {
            background-color: #f5f5f5;
            padding: 15px;
        }
        .forgot-password {
            padding: 10px 20px;
            background-color: #f5f5f5;
        }
        .forgot-password a {
            color: #ff8c00;
            text-decoration: none;
        }
        .copyright {
            text-align: center;
            padding: 10px;
            font-size: 14px;
        }
        .error-message {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="header">
            WAYKAR AUTOMOBILE
        </div>
        <div class="form-container">
            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div class="mb-3">
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email"
                        class="form-control"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required
                        autofocus
                        autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="error-message" />
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input id="password"
                        class="form-control"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="error-message" />
                </div>

                <!-- Remember Me -->
                <div class="mb-3">
                    <label for="remember_me" class="form-check">
                        <input id="remember_me"
                            type="checkbox"
                            class="form-check-input"
                            name="remember">
                        <span class="form-check-label">{{ __('Remember me') }}</span>
                    </label>
                </div>

                <div class="buttons-container">
                    <button type="submit" class="btn btn-danger me-2">Login</button>
                    <button type="button" class="btn btn-danger">Cancel</button>
                </div>
            </form>

            <div class="forgot-password">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">
                        {{ __('Forgot Password ?') }}
                    </a>
                @endif
            </div>
        </div>
        <div class="copyright">
            © Copyrights 2015-2021 Webclubs Infotech Solutions
        </div>
    </div>


</x-guest-layout>

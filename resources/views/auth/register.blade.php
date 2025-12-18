<x-guest-layout>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #0f1f33;
        }

        .auth-bg {
            position: fixed;
            inset: 0;
            background: linear-gradient(135deg, #0f1f33 0%, #1e3a5f 50%, #2d5a8a 100%);
            z-index: -1;
        }

        .auth-bg::before {
            content: '';
            position: absolute;
            inset: -50%;
            background:
                radial-gradient(circle at 20% 80%, rgba(245, 158, 11, 0.15), transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(16, 185, 129, 0.1), transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(255,255,255,0.05), transparent 30%);
            animation: float 20s ease-in-out infinite;
        }

        @keyframes float {
            0%,100% { transform: translate(0,0); }
            50% { transform: translate(2%,4%); }
        }

        .auth-card {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0,0,0,.2);
            padding: 2.5rem;
            width: 100%;
            max-width: 450px;
            animation: fadeUp .6s ease-out;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .auth-title {
            font-size: 1.75rem;
            font-weight: 800;
            color: #1e293b;
            text-align: center;
            margin-bottom: .25rem;
        }

        .auth-subtitle {
            font-size: .95rem;
            color: #64748b;
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .auth-btn {
            background: linear-gradient(135deg, #f59e0b, #fbbf24);
            color: white;
            border-radius: 10px;
            padding: .75rem 1.5rem;
            font-weight: 600;
            transition: all .2s ease;
        }

        .auth-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(245,158,11,.4);
        }

        label {
            font-weight: 600;
            color: #1e293b;
        }
    </style>

    <!-- Background -->
    <div class="auth-bg"></div>

    <!-- Centered Card -->
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="auth-card">
            <!-- Logo -->
               <div class="flex justify-center mb-4">
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <div style="width: 48px; height: 48px; background: linear-gradient(135deg, #f59e0b, #fbbf24); border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div style="font-size: 1.5rem; font-weight: 700; color: #1e293b; letter-spacing: -0.02em;">
                        Faculty<span style="color: #f59e0b;">Workload</span>
                    </div>
                </div>
            </div>
            <h1 class="auth-title">Create Account</h1>
            <p class="auth-subtitle">Faculty Workload Monitoring System</p>

            <x-validation-errors class="mb-4" />

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div>
                    <x-label for="name" value="Full Name" />
                    <x-input
                        id="name"
                        class="block mt-1 w-full"
                        type="text"
                        name="name"
                        :value="old('name')"
                        required
                        autofocus
                        autocomplete="name"
                    />
                </div>

                <!-- Email -->
                <div class="mt-4">
                    <x-label for="email" value="Email Address" />
                    <x-input
                        id="email"
                        class="block mt-1 w-full"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required
                        autocomplete="username"
                    />
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <x-label for="password" value="Password" />
                    <x-input
                        id="password"
                        class="block mt-1 w-full"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                    />
                </div>

                <!-- Confirm Password -->
                <div class="mt-4">
                    <x-label for="password_confirmation" value="Confirm Password" />
                    <x-input
                        id="password_confirmation"
                        class="block mt-1 w-full"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                    />
                </div>

                @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                    <div class="mt-4 text-sm text-gray-600">
                        <label class="flex items-center">
                            <x-checkbox name="terms" required />
                            <span class="ms-2">
                                {!! __('I agree to the :terms and :policy', [
                                    'terms' => '<a href="'.route('terms.show').'" target="_blank" class="underline">Terms of Service</a>',
                                    'policy' => '<a href="'.route('policy.show').'" target="_blank" class="underline">Privacy Policy</a>',
                                ]) !!}
                            </span>
                        </label>
                    </div>
                @endif

                <div class="flex items-center justify-between mt-6">
                    <a
                        href="{{ route('login') }}"
                        class="text-sm text-gray-500 hover:text-gray-800"
                    >
                        Already registered?
                    </a>

                    <button type="submit" class="auth-btn">
                        Register
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>

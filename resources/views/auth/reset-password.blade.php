<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Reset Password - KasirKu POS</title>

    <link
        rel="stylesheet"
        href="{{ asset('css/login.css') }}"
    >

</head>

<body>

<div class="login-container">

    <!-- LEFT SIDE -->

    <div class="login-left">

        <div class="brand">

            <div class="brand-icon">
                <span>▣</span>
            </div>

            <h1>KasirKu POS</h1>

            <p>
                Professional Solutions for Your Business
            </p>

        </div>

    </div>


    <!-- RIGHT SIDE -->

    <div class="login-right">

        <div class="login-box">

            <h2>Reset Password</h2>

            <p class="subtitle">
                Create a new password for your account.
            </p>


            @if ($errors->any())

                <div class="login-error">

                    {{ $errors->first() }}

                </div>

            @endif


            <form
                action="{{ route('password.update') }}"
                method="POST"
            >

                @csrf


                <input
                    type="hidden"
                    name="token"
                    value="{{ $token }}"
                >


                <!-- EMAIL -->

                <div class="form-group">

                    <label for="email">
                        Email Address
                    </label>

                    <div class="input-wrapper">

                        <span class="input-icon">
                            ✉
                        </span>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $email) }}"
                            placeholder="user@example.com"
                            required
                        >

                    </div>

                </div>


                <!-- PASSWORD -->

                <div class="form-group">

                    <label for="password">
                        New Password
                    </label>

                    <div class="input-wrapper">

                        <span class="input-icon">
                            🔒
                        </span>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter new password"
                            required
                        >

                    </div>

                </div>


                <!-- CONFIRM PASSWORD -->

                <div class="form-group">

                    <label for="password_confirmation">
                        Confirm New Password
                    </label>

                    <div class="input-wrapper">

                        <span class="input-icon">
                            🔒
                        </span>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Confirm new password"
                            required
                        >

                    </div>

                </div>


                <button
                    type="submit"
                    class="login-button"
                >
                    Reset Password
                    <span>→</span>
                </button>

            </form>


            <p class="login-footer">

                Remember your password?

                <a href="{{ route('login') }}">
                    Back to Login
                </a>

            </p>

        </div>

    </div>

</div>

</body>

</html>
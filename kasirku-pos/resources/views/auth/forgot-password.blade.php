<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Forgot Password - KasirKu POS</title>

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

                <h2>Forgot Password?</h2>

                <p class="subtitle">
                    Enter your email address and we will
                    send you a password reset link.
                </p>


                <!-- SUCCESS MESSAGE -->
                @if (session('status'))

                    <div class="login-success">
                        {{ session('status') }}
                    </div>

                @endif


                <!-- ERROR MESSAGE -->
                @if ($errors->any())

                    <div class="login-error">
                        {{ $errors->first() }}
                    </div>

                @endif


                <!-- FORM -->
                <form
                    action="{{ route('password.email') }}"
                    method="POST"
                >

                    @csrf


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
                                placeholder="user@example.com"
                                value="{{ old('email') }}"
                                required
                            >

                        </div>

                    </div>


                    <!-- BUTTON -->
                    <button
                        type="submit"
                        class="login-button"
                    >

                        Send Reset Link

                        <span>
                            →
                        </span>

                    </button>

                </form>


                <!-- BACK TO LOGIN -->
                <p class="login-footer">

                    Remember your password?

                    <a href="/login">
                        Back to Login
                    </a>

                </p>

            </div>

        </div>

    </div>

</body>

</html>
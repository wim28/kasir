<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - KasirKu POS</title>

    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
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

                <h2>Welcome Back</h2>

                <p class="subtitle">
                    Please enter your details to sign in.
                </p>


                <!-- ERROR MESSAGE -->
                @if ($errors->any())

                    <div class="login-error">
                        {{ $errors->first() }}
                    </div>

                @endif


                <!-- SUCCESS MESSAGE -->
                @if (session('status'))

                    <div class="login-success">
                        {{ session('status') }}
                    </div>

                @endif


                <!-- LOGIN FORM -->
                <form
                    action="{{ route('login.process') }}"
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


                    <!-- PASSWORD -->
                    <div class="form-group">

                        <label for="password">
                            Password
                        </label>

                        <div class="input-wrapper">

                            <span class="input-icon">
                                🔒
                            </span>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Enter your password"
                                required
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                onclick="togglePassword()"
                            >
                                👁
                            </button>

                        </div>

                    </div>


                    <!-- OPTIONS -->
                    <div class="login-options">

                        <label class="remember">

                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                            >

                            <span>
                                Remember me
                            </span>

                        </label>


                        <!-- FORGOT PASSWORD -->
                        <a href="/forgot-password">
                            Forgot password?
                        </a>

                    </div>


                    <!-- LOGIN BUTTON -->
                    <button
                        type="submit"
                        class="login-button"
                    >
                        Login to Dashboard

                        <span>
                            →
                        </span>

                    </button>

                </form>


                <!-- FOOTER -->
                <p class="login-footer">

                    Don't have an account?

                    <a href="#">
                        Contact Administrator
                    </a>

                </p>

            </div>

        </div>

    </div>


    <script>

        function togglePassword() {

            const password =
                document.getElementById('password');

            if (password.type === 'password') {

                password.type = 'text';

            } else {

                password.type = 'password';

            }

        }

    </script>

</body>
</html>
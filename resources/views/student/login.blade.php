<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>SRC Student Login</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#d41111",
                        "background-light": "#f8f6f6",
                        "background-dark": "#221010",
                    },
                    fontFamily: {
                        "display": ["Public Sans"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                },
            },
        }
    </script>
    <style>
        body {
            font-family: "Public Sans", sans-serif;
            background-color: #f0f0f1;
        }
        .wp-login-box {
            box-shadow: 0 1px 3px rgba(0,0,0,.04);
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark font-display min-h-screen flex flex-col items-center justify-center p-4">
    <div class="mb-6">
        <h1 class="text-primary text-3xl font-bold tracking-tight uppercase">STUDENT LOGIN</h1>
    </div>
    <div class="w-full max-w-[320px]">
        <div class="bg-white dark:bg-slate-900 p-6 wp-login-box border border-slate-200 dark:border-slate-800 rounded shadow-sm">
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <strong class="font-bold">Error!</strong>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('student.login') }}" class="space-y-4" method="POST">
                @csrf
                <div>
                    <label class="block text-slate-700 dark:text-slate-300 text-sm font-medium mb-1" for="student_number">Student Number</label>
                    <input class="w-full border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 rounded focus:border-primary focus:ring-1 focus:ring-primary h-10 px-3 text-base outline-none transition-colors" id="student_number" name="student_number" required type="text" value="{{ old('student_number') }}"/>
                </div>
                <div>
                    <label class="block text-slate-700 dark:text-slate-300 text-sm font-medium mb-1 flex justify-between items-center" for="password">Password</label>
                    <div class="relative">
                        <input class="w-full border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 rounded focus:border-primary focus:ring-1 focus:ring-primary h-10 px-3 pr-10 text-base outline-none transition-colors" id="password" name="password" required type="password"/>
                        <button class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600" type="button" onclick="togglePassword()">
                            <span id="password-toggle-icon" class="material-symbols-outlined text-[20px]">visibility</span>
                        </button>
                    </div>
                </div>
                <div class="flex items-center justify-between py-2">
                    <label class="flex items-center gap-2 cursor-pointer group">
                        <input class="rounded border-slate-300 text-primary focus:ring-primary dark:bg-slate-800 dark:border-slate-700" type="checkbox" name="remember"/>
                        <span class="text-sm text-slate-600 dark:text-slate-400 group-hover:text-slate-900 dark:group-hover:text-slate-200">Remember Me</span>
                    </label>
                </div>
                <button class="w-full bg-primary hover:bg-red-700 text-white font-bold py-2 px-4 rounded transition-colors duration-200 shadow-sm" type="submit">
                    Log In
                </button>
            </form>
        </div>
        <div class="mt-4 flex flex-col items-center gap-2">
            <a class="text-sm text-slate-500 hover:text-primary transition-colors" href="#">
                Forgot Password?
            </a>
            <a class="text-xs text-slate-400 hover:text-slate-600 flex items-center gap-1" href="/">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                Go to SRC Main Site
            </a>
        </div>
    </div>
    <div class="fixed bottom-0 left-0 w-full h-1 bg-primary opacity-20"></div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const passwordToggleIcon = document.getElementById('password-toggle-icon');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            if (type === 'password') {
                passwordToggleIcon.textContent = 'visibility';
            } else {
                passwordToggleIcon.textContent = 'visibility_off';
            }
        }
    </script>
</body>
</html>
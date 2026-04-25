<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>SRC Admin Login</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "primary": "#d41111", // Maroon
                        "wp-bg": "#ffffff", // White background
                        "wp-border": "#dcdcde", // WordPress style light grey border
                    },
                    fontFamily: {
                        "display": ["Lexend", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
<style type="text/tailwindcss">
        body {
            font-family: 'Lexend', sans-serif;
        }
        .wp-box-shadow {
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        }
    </style>
</head>
<body class="bg-wp-bg min-h-screen flex items-center justify-center p-4">
<div class="w-full max-w-[320px] flex flex-col items-center">
<div class="mb-6">
<h1 class="text-primary text-[32px] font-bold tracking-tight uppercase">
                SRC Admin
            </h1>
</div>
<div class="w-full bg-white p-6 rounded-sm border border-wp-border wp-box-shadow">
<form action="/admin/login" class="space-y-4" method="POST">
@csrf
<div class="flex flex-col gap-2">
<label class="text-gray-900 text-sm font-medium" for="email">
                        Email Address
                    </label>
<input class="form-input w-full rounded-sm border-gray-300 bg-white text-gray-900 focus:border-primary focus:ring-1 focus:ring-primary h-10 px-3 text-base outline-none transition-all" id="email" name="email" placeholder="" required="" type="email"/>
</div>
<div class="flex flex-col gap-2">
<label class="text-gray-900 text-sm font-medium" for="password">
                        Password
                    </label>
<div class="relative flex items-stretch">
<input class="form-input w-full rounded-sm border-gray-300 bg-white text-gray-900 focus:border-primary focus:ring-1 focus:ring-primary h-10 px-3 text-base outline-none transition-all" id="password" name="password" placeholder="" required="" type="password"/>
</div>
</div>
<div class="flex flex-col gap-4 pt-2">
<label class="flex items-center gap-2 cursor-pointer group">
<input class="h-4 w-4 rounded-sm border-gray-300 text-primary focus:ring-primary focus:ring-offset-0 bg-white" type="checkbox"/>
<span class="text-gray-700 text-sm group-hover:text-black transition-colors">
                            Remember Me
                        </span>
</label>
<button class="w-full bg-primary hover:bg-[#b50e0e] text-white font-bold py-2 px-4 rounded-sm shadow-sm transition-colors flex items-center justify-center gap-2" type="submit">
<span>Log In</span>
</button>
</div>
</form>
</div>
<div class="mt-6 flex flex-col items-start w-full gap-2 px-1">
<a class="text-gray-500 text-sm hover:text-primary transition-colors" href="/">
                ← Go to SRC Voting Platform
            </a>
</div>
</div>

</body></html>
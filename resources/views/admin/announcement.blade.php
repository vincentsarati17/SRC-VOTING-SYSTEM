<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Admin Announcement Management Dashboard</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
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
                    borderRadius: {"DEFAULT": "0.125rem", "lg": "0.25rem", "xl": "0.5rem", "full": "0.75rem"},
                },
            },
        }
    </script>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100 min-h-screen">
<div class="max-w-[800px] mx-auto px-6 py-8">
<div class="mb-6">
<a class="text-primary hover:underline text-sm font-medium" href="{{ route('admin.dashboard') }}">Home</a>
</div>
<div class="grid grid-cols-1 gap-8">
<div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded shadow-sm overflow-hidden">
<div class="bg-primary px-6 py-4">
<h2 class="text-white text-lg font-bold uppercase tracking-wider">Send New Announcement</h2>
</div>
<div class="p-6">
<form class="space-y-6">
<div class="flex flex-col gap-2">
<label class="text-slate-700 dark:text-slate-300 text-sm font-semibold uppercase tracking-wider">Announcement Message</label>
<textarea class="w-full rounded border border-slate-300 dark:border-slate-700 bg-transparent px-4 py-3 focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all resize-none" placeholder="Type your announcement message here..." rows="10"></textarea>
</div>
<div class="flex justify-end pt-2">
<button class="bg-primary text-white font-bold py-3 px-12 rounded hover:bg-primary/90 transition-colors uppercase tracking-widest text-sm" type="submit">
                                Send Announcement
                            </button>
</div>
</form>
</div>
</div>
</div>
</div>

</body></html>
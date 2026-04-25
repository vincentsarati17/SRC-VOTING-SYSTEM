<!DOCTYPE html><html lang="en"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700;900&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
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
<title>Live Results Export and Summary Dashboard</title>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100 min-h-screen">
<div class="max-w-[1200px] mx-auto p-8">
<nav class="mb-8">
<a class="text-primary hover:underline font-medium text-sm flex items-center gap-1" href="{{ route('admin.dashboard') }}" style="">
                Home
            </a>
</nav>
<header class="mb-10">
<h1 class="text-4xl font-black tracking-tight border-b-2 border-primary/20 pb-4" style="">Live Results&nbsp;</h1>
</header>
<section class="mb-12">
<h2 class="text-xl font-bold uppercase tracking-wider mb-4 text-slate-700 dark:text-slate-300" style="">Export Results</h2>
<div class="flex gap-4">
<button class="bg-primary text-white px-6 py-2.5 font-bold uppercase text-sm tracking-widest hover:brightness-110 transition-all border border-primary" style="">
                    Export as CSV
                </button>
<button class="bg-primary text-white px-6 py-2.5 font-bold uppercase text-sm tracking-widest hover:brightness-110 transition-all border border-primary" style="">
                    Export as PDF
                </button>
</div>
</section>
<section class="mb-12">
<h2 class="text-xl font-bold uppercase tracking-wider mb-6 text-slate-700 dark:text-slate-300" style="">Live Results Summary</h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
<div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
<div class="bg-primary px-4 py-3">
<h3 class="text-white font-bold uppercase text-sm tracking-wider" style="">Presidential Results</h3>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-700">
<th class="px-4 py-3 text-xs font-bold uppercase text-slate-500" style="">Candidate Name</th>
<th class="px-4 py-3 text-xs font-bold uppercase text-slate-500" style="">Total Votes</th>
<th class="px-4 py-3 text-xs font-bold uppercase text-slate-500 text-right" style="">Percentage (%)</th>
</tr>
</thead>
<tbody class="divide-y divide-slate-100 dark:divide-slate-800">
<tr>
<td class="px-4 py-3 text-sm font-medium" style="">Elena Rodriguez</td>
<td class="px-4 py-3 text-sm" style="">1,245</td>
<td class="px-4 py-3 text-sm text-right font-bold text-primary" style="">45.2%</td>
</tr>
<tr>
<td class="px-4 py-3 text-sm font-medium" style="">Marcus Chen</td>
<td class="px-4 py-3 text-sm" style="">1,012</td>
<td class="px-4 py-3 text-sm text-right" style="">36.7%</td>
</tr>
<tr>
<td class="px-4 py-3 text-sm font-medium" style="">Sarah Jenkins</td>
<td class="px-4 py-3 text-sm" style="">498</td>
<td class="px-4 py-3 text-sm text-right" style="">18.1%</td>
</tr>
</tbody>
</table>
</div>
</div>
<div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
<div class="bg-primary px-4 py-3">
<h3 class="text-white font-bold uppercase text-sm tracking-wider" style="">General Secretary Results</h3>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-700">
<th class="px-4 py-3 text-xs font-bold uppercase text-slate-500" style="">Candidate Name</th>
<th class="px-4 py-3 text-xs font-bold uppercase text-slate-500" style="">Total Votes</th>
<th class="px-4 py-3 text-xs font-bold uppercase text-slate-500 text-right" style="">Percentage (%)</th>
</tr>
</thead>
<tbody class="divide-y divide-slate-100 dark:divide-slate-800">
<tr>
<td class="px-4 py-3 text-sm font-medium" style="">David Okoro</td>
<td class="px-4 py-3 text-sm" style="">1,502</td>
<td class="px-4 py-3 text-sm text-right font-bold text-primary" style="">54.5%</td>
</tr>
<tr>
<td class="px-4 py-3 text-sm font-medium" style="">Priya Sharma</td>
<td class="px-4 py-3 text-sm" style="">1,253</td>
<td class="px-4 py-3 text-sm text-right" style="">45.5%</td>
</tr>
</tbody>
</table>
</div>
</div>
</div>
<div class="mt-8 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
<div class="bg-primary px-4 py-3">
<h3 class="text-white font-bold uppercase text-sm tracking-wider" style="">Overall Election Statistics</h3>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-slate-200 dark:divide-slate-800">
<div class="p-6 text-center">
<p class="text-xs font-bold uppercase text-slate-500 mb-1" style="">Total Registered Voters</p>
<p class="text-3xl font-black text-slate-900 dark:text-slate-100" style="">4,500</p>
</div>
<div class="p-6 text-center">
<p class="text-xs font-bold uppercase text-slate-500 mb-1" style="">Total Votes Cast</p>
<p class="text-3xl font-black text-slate-900 dark:text-slate-100" style="">2,755</p>
<p class="text-xs font-medium text-primary mt-1" style="">61.2% Turnout</p>
</div>
<div class="p-6 text-center">
<p class="text-xs font-bold uppercase text-slate-500 mb-1" style="">Spoiled Ballots</p>
<p class="text-3xl font-black text-slate-900 dark:text-slate-100" style="">12</p>
<p class="text-xs font-medium text-slate-400 mt-1" style="">0.4% Of total cast</p>
</div>
</div>
</div>
</section>
</div>

</body></html>
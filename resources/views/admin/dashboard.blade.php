<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Admin Dashboard - SRC Voting System</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&amp;display=swap" rel="stylesheet"/>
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
                        "display": ["Inter", "sans-serif"]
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
<style type="text/tailwindcss">
        body {
            font-family: 'Inter', sans-serif;
        }
        .sidebar-item-active {
            background-color: rgba(255, 255, 255, 0.15);
            border-left: 4px solid white;
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100">
<div class="flex min-h-screen">
<aside class="w-64 bg-primary text-white flex flex-col fixed h-full z-10">
<div class="p-6 border-b border-white/20">
<div class="flex items-center gap-3">
<div class="size-10 rounded bg-white flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-3xl font-bold">how_to_reg</span>
</div>
<div>
<h1 class="text-lg font-bold leading-none">SRC Voting</h1>
<p class="text-xs text-white/70 uppercase tracking-wider mt-1">Admin Portal</p>
</div>
</div>
</div>
<nav class="flex-1 py-4 text-nowrap">
<div class="px-6 py-2 text-xs font-semibold text-white/50 uppercase tracking-widest">Main Menu</div>
<a class="sidebar-item-active flex items-center px-6 py-3 transition-colors hover:bg-white/10" href="#">
<span class="text-sm font-medium">Home</span>
</a>
<a class="flex items-center px-6 py-3 transition-colors hover:bg-white/10 border-l-4 border-transparent" href="{{ route('admin.election.index') }}">
<span class="text-sm font-medium">Election Management</span>
</a>
<a class="flex items-center px-6 py-3 transition-colors hover:bg-white/10 border-l-4 border-transparent" href="{{ route('admin.candidate.index') }}">
<span class="text-sm font-medium">Candidate Management</span>
</a>
<a class="flex items-center px-6 py-3 transition-colors hover:bg-white/10 border-l-4 border-transparent" href="{{ route('admin.voter') }}">
<span class="text-sm font-medium">Voter Management</span>
</a>
<a class="flex items-center px-6 py-3 transition-colors hover:bg-white/10 border-l-4 border-transparent" href="{{ route('admin.live-monitoring') }}">
<span class="text-sm font-medium">Live Monitoring</span>
</a>
<a class="flex items-center px-6 py-3 transition-colors hover:bg-white/10 border-l-4 border-transparent" href="{{ route('admin.live-results') }}">
<span class="text-sm font-medium">Live Results</span>
</a>
<a class="flex items-center px-6 py-3 transition-colors hover:bg-white/10 border-l-4 border-transparent" href="{{ route('admin.announcement') }}">
<span class="text-sm font-medium">Announcement</span>
</a>
<div class="px-6 py-2 mt-4 text-xs font-semibold text-white/50 uppercase tracking-widest">System</div>
<a class="flex items-center px-6 py-3 transition-colors hover:bg-white/10 border-l-4 border-transparent" href="{{ route('admin.settings') }}">
<span class="text-sm font-medium">Settings</span>
</a>
</nav>
<div class="p-4">
</div>
</aside>
<main class="flex-1 ml-64 flex flex-col">
<header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-8 sticky top-0 z-20">
<div class="flex items-center gap-2">
<span class="text-slate-500 text-sm">Dashboard</span>
<span class="material-symbols-outlined text-slate-400 text-sm">chevron_right</span>
<span class="text-slate-900 font-semibold text-sm">Overview</span>
</div>
<div class="flex items-center gap-6">
<div class="flex items-center gap-2 text-slate-600">
<span class="material-symbols-outlined text-xl text-slate-400">account_circle</span>
<span class="text-sm font-medium">Welcome, Admin</span>
</div>
<form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="bg-primary text-white text-xs font-bold uppercase tracking-widest px-4 py-2 rounded hover:bg-primary/90 transition-colors flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">logout</span>
                        Logout
                    </button>
                </form>
</div>
</header>
<div class="p-8 flex-1">
<div class="mb-8">
<h2 class="text-2xl font-black text-slate-900 tracking-tight uppercase border-b-2 border-primary inline-block pb-1">Dashboard Overview</h2>
<p class="text-slate-500 text-sm mt-2 font-medium"><br/></p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
<div class="bg-white border border-slate-200 p-6 flex flex-col gap-1 shadow-sm">
<p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Total Voters</p>
<div class="flex items-end justify-between">
<h3 class="text-3xl font-black text-slate-900">12,450</h3>
<span class="text-green-600 bg-green-50 px-2 py-0.5 text-[10px] font-bold rounded">REGISTERED</span>
</div>
</div>
<div class="bg-white border border-slate-200 p-6 flex flex-col gap-1 shadow-sm">
<p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Candidates</p>
<div class="flex items-end justify-between">
<h3 class="text-3xl font-black text-slate-900">48</h3>
<span class="text-primary bg-primary/10 px-2 py-0.5 text-[10px] font-bold rounded">VERIFIED</span>
</div>
</div>
<div class="bg-white border border-slate-200 p-6 flex flex-col gap-1 shadow-sm">
<p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Votes Cast</p>
<div class="flex items-end justify-between">
<h3 class="text-3xl font-black text-slate-900">8,920</h3>
<span class="text-slate-500 bg-slate-100 px-2 py-0.5 text-[10px] font-bold rounded">71.6% TURNOUT</span>
</div>
</div>
<div class="bg-white border border-primary p-6 flex flex-col gap-1 shadow-sm relative overflow-hidden">
<div class="absolute top-0 right-0 p-1">
<div class="size-2 bg-primary rounded-full animate-pulse"></div>
</div>
<p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Election Status</p>
<div class="flex items-end justify-between">
<h3 class="text-3xl font-black text-primary">Active</h3>
<span class="text-white bg-primary px-2 py-0.5 text-[10px] font-bold rounded uppercase">In Progress</span>
</div>
</div>
</div>
<div class="bg-white border border-slate-200 shadow-sm">
<div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
<h3 class="font-bold text-slate-900 uppercase tracking-wide text-sm">Recent Activity Logs</h3>
<button class="text-primary text-xs font-bold hover:underline flex items-center gap-1">
<span class="material-symbols-outlined text-sm">list_alt</span>
                        View All Logs
                    </button>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-slate-50">
<th class="px-6 py-3 text-[11px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-200">Timestamp</th>
<th class="px-6 py-3 text-[11px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-200">User/Action</th>
<th class="px-6 py-3 text-[11px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-200">Category</th>
<th class="px-6 py-3 text-[11px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-200">Status</th>
<th class="px-6 py-3 text-[11px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-200">IP Address</th>
</tr>
</thead>
<tbody class="divide-y divide-slate-100">
<tr class="hover:bg-slate-50 transition-colors">
<td class="px-6 py-4 text-sm text-slate-600 font-medium">Oct 24, 2023 - 14:32:10</td>
<td class="px-6 py-4 text-sm text-slate-900 font-bold">New Vote Cast - Ballot ID #9821</td>
<td class="px-6 py-4 text-sm"><span class="px-2 py-1 bg-blue-50 text-blue-700 text-[10px] font-bold rounded">VOTING</span></td>
<td class="px-6 py-4 text-sm font-semibold text-green-600">Success</td>
<td class="px-6 py-4 text-sm text-slate-500 font-mono">192.168.1.45</td>
</tr>
<tr class="hover:bg-slate-50 transition-colors">
<td class="px-6 py-4 text-sm text-slate-600 font-medium">Oct 24, 2023 - 14:31:55</td>
<td class="px-6 py-4 text-sm text-slate-900 font-bold">Candidate Profile Updated: John Doe</td>
<td class="px-6 py-4 text-sm"><span class="px-2 py-1 bg-amber-50 text-amber-700 text-[10px] font-bold rounded">MANAGEMENT</span></td>
<td class="px-6 py-4 text-sm font-semibold text-green-600">Success</td>
<td class="px-6 py-4 text-sm text-slate-500 font-mono">10.0.4.122</td>
</tr>
<tr class="hover:bg-slate-50 transition-colors">
<td class="px-6 py-4 text-sm text-slate-600 font-medium">Oct 24, 2023 - 14:30:02</td>
<td class="px-6 py-4 text-sm text-slate-900 font-bold">Failed Login Attempt: user_882</td>
<td class="px-6 py-4 text-sm"><span class="px-2 py-1 bg-red-50 text-red-700 text-[10px] font-bold rounded">SECURITY</span></td>
<td class="px-6 py-4 text-sm font-semibold text-red-600">Failed</td>
<td class="px-6 py-4 text-sm text-slate-500 font-mono">45.22.110.4</td>
</tr>
<tr class="hover:bg-slate-50 transition-colors">
<td class="px-6 py-4 text-sm text-slate-600 font-medium">Oct 24, 2023 - 14:28:45</td>
<td class="px-6 py-4 text-sm text-slate-900 font-bold">Election Settings Modified</td>
<td class="px-6 py-4 text-sm"><span class="px-2 py-1 bg-amber-50 text-amber-700 text-[10px] font-bold rounded">SYSTEM</span></td>
<td class="px-6 py-4 text-sm font-semibold text-green-600">Success</td>
<td class="px-6 py-4 text-sm text-slate-500 font-mono">10.0.4.2</td>
</tr>
<tr class="hover:bg-slate-50 transition-colors">
<td class="px-6 py-4 text-sm text-slate-600 font-medium">Oct 24, 2023 - 14:25:12</td>
<td class="px-6 py-4 text-sm text-slate-900 font-bold">Voter Database Exported</td>
<td class="px-6 py-4 text-sm"><span class="px-2 py-1 bg-slate-100 text-slate-700 text-[10px] font-bold rounded">EXPORT</span></td>
<td class="px-6 py-4 text-sm font-semibold text-green-600">Success</td>
<td class="px-6 py-4 text-sm text-slate-500 font-mono">10.0.4.2</td>
</tr>
</tbody>
</table>
</div>
</div>
</div>
</main>
</div>

</body></html>
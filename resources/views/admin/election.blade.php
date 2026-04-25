<!DOCTYPE html>
<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Election Management Setup and Control</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;900&amp;display=swap" rel="stylesheet"/>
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
                    borderRadius: { "DEFAULT": "0.125rem", "lg": "0.25rem", "xl": "0.5rem", "full": "0.75rem" },
                },
            },
        }
    </script>
<style>
        body {
            font-family: 'Public Sans', sans-serif;
        }
        .animate-in {
            animation-name: animate-in;
            animation-duration: 0.2s;
        }
        .fade-in {
            animation-name: fade-in;
        }
        .zoom-in {
            animation-name: zoom-in;
        }

        @keyframes animate-in {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        @keyframes fade-in {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes zoom-in {
            from { transform: scale(0.95); }
            to { transform: scale(1); }
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 min-h-screen">
<div class="relative flex h-auto min-h-screen w-full flex-col group/design-root overflow-x-hidden">
<div class="layout-container flex h-full grow flex-col">
<main class="flex-1 px-10 py-8 max-w-[1400px] mx-auto w-full">
<nav class="flex items-center gap-2 mb-6">
<a class="flex items-center text-primary text-sm font-bold uppercase tracking-wider hover:underline" href="{{ route('admin.dashboard') }}">
<span class="material-symbols-outlined text-lg mr-1">home</span>
                        Home
                    </a>
<span class="text-slate-400">/</span>
<span class="text-slate-500 text-sm font-medium uppercase tracking-wider">Election Management</span>
</nav>
<div class="flex flex-wrap justify-between items-center gap-3 mb-8">
<div class="flex flex-col gap-1">
<h1 class="text-slate-900 dark:text-slate-100 text-3xl font-black leading-tight tracking-tight uppercase">Election Management</h1>
<p class="text-slate-500 dark:text-slate-400 text-base">Setup and control student council voting procedures within the administrative module.</p>
</div>
</div>
<div class="bg-white dark:bg-slate-900 rounded-xl border border-primary/10 shadow-sm overflow-hidden mb-10">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse table-fixed">
<thead>
<tr class="bg-primary/5 border-b border-primary/10">
<th class="w-1/5 px-6 py-4 text-primary text-xs font-bold uppercase tracking-wider">Election Title</th>
<th class="w-1/4 px-6 py-4 text-primary text-xs font-bold uppercase tracking-wider">Election Description</th>
<th class="w-1/6 px-6 py-4 text-primary text-xs font-bold uppercase tracking-wider">Start Date &amp; Time</th>
<th class="w-1/6 px-6 py-4 text-primary text-xs font-bold uppercase tracking-wider">End Date &amp; Time</th>
<th class="w-[100px] px-6 py-4 text-primary text-xs font-bold uppercase tracking-wider text-center">Status</th>
<th class="w-[150px] px-6 py-4 text-primary text-xs font-bold uppercase tracking-wider text-right">Actions</th>
</tr>
</thead>
<tbody class="divide-y divide-primary/5">
@forelse ($elections as $election)
    <tr class="hover:bg-primary/[0.02] transition-colors">
        <td class="px-6 py-5 text-sm font-semibold text-slate-800 dark:text-slate-200 truncate">{{ $election->title }}</td>
        <td class="px-6 py-5 text-sm text-slate-500 dark:text-slate-400 italic">
            <span class="line-clamp-2">{{ $election->description }}</span>
        </td>
        <td class="px-6 py-5 text-sm text-slate-500 dark:text-slate-400">{{ \Carbon\Carbon::parse($election->start_date)->format('M d, Y • h:i A') }}</td>
        <td class="px-6 py-5 text-sm text-slate-500 dark:text-slate-400">{{ \Carbon\Carbon::parse($election->end_date)->format('M d, Y • h:i A') }}</td>
        <td class="px-6 py-5 text-center">
            <form action="{{ route('admin.election.update', $election) }}" method="POST" class="inline">
                @csrf
                @method('PUT')
                <input type="hidden" name="title" value="{{ $election->title }}"/>
                <input type="hidden" name="start_date" value="{{ $election->start_date }}"/>
                <input type="hidden" name="end_date" value="{{ $election->end_date }}"/>
                <input type="hidden" name="status" value="{{ $election->status == 'active' ? 'pending' : 'active' }}"/>
                <button type="submit" class="inline-flex items-center cursor-pointer">
                    <div class="relative w-12 h-6 {{ $election->status == 'active' ? 'bg-primary' : 'bg-slate-300 dark:bg-slate-700' }} rounded-full transition-colors">
                        <div class="absolute left-1 top-1 bg-white w-4 h-4 rounded-full {{ $election->status == 'active' ? 'translate-x-6' : '' }}"></div>
                    </div>
                </button>
            </form>
            <div class="mt-1 text-[10px] font-bold {{ $election->status == 'active' ? 'text-primary' : 'text-slate-400' }} uppercase">{{ $election->status }}</div>
        </td>
        <td class="px-6 py-5 text-right space-x-3">
            <button class="edit-btn text-primary hover:underline text-sm font-bold uppercase" 
                data-id="{{ $election->id }}" 
                data-title="{{ $election->title }}" 
                data-description="{{ $election->description }}" 
                data-start_date="{{ \Carbon\Carbon::parse($election->start_date)->format('Y-m-d') }}" 
                data-start_time="{{ \Carbon\Carbon::parse($election->start_date)->format('H:i') }}" 
                data-end_date="{{ \Carbon\Carbon::parse($election->end_date)->format('Y-m-d') }}" 
                data-end_time="{{ \Carbon\Carbon::parse($election->end_date)->format('H:i') }}">
                Edit
            </button>
            <form action="{{ route('admin.election.destroy', $election) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button class="text-slate-400 hover:text-red-500 text-sm font-bold uppercase" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="6" class="text-center py-10 text-slate-500">No elections found.</td>
    </tr>
@endforelse
</tbody>
</table>
</div>
</div>
<div class="bg-white dark:bg-slate-900 rounded-xl border border-primary/10 shadow-sm p-8 max-w-3xl mx-auto">
<h2 class="text-slate-900 dark:text-slate-100 text-xl font-bold mb-6 border-b border-primary/10 pb-4 uppercase tracking-wider">Create New Election</h2>
<form action="{{ route('admin.election.store') }}" method="POST" class="space-y-6">
@csrf
<div class="grid grid-cols-1 gap-6">
<div class="flex flex-col gap-2">
<label class="text-slate-700 dark:text-slate-300 text-sm font-bold uppercase tracking-tight">Election Title</label>
<input name="title" class="form-input w-full border border-slate-300 dark:border-slate-700 rounded bg-white dark:bg-background-dark p-3 text-base focus:border-primary focus:ring-primary h-12" placeholder="e.g. Faculty of Arts Representative 2024" type="text"/>
</div>
<div class="flex flex-col gap-2">
<label class="text-slate-700 dark:text-slate-300 text-sm font-bold uppercase tracking-tight">Election Description</label>
<textarea name="description" class="form-textarea w-full border border-slate-300 dark:border-slate-700 rounded bg-white dark:bg-background-dark p-3 text-base focus:border-primary focus:ring-primary min-h-[120px] resize-none" placeholder="Enter a detailed description of the election purpose, eligibility, and rules..."></textarea>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div class="flex flex-col gap-2">
<label class="text-slate-700 dark:text-slate-300 text-sm font-bold uppercase tracking-tight">Start Date</label>
<div class="relative">
<input name="start_date_date" class="form-input w-full border border-slate-300 dark:border-slate-700 rounded bg-white dark:bg-background-dark p-3 pr-10 h-12 focus:border-primary focus:ring-primary" type="date"/>
<span class="material-symbols-outlined absolute right-3 top-3 text-slate-400 pointer-events-none">calendar_today</span>
</div>
</div>
<div class="flex flex-col gap-2">
<label class="text-slate-700 dark:text-slate-300 text-sm font-bold uppercase tracking-tight">Start Time</label>
<div class="relative">
<input name="start_date_time" class="form-input w-full border border-slate-300 dark:border-slate-700 rounded bg-white dark:bg-background-dark p-3 pr-10 h-12 focus:border-primary focus:ring-primary" type="time"/>
<span class="material-symbols-outlined absolute right-3 top-3 text-slate-400 pointer-events-none">schedule</span>
</div>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div class="flex flex-col gap-2">
<label class="text-slate-700 dark:text-slate-300 text-sm font-bold uppercase tracking-tight">End Date</label>
<div class="relative">
<input name="end_date_date" class="form-input w-full border border-slate-300 dark:border-slate-700 rounded bg-white dark:bg-background-dark p-3 pr-10 h-12 focus:border-primary focus:ring-primary" type="date"/>
<span class="material-symbols-outlined absolute right-3 top-3 text-slate-400 pointer-events-none">calendar_today</span>
</div>
</div>
<div class="flex flex-col gap-2">
<label class="text-slate-700 dark:text-slate-300 text-sm font-bold uppercase tracking-tight">End Time</label>
<div class="relative">
<input name="end_date_time" class="form-input w-full border border-slate-300 dark:border-slate-700 rounded bg-white dark:bg-background-dark p-3 pr-10 h-12 focus:border-primary focus:ring-primary" type="time"/>
<span class="material-symbols-outlined absolute right-3 top-3 text-slate-400 pointer-events-none">schedule</span>
</div>
</div>
</div>
<div class="flex justify-end gap-4 pt-4">
<button class="px-6 py-3 rounded text-sm font-bold uppercase text-slate-500 border border-slate-300 hover:bg-slate-50 transition-colors" type="button">Cancel</button>
<button class="px-8 py-3 rounded text-sm font-bold uppercase text-white bg-primary hover:bg-red-700 shadow-lg transition-all" type="submit">Save Election Configuration</button>
</div>
</form>
</div>
</main>
</div>
</div>

<!-- Modal Overlay -->
<div id="edit-election-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-background-dark/80 backdrop-blur-sm hidden">
    <!-- Modal Content -->
    <div class="w-full max-w-2xl bg-white dark:bg-slate-900 rounded-lg shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-200">
        <form id="edit-election-form" method="POST">
            @csrf
            @method('PUT')
            <!-- Modal Header -->
            <div class="bg-primary px-6 py-4 flex items-center justify-between">
                <h2 class="text-white text-xl font-bold">Edit Election</h2>
                <button id="close-modal-btn" type="button" class="text-white/80 hover:text-white transition-colors">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <!-- Modal Body (Form) -->
            <div class="p-8 space-y-6">
                <!-- Title Field -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2" for="edit-election-title">Election Title</label>
                    <input name="title" class="w-full border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 rounded px-4 py-3 text-slate-900 dark:text-white focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all" id="edit-election-title" type="text"/>
                </div>
                <!-- Description Field -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2" for="edit-election-desc">Election Description</label>
                    <textarea name="description" class="w-full border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 rounded px-4 py-3 text-slate-900 dark:text-white focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all resize-none" id="edit-election-desc" rows="3"></textarea>
                </div>
                <!-- Date and Time Grid -->
                <div class="grid grid-cols-2 gap-6">
                    <!-- Start Date & Time -->
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2" for="edit-start-date">Start Date</label>
                            <div class="relative">
                                <input name="start_date_date" class="w-full border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 rounded px-4 py-3 text-slate-900 dark:text-white focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all" id="edit-start-date" type="date"/>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2" for="edit-start-time">Start Time</label>
                            <input name="start_date_time" class="w-full border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 rounded px-4 py-3 text-slate-900 dark:text-white focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all" id="edit-start-time" type="time"/>
                        </div>
                    </div>
                    <!-- End Date & Time -->
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2" for="edit-end-date">End Date</label>
                            <input name="end_date_date" class="w-full border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 rounded px-4 py-3 text-slate-900 dark:text-white focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all" id="edit-end-date" type="date"/>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2" for="edit-end-time">End Time</label>
                            <input name="end_date_time" class="w-full border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 rounded px-4 py-3 text-slate-900 dark:text-white focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all" id="edit-end-time" type="time"/>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Modal Footer -->
            <div class="bg-slate-50 dark:bg-slate-800/50 px-8 py-5 flex justify-end gap-3 border-t border-slate-200 dark:border-slate-700">
                <button id="cancel-modal-btn" type="button" class="px-6 py-2.5 rounded font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                                Cancel
                            </button>
                <button type="submit" class="px-6 py-2.5 bg-primary hover:bg-red-700 text-white rounded font-bold transition-colors shadow-sm">
                                Save Changes
                            </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editModal = document.getElementById('edit-election-modal');
        const closeModalBtn = document.getElementById('close-modal-btn');
        const cancelModalBtn = document.getElementById('cancel-modal-btn');
        const editBtns = document.querySelectorAll('.edit-btn');
        const editForm = document.getElementById('edit-election-form');

        editBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const title = btn.dataset.title;
                const description = btn.dataset.description;
                const startDate = btn.dataset.start_date;
                const startTime = btn.dataset.start_time;
                const endDate = btn.dataset.end_date;
                const endTime = btn.dataset.end_time;

                editForm.action = `/admin/election/${id}`;
                document.getElementById('edit-election-title').value = title;
                document.getElementById('edit-election-desc').value = description;
                document.getElementById('edit-start-date').value = startDate;
                document.getElementById('edit-start-time').value = startTime;
                document.getElementById('edit-end-date').value = endDate;
                document.getElementById('edit-end-time').value = endTime;

                editModal.classList.remove('hidden');
            });
        });

        const hideModal = () => {
            editModal.classList.add('hidden');
        };

        closeModalBtn.addEventListener('click', hideModal);
        cancelModalBtn.addEventListener('click', hideModal);

        editModal.addEventListener('click', function(event) {
            if (event.target === editModal) {
                hideModal();
            }
        });
    });
</script>

</body></html>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Cleaned Voter Management Module</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800;900&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#d41111",
                        "background-light": "#f8f6f6",
                        "background-dark": "#1a0b0b",
                    },
                    fontFamily: {
                        "display": ["Public Sans"]
                    },
                    borderRadius: {
                        "DEFAULT": "0rem",
                        "lg": "0rem",
                        "xl": "0rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
    <style type="text/tailwindcss">
        @layer base {
            * {
                border-radius: 0 !important;
            }
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #d41111 !important;
            ring: 1px #d41111 !important;
            outline: none !important;
        }
    </style>
</head>

<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100">
    <div class="relative flex h-auto min-h-screen w-full flex-col overflow-x-hidden">
        <div class="layout-container flex h-full grow flex-col">
            <main class="flex-1 px-10 py-12 max-w-7xl mx-auto w-full">
                <div class="flex items-center gap-2 mb-8 text-xs uppercase tracking-widest">
                    <a class="text-slate-500 hover:text-primary transition-colors"
                        href="{{ route('admin.dashboard') }}">Home</a>
                    <span class="text-slate-400">/</span>
                    <span class="font-bold text-primary">Voter Management</span>
                </div>
                <div class="mb-10 border-l-4 border-primary pl-6">
                    <h1 class="text-3xl font-black text-slate-900 dark:text-white uppercase tracking-tight">Voter
                        Management</h1>
                    <p class="text-slate-500 dark:text-slate-400 mt-1 text-sm">Institutional voter registry and
                        student eligibility verification system.</p>
                </div>
                <div
                    class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm mb-10 overflow-hidden">
                    <div class="bg-primary px-6 py-3">
                        <h2 class="text-white font-bold text-sm uppercase tracking-[0.2em]">
                            Import Voters
                        </h2>
                    </div>
                    <div class="p-8">
                        @if ($errors->any())
                            <div class="mb-4 rounded-md bg-red-50 p-4">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <h3 class="text-sm font-medium text-red-800">
                                            There were {{ count($errors->all()) }} errors with your submission
                                        </h3>
                                        <div class="mt-2 text-sm text-red-700">
                                            <ul role="list" class="list-disc pl-5 space-y-1">
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        <form action="{{ route('admin.voter.import') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="flex flex-col md:flex-row items-end gap-6">
                                <div class="flex-1 w-full">
                                    <label
                                        class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-3 uppercase tracking-wider">CSV
                                        File Selection</label>
                                    <div class="flex items-center w-full">
                                        <label
                                            class="flex flex-col items-center justify-center w-full h-32 border border-slate-300 dark:border-slate-700 cursor-pointer bg-slate-50 dark:bg-slate-800/50 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                                <p
                                                    class="mb-1 text-sm font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-tight">
                                                    Select File</p>
                                                <p class="text-[10px] text-slate-400 uppercase tracking-widest">Maximum
                                                    file
                                                    size: 10MB</p>
                                            </div>
                                            <input name="csv_file" class="hidden" type="file" />
                                        </label>
                                    </div>
                                </div>
                                <button type="submit"
                                    class="bg-primary hover:bg-red-800 text-white font-bold py-3 px-10 border border-primary uppercase tracking-[0.2em] text-xs h-12 transition-all">
                                    Upload
                                </button>
                            </div>
                        </form>
                        <div
                            class="mt-6 p-4 bg-slate-50 dark:bg-slate-800/30 border-l-2 border-slate-300 dark:border-slate-700">
                            <p class="text-[10px] text-slate-500 uppercase tracking-wider leading-relaxed">Required CSV
                                Headers: <span class="font-bold">StudentNumber, FullName, Gender, DOB, Course,
                                    Address</span></p>
                        </div>
                    </div>
                </div>
                <div
                    class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
                    <div class="bg-primary px-6 py-3 flex justify-between items-center">
                        <h2 class="text-white font-bold text-sm uppercase tracking-[0.2em]">
                            Voters List
                        </h2>
                        <div class="flex gap-3">
                            <a href="{{ route('admin.voter.export') }}"
                                class="bg-white/10 hover:bg-white/20 text-white px-4 py-1.5 text-[10px] font-bold border border-white/20 uppercase tracking-widest transition-colors">Export</a>
                            <button
                                class="bg-white hover:bg-slate-100 text-primary px-4 py-1.5 text-[10px] font-bold uppercase tracking-widest transition-colors"
                                onclick="openAddModal()">Add Single</button>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr
                                    class="bg-slate-50 dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700">
                                    <th
                                        class="px-6 py-4 text-[10px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-[0.15em]">
                                        Student Number</th>
                                    <th
                                        class="px-6 py-4 text-[10px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-[0.15em]">
                                        Name</th>
                                    <th
                                        class="px-6 py-4 text-[10px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-[0.15em]">
                                        Gender</th>
                                    <th
                                        class="px-6 py-4 text-[10px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-[0.15em]">
                                        DOB</th>
                                    <th
                                        class="px-6 py-4 text-[10px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-[0.15em]">
                                        Course Name</th>
                                    <th
                                        class="px-6 py-4 text-[10px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-[0.15em]">
                                        Address</th>
                                    <th
                                        class="px-6 py-4 text-[10px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-[0.15em]">
                                        Status</th>
                                    <th
                                        class="px-6 py-4 text-[10px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-[0.15em] text-right">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                                @foreach ($voters as $voter)
                                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                                        <td
                                            class="px-6 py-4 text-xs font-semibold text-slate-900 dark:text-slate-200">
                                            {{ $voter->student_number }}</td>
                                        <td class="px-6 py-4 text-xs text-slate-700 dark:text-slate-300">
                                            {{ $voter->first_name }} {{ $voter->last_name }}</td>
                                        <td class="px-6 py-4 text-xs text-slate-600 dark:text-slate-400">
                                            {{ $voter->gender }}</td>
                                        <td class="px-6 py-4 text-xs text-slate-600 dark:text-slate-400">
                                            {{ $voter->date_of_birth }}</td>
                                        <td class="px-6 py-4 text-xs text-slate-600 dark:text-slate-400">
                                            {{ $voter->course }}</td>
                                        <td class="px-6 py-4 text-xs text-slate-600 dark:text-slate-400">
                                            {{ $voter->address }}</td>
                                        <td class="px-6 py-4 text-xs">
                                            <span
                                                class="{{ $voter->status === 'active' ? 'text-green-700' : 'text-red-700' }} font-bold text-[10px] uppercase tracking-tighter">{{ $voter->status }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-xs text-right space-x-4">
                                            <button
                                                class="text-primary hover:text-red-800 font-bold text-[10px] uppercase tracking-widest transition-colors"
                                                onclick="openEditModal({{ $voter }})">Edit</button>
                                            @if ($voter->status === 'active')
                                                <form action="{{ route('admin.voter.block', $voter) }}" method="POST"
                                                    class="inline-block">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit"
                                                        class="text-slate-600 hover:text-primary font-bold text-[10px] uppercase tracking-widest transition-colors">Block</button>
                                                </form>
                                            @else
                                                <form action="{{ route('admin.voter.unblock', $voter) }}"
                                                    method="POST" class="inline-block">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit"
                                                        class="text-primary hover:text-red-800 font-bold text-[10px] uppercase tracking-widest transition-colors">Unblock</button>
                                                </form>
                                            @endif
                                            <form action="{{ route('admin.voter.destroy', $voter) }}" method="POST"
                                                class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="text-slate-400 hover:text-red-600 font-bold text-[10px] uppercase tracking-widest transition-colors">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div
                        class="px-6 py-4 bg-slate-50 dark:bg-slate-800 border-t border-slate-200 dark:border-slate-700 flex justify-between items-center">
                        <span class="text-[10px] text-slate-500 font-bold uppercase tracking-widest">Displaying
                            {{ $voters->firstItem() }}-{{ $voters->lastItem() }} of {{ $voters->total() }}
                            entries</span>
                        <div class="flex">
                            {{ $voters->links() }}
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <div id="edit-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-[2px] hidden">
        <div
            class="w-full max-w-2xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 shadow-2xl overflow-hidden">
            <div class="bg-primary px-6 py-4 flex items-center justify-between">
                <h2 class="text-white font-bold text-base uppercase tracking-[0.15em]">Edit Voter Information</h2>
                <button class="text-white hover:text-white/80 transition-colors" onclick="closeModal('edit-modal')">
                    <span class="text-2xl font-light leading-none">
                        &times;
                    </span>
                </button>
            </div>
            <form id="edit-form" method="POST">
                @csrf
                @method('PUT')
                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="col-span-1">
                            <label
                                class="block text-[10px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-[0.15em] mb-2">Student
                                Number</label>
                            <input id="edit-student-number"
                                class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-xs font-semibold focus:ring-0 focus:border-primary transition-colors"
                                placeholder="e.g. 202300142" type="text" name="student_number" />
                        </div>
                        <div class="col-span-1">
                            <label
                                class="block text-[10px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-[0.15em] mb-2">First
                                Name</label>
                            <input id="edit-first-name"
                                class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-xs font-semibold focus:ring-0 focus:border-primary transition-colors"
                                placeholder="Enter First Name" type="text" name="first_name" />
                        </div>
                        <div class="col-span-1">
                            <label
                                class="block text-[10px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-[0.15em] mb-2">Last
                                Name</label>
                            <input id="edit-last-name"
                                class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-xs font-semibold focus:ring-0 focus:border-primary transition-colors"
                                placeholder="Enter Last Name" type="text" name="last_name" />
                        </div>
                        <div class="col-span-1">
                            <label
                                class="block text-[10px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-[0.15em] mb-2">Gender</label>
                            <select id="edit-gender"
                                class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-xs font-semibold focus:ring-0 focus:border-primary transition-colors"
                                name="gender">
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Non-Binary">Non-Binary</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-span-1">
                            <label
                                class="block text-[10px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-[0.15em] mb-2">Date
                                of Birth</label>
                            <input id="edit-date-of-birth"
                                class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-xs font-semibold focus:ring-0 focus:border-primary transition-colors"
                                type="date" name="date_of_birth" />
                        </div>
                        <div class="col-span-2">
                            <label
                                class="block text-[10px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-[0.15em] mb-2">Course
                                Name</label>
                            <input id="edit-course"
                                class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-xs font-semibold focus:ring-0 focus:border-primary transition-colors"
                                placeholder="Enter Course Name" type="text" name="course" />
                        </div>
                        <div class="col-span-2">
                            <label
                                class="block text-[10px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-[0.15em] mb-2">Residential
                                Address</label>
                            <textarea id="edit-address"
                                class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-xs font-semibold focus:ring-0 focus:border-primary transition-colors resize-none"
                                placeholder="Enter Residential Address" rows="3" name="address"></textarea>
                        </div>
                    </div>
                    <div class="mt-10 flex justify-end gap-3">
                        <button
                            class="px-8 py-3 bg-[#e2e8f0] hover:bg-[#cbd5e1] text-slate-700 font-bold text-[10px] uppercase tracking-[0.2em] transition-colors border border-slate-300"
                            type="button" onclick="closeModal('edit-modal')">
                            Cancel
                        </button>
                        <button
                            class="px-8 py-3 bg-primary hover:bg-[#b20e0e] text-white font-bold text-[10px] uppercase tracking-[0.2em] transition-colors border border-primary"
                            type="submit">
                            Save Changes
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div id="add-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 hidden">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
        <div class="relative bg-white dark:bg-slate-900 w-full max-w-2xl shadow-2xl overflow-hidden">
            <div class="bg-primary px-6 py-4 flex justify-between items-center border-b border-primary">
                <h2 class="text-white font-bold text-sm uppercase tracking-[0.2em]">Add Single Voter</h2>
                <button class="text-white/80 hover:text-white transition-colors" onclick="closeModal('add-modal')">
                    <span class="material-symbols-outlined text-xl">close</span>
                </button>
            </div>
            <form action="{{ route('admin.voter.store') }}" method="POST">
                @csrf
                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label
                                class="block text-[10px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-widest">Student
                                Number</label>
                            <input
                                class="w-full bg-slate-50 dark:bg-slate-800 border-slate-300 dark:border-slate-700 p-3 outline-none focus:ring-1 focus:ring-primary"
                                placeholder="e.g. 202300000" type="text" name="student_number" />
                        </div>
                        <div class="space-y-2">
                            <label
                                class="block text-[10px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-widest">First
                                Name</label>
                            <input
                                class="w-full bg-slate-50 dark:bg-slate-800 border-slate-300 dark:border-slate-700 p-3 outline-none focus:ring-1 focus:ring-primary"
                                placeholder="Firstname" type="text" name="first_name" />
                        </div>
                        <div class="space-y-2">
                            <label
                                class="block text-[10px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-widest">Last
                                Name</label>
                            <input
                                class="w-full bg-slate-50 dark:bg-slate-800 border-slate-300 dark:border-slate-700 p-3 outline-none focus:ring-1 focus:ring-primary"
                                placeholder="Lastname" type="text" name="last_name" />
                        </div>
                        <div class="space-y-2">
                            <label
                                class="block text-[10px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-widest">Gender</label>
                            <select
                                class="w-full bg-slate-50 dark:bg-slate-800 border-slate-300 dark:border-slate-700 p-3 outline-none focus:ring-1 focus:ring-primary appearance-none"
                                name="gender">
                                <option value="">Select Gender</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="non-binary">Non-Binary</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label
                                class="block text-[10px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-widest">Date
                                of Birth</label>
                            <input
                                class="w-full bg-slate-50 dark:bg-slate-800 border-slate-300 dark:border-slate-700 p-3 outline-none focus:ring-1 focus:ring-primary"
                                type="date" name="date_of_birth" />
                        </div>
                        <div class="col-span-1 md:col-span-2 space-y-2">
                            <label
                                class="block text-[10px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-widest">Course
                                Name</label>
                            <input
                                class="w-full bg-slate-50 dark:bg-slate-800 border-slate-300 dark:border-slate-700 p-3 outline-none focus:ring-1 focus:ring-primary"
                                placeholder="e.g. Bachelor of Science in Information Technology" type="text"
                                name="course" />
                        </div>
                        <div class="col-span-1 md:col-span-2 space-y-2">
                            <label
                                class="block text-[10px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-widest">Residential
                                Address</label>
                            <textarea
                                class="w-full bg-slate-50 dark:bg-slate-800 border-slate-300 dark:border-slate-700 p-3 outline-none focus:ring-1 focus:ring-primary resize-none"
                                placeholder="Enter physical address details..." rows="3" name="address"></textarea>
                        </div>
                    </div>
                    <div class="mt-10 flex justify-end gap-4">
                        <button
                            class="px-8 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold uppercase tracking-widest transition-colors border border-slate-200"
                            type="button" onclick="closeModal('add-modal')">
                            Cancel
                        </button>
                        <button
                            class="px-8 py-3 bg-primary hover:bg-red-800 text-white text-xs font-bold uppercase tracking-widest transition-colors shadow-lg"
                            type="submit">
                            Add Voter
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <script>
        function openModal(modalId) {
            document.getElementById(modalId).classList.remove('hidden');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
        }

        function openAddModal() {
            openModal('add-modal');
        }

        function openEditModal(voter) {
            document.getElementById('edit-form').action = '/admin/voter/' + voter.id;
            document.getElementById('edit-student-number').value = voter.student_number;
            document.getElementById('edit-first-name').value = voter.first_name;
            document.getElementById('edit-last-name').value = voter.last_name;
            document.getElementById('edit-gender').value = voter.gender;
            document.getElementById('edit-date-of-birth').value = voter.date_of_birth;
            document.getElementById('edit-course').value = voter.course;
            document.getElementById('edit-address').value = voter.address;
            openModal('edit-modal');
        }
    </script>
</body>

</html>
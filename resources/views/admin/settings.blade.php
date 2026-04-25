<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800;900&amp;display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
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
                    borderRadius: {
                        "DEFAULT": "0rem",
                        "sm": "0.125rem",
                        "md": "0.25rem",
                        "lg": "0.5rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
    <title>Admin Settings and Role Management Dashboard</title>
</head>

<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100 min-h-screen">
    <div class="max-w-[1200px] mx-auto px-6 py-8">
        <nav class="mb-8">
            <a class="text-primary hover:underline text-sm font-medium" href="{{ route('admin.dashboard') }}">Home</a>
        </nav>
        <header class="mb-10">
            <h1
                class="text-4xl font-black tracking-tight text-slate-900 dark:text-slate-50 uppercase border-b-4 border-primary pb-2 inline-block">
                Settings
            </h1>
        </header>
        <div class="grid grid-cols-1 gap-12">
            <section class="border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
                <div class="bg-primary px-6 py-3">
                    <h2 class="text-white text-lg font-bold tracking-wide uppercase">Update Password</h2>
                </div>
                <div class="p-8">
                    <form class="max-w-xl space-y-6">
                        <div class="flex flex-col gap-2">
                            <label
                                class="text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Current
                                Password</label>
                            <input
                                class="w-full h-12 border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all"
                                placeholder="Enter current password" type="password">
                        </div>
                        <div class="flex flex-col gap-2">
                            <label
                                class="text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">New
                                Password</label>
                            <input
                                class="w-full h-12 border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all"
                                placeholder="Enter new password" type="password">
                        </div>
                        <div class="flex flex-col gap-2">
                            <label
                                class="text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Confirm
                                New Password</label>
                            <input
                                class="w-full h-12 border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all"
                                placeholder="Re-enter new password" type="password">
                        </div>
                        <button
                            class="bg-primary text-white font-bold py-3 px-8 uppercase tracking-widest hover:bg-primary/90 transition-colors"
                            type="submit">
                            Update Password
                        </button>
                    </form>
                </div>
            </section>
            <section class="border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
                <div class="bg-primary px-6 py-3">
                    <h2 class="text-white text-lg font-bold tracking-wide uppercase">Manage Administrators</h2>
                </div>
                <div class="p-8 border-b border-slate-100 dark:border-slate-800">
                    <h3 class="text-base font-bold text-primary mb-6 uppercase tracking-wide">Add New Admin</h3>
                    <form class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
                        <div class="flex flex-col gap-2">
                            <label
                                class="text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Full
                                Name</label>
                            <input
                                class="w-full h-12 border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 focus:ring-1 focus:ring-primary focus:border-primary outline-none"
                                placeholder="John Doe" type="text">
                        </div>
                        <div class="flex flex-col gap-2">
                            <label
                                class="text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Email
                                Address</label>
                            <input
                                class="w-full h-12 border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 focus:ring-1 focus:ring-primary focus:border-primary outline-none"
                                placeholder="admin@src-voting.edu" type="email">
                        </div>
                        <div class="flex flex-col gap-2">
                            <label
                                class="text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Assign
                                Role</label>
                            <select
                                class="w-full h-12 border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 focus:ring-1 focus:ring-primary focus:border-primary outline-none">
                                <option>Super Admin</option>
                                <option>Election Officer</option>
                                <option>Viewer</option>
                            </select>
                        </div>
                        <div class="md:col-span-3">
                            <button
                                class="bg-primary text-white font-bold py-3 px-8 uppercase tracking-widest hover:bg-primary/90 transition-colors"
                                type="submit">
                                Add Admin
                            </button>
                        </div>
                    </form>
                </div>
                <div class="p-8">
                    <h3 class="text-base font-bold text-primary mb-6 uppercase tracking-wide">Admin List</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr
                                    class="bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-700">
                                    <th
                                        class="px-4 py-4 text-sm font-bold text-slate-900 dark:text-slate-100 uppercase tracking-wider">
                                        Name</th>
                                    <th
                                        class="px-4 py-4 text-sm font-bold text-slate-900 dark:text-slate-100 uppercase tracking-wider">
                                        Email</th>
                                    <th
                                        class="px-4 py-4 text-sm font-bold text-slate-900 dark:text-slate-100 uppercase tracking-wider">
                                        Role</th>
                                    <th
                                        class="px-4 py-4 text-sm font-bold text-slate-900 dark:text-slate-100 uppercase tracking-wider">
                                        Status</th>
                                    <th
                                        class="px-4 py-4 text-sm font-bold text-slate-900 dark:text-slate-100 uppercase tracking-wider">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-colors">
                                    <td class="px-4 py-4 text-sm font-medium">Dr. Robert Smith</td>
                                    <td class="px-4 py-4 text-sm text-slate-600 dark:text-slate-400">
                                        r.smith@src-university.edu</td>
                                    <td class="px-4 py-4 text-sm">
                                        <span
                                            class="bg-primary/10 text-primary px-2 py-1 text-xs font-bold uppercase">Super
                                            Admin</span>
                                    </td>
                                    <td class="px-4 py-4 text-sm">
                                        <span class="text-green-600 font-bold uppercase text-xs">Active</span>
                                    </td>
                                    <td class="px-4 py-4 text-sm font-bold">
                                        <button class="text-primary hover:underline mr-4 uppercase tracking-tighter open-modal-button">Edit</button>
                                        <a class="text-slate-500 hover:text-primary hover:underline uppercase tracking-tighter" href="#">Delete</a>
                                    </td>
                                </tr>
                                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-colors">
                                    <td class="px-4 py-4 text-sm font-medium">Sarah Jenkins</td>
                                    <td class="px-4 py-4 text-sm text-slate-600 dark:text-slate-400">
                                        s.jenkins@src-university.edu</td>
                                    <td class="px-4 py-4 text-sm">
                                        <span
                                            class="bg-primary/10 text-primary px-2 py-1 text-xs font-bold uppercase">Election
                                            Officer</span>
                                    </td>
                                    <td class="px-4 py-4 text-sm">
                                        <span class="text-green-600 font-bold uppercase text-xs">Active</span>
                                    </td>
                                    <td class="px-4 py-4 text-sm font-bold">
                                        <button class="text-primary hover:underline mr-4 uppercase tracking-tighter open-modal-button">Edit</button>
                                        <a class="text-slate-500 hover:text-primary hover:underline uppercase tracking-tighter" href="#">Delete</a>
                                    </td>
                                </tr>
                                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-colors">
                                    <td class="px-4 py-4 text-sm font-medium">Michael Chen</td>
                                    <td class="px-4 py-4 text-sm text-slate-600 dark:text-slate-400">
                                        m.chen@src-university.edu</td>
                                    <td class="px-4 py-4 text-sm">
                                        <span
                                            class="bg-primary/10 text-primary px-2 py-1 text-xs font-bold uppercase">Viewer</span>
                                    </td>
                                    <td class="px-4 py-4 text-sm">
                                        <span class="text-slate-400 font-bold uppercase text-xs">Inactive</span>
                                    </td>
                                    <td class="px-4 py-4 text-sm font-bold">
                                        <button class="text-primary hover:underline mr-4 uppercase tracking-tighter open-modal-button">Edit</button>
                                        <a class="text-slate-500 hover:text-primary hover:underline uppercase tracking-tighter" href="#">Delete</a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>
    </div>
    <div id="edit-modal"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4 hidden">
        <div
            class="bg-white dark:bg-slate-900 w-full max-w-xl shadow-2xl border border-slate-200 dark:border-slate-800 overflow-hidden">
            <div class="bg-primary px-6 py-4 flex justify-between items-center">
                <h2 class="text-white text-xl font-bold tracking-wide uppercase">Edit Administrator</h2>
                <button
                    class="text-white hover:bg-white/10 p-1 transition-colors flex items-center justify-center close-modal-button">
                    <span class="material-symbols-outlined font-bold">close</span>
                </button>
            </div>
            <div class="p-8">
                <form class="space-y-6">
                    <div class="flex flex-col gap-2">
                        <label
                            class="text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Full
                            Name</label>
                        <input
                            class="w-full h-12 border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all"
                            type="text" value="Dr. Robert Smith" />
                    </div>
                    <div class="flex flex-col gap-2">
                        <label
                            class="text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Email
                            Address</label>
                        <input
                            class="w-full h-12 border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all"
                            type="email" value="r.smith@src-university.edu" />
                    </div>
                    <div class="flex flex-col gap-2">
                        <label
                            class="text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Assign
                            Role</label>
                        <select
                            class="w-full h-12 border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all appearance-none cursor-pointer">
                            <option selected="">Super Admin</option>
                            <option>Election Officer</option>
                            <option>Viewer</option>
                        </select>
                    </div>
                    <div class="flex gap-4 pt-4 border-t border-slate-100 dark:border-slate-800">
                        <button
                            class="flex-1 bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-bold py-3 uppercase tracking-widest hover:bg-slate-300 dark:hover:bg-slate-700 transition-colors close-modal-button"
                            type="button">
                            Cancel
                        </button>
                        <button
                            class="flex-1 bg-primary text-white font-bold py-3 uppercase tracking-widest hover:bg-primary/90 transition-colors shadow-lg shadow-primary/20"
                            type="submit">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        const editModal = document.getElementById('edit-modal');
        const openModalButtons = document.querySelectorAll('.open-modal-button');
        const closeModalButtons = document.querySelectorAll('.close-modal-button');

        openModalButtons.forEach(button => {
            button.addEventListener('click', () => {
                editModal.classList.remove('hidden');
            });
        });

        closeModalButtons.forEach(button => {
            button.addEventListener('click', () => {
                editModal.classList.add('hidden');
            });
        });
    </script>
</body>

</html>
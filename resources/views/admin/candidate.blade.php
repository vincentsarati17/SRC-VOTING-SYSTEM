<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Candidate Management and Configuration</title>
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
              borderRadius: {"DEFAULT": "0.125rem", "lg": "0.25rem", "xl": "0.5rem", "full": "0.75rem"},
            },
          },
        }
    </script>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100 min-h-screen p-8">
<div class="max-w-7xl mx-auto mb-6">
<a class="text-xs font-bold uppercase tracking-widest text-primary hover:underline" href="{{ route('admin.dashboard') }}">Home</a>
</div>
<main class="max-w-7xl mx-auto space-y-8">
<div class="mb-6">
<h2 class="text-3xl font-black text-slate-900 dark:text-white uppercase tracking-tighter">Candidate Management</h2>
<p class="text-slate-600 dark:text-slate-400 text-sm">Configure and manage official student representative council candidates.</p>
</div>
<section class="border-2 border-primary bg-white dark:bg-slate-900 overflow-hidden shadow-sm">
<div class="bg-primary px-6 py-3">
<h3 class="text-white font-bold uppercase tracking-widest text-sm">Add New Candidate</h3>
</div>
<div class="p-6">
<form method="POST" action="{{ route('admin.candidate.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @csrf
    <div class="space-y-4">
        <div>
            <label class="block text-xs font-bold uppercase text-slate-700 dark:text-slate-300 mb-1">Candidate Name</label>
            <input name="name" class="w-full border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 rounded-none focus:ring-primary focus:border-primary text-sm" placeholder="Full Legal Name" type="text" required/>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 dark:text-slate-300 mb-1">Election</label>
                <select name="election_id" class="w-full border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 rounded-none focus:ring-primary focus:border-primary text-sm" required>
                    <option value="">Select Election</option>
                    @foreach($elections as $election)
                        <option value="{{ $election->id }}">{{ $election->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 dark:text-slate-300 mb-1">Position</label>
                <input name="position" class="w-full border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 rounded-none focus:ring-primary focus:border-primary text-sm" placeholder="e.g. President" type="text" required/>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 dark:text-slate-300 mb-1">Gender</label>
                <select name="gender" class="w-full border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 rounded-none focus:ring-primary focus:border-primary text-sm">
                    <option value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 dark:text-slate-300 mb-1">Year of Study</label>
                <input name="year_of_study" type="number" class="w-full border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 rounded-none focus:ring-primary focus:border-primary text-sm" placeholder="e.g. 3" />
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-slate-700 dark:text-slate-300 mb-1">Course Name</label>
            <input name="course_name" class="w-full border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 rounded-none focus:ring-primary focus:border-primary text-sm" placeholder="e.g. B.Sc. Computer Science" type="text"/>
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-slate-700 dark:text-slate-300 mb-1">Candidate Photo</label>
            <input name="profile_image" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-none file:border-0 file:text-xs file:font-bold file:uppercase file:bg-primary/10 file:text-primary hover:file:bg-primary/20" type="file"/>
        </div>
    </div>
    <div class="space-y-4">
        <div>
            <label class="block text-xs font-bold uppercase text-slate-700 dark:text-slate-300 mb-1">Manifesto</label>
            <textarea name="bio" class="w-full border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 rounded-none focus:ring-primary focus:border-primary text-sm" placeholder="Enter candidate's manifesto and goals..." rows="8"></textarea>
        </div>
        <div class="flex justify-end pt-2">
            <button class="bg-primary text-white px-8 py-3 text-sm font-black uppercase tracking-widest hover:bg-red-700 transition-colors" type="submit">
                Register Candidate
            </button>
        </div>
    </div>
</form>
</div>
</section>
<section class="border-2 border-primary bg-white dark:bg-slate-900 overflow-hidden shadow-sm">
<div class="bg-primary px-6 py-3 flex justify-between items-center">
<h3 class="text-white font-bold uppercase tracking-widest text-sm">Candidates List</h3>
<span class="text-white/80 text-xs font-medium">Showing {{ $candidates->count() }} Entries</span>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-slate-50 dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700">
<th class="px-6 py-4 text-xs font-black uppercase text-slate-600 dark:text-slate-400">Photo</th>
<th class="px-6 py-4 text-xs font-black uppercase text-slate-600 dark:text-slate-400">Name</th>
<th class="px-6 py-4 text-xs font-black uppercase text-slate-600 dark:text-slate-400">Election</th>
<th class="px-6 py-4 text-xs font-black uppercase text-slate-600 dark:text-slate-400">Position</th>
<th class="px-6 py-4 text-xs font-black uppercase text-slate-600 dark:text-slate-400">Gender</th>
<th class="px-6 py-4 text-xs font-black uppercase text-slate-600 dark:text-slate-400">Year</th>
<th class="px-6 py-4 text-xs font-black uppercase text-slate-600 dark:text-slate-400">Course</th>
<th class="px-6 py-4 text-xs font-black uppercase text-slate-600 dark:text-slate-400">Manifesto</th>
<th class="px-6 py-4 text-xs font-black uppercase text-slate-600 dark:text-slate-400 text-right">Actions</th>
</tr>
</thead>
<tbody class="divide-y divide-slate-100 dark:divide-slate-800">
@foreach ($candidates as $candidate)
<tr>
    <td class="px-6 py-4">
        <div class="w-12 h-12 bg-slate-200 dark:bg-slate-700 overflow-hidden">
            @if($candidate->profile_image_path)
                <img class="w-full h-full object-cover" src="{{ asset('storage/' . $candidate->profile_image_path) }}" alt="Photo of {{ $candidate->name }}">
            @else
                <div class="w-full h-full bg-slate-300"></div>
            @endif
        </div>
    </td>
    <td class="px-6 py-4 font-bold text-sm">{{ $candidate->name }}</td>
    <td class="px-6 py-4 text-sm">{{ $candidate->election->title }}</td>
    <td class="px-6 py-4 text-sm">{{ $candidate->position }}</td>
    <td class="px-6 py-4 text-sm">{{ $candidate->gender }}</td>
    <td class="px-6 py-4 text-sm">{{ $candidate->year_of_study }}</td>
    <td class="px-6 py-4 text-sm">{{ $candidate->course_name }}</td>
    <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-400 italic">
        <div class="w-48 truncate">{{ $candidate->bio }}</div>
    </td>
    <td class="px-6 py-4 text-right space-x-4">
        <button class="edit-btn text-xs font-bold uppercase text-primary hover:underline" 
            data-id="{{ $candidate->id }}" 
            data-name="{{ $candidate->name }}" 
            data-election_id="{{ $candidate->election_id }}" 
            data-position="{{ $candidate->position }}" 
            data-gender="{{ $candidate->gender }}" 
            data-year_of_study="{{ $candidate->year_of_study }}" 
            data-course_name="{{ $candidate->course_name }}" 
            data-bio="{{ $candidate->bio }}"
            data-profile_image_path="{{ $candidate->profile_image_path ? asset('storage/' . $candidate->profile_image_path) : '' }}">
            Edit
        </button>
        <form action="{{ route('admin.candidate.destroy', $candidate) }}" method="POST" class="inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-xs font-bold uppercase text-red-800 hover:underline">Delete</button>
        </form>
    </td>
</tr>
@endforeach
</tbody>
</table>
</div>
</section>
</main>

<!-- Modal Overlay -->
<div id="edit-candidate-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-background-dark/80 backdrop-blur-sm hidden">
    <!-- Modal Content -->
    <div class="w-full max-w-4xl bg-white dark:bg-slate-900 rounded-lg shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-200">
        <form id="edit-candidate-form" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <!-- Modal Header -->
            <div class="bg-primary px-6 py-4 flex items-center justify-between">
                <h2 class="text-white text-xl font-bold">Edit Candidate</h2>
                <button id="close-modal-btn" type="button" class="text-white/80 hover:text-white transition-colors">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <!-- Modal Body (Form) -->
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="space-y-4">
                        <label class="block text-xs font-bold uppercase text-slate-700 dark:text-slate-300">Current Photo</label>
                        <div class="aspect-square w-full bg-slate-100 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-700 overflow-hidden relative group">
                            <img id="edit-profile-image-preview" alt="Candidate Current Photo" class="w-full h-full object-cover" src=""/>
                        </div>
                        <div class="mt-4">
                            <label class="block text-xs font-bold uppercase text-slate-700 dark:text-slate-300 mb-1">Update Photo</label>
                            <input name="profile_image" class="w-full text-xs text-slate-500 file:mr-2 file:py-2 file:px-3 file:rounded-none file:border-0 file:text-[10px] file:font-bold file:uppercase file:bg-primary/10 file:text-primary hover:file:bg-primary/20" type="file"/>
                        </div>
                    </div>
                    <div class="md:col-span-2 space-y-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 dark:text-slate-300 mb-1">Candidate Name</label>
                            <input id="edit-name" name="name" class="w-full border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 rounded-none focus:ring-primary focus:border-primary text-sm font-medium" type="text" required/>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 dark:text-slate-300 mb-1">Election</label>
                                <select id="edit-election-id" name="election_id" class="w-full border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 rounded-none focus:ring-primary focus:border-primary text-sm font-medium" required>
                                    @foreach($elections as $election)
                                        <option value="{{ $election->id }}">{{ $election->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 dark:text-slate-300 mb-1">Position</label>
                                <input id="edit-position" name="position" class="w-full border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 rounded-none focus:ring-primary focus:border-primary text-sm font-medium" type="text" required/>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 dark:text-slate-300 mb-1">Gender</label>
                                <select id="edit-gender" name="gender" class="w-full border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 rounded-none focus:ring-primary focus:border-primary text-sm font-medium">
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 dark:text-slate-300 mb-1">Year of Study</label>
                                <input id="edit-year-of-study" name="year_of_study" type="number" class="w-full border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 rounded-none focus:ring-primary focus:border-primary text-sm font-medium" />
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 dark:text-slate-300 mb-1">Course Name</label>
                            <input id="edit-course-name" name="course_name" class="w-full border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 rounded-none focus:ring-primary focus:border-primary text-sm font-medium" type="text" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 dark:text-slate-300 mb-1">Manifesto</label>
                            <textarea id="edit-bio" name="bio" class="w-full border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 rounded-none focus:ring-primary focus:border-primary text-sm" rows="6"></textarea>
                        </div>
                        <div class="flex justify-end gap-3 pt-4">
                            <button id="cancel-modal-btn" class="bg-slate-400 text-white px-6 py-3 text-xs font-bold uppercase tracking-widest hover:bg-slate-500 transition-colors" type="button">
                                Cancel
                            </button>
                            <button class="bg-primary text-white px-6 py-3 text-xs font-bold uppercase tracking-widest hover:bg-red-700 transition-colors shadow-lg" type="submit">
                                Update Candidate
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editModal = document.getElementById('edit-candidate-modal');
        const closeModalBtn = document.getElementById('close-modal-btn');
        const cancelModalBtn = document.getElementById('cancel-modal-btn');
        const editBtns = document.querySelectorAll('.edit-btn');
        const editForm = document.getElementById('edit-candidate-form');

        const nameInput = document.getElementById('edit-name');
        const electionIdInput = document.getElementById('edit-election-id');
        const positionInput = document.getElementById('edit-position');
        const genderInput = document.getElementById('edit-gender');
        const yearOfStudyInput = document.getElementById('edit-year-of-study');
        const courseNameInput = document.getElementById('edit-course-name');
        const bioInput = document.getElementById('edit-bio');
        const profileImagePreview = document.getElementById('edit-profile-image-preview');

        editBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const name = btn.dataset.name;
                const electionId = btn.dataset.election_id;
                const position = btn.dataset.position;
                const gender = btn.dataset.gender;
                const yearOfStudy = btn.dataset.year_of_study;
                const courseName = btn.dataset.course_name;
                const bio = btn.dataset.bio;
                const profileImagePath = btn.dataset.profile_image_path;

                editForm.action = `/admin/candidate/${id}`;

                nameInput.value = name;
                electionIdInput.value = electionId;
                positionInput.value = position;
                genderInput.value = gender;
                yearOfStudyInput.value = yearOfStudy;
                courseNameInput.value = courseName;
                bioInput.value = bio;
                if(profileImagePath) {
                    profileImagePreview.src = profileImagePath;
                    profileImagePreview.style.display = 'block';
                } else {
                    profileImagePreview.style.display = 'none';
                }

                editModal.classList.remove('hidden');
            });
        });

        closeModalBtn.addEventListener('click', () => {
            editModal.classList.add('hidden');
        });

        cancelModalBtn.addEventListener('click', () => {
            editModal.classList.add('hidden');
        });
    });
</script>

</body></html>

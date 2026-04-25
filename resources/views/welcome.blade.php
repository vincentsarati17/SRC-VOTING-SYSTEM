<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>SRC Vote - Minimalist Voting Portal</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style type="text/tailwindcss">
        :root {
            --primary-maroon: #800000;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--primary-maroon);
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
<script src="https://unpkg.com/typed.js@2.0.16/dist/typed.umd.js"></script>
</head>
<body class="text-white min-h-screen flex flex-col">
<header class="w-full bg-white shadow-sm">
<nav class="max-w-7xl mx-auto px-8 py-5 flex justify-end items-center">
<div>
<a class="border-2 border-[var(--primary-maroon)] hover:bg-slate-50 text-[var(--primary-maroon)] px-6 py-2 rounded font-bold text-sm tracking-wider transition-all inline-block" href="/admin/login">
                    ADMIN LOGIN
                </a>
</div>
</nav>
</header>
<main class="flex-grow flex items-center justify-center px-6">
<div class="flex flex-col md:flex-row items-center justify-center gap-12 w-full max-w-7xl mx-auto">
<div class="w-full md:w-1/2 text-center md:text-left space-y-12 py-12">
<div class="space-y-6">
<h1 class="text-4xl lg:text-6xl font-extrabold leading-tight tracking-tight text-white">
                        IUM NKURENKURU SRC VOTING SYSTEM
                    </h1>
<p class="text-xl text-white/80 max-w-xl mx-auto md:mx-0 leading-relaxed min-h-[6em]">
<span id="typed-text">&nbsp;</span>
</p>
</div>
<div>
<a href="/student/login" class="bg-white hover:bg-slate-100 text-[var(--primary-maroon)] px-14 py-5 rounded font-bold text-lg tracking-widest transition-all shadow-xl hover:shadow-2xl transform hover:-translate-y-1 inline-block">
                        STUDENT LOGIN
                    </a>
</div>
</div>
<div class="w-full md:w-1/2 flex justify-center items-center">
    <div class="relative w-8/12 h-[400px]">
        <img src="/images/e-vote.png" alt="E-Voting Illustration" class="slideshow-image absolute inset-0 w-full h-full object-contain rounded-lg transition-opacity duration-1000 ease-in-out opacity-100"/>
        <img src="/images/e-vote-1.png" alt="E-Voting Illustration 2" class="slideshow-image absolute inset-0 w-full h-full object-contain rounded-lg transition-opacity duration-1000 ease-in-out opacity-0"/>
    </div>
</div>
</div>
</main>
<footer class="py-12">
</footer>
<script>
    var typed = new Typed('#typed-text', {
        strings: ['Secure and transparent election participation for all students. Cast your vote in minutes.', 'The future of Student Election Starts Here'],
        typeSpeed: 50,
        backSpeed: 25,
        loop: true
    });

    const slides = document.querySelectorAll('.slideshow-image');
    let currentSlide = 0;
    if (slides.length > 0) {
        setInterval(() => {
            slides[currentSlide].classList.remove('opacity-100');
            slides[currentSlide].classList.add('opacity-0');

            currentSlide = (currentSlide + 1) % slides.length;

            slides[currentSlide].classList.remove('opacity-0');
            slides[currentSlide].classList.add('opacity-100');
        }, 5000);
    }
</script>
</body></html>
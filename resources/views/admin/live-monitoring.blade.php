<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;900&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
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
                        "DEFAULT": "0px",
                        "lg": "0px",
                        "xl": "0px",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
    <title>Live Election Monitoring Dashboard</title>
</head>

<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100">
    <div class="relative flex h-auto min-h-screen w-full flex-col group/design-root overflow-x-hidden">
        <div class="layout-container flex h-full grow flex-col">
            <div class="px-10 lg:px-40 flex flex-1 justify-center py-8">
                <div class="layout-content-container flex flex-col max-w-[1200px] flex-1">
                    <nav class="pb-6">
                        <a class="text-primary text-sm font-semibold hover:underline flex items-center gap-1"
                            href="{{ route('admin.dashboard') }}" style="">
                            <span class="material-symbols-outlined text-sm" style="">home</span>
                            Home
                        </a>
                    </nav>
                    <div
                        class="flex flex-wrap justify-between gap-3 pb-8 border-b border-slate-200 dark:border-slate-800">
                        <div class="flex flex-col gap-1">
                            <h1 class="text-slate-900 dark:text-slate-50 text-3xl font-black uppercase tracking-tight"
                                style="">Live Election Monitoring&nbsp;</h1>
                            <p class="text-slate-600 dark:text-slate-400 text-base" style="">Real-time
                                Student Representative Council (SRC) voting data stream</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="px-3 py-1 bg-primary text-white text-xs font-bold uppercase tracking-widest animate-pulse"
                                style="">Live Feed Active</div>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 pt-8" id="positions-container">
                        @foreach ($positions as $position => $candidates)
                            <div class="border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900"
                                data-position="{{ $position }}">
                                <div class="bg-primary px-4 py-2">
                                    <h3 class="text-white text-sm font-bold uppercase tracking-wider" style="">
                                        Position Monitoring: {{ $position }}</h3>
                                </div>
                                <div class="p-0 overflow-x-auto">
                                    <table class="w-full text-left border-collapse">
                                        <thead>
                                            <tr
                                                class="border-b border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/50">
                                                <th class="px-4 py-3 text-xs font-bold uppercase text-slate-500 dark:text-slate-400"
                                                    style="">Candidate Name</th>
                                                <th class="px-4 py-3 text-xs font-bold uppercase text-slate-500 dark:text-slate-400"
                                                    style="">Votes</th>
                                                <th class="px-4 py-3 text-xs font-bold uppercase text-slate-500 dark:text-slate-400 w-1/2"
                                                    style="">Standings</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                                            @php
                                                $totalVotes = $candidates->sum(function ($candidate) {
                                                    return $candidate->votes->count();
                                                });
                                            @endphp
                                            @foreach ($candidates as $candidate)
                                                <tr data-candidate-id="{{ $candidate->id }}">
                                                    <td class="px-4 py-4 text-sm font-semibold text-slate-900 dark:text-slate-100"
                                                        style="">{{ $candidate->name }}</td>
                                                    <td class="px-4 py-4 text-sm font-bold text-primary votes-count"
                                                        style="">
                                                        {{ $candidate->votes->count() }}</td>
                                                    <td class="px-4 py-4" style="">
                                                        <div class="flex items-center gap-3">
                                                            <div class="flex-1 h-3 bg-slate-100 dark:bg-slate-800">
                                                                @php
                                                                    $percentage = $totalVotes > 0 ? ($candidate->votes->count() / $totalVotes) * 100 : 0;
                                                                @endphp
                                                                <div class="h-full bg-primary progress-bar"
                                                                    style="width: {{ $percentage }}%;"></div>
                                                            </div>
                                                            <span
                                                                class="text-xs font-bold text-slate-700 dark:text-slate-300 percentage"
                                                                style="">{{ number_format($percentage, 1) }}%</span>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        async function fetchPositionData() {
            try {
                const response = await fetch('{{ route('admin.live-monitoring.data') }}');
                const positions = await response.json();

                const positionsContainer = document.getElementById('positions-container');

                for (const position in positions) {
                    const candidates = positions[position];
                    const positionElement = positionsContainer.querySelector(`[data-position="${position}"]`);
                    if (positionElement) {
                        let totalVotes = 0;
                        candidates.forEach(candidate => {
                            totalVotes += candidate.votes.length;
                        });

                        candidates.forEach(candidate => {
                            const candidateElement = positionElement.querySelector(`[data-candidate-id="${candidate.id}"]`);
                            if (candidateElement) {
                                const votesCountElement = candidateElement.querySelector('.votes-count');
                                const progressBarElement = candidateElement.querySelector('.progress-bar');
                                const percentageElement = candidateElement.querySelector('.percentage');

                                votesCountElement.textContent = candidate.votes.length;

                                const percentage = totalVotes > 0 ? (candidate.votes.length / totalVotes) * 100 : 0;
                                progressBarElement.style.width = `${percentage}%`;
                                percentageElement.textContent = `${percentage.toFixed(1)}%`;
                            }
                        });
                    }
                }
            } catch (error) {
                console.error('Error fetching position data:', error);
            }
        }

        setInterval(fetchPositionData, 5000); // Refresh every 5 seconds
    </script>

</body>

</html>

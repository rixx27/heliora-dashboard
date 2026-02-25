<?php
// Heliora Hospital Dashboard
$currentUser = "Krisna";
$currentDate = date('Y-m-d');

// Sample data
$stats = [
    [
        'title' => 'Overall Visitors',
        'value' => '27,021',
        'change' => '+10.2%',
        'changeType' => 'positive',
        'desc' => 'Data obtained for the last 7 days from 5,567 Visitor to 7,270 Visitor',
        'today' => '1,234 Today',
        'progress' => 45,
        'icon' => '📈',
        'bg' => 'teal',
    ],
    [
        'title' => 'Total Patients',
        'value' => '8,270',
        'change' => '+5.12%',
        'changeType' => 'positive',
        'desc' => 'Increase in data by 500 inpatients in the last 7 days',
        'today' => null,
        'progress' => 60,
        'icon' => '🏥',
        'bg' => 'white',
    ],
    [
        'title' => 'Surgery',
        'value' => '270',
        'change' => '+2.12%',
        'changeType' => 'positive',
        'desc' => 'Visitor data obtained for the last 7 days from <span class="text-l font-extrabold tracking-tight text-gray-800">1.04%</span> to  <span class="text-l font-extrabold tracking-tight text-gray-800">2.12%</span>.',
        'today' => null,
        'progress' => 25,
        'icon' => '🔬',
        'bg' => 'white',
    ],
];

// Chart data
$chartData = [
    'Monday'    => ['patient' => 850, 'inpatient' => 350],
    'Tuesday'   => ['patient' => 520, 'inpatient' => 450],
    'Wednesday' => ['patient' => 420, 'inpatient' => 130],
    'Thursday'  => ['patient' => 680, 'inpatient' => 480],
    'Friday'    => ['patient' => 820, 'inpatient' => 350],
    'Saturday'  => ['patient' => 640, 'inpatient' => 410],
    'Sunday'    => ['patient' => 430, 'inpatient' => 380],
];

// Calendar
$month = date('n');
$year = date('Y');
$firstDay = mktime(0, 0, 0, $month, 1, $year);
$daysInMonth = date('t', $firstDay);
$startDow = date('w', $firstDay); // 0=Sun

$navItems = [
    ['icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', 'label' => 'Overview', 'active' => true],
    ['icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'label' => 'Appointment', 'active' => false],
    ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'label' => 'Pacient', 'active' => false],
];

$otherItems = [
    ['icon' => 'M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z', 'label' => 'Doctors'],
    ['icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z', 'label' => 'Employee'],
    ['icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', 'label' => 'Department'],
    ['icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4', 'label' => 'Stock'],
    ['icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z', 'label' => 'Payment'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Heliora Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: #f4f6f9; }

        .sidebar { background: #fff; min-height: 100vh; }

        .stat-card-teal {
            background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%);
            color: #fff;
        }

        .nav-active {
            background: #f0fdf9;
            color: #0d9488;
            font-weight: 700;
            border-right: 3px solid #0d9488;
        }

        .progress-bar {
            height: 6px;
            border-radius: 999px;
            background: rgba(255,255,255,0.25);
            overflow: hidden;
        }
        .progress-bar-white { background: #e2e8f0; }
        .progress-fill-white { background: #0d9488; height: 6px; border-radius: 999px; }
        .progress-fill { background: rgba(255,255,255,0.9); height: 6px; border-radius: 999px; }

        .badge-positive {
            background: rgba(255,255,255,0.25);
            color: #fff;
            border-radius: 999px;
            padding: 2px 10px;
            font-size: 12px;
            font-weight: 700;
        }
        .badge-positive-dark {
            background: #d1fae5;
            color: #065f46;
            border-radius: 999px;
            padding: 2px 10px;
            font-size: 12px;
            font-weight: 700;
        }

        .calendar-day { width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-size: 13px; cursor: pointer; transition: background 0.15s; }
        .calendar-day:hover { background: #f0fdf9; color: #0d9488; }
        .calendar-today { background: #0d9488; color: #fff !important; }
        .calendar-today:hover { background: #0f766e; }

        .chart-card { background: #fff; border-radius: 20px; padding: 28px; box-shadow: 0 1px 3px rgba(0,0,0,0.06); }

        .dot-menu { display: flex; gap: 4px; align-items: center; }
        .dot { width: 6px; height: 6px; border-radius: 50%; background: rgba(0,0,0,0.2); }

        .animate-fade-in { animation: fadeIn 0.5s ease forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }

        .logo-icon { background: linear-gradient(135deg, #0d9488, #2563eb); border-radius: 12px; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; }

        .search-bar { border: 1.5px solid #e2e8f0; border-radius: 999px; padding: 10px 22px; display: flex; align-items: center; gap: 10px; background: #fff; min-width: 360px; }

        /* Sidebar item hover */
        .sidebar-item { transition: all 0.15s; border-radius: 10px 0 0 10px; cursor: pointer; }
        .sidebar-item:hover { background: #f8fafc; }
    </style>
</head>
<body class="flex">

<!-- SIDEBAR -->
<aside class="sidebar w-56 flex-shrink-0 flex flex-col py-8 px-4 shadow-sm border-r border-gray-100" style="position:sticky;top:0;height:100vh;overflow-y:auto;">
    <!-- Logo -->
    <div class="flex items-center gap-3 px-2 mb-10">
        <div class="logo-icon">
            <svg width="24" height="24" fill="none" viewBox="0 0 24 24"><path d="M12 3C7 3 3 7 3 12s4 9 9 9 9-4 9-9-4-9-9-9z" fill="#fff" opacity=".3"/><path d="M9 12l2 2 4-4" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
        <span class="text-xl font-extrabold tracking-tight text-gray-800">Heliora</span>
    </div>

    <!-- Main Menu -->
    <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest px-3 mb-3">Main Menu</p>
    <nav class="flex flex-col gap-1 mb-8">
        <?php foreach ($navItems as $item): ?>
        <div class="sidebar-item flex items-center gap-3 px-3 py-2.5 <?= $item['active'] ? 'nav-active' : 'text-gray-500' ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="<?= $item['icon'] ?>" />
            </svg>
            <span class="text-sm"><?= $item['label'] ?></span>
        </div>
        <?php endforeach; ?>
    </nav>

    <!-- Other Menu -->
    <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest px-3 mb-3">Other Menu</p>
    <nav class="flex flex-col gap-1 mb-8">
        <?php foreach ($otherItems as $item): ?>
        <div class="sidebar-item flex items-center gap-3 px-3 py-2.5 text-gray-500">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="<?= $item['icon'] ?>" />
            </svg>
            <span class="text-sm"><?= $item['label'] ?></span>
        </div>
        <?php endforeach; ?>
    </nav>

    <!-- Help & Setting -->
    <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest px-3 mb-3">Help &amp; Setting</p>
    <nav class="flex flex-col gap-1">
        <div class="sidebar-item flex items-center gap-3 px-3 py-2.5 text-gray-500">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="text-sm">Help &amp; Center</span>
        </div>
        <div class="sidebar-item flex items-center gap-3 px-3 py-2.5 text-gray-500">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <span class="text-sm">Settings</span>
        </div>
        <div class="sidebar-item flex items-center gap-3 px-3 py-2.5 text-gray-500">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <span class="text-sm">Report</span>
        </div>
    </nav>
</aside>

<!-- MAIN CONTENT -->
<main class="flex-1 p-8 overflow-y-auto min-h-screen">

    <!-- Top Bar -->
    <div class="flex items-center justify-between mb-8">
        <div class="search-bar">
            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <span class="text-gray-400 text-sm">Search anything here</span>
        </div>
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 bg-teal-50 rounded-full flex items-center justify-center cursor-pointer">
                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
            </div>
            <img src="https://ui-avatars.com/api/?name=Krisna&background=0d9488&color=fff&size=36" class="w-9 h-9 rounded-full object-cover" alt="avatar"/>
        </div>
    </div>

    <!-- Welcome -->
    <div class="mb-8 animate-fade-in">
        <h1 class="text-3xl font-extrabold text-gray-800">Welcome back, <?= $currentUser ?> 👋</h1>
        <p class="text-gray-400 mt-1 text-sm">there is the latest update for the last 7 days, check now</p>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-3 gap-5 mb-8">
        <?php foreach ($stats as $i => $stat): ?>
        <div class="rounded-2xl p-6 shadow-sm animate-fade-in <?= $stat['bg'] === 'teal' ? 'stat-card-teal' : 'bg-white' ?>" style="animation-delay: <?= $i * 0.1 ?>s">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <span class="text-lg"><?= $stat['icon'] ?></span>
                    <span class="font-semibold text-sm <?= $stat['bg'] === 'teal' ? 'text-teal-100' : 'text-gray-500' ?>"><?= $stat['title'] ?></span>
                </div>
                <div class="dot-menu">
                    <div class="dot <?= $stat['bg'] === 'teal' ? '!bg-teal-200' : '' ?>"></div>
                    <div class="dot <?= $stat['bg'] === 'teal' ? '!bg-teal-200' : '' ?>"></div>
                    <div class="dot <?= $stat['bg'] === 'teal' ? '!bg-teal-200' : '' ?>"></div>
                </div>
            </div>

            <div class="flex items-end gap-3 mb-3">
                <span class="text-4xl font-extrabold <?= $stat['bg'] === 'teal' ? 'text-white' : 'text-gray-800' ?>"><?= $stat['value'] ?></span>
                <span class="<?= $stat['bg'] === 'teal' ? 'badge-positive' : 'badge-positive-dark' ?> mb-1"><?= $stat['change'] ?></span>
            </div>

            <p class="text-xs <?= $stat['bg'] === 'teal' ? 'text-teal-100' : 'text-gray-400' ?> mb-4"><?= $stat['desc'] ?></p>

            <div class="<?= $stat['bg'] === 'teal' ? 'progress-bar' : 'progress-bar-white' ?>">
                <div class="<?= $stat['bg'] === 'teal' ? 'progress-fill' : 'progress-fill-white' ?>" style="width: <?= $stat['progress'] ?>%"></div>
            </div>

            <?php if ($stat['today']): ?>
            <p class="text-xs text-teal-100 mt-2 text-right font-medium"><?= $stat['today'] ?></p>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Bottom Row: Chart + Calendar -->
    <div class="grid grid-cols-3 gap-5">

        <!-- Chart -->
        <div class="col-span-2 chart-card animate-fade-in" style="animation-delay:0.3s">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <span class="font-bold text-gray-700">Patient Statistics</span>
                </div>
                <div class="flex items-center gap-5 text-sm">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-sm" style="background:#0d9488"></div>
                        <span class="text-gray-500">Patient</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-sm" style="background:#d4ff00"></div>
                        <span class="text-gray-500">Inpatient</span>
                    </div>
                </div>
            </div>
            <canvas id="patientChart" height="200"></canvas>
        </div>

        <!-- Calendar -->
        <div class="bg-white rounded-2xl p-6 shadow-sm animate-fade-in" style="animation-delay:0.35s">
            <div class="flex items-center gap-2 mb-4">
                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span class="font-bold text-gray-700">Calendar</span>
            </div>

            <!-- Month nav -->
            <div class="flex items-center justify-between mb-5">
                <button class="w-7 h-7 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <span class="font-semibold text-sm text-gray-700"><?= date('F Y', $firstDay) ?></span>
                <button class="w-7 h-7 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>

            <!-- Day headers -->
            <div class="grid grid-cols-7 gap-1 mb-2">
                <?php foreach (['S','M','T','W','T','F','S'] as $d): ?>
                <div class="text-center text-xs font-semibold text-gray-400"><?= $d ?></div>
                <?php endforeach; ?>
            </div>

            <!-- Calendar grid -->
            <div class="grid grid-cols-7 gap-1">
                <?php
                // Fill blank days before month start
                for ($i = 0; $i < $startDow; $i++):
                    // Previous month tail
                    $prevMonthDays = date('t', mktime(0,0,0,$month-1,1,$year));
                    $prevDay = $prevMonthDays - ($startDow - 1 - $i);
                ?>
                <div class="calendar-day text-gray-300"><?= $prevDay ?></div>
                <?php endfor; ?>

                <?php for ($day = 1; $day <= $daysInMonth; $day++):
                    $isToday = ($day == date('j') && $month == date('n') && $year == date('Y'));
                ?>
                <div class="calendar-day <?= $isToday ? 'calendar-today' : 'text-gray-700' ?>"><?= $day ?></div>
                <?php endfor; ?>

                <?php
                $totalCells = $startDow + $daysInMonth;
                $remaining = (7 - ($totalCells % 7)) % 7;
                for ($i = 1; $i <= $remaining; $i++): ?>
                <div class="calendar-day text-gray-300"><?= $i ?></div>
                <?php endfor; ?>
            </div>
        </div>
    </div>
</main>

<script>
const ctx = document.getElementById('patientChart').getContext('2d');

const labels = <?= json_encode(array_keys($chartData)) ?>;
const patientData = <?= json_encode(array_column($chartData, 'patient')) ?>;
const inpatientData = <?= json_encode(array_column($chartData, 'inpatient')) ?>;

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [
            {
                label: 'Patient',
                data: patientData,
                backgroundColor: '#0d9488',
                borderRadius: 6,
                borderSkipped: false,
                barPercentage: 0.38,
                categoryPercentage: 0.75,
            },
            {
                label: 'Inpatient',
                data: inpatientData,
                backgroundColor: '#d4ff00',
                borderRadius: 6,
                borderSkipped: false,
                barPercentage: 0.38,
                categoryPercentage: 0.75,
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#1e293b',
                padding: 10,
                cornerRadius: 8,
            }
        },
        scales: {
            x: {
                grid: { display: false },
                border: { display: false },
                ticks: { color: '#94a3b8', font: { family: 'Plus Jakarta Sans', size: 12 } }
            },
            y: {
                grid: { color: '#f1f5f9' },
                border: { display: false },
                ticks: { color: '#94a3b8', font: { family: 'Plus Jakarta Sans', size: 12 }, stepSize: 200 },
                min: 0,
                max: 1000,
            }
        }
    }
});
</script>
</body>
</html>
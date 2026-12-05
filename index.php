<?php
require_once 'db_connect.php';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cyber Finance - Pro Max</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Google Fonts: Alexandria -->
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Alexandria', 'sans-serif'] },
                    colors: {
                        background: '#000000',
                        surface: '#09090b', // zinc-950
                        surfaceHover: '#18181b', // zinc-900
                        borderMain: '#27272a', // zinc-800
                        borderLight: '#3f3f46', // zinc-700
                        primary: '#3b82f6', // blue-500
                        primaryGlow: 'rgba(59, 130, 246, 0.5)',
                        success: '#10b981', // emerald-500
                        danger: '#ef4444', // red-500
                        warning: '#f59e0b', // amber-500
                    },
                    boxShadow: {
                        'glow-primary': '0 0 20px -5px rgba(59, 130, 246, 0.4)',
                        'glow-success': '0 0 20px -5px rgba(16, 185, 129, 0.4)',
                        'glow-danger': '0 0 20px -5px rgba(239, 68, 68, 0.4)',
                        'inner-light': 'inset 0 1px 0 0 rgba(255, 255, 255, 0.05)'
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Alexandria', sans-serif;
            background-color: #000000;
            color: #ededed;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        /* Pro Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #27272a; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #3f3f46; }

        /* Card styles - Linear/Vercel vibe */
        .pro-card {
            background-color: #09090b;
            border: 1px solid #27272a;
            border-radius: 16px;
            box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.02), 0 4px 6px -1px rgba(0, 0, 0, 0.5);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .pro-card:hover {
            border-color: #3f3f46;
        }

        /* Inputs */
        .pro-input {
            background-color: #09090b;
            border: 1px solid #27272a;
            color: #f4f4f5;
            transition: all 0.2s;
            box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.2);
        }
        .pro-input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2), inset 0 2px 4px 0 rgba(0, 0, 0, 0.2);
        }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(180deg, #3b82f6 0%, #2563eb 100%);
            border: 1px solid #1d4ed8;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2), 0 1px 2px rgba(0,0,0,0.4);
            color: white;
            transition: all 0.2s;
        }
        .btn-primary:hover {
            filter: brightness(1.1);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2), 0 0 15px rgba(59,130,246,0.4);
        }
        .btn-primary:active {
            transform: translateY(1px);
            box-shadow: none;
        }

        /* Ambient subtle background glow */
        .bg-glow {
            position: fixed;
            top: -20%;
            left: 50%;
            transform: translateX(-50%);
            width: 800px;
            height: 400px;
            background: radial-gradient(ellipse at top, rgba(59, 130, 246, 0.15), transparent 70%);
            pointer-events: none;
            z-index: -1;
        }
    </style>
</head>
<body class="min-h-screen pb-16 relative selection:bg-primary/30">

    <div class="bg-glow"></div>

    <!-- Header Navigation -->
    <header class="sticky top-0 z-50 bg-background/80 backdrop-blur-xl border-b border-borderMain px-6 py-4 mb-10 shadow-sm">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-primary/10 border border-primary/20 flex items-center justify-center text-primary shadow-glow-primary">
                    <i class="fa-solid fa-infinity text-xl"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold tracking-tight text-white">سايبر فاينانس</h1>
                    <p class="text-[11px] font-medium text-zinc-400 uppercase tracking-widest mt-0.5">Financial Operating System</p>
                </div>
            </div>
            
            <div class="flex items-center gap-3">
                <div id="dbStatusBadge" class="flex items-center gap-2 bg-surface border border-borderMain px-3 py-1.5 rounded-full text-xs font-semibold text-zinc-400 transition-all">
                    <span class="w-2 h-2 rounded-full bg-zinc-600 animate-pulse" id="dbStatusDot"></span>
                    <span id="dbStatusText">Connecting...</span>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left Column: Metrics & Forms -->
        <div class="lg:col-span-8 space-y-8">
            
            <!-- Pro Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <!-- Income -->
                <div class="pro-card p-6 flex flex-col justify-between h-36 group">
                    <div class="flex justify-between items-start">
                        <span class="text-zinc-400 text-xs font-semibold uppercase tracking-wider">إجمالي الوارد</span>
                        <div class="w-7 h-7 rounded-full bg-success/10 flex items-center justify-center text-success border border-success/20 group-hover:scale-110 transition-transform"><i class="fa-solid fa-arrow-trend-up text-xs"></i></div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold text-white tracking-tight" id="totalIncomeVal">0.00</div>
                        <div class="text-[10px] text-zinc-500 mt-1 period-label font-medium">الشهر الحالي</div>
                    </div>
                </div>

                <!-- Expenses -->
                <div class="pro-card p-6 flex flex-col justify-between h-36 group">
                    <div class="flex justify-between items-start">
                        <span class="text-zinc-400 text-xs font-semibold uppercase tracking-wider">إجمالي المنصرف</span>
                        <div class="w-7 h-7 rounded-full bg-danger/10 flex items-center justify-center text-danger border border-danger/20 group-hover:scale-110 transition-transform"><i class="fa-solid fa-arrow-trend-down text-xs"></i></div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold text-white tracking-tight" id="totalExpensesVal">0.00</div>
                        <div class="text-[10px] text-zinc-500 mt-1 period-label font-medium">الشهر الحالي</div>
                    </div>
                </div>

                <!-- Net Cash -->
                <div class="pro-card p-6 flex flex-col justify-between h-36 group border-primary/30 relative overflow-hidden">
                    <div class="absolute inset-0 bg-primary/5"></div>
                    <div class="flex justify-between items-start relative z-10">
                        <span class="text-primary text-xs font-semibold uppercase tracking-wider">صافي الخزينة</span>
                        <div class="w-7 h-7 rounded-full bg-primary/20 flex items-center justify-center text-primary border border-primary/30 group-hover:scale-110 transition-transform shadow-glow-primary"><i class="fa-solid fa-vault text-xs"></i></div>
                    </div>
                    <div class="relative z-10">
                        <div class="text-3xl font-bold text-white tracking-tight" id="netCashVal">0.00</div>
                        <div class="text-[10px] text-primary/60 mt-1 font-medium">السيولة المتاحة فعلياً</div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Transaction Form -->
                <div class="pro-card p-6 flex flex-col">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-8 h-8 rounded-lg bg-zinc-800 border border-zinc-700 flex items-center justify-center text-zinc-300"><i class="fa-solid fa-bolt text-sm"></i></div>
                        <h2 class="text-base font-bold text-white tracking-wide">تسجيل حركة مالية</h2>
                    </div>
                    
                    <div class="space-y-5 flex-grow">
                        <!-- Type Switcher -->
                        <div class="flex bg-surface p-1 rounded-xl border border-borderMain">
                            <button onclick="setTxType('income')" id="typeIncomeBtn" class="flex-1 py-2 rounded-lg bg-borderMain text-white font-semibold text-xs shadow-sm transition-all">وارد</button>
                            <button onclick="setTxType('expense')" id="typeExpenseBtn" class="flex-1 py-2 rounded-lg text-zinc-400 hover:text-zinc-200 font-semibold text-xs transition-all">منصرف</button>
                        </div>

                        <!-- Amount -->
                        <div>
                            <label class="block text-[11px] text-zinc-400 mb-1.5 font-semibold uppercase tracking-wider">المبلغ (ج.م)</label>
                            <div class="relative">
                                <span class="absolute right-4 top-1/2 -translate-y-1/2 text-zinc-500 font-medium text-sm">EGP</span>
                                <input type="number" id="txAmount" placeholder="0.00" class="pro-input w-full rounded-xl pr-14 pl-4 py-3 text-lg font-bold">
                            </div>
                        </div>

                        <!-- Note -->
                        <div>
                            <label class="block text-[11px] text-zinc-400 mb-1.5 font-semibold uppercase tracking-wider">البيان / الملاحظات</label>
                            <input type="text" id="txNote" placeholder="جهاز 1, صيانة..." class="pro-input w-full rounded-xl px-4 py-2.5 text-sm font-medium">
                        </div>

                        <!-- Date -->
                        <div>
                            <label class="block text-[11px] text-zinc-400 mb-1.5 font-semibold uppercase tracking-wider">التاريخ والوقت</label>
                            <input type="datetime-local" id="txDate" class="pro-input w-full rounded-xl px-4 py-2.5 text-sm font-medium [color-scheme:dark]">
                        </div>
                    </div>

                    <button onclick="addTransaction()" class="mt-6 w-full btn-primary py-3 rounded-xl font-bold text-sm tracking-wide flex items-center justify-center gap-2">
                        تسجيل العملية <i class="fa-solid fa-arrow-left text-xs"></i>
                    </button>
                </div>

                <!-- Financial Chart -->
                <div class="pro-card p-6 flex flex-col">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-8 h-8 rounded-lg bg-zinc-800 border border-zinc-700 flex items-center justify-center text-zinc-300"><i class="fa-solid fa-chart-line text-sm"></i></div>
                        <h2 class="text-base font-bold text-white tracking-wide">التحليل المالي</h2>
                    </div>
                    
                    <div class="relative flex-grow flex items-center justify-center min-h-[200px]">
                        <canvas id="cashflowChart"></canvas>
                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                            <span class="text-[10px] text-zinc-500 font-semibold uppercase tracking-widest">هامش الربح</span>
                            <span class="text-2xl font-bold text-white" id="profitRate">0%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Transactions History -->
        <div class="lg:col-span-4 space-y-6">
            <div class="pro-card p-6 h-[calc(100vh-160px)] min-h-[600px] flex flex-col">
                <div class="flex items-center justify-between mb-5">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-zinc-800 border border-zinc-700 flex items-center justify-center text-zinc-300"><i class="fa-solid fa-rectangle-list text-sm"></i></div>
                        <h2 class="text-base font-bold text-white tracking-wide">سجل الحركات</h2>
                    </div>
                    <span class="text-xs bg-zinc-800 border border-zinc-700 text-zinc-300 px-2.5 py-1 rounded-md font-medium" id="listCount">0</span>
                </div>

                <!-- Filters -->
                <div class="space-y-3 mb-5">
                    <select id="monthFilter" onchange="applyMonthFilter()" class="pro-input w-full rounded-xl px-4 py-2.5 text-xs font-semibold appearance-none [color-scheme:dark]">
                        <option value="all">كل الأشهر</option>
                    </select>

                    <div class="relative">
                        <i class="fa-solid fa-search absolute right-3 top-1/2 -translate-y-1/2 text-zinc-500 text-xs"></i>
                        <input type="text" id="searchTerm" onkeyup="filterTransactions()" placeholder="بحث سريع..." class="pro-input w-full rounded-xl pr-9 pl-4 py-2.5 text-xs font-medium placeholder:text-zinc-600">
                    </div>

                    <div class="flex bg-surface p-1 rounded-lg border border-borderMain">
                        <button onclick="setFilter('all')" id="filterAll" class="flex-1 py-1.5 rounded-md bg-borderMain text-white font-semibold text-[11px] transition-all">الكل</button>
                        <button onclick="setFilter('income')" id="filterIncome" class="flex-1 py-1.5 rounded-md text-zinc-400 hover:text-zinc-200 font-semibold text-[11px] transition-all">الوارد</button>
                        <button onclick="setFilter('expense')" id="filterExpense" class="flex-1 py-1.5 rounded-md text-zinc-400 hover:text-zinc-200 font-semibold text-[11px] transition-all">المنصرف</button>
                    </div>
                </div>

                <!-- List -->
                <div class="flex-grow overflow-y-auto pr-1 space-y-2 relative" id="transactionsList"></div>

                <!-- Footer Actions -->
                <div class="pt-4 mt-4 border-t border-borderMain grid grid-cols-2 gap-2">
                    <button onclick="closeMonthConfirm()" id="closeMonthBtn" class="col-span-2 bg-zinc-900 hover:bg-zinc-800 border border-zinc-800 text-zinc-300 text-[11px] font-bold py-2.5 rounded-lg transition-all flex items-center justify-center gap-2">
                        <i class="fa-solid fa-lock text-warning"></i> قفل الشهر الحالي
                    </button>
                    <button onclick="document.getElementById('csvFileInput').click()" class="bg-zinc-900 hover:bg-zinc-800 border border-zinc-800 text-zinc-300 text-[11px] font-bold py-2.5 rounded-lg transition-all flex items-center justify-center gap-2">
                        <i class="fa-solid fa-file-import text-success"></i> استيراد
                    </button>
                    <button onclick="exportToCSV()" class="bg-zinc-900 hover:bg-zinc-800 border border-zinc-800 text-zinc-300 text-[11px] font-bold py-2.5 rounded-lg transition-all flex items-center justify-center gap-2">
                        <i class="fa-solid fa-file-export text-primary"></i> تصدير
                    </button>
                    <button onclick="resetDataConfirm()" class="col-span-2 bg-danger/10 hover:bg-danger/20 border border-danger/20 text-danger text-[11px] font-bold py-2.5 rounded-lg transition-all flex items-center justify-center gap-2">
                        <i class="fa-solid fa-trash-can"></i> مسح البيانات نهائياً
                    </button>
                    <input type="file" id="csvFileInput" accept=".csv" class="hidden" onchange="importCSV(this)">
                </div>
            </div>
        </div>
    </main>

    <!-- Cafeteria Section -->
    <section class="max-w-7xl mx-auto px-6 mt-16 mb-16">
        <div class="flex items-center gap-4 mb-8">
            <div class="w-12 h-12 rounded-xl bg-warning/10 border border-warning/20 flex items-center justify-center text-warning shadow-glow-warning">
                <i class="fa-solid fa-mug-hot text-xl"></i>
            </div>
            <div>
                <h2 class="text-xl font-bold tracking-tight text-white">إدارة الكافتيريا</h2>
                <p class="text-[11px] font-medium text-zinc-400 uppercase tracking-widest mt-0.5">Inventory & Sales System</p>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
            <div class="pro-card p-5 relative overflow-hidden flex flex-col justify-center h-28 border-success/20">
                <div class="absolute inset-0 bg-success/5 pointer-events-none"></div>
                <div class="text-zinc-400 text-[10px] font-semibold uppercase tracking-wider mb-1 relative z-10">إيرادات الكافتيريا (كاش)</div>
                <div class="text-2xl font-bold text-success relative z-10" id="cafeteriaIncomeVal">0.00</div>
                <i class="fa-solid fa-money-bill-wave absolute left-4 bottom-4 text-4xl text-success/5"></i>
            </div>
            <div class="pro-card p-5 relative overflow-hidden flex flex-col justify-center h-28 border-danger/20">
                <div class="absolute inset-0 bg-danger/5 pointer-events-none"></div>
                <div class="text-zinc-400 text-[10px] font-semibold uppercase tracking-wider mb-1 relative z-10">مسحوبات العمال</div>
                <div class="text-2xl font-bold text-danger relative z-10" id="cafeteriaWorkersVal">0.00</div>
                <i class="fa-solid fa-users absolute left-4 bottom-4 text-4xl text-danger/5"></i>
            </div>
            <div class="pro-card p-5 relative overflow-hidden flex flex-col justify-center h-28 border-warning/20">
                <div class="absolute inset-0 bg-warning/5 pointer-events-none"></div>
                <div class="text-zinc-400 text-[10px] font-semibold uppercase tracking-wider mb-1 relative z-10">قيمة المخزون المتبقي</div>
                <div class="text-2xl font-bold text-warning relative z-10" id="cafeteriaStockVal">0.00</div>
                <i class="fa-solid fa-boxes-stacked absolute left-4 bottom-4 text-4xl text-warning/5"></i>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Add Product -->
            <div class="pro-card p-6">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-7 h-7 rounded-md bg-zinc-800 border border-zinc-700 flex items-center justify-center text-zinc-300"><i class="fa-solid fa-box-open text-xs"></i></div>
                    <h3 class="text-sm font-bold text-white tracking-wide">إضافة منتج جديد</h3>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
                    <div class="sm:col-span-1">
                        <label class="block text-[10px] text-zinc-400 mb-1.5 font-semibold uppercase">اسم المنتج</label>
                        <input type="text" id="prodName" class="pro-input w-full rounded-lg px-3 py-2.5 text-xs font-medium">
                    </div>
                    <div>
                        <label class="block text-[10px] text-zinc-400 mb-1.5 font-semibold uppercase">السعر (ج.م)</label>
                        <input type="number" id="prodPrice" class="pro-input w-full rounded-lg px-3 py-2.5 text-xs font-medium">
                    </div>
                    <div>
                        <label class="block text-[10px] text-zinc-400 mb-1.5 font-semibold uppercase">الكمية</label>
                        <input type="number" id="prodStock" class="pro-input w-full rounded-lg px-3 py-2.5 text-xs font-medium">
                    </div>
                </div>
                <button onclick="addCafeteriaProduct()" class="w-full bg-zinc-100 hover:bg-white text-black font-bold py-2.5 rounded-lg text-xs transition-colors flex items-center justify-center gap-2">
                    <i class="fa-solid fa-plus text-[10px]"></i> إضافة للمخزون
                </button>
            </div>

            <!-- Sell -->
            <div class="pro-card p-6">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-7 h-7 rounded-md bg-zinc-800 border border-zinc-700 flex items-center justify-center text-zinc-300"><i class="fa-solid fa-cart-shopping text-xs"></i></div>
                    <h3 class="text-sm font-bold text-white tracking-wide">تسجيل حركة كافتيريا</h3>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-[10px] text-zinc-400 mb-1.5 font-semibold uppercase">المنتج</label>
                        <select id="sellProdId" class="pro-input w-full rounded-lg px-3 py-2.5 text-xs font-medium [color-scheme:dark]"></select>
                    </div>
                    <div>
                        <label class="block text-[10px] text-zinc-400 mb-1.5 font-semibold uppercase">العدد</label>
                        <input type="number" id="sellProdQty" value="1" min="1" class="pro-input w-full rounded-lg px-3 py-2.5 text-xs font-medium">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
                    <div>
                        <label class="block text-[10px] text-zinc-400 mb-1.5 font-semibold uppercase">النوع</label>
                        <select id="sellProdType" onchange="toggleWorkerInput()" class="pro-input w-full rounded-lg px-3 py-2.5 text-xs font-medium [color-scheme:dark]">
                            <option value="sale">بيع نقدي</option>
                            <option value="worker">سحب عامل</option>
                        </select>
                    </div>
                    <div id="workerNameGroup" class="hidden">
                        <label class="block text-[10px] text-zinc-400 mb-1.5 font-semibold uppercase">اسم العامل</label>
                        <input type="text" id="sellProdWorker" class="pro-input w-full rounded-lg px-3 py-2.5 text-xs font-medium">
                    </div>
                </div>
                <button onclick="sellCafeteriaProduct()" class="w-full btn-primary py-2.5 rounded-lg font-bold text-xs flex items-center justify-center gap-2">
                    تأكيد العملية
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Inventory -->
            <div class="pro-card p-6 h-[400px] flex flex-col">
                <div class="flex items-center gap-3 mb-4 border-b border-borderMain pb-4">
                    <div class="w-7 h-7 rounded-md bg-zinc-800 border border-zinc-700 flex items-center justify-center text-zinc-300"><i class="fa-solid fa-layer-group text-xs"></i></div>
                    <h3 class="text-sm font-bold text-white tracking-wide">المخزون المتوفر</h3>
                </div>
                <div class="flex-grow overflow-y-auto pr-1 space-y-2" id="cafeteriaInventoryList"></div>
            </div>
            <!-- Sales -->
            <div class="pro-card p-6 h-[400px] flex flex-col">
                <div class="flex items-center gap-3 mb-4 border-b border-borderMain pb-4">
                    <div class="w-7 h-7 rounded-md bg-zinc-800 border border-zinc-700 flex items-center justify-center text-zinc-300"><i class="fa-solid fa-clock-rotate-left text-xs"></i></div>
                    <h3 class="text-sm font-bold text-white tracking-wide">سجل الحركات</h3>
                </div>
                <div class="flex-grow overflow-y-auto pr-1 space-y-2" id="cafeteriaSalesList"></div>
            </div>
        </div>
    </section>

    <!-- Closed Months Archive -->
    <section class="max-w-7xl mx-auto px-6 mt-8 mb-16">
        <div class="pro-card p-6">
            <div class="flex items-center justify-between mb-6 border-b border-borderMain pb-4">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-zinc-800 border border-zinc-700 flex items-center justify-center text-zinc-300"><i class="fa-solid fa-box-archive text-sm"></i></div>
                    <h2 class="text-base font-bold text-white tracking-wide">أرشيف الأشهر المقفولة</h2>
                </div>
            </div>
            <div id="closedMonthsList" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4"></div>
        </div>
    </section>

    <!-- Premium Modal -->
    <div id="customModal" class="hidden fixed inset-0 z-[100] flex items-center justify-center px-4">
        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm transition-opacity duration-300 opacity-0" id="modalOverlay"></div>
        <div id="modalContent" class="pro-card p-8 max-w-sm w-full relative z-10 transform scale-95 transition-all duration-300 opacity-0 shadow-2xl">
            <div class="text-center">
                <div id="modalIconContainer" class="mx-auto w-14 h-14 rounded-full flex items-center justify-center mb-5 border border-zinc-800 bg-zinc-900/50">
                    <i id="modalIcon" class="text-2xl"></i>
                </div>
                <h3 id="modalTitle" class="text-lg font-bold text-white mb-2 tracking-wide"></h3>
                <p id="modalMessage" class="text-xs font-medium text-zinc-400 leading-relaxed mb-6 whitespace-pre-line"></p>
                <div class="flex gap-3 justify-center">
                    <button id="modalConfirmBtn" class="hidden btn-primary text-xs px-5 py-2.5 rounded-lg w-full font-bold tracking-wide"></button>
                    <button id="modalCloseBtn" onclick="closeModal()" class="bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 text-white font-bold text-xs px-5 py-2.5 rounded-lg transition-colors w-full tracking-wide">إغلاق</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Utilities
        function escapeHTML(str) {
            return (str || '').toString().replace(/[&<>'"]/g, 
                tag => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;' }[tag])
            );
        }

        // State variables
        let currentType = 'income', currentFilter = 'all', currentMonth = 'current';
        let chartInstance = null, transactions = [];
        const ARABIC_MONTHS = ['يناير','فبراير','مارس','أبريل','مايو','يونيو','يوليو','أغسطس','سبتمبر','أكتوبر','نوفمبر','ديسمبر'];

        window.onload = async function() {
            const now = new Date();
            now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
            document.getElementById('txDate').value = now.toISOString().slice(0, 16);

            try {
                const response = await fetch('api.php?action=get');
                if (!response.ok) throw new Error();
                transactions = await response.json();
                setDbStatus(true, transactions.length);
                buildMonthFilter(); updateUI(); loadCafeteriaData(); loadClosedMonths();
            } catch (err) { setDbStatus(false); }
        };

        function setDbStatus(connected, count) {
            const dot = document.getElementById('dbStatusDot'), text = document.getElementById('dbStatusText');
            if (connected) {
                dot.className = 'w-2 h-2 rounded-full bg-success shadow-glow-success';
                text.textContent = `Online · ${count}`;
                text.className = 'text-success uppercase tracking-wider font-bold';
            } else {
                dot.className = 'w-2 h-2 rounded-full bg-danger shadow-glow-danger animate-pulse';
                text.textContent = 'Offline';
                text.className = 'text-danger uppercase tracking-wider font-bold';
            }
        }

        function setTxType(type) {
            currentType = type;
            const iBtn = document.getElementById('typeIncomeBtn'), eBtn = document.getElementById('typeExpenseBtn');
            const active = "flex-1 py-2 rounded-lg bg-borderMain text-white font-semibold text-xs shadow-sm transition-all";
            const inactive = "flex-1 py-2 rounded-lg text-zinc-400 hover:text-zinc-200 font-semibold text-xs transition-all";
            if (type === 'income') { iBtn.className = active; eBtn.className = inactive; }
            else { eBtn.className = active; iBtn.className = inactive; }
        }

        function setFilter(filter) {
            currentFilter = filter;
            const a = document.getElementById('filterAll'), i = document.getElementById('filterIncome'), e = document.getElementById('filterExpense');
            const active = "flex-1 py-1.5 rounded-md bg-borderMain text-white font-semibold text-[11px] transition-all";
            const inactive = "flex-1 py-1.5 rounded-md text-zinc-400 hover:text-zinc-200 font-semibold text-[11px] transition-all";
            a.className = inactive; i.className = inactive; e.className = inactive;
            if (filter === 'all') a.className = active;
            if (filter === 'income') i.className = active;
            if (filter === 'expense') e.className = active;
            filterTransactions();
        }

        async function addTransaction() {
            const amt = parseFloat(document.getElementById('txAmount').value);
            const note = document.getElementById('txNote').value.trim() || (currentType==='income'?'إيراد':'مصروف');
            const date = document.getElementById('txDate').value;
            if (isNaN(amt) || amt <= 0) return showModal("تنبيه", "مبلغ غير صحيح", "warning");

            const newTx = { id: Date.now().toString(), amount: amt, type: currentType, note, date };
            try {
                const res = await fetch('api.php?action=add', { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify(newTx) });
                if (!(await res.json()).success) throw new Error();
                transactions.unshift(newTx); setDbStatus(true, transactions.length); updateUI();
                document.getElementById('txAmount').value = ''; document.getElementById('txNote').value = ''; showToast("تم التسجيل", "success");
            } catch(e) { showModal("خطأ", "تعذر الحفظ", "error"); }
        }

        async function deleteTransaction(id) {
            try {
                const res = await fetch(`api.php?action=delete&id=${encodeURIComponent(id)}`);
                if (!(await res.json()).success) throw new Error();
                transactions = transactions.filter(tx => tx.id !== id); setDbStatus(true, transactions.length); updateUI(); showToast("تم الحذف", "success");
            } catch(e) { showModal("خطأ", "تعذر الحذف", "error"); }
        }

        function getFilteredByMonth() {
            if (currentMonth === 'all') return transactions;
            return transactions.filter(tx => {
                const d = new Date(tx.date); if(isNaN(d)) return false;
                return `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}` === currentMonth;
            });
        }

        function updateUI() {
            const mTxs = getFilteredByMonth();
            let inc=0, exp=0;
            mTxs.forEach(tx => { if(tx.type==='income') inc+=tx.amount; else exp+=tx.amount; });
            const net = inc - exp;
            const now = new Date(), currKey = `${now.getFullYear()}-${String(now.getMonth()+1).padStart(2,'0')}`;
            let lbl = currentMonth === 'all' ? 'كافة الأرباح' : `${ARABIC_MONTHS[parseInt(currentMonth.split('-')[1])-1]} ${currentMonth.split('-')[0]}`;
            document.querySelectorAll('.period-label').forEach(e => e.innerText = lbl);

            document.getElementById('totalIncomeVal').innerText = inc.toLocaleString('ar-EG', {minimumFractionDigits: 2});
            document.getElementById('totalExpensesVal').innerText = exp.toLocaleString('ar-EG', {minimumFractionDigits: 2});
            document.getElementById('netCashVal').innerText = net.toLocaleString('ar-EG', {minimumFractionDigits: 2});
            document.getElementById('profitRate').innerText = inc > 0 ? `${Math.round((net/inc)*100)}%` : '0%';
            document.getElementById('listCount').innerText = mTxs.length;
            renderChart(inc, exp); filterTransactions();
        }

        function filterTransactions() {
            const term = document.getElementById('searchTerm').value.toLowerCase();
            const list = document.getElementById('transactionsList'); list.innerHTML = '';
            const filtered = getFilteredByMonth().filter(tx => {
                const ms = tx.note.toLowerCase().includes(term) || tx.amount.toString().includes(term);
                const mf = currentFilter === 'all' || tx.type === currentFilter;
                return ms && mf;
            });

            if(!filtered.length) return list.innerHTML = `<div class="text-center py-10 text-zinc-600 text-xs font-semibold"><i class="fa-solid fa-ghost text-2xl mb-2 opacity-50 block"></i>لا يوجد سجلات</div>`;

            filtered.forEach(tx => {
                const d = new Date(tx.date), isI = tx.type === 'income';
                const fd = isNaN(d.getTime()) ? 'غير محدد' : d.toLocaleDateString('ar-EG',{month:'short',day:'numeric'})+' '+d.toLocaleTimeString('ar-EG',{hour:'2-digit',minute:'2-digit'});
                const en = escapeHTML(tx.note);
                list.innerHTML += `
                    <div class="group flex justify-between items-center p-3 rounded-xl bg-surfaceHover/50 border border-transparent hover:border-borderMain transition-all">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center border ${isI ? 'bg-success/5 text-success border-success/10' : 'bg-danger/5 text-danger border-danger/10'}">
                                <i class="fa-solid ${isI ? 'fa-arrow-down' : 'fa-arrow-up'} text-[10px]"></i>
                            </div>
                            <div>
                                <div class="text-xs font-bold text-zinc-200">${en}</div>
                                <div class="text-[9px] font-medium text-zinc-500">${fd}</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-xs font-bold ${isI ? 'text-success' : 'text-danger'}">${isI?'+':'-'}${tx.amount.toLocaleString()}</span>
                            <button onclick="deleteTransaction('${tx.id}')" class="text-zinc-600 hover:text-danger opacity-0 group-hover:opacity-100 transition-all px-2"><i class="fa-regular fa-trash-can text-sm"></i></button>
                        </div>
                    </div>`;
            });
        }

        function renderChart(inc, exp) {
            const ctx = document.getElementById('cashflowChart').getContext('2d');
            if (chartInstance) chartInstance.destroy();
            if (inc===0 && exp===0) {
                chartInstance = new Chart(ctx, { type: 'doughnut', data: { datasets: [{ data: [1], backgroundColor: ['#27272a'], borderWidth: 0 }] }, options: { responsive: true, maintainAspectRatio: false, cutout: '80%', plugins:{legend:{display:false}, tooltip:{enabled:false}} } });
                return;
            }
            chartInstance = new Chart(ctx, {
                type: 'doughnut',
                data: { labels: ['الوارد', 'المنصرف'], datasets: [{ data: [inc, exp], backgroundColor: ['#10b981', '#ef4444'], borderWidth: 2, borderColor: '#09090b', hoverOffset: 2 }] },
                options: { responsive: true, maintainAspectRatio: false, cutout: '78%', plugins: { legend: { display:false }, tooltip: { backgroundColor: '#18181b', titleColor: '#fff', bodyColor: '#fff', padding: 10, cornerRadius: 8, borderColor: '#27272a', borderWidth: 1 } } }
            });
        }

        function exportToCSV() {
            if(!transactions.length) return showModal("تنبيه", "لا بيانات للتصدير", "warning");
            let csv = "\uFEFFالمعرف,المبلغ,النوع,الملاحظات,التاريخ\n";
            transactions.forEach(tx => {
                const t = tx.type==='income'?'وارد':'مصروف';
                let n = tx.note.replace(/"/g, '""'); if(n.includes(',')) n = `"${n}"`;
                csv += `${tx.id},${tx.amount},${t},${n},${tx.date}\n`;
            });
            const l = document.createElement("a"); l.href = URL.createObjectURL(new Blob([csv],{type:'text/csv;charset=utf-8;'})); l.download = `CyberFinance_${new Date().toISOString().slice(0,10)}.csv`; l.click();
        }
        async function importCSV(inp) {
            if(!inp.files[0]) return;
            const fd = new FormData(); fd.append('csv_file', inp.files[0]); inp.value=''; showToast('جاري الاستيراد...');
            try {
                const r = await fetch('import.php',{method:'POST',body:fd}), j = await r.json();
                if(j.inserted>0) { const f = await fetch('api.php?action=get'); transactions = await f.json(); setDbStatus(true, transactions.length); updateUI(); }
                showModal("استيراد", `مضاف: ${j.inserted} | متخطي: ${j.skipped}`, "info");
            } catch(e) {}
        }
        function resetDataConfirm() { showModal("تأكيد المسح", "سيتم حذف كل شيء نهائياً", "warning", async () => { const r = await fetch('api.php?action=clear'); transactions=[]; updateUI(); closeModal(); showToast("تم المسح","success"); }); }

        // Modal
        function showModal(title, msg, type="info", onConfirm=null) {
            const m=document.getElementById('customModal'), o=document.getElementById('modalOverlay'), c=document.getElementById('modalContent');
            const icon=document.getElementById('modalIcon'), iCont=document.getElementById('modalIconContainer'), btn=document.getElementById('modalConfirmBtn');
            document.getElementById('modalTitle').innerText = title; document.getElementById('modalMessage').innerText = msg;
            btn.classList.add('hidden'); iCont.className = "mx-auto w-12 h-12 rounded-full flex items-center justify-center mb-4 border bg-surface";
            if(type==='error'){ iCont.classList.add('border-danger/30','text-danger','shadow-glow-danger'); icon.className="fa-solid fa-xmark text-xl"; }
            else if(type==='warning'){ iCont.classList.add('border-warning/30','text-warning','shadow-glow-warning'); icon.className="fa-solid fa-exclamation text-xl"; btn.classList.remove('hidden'); btn.innerText="تأكيد"; btn.onclick=onConfirm; }
            else{ iCont.classList.add('border-primary/30','text-primary','shadow-glow-primary'); icon.className="fa-solid fa-info text-xl"; }
            m.classList.remove('hidden');
            setTimeout(()=>{ o.classList.remove('opacity-0'); c.classList.remove('opacity-0','scale-95'); }, 10);
        }
        function closeModal() {
            const m=document.getElementById('customModal'), o=document.getElementById('modalOverlay'), c=document.getElementById('modalContent');
            o.classList.add('opacity-0'); c.classList.add('opacity-0','scale-95'); setTimeout(()=>m.classList.add('hidden'), 300);
        }
        function showToast(msg, type="info") {
            const t = document.createElement('div');
            t.className = "fixed bottom-6 right-6 bg-surface border border-borderLight text-white text-xs font-bold px-4 py-3 rounded-lg shadow-2xl z-[200] transition-all transform translate-y-4 opacity-0 flex items-center gap-3";
            const color = type==='success'?'text-success':type==='error'?'text-danger':'text-primary';
            t.innerHTML = `<i class="fa-solid fa-circle-check ${color}"></i> ${msg}`;
            document.body.appendChild(t);
            setTimeout(()=>t.classList.remove('translate-y-4','opacity-0'), 10);
            setTimeout(()=>{ t.classList.add('translate-y-4','opacity-0'); setTimeout(()=>t.remove(),300); }, 2500);
        }

        // Cafeteria
        let cafProducts=[], cafSales=[];
        async function loadCafeteriaData() {
            try { const r=await fetch('api.php?action=get_cafeteria'), d=await r.json(); if(d.success){cafProducts=d.products; cafSales=d.sales; updateCafeteriaUI();} }catch(e){}
        }
        function toggleWorkerInput() { document.getElementById('workerNameGroup').classList.toggle('hidden', document.getElementById('sellProdType').value!=='worker'); }
        async function addCafeteriaProduct() {
            const name=document.getElementById('prodName').value.trim(), price=parseFloat(document.getElementById('prodPrice').value), stock=parseInt(document.getElementById('prodStock').value);
            if(!name||isNaN(price)||isNaN(stock)||price<=0||stock<0) return showModal("خطأ", "بيانات غير صالحة", "error");
            const r=await fetch('api.php?action=add_product',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({name,price,stock})}), d=await r.json();
            if(d.success) { showToast("تمت الإضافة", "success"); document.getElementById('prodName').value=''; document.getElementById('prodPrice').value=''; document.getElementById('prodStock').value=''; loadCafeteriaData(); } else showModal("خطأ", d.message, "error");
        }
        async function sellCafeteriaProduct() {
            const product_id=parseInt(document.getElementById('sellProdId').value), quantity=parseInt(document.getElementById('sellProdQty').value), type=document.getElementById('sellProdType').value, worker_name=document.getElementById('sellProdWorker').value.trim();
            if(isNaN(product_id)||isNaN(quantity)||quantity<=0) return; if(type==='worker'&&!worker_name) return;
            const r=await fetch('api.php?action=sell_product',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({product_id,quantity,type,worker_name})}), d=await r.json();
            if(d.success) { showToast("تم البيع", "success"); document.getElementById('sellProdWorker').value=''; loadCafeteriaData(); } else showModal("خطأ", d.message, "error");
        }
        function updateCafeteriaUI() {
            let inc=0, wrk=0, stk=0; cafProducts.forEach(p=>stk+=p.price*p.stock); cafSales.forEach(s=>{ if(s.type==='sale') inc+=s.total_price; else if(s.type==='worker') wrk+=s.total_price; });
            document.getElementById('cafeteriaIncomeVal').innerText = inc.toLocaleString('ar-EG',{minimumFractionDigits:2}); document.getElementById('cafeteriaStockVal').innerText = stk.toLocaleString('ar-EG',{minimumFractionDigits:2}); document.getElementById('cafeteriaWorkersVal').innerText = wrk.toLocaleString('ar-EG',{minimumFractionDigits:2});
            const sel=document.getElementById('sellProdId'); sel.innerHTML='<option value="">- اختر -</option>'; cafProducts.forEach(p=>sel.innerHTML+=`<option value="${p.id}">${escapeHTML(p.name)} (${p.price}ج)</option>`);
            const iList=document.getElementById('cafeteriaInventoryList'); iList.innerHTML=''; cafProducts.forEach(p=>iList.innerHTML+=`<div class="flex justify-between items-center p-3 rounded-xl bg-surfaceHover border border-borderMain"><div class="text-xs font-bold">${escapeHTML(p.name)} <span class="text-[10px] font-medium text-zinc-500">${p.price}ج</span></div><div class="text-xs font-black ${p.stock>5?'text-zinc-300':'text-warning'}">${p.stock}</div></div>`);
            const sList=document.getElementById('cafeteriaSalesList'); sList.innerHTML=''; cafSales.forEach(s=>{ const isW=s.type==='worker'; sList.innerHTML+=`<div class="flex justify-between items-center p-3 rounded-xl border ${isW?'bg-danger/5 border-danger/10':'bg-success/5 border-success/10'}"><div><div class="text-xs font-bold text-zinc-200">${escapeHTML(s.product_name)} <span class="text-zinc-500 font-medium">x${s.quantity}</span></div><div class="text-[9px] text-zinc-500 mt-0.5">${s.date} ${isW?'('+escapeHTML(s.worker_name)+')':''}</div></div><div class="text-xs font-bold ${isW?'text-danger':'text-success'}">${s.total_price}</div></div>`; });
        }

        // Closed Months
        let closedMonths=[];
        async function loadClosedMonths() {
            const r=await fetch('api.php?action=get_closed_months'), d=await r.json();
            if(d.success){ closedMonths=d.closed_months.map(m=>m.month_key); renderClosedMonths(d.closed_months); buildMonthFilter(); }
        }
        function renderClosedMonths(lst) {
            const c=document.getElementById('closedMonthsList'); c.innerHTML='';
            if(!lst.length) return c.innerHTML=`<div class="col-span-full text-center text-xs text-zinc-600 py-6">لا توجد أشهر</div>`;
            lst.forEach(m=>{
                const [y,mo]=m.month_key.split('-'); const lbl=`${ARABIC_MONTHS[parseInt(mo)-1]} ${y}`;
                c.innerHTML+=`<div class="p-5 rounded-xl bg-surfaceHover border border-borderMain relative overflow-hidden"><div class="flex justify-between items-center mb-3 text-xs"><span class="font-bold text-white">${lbl}</span><button onclick="reopenMonth('${m.month_key}')" class="text-zinc-500 hover:text-white transition-colors"><i class="fa-solid fa-unlock"></i></button></div><div class="space-y-1 text-[10px] font-medium"><div class="flex justify-between"><span class="text-zinc-500">الوارد</span><span class="text-success">${m.total_income}</span></div><div class="flex justify-between"><span class="text-zinc-500">المنصرف</span><span class="text-danger">${m.total_expenses}</span></div><div class="flex justify-between border-t border-borderMain pt-1 mt-1"><span class="text-zinc-400">الصافي</span><span class="${m.net_cash>=0?'text-primary':'text-danger'} font-bold">${m.net_cash}</span></div></div></div>`;
            });
        }
        function applyMonthFilter() { currentMonth=document.getElementById('monthFilter').value; updateUI(); }
        function buildMonthFilter() {
            const currKey=`${new Date().getFullYear()}-${String(new Date().getMonth()+1).padStart(2,'0')}`;
            const m={}; closedMonths.forEach(k=>{const[y,mo]=k.split('-');m[k]=`${ARABIC_MONTHS[parseInt(mo)-1]} ${y}`;});
            transactions.forEach(t=>{const d=new Date(t.date);if(!isNaN(d))m[`${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}`]=`${ARABIC_MONTHS[d.getMonth()]} ${d.getFullYear()}`;});
            const sel=document.getElementById('monthFilter'); const p=sel.value; sel.innerHTML='<option value="all">الكل</option>';
            Object.keys(m).sort().reverse().forEach(k=>sel.innerHTML+=`<option value="${k}">${closedMonths.includes(k)?'🔒 ':k===currKey?'🟢 ':'📅 '}${m[k]}</option>`);
            sel.value=Object.keys(m).includes(p)?p:Object.keys(m).includes(currKey)?currKey:'all'; currentMonth=sel.value;
            document.getElementById('closeMonthBtn').style.display=closedMonths.includes(currKey)?'none':'flex';
        }
        function closeMonthConfirm() { showModal("قفل الشهر", "متأكد؟", "warning", async()=>{ const r=await fetch('api.php?action=close_month',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({month_key:`${new Date().getFullYear()}-${String(new Date().getMonth()+1).padStart(2,'0')}`})}), d=await r.json(); closeModal(); if(d.success){showToast("تم القفل","success");loadClosedMonths();}else showModal("خطأ",d.message,"error"); }); }
        async function reopenMonth(k) { showModal("إعادة فتح", "متأكد؟", "warning", async()=>{ const r=await fetch(`api.php?action=reopen_month&month_key=${k}`), d=await r.json(); closeModal(); if(d.success){showToast("تم الفتح","success");loadClosedMonths();}else showModal("خطأ",d.message,"error"); }); }
    </script>
</body>
</html>

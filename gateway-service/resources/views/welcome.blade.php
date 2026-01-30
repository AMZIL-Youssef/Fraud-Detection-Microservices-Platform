<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cloud Native Chaos Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen font-mono">

    <!-- Top Bar -->
    <nav class="border-b border-slate-700 bg-slate-800/50 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center animate-pulse">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <span class="font-bold text-xl tracking-tight">System Control Plane</span>
                </div>
                <div class="flex items-center gap-4">
                    <div id="global-status" class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                        System Operational
                    </div>
                    <button onclick="refreshHealth()" class="text-slate-400 hover:text-white transition-colors p-2 rounded-full hover:bg-slate-700">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

        <!-- Chaos Control Center -->
        <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Fraud Service Card -->
            <div class="bg-slate-800 rounded-xl border border-slate-700 p-4 relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                    <svg class="w-24 h-24 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="font-bold text-lg text-white">Fraud Service</h3>
                        <p class="text-xs text-slate-400 mt-1">Python/FastAPI • Port 5000</p>
                    </div>
                    <div id="status-fraud" class="w-3 h-3 rounded-full bg-emerald-500 shadow-[0_0_10px_rgba(16,185,129,0.5)]"></div>
                </div>
                <div class="flex items-center justify-between bg-slate-900/50 rounded-lg p-2 border border-slate-700/50">
                    <span class="text-xs font-semibold text-slate-400">Availability</span>
                    <button onclick="toggleChaos('fraud-service')" id="btn-fraud" class="px-3 py-1 rounded bg-emerald-600 hover:bg-emerald-500 text-xs text-white transition-colors">
                        Online
                    </button>
                </div>
            </div>

            <!-- Decision Service Card -->
            <div class="bg-slate-800 rounded-xl border border-slate-700 p-4 relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                    <svg class="w-24 h-24 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2" />
                    </svg>
                </div>
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="font-bold text-lg text-white">Decision Service</h3>
                        <p class="text-xs text-slate-400 mt-1">Python/FastAPI • Port 6000</p>
                    </div>
                    <div id="status-decision" class="w-3 h-3 rounded-full bg-emerald-500 shadow-[0_0_10px_rgba(16,185,129,0.5)]"></div>
                </div>
                <div class="flex items-center justify-between bg-slate-900/50 rounded-lg p-2 border border-slate-700/50">
                    <span class="text-xs font-semibold text-slate-400">Availability</span>
                    <button onclick="toggleChaos('decision-service')" id="btn-decision" class="px-3 py-1 rounded bg-emerald-600 hover:bg-emerald-500 text-xs text-white transition-colors">
                        Online
                    </button>
                </div>
            </div>

            <!-- Logging Service Card -->
            <div class="bg-slate-800 rounded-xl border border-slate-700 p-4 relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                    <svg class="w-24 h-24 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="font-bold text-lg text-white">Logging Service</h3>
                        <p class="text-xs text-slate-400 mt-1">Python/FastAPI • Port 7000</p>
                    </div>
                    <div id="status-logging" class="w-3 h-3 rounded-full bg-emerald-500 shadow-[0_0_10px_rgba(16,185,129,0.5)]"></div>
                </div>
                <div class="flex items-center justify-between bg-slate-900/50 rounded-lg p-2 border border-slate-700/50">
                    <span class="text-xs font-semibold text-slate-400">Availability</span>
                    <button onclick="toggleChaos('logging-service')" id="btn-logging" class="px-3 py-1 rounded bg-emerald-600 hover:bg-emerald-500 text-xs text-white transition-colors">
                        Online
                    </button>
                </div>
            </div>

            <!-- Notification Service Card -->
            <div class="bg-slate-800 rounded-xl border border-slate-700 p-4 relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                    <svg class="w-24 h-24 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                </div>
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="font-bold text-lg text-white">Notification Service</h3>
                        <p class="text-xs text-slate-400 mt-1">Python/FastAPI • Port 9000</p>
                    </div>
                    <div id="status-notification" class="w-3 h-3 rounded-full bg-emerald-500 shadow-[0_0_10px_rgba(16,185,129,0.5)]"></div>
                </div>
                <div class="flex items-center justify-between bg-slate-900/50 rounded-lg p-2 border border-slate-700/50">
                    <span class="text-xs font-semibold text-slate-400">Availability</span>
                    <button onclick="toggleChaos('notification-service')" id="btn-notification" class="px-3 py-1 rounded bg-emerald-600 hover:bg-emerald-500 text-xs text-white transition-colors">
                        Online
                    </button>
                </div>
            </div>
        </section>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
            
            <!-- Main Interaction Panel -->
            <div class="xl:col-span-2 space-y-8">
                <!-- Global Transaction Tester -->
                <div class="bg-slate-800 rounded-xl border border-slate-700 p-6 shadow-xl">
                    <h2 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
                        <span class="text-blue-500 bg-blue-500/10 p-1.5 rounded-lg text-lg">🚀</span>
                        Full Transaction Simulation
                    </h2>
                    
                    <form id="transaction-form" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div class="space-y-2">
                            <label class="text-xs text-slate-400 uppercase font-semibold  tracking-wider">Merchant Name</label>
                            <input type="text" name="merchant" value="Amazon" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all">
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs text-slate-400 uppercase font-semibold tracking-wider">Amount ($)</label>
                            <input type="number" name="amount" value="5000" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all">
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs text-slate-400 uppercase font-semibold tracking-wider">Time (Hour 0-23)</label>
                            <input type="number" name="hour" value="14" min="0" max="23" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all">
                        </div>
                        <div class="md:col-span-3">
                            <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-500 hover:to-blue-400 text-white font-bold py-3 px-6 rounded-lg transition-all shadow-[0_0_20px_rgba(37,99,235,0.3)] active:scale-[0.99] flex justify-center items-center gap-2">
                                <span>Process Transaction</span>
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </button>
                        </div>
                    </form>

                    <!-- Transaction Console -->
                    <div class="bg-slate-900 rounded-lg border border-slate-700 p-4 max-h-[400px] overflow-y-auto font-mono text-sm relative">
                        <div class="absolute top-2 right-2 flex gap-2">
                            <span class="w-3 h-3 rounded-full bg-red-500/50"></span>
                            <span class="w-3 h-3 rounded-full bg-yellow-500/50"></span>
                            <span class="w-3 h-3 rounded-full bg-green-500/50"></span>
                        </div>
                        <pre id="transaction-output" class="text-slate-300 whitespace-pre-wrap">System Ready...</pre>
                    </div>
                </div>

                <!-- Individual Service Testers -->
                <div class="bg-slate-800 rounded-xl border border-slate-700 p-6">
                    <h2 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
                        <span class="text-purple-500 bg-purple-500/10 p-1.5 rounded-lg text-lg">🧪</span>
                        Individual Component Testing
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Analyze Fraud Only -->
                        <div class="space-y-4 p-4 rounded-lg bg-slate-900/50 border border-slate-700/50">
                            <h3 class="font-semibold text-blue-400">1. Analyze Only (Fraud Service)</h3>
                            <div class="flex gap-2">
                                <input id="test-fraud-amt" type="number" placeholder="Amount" value="6000" class="flex-1 bg-slate-800 border border-slate-700 rounded px-3 py-1 text-sm text-white">
                                <button onclick="testFraud()" class="px-4 py-1 bg-slate-700 hover:bg-slate-600 rounded text-sm text-white transition-colors">Test</button>
                            </div>
                            <pre id="out-fraud" class="text-xs text-slate-400 min-h-[40px]">Waiting...</pre>
                        </div>

                        <!-- Decision Only -->
                        <div class="space-y-4 p-4 rounded-lg bg-slate-900/50 border border-slate-700/50">
                            <h3 class="font-semibold text-purple-400">2. Decide Only (Decision Service)</h3>
                            <div class="flex gap-2">
                                <input id="test-dec-score" type="number" placeholder="Fraud Score (0-1)" value="0.9" step="0.1" class="flex-1 bg-slate-800 border border-slate-700 rounded px-3 py-1 text-sm text-white">
                                <button onclick="testDecision()" class="px-4 py-1 bg-slate-700 hover:bg-slate-600 rounded text-sm text-white transition-colors">Test</button>
                            </div>
                            <pre id="out-decision" class="text-xs text-slate-400 min-h-[40px]">Waiting...</pre>
                        </div>

                        <!-- Notification Only -->
                        <div class="space-y-4 p-4 rounded-lg bg-slate-900/50 border border-slate-700/50">
                            <h3 class="font-semibold text-pink-400">3. Notify Only (Notification Service)</h3>
                            <div class="flex gap-2">
                                <input id="test-notif-merchant" type="text" placeholder="Merchant" value="TestStore" class="flex-1 bg-slate-800 border border-slate-700 rounded px-3 py-1 text-sm text-white">
                                <button onclick="testNotification()" class="px-4 py-1 bg-slate-700 hover:bg-slate-600 rounded text-sm text-white transition-colors">Test</button>
                            </div>
                            <pre id="out-notification" class="text-xs text-slate-400 min-h-[40px]">Waiting...</pre>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar: Logs & Health -->
            <div class="space-y-8">
                <div class="bg-slate-800 rounded-xl border border-slate-700 p-6 flex flex-col h-full">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-white">System Logs</h2>
                        <button onclick="fetchLogs()" class="text-xs bg-slate-700 hover:bg-slate-600 px-2 py-1 rounded text-slate-300">Refresh</button>
                    </div>
                    <div id="logs-list" class="flex-1 overflow-y-auto space-y-3 pr-2 custom-scrollbar max-h-[600px] text-xs font-mono">
                        <div class="text-slate-500 text-center py-4">No logs fetched yet...</div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // --- Chaos & Status Logic ---
        
        const chaosServices = ['fraud-service', 'decision-service', 'logging-service', 'notification-service'];

        async function refreshHealth() {
            try {
                // Get real health
                const healthRes = await axios.get('/api/health'); // Assuming an aggregated health endpoint
                // Actually, let's just use the Chaos status to reflect the UI state
                const chaosRes = await axios.get('/api/chaos/status');
                const status = chaosRes.data;

                chaosServices.forEach(svc => {
                    const statusStr = status[svc]; // "UP" or "DOWN"
                    const isDown = statusStr === 'DOWN';
                    
                    const svcPrefix = svc.split('-')[0];
                    const btnEl = document.getElementById(`btn-${svcPrefix}`);
                    const indicator = document.getElementById(`status-${svcPrefix}`);
                    
                    if (isDown) {
                        btnEl.textContent = "OFFLINE";
                        btnEl.classList.remove('bg-emerald-600', 'hover:bg-emerald-500');
                        btnEl.classList.add('bg-red-600', 'hover:bg-red-500');
                        
                        indicator.classList.remove('bg-emerald-500', 'shadow-[0_0_10px_rgba(16,185,129,0.5)]');
                        indicator.classList.add('bg-red-500', 'shadow-[0_0_10px_rgba(239,68,68,0.5)]');
                    } else {
                        btnEl.textContent = "ONLINE";
                        btnEl.classList.remove('bg-red-600', 'hover:bg-red-500');
                        btnEl.classList.add('bg-emerald-600', 'hover:bg-emerald-500');
                        
                        indicator.classList.remove('bg-red-500', 'shadow-[0_0_10px_rgba(239,68,68,0.5)]');
                        indicator.classList.add('bg-emerald-500', 'shadow-[0_0_10px_rgba(16,185,129,0.5)]');
                    }
                });

            } catch (e) {
                console.error("Failed to sync chaos status", e);
            }
        }

        async function toggleChaos(serviceName) {
            try {
                await axios.post('/api/chaos/toggle', { service: serviceName });
                await refreshHealth();
            } catch (e) {
                alert("Error toggling service");
            }
        }

        // --- Transaction Logic ---

        document.getElementById('transaction-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const output = document.getElementById('transaction-output');
            output.innerHTML = '<span class="animate-pulse text-blue-400">Processing transaction request...</span>';
            
            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData.entries());

            try {
                const res = await axios.post('/api/process-transaction', data);
                output.innerHTML = JSON.stringify(res.data, null, 2);
                
                // Refresh logs automatically after success
                setTimeout(fetchLogs, 1000);
            } catch (err) {
                output.innerHTML = `<span class="text-red-400 font-bold">ERROR: ${err.response?.data?.message || err.message}</span>\n`;
                if(err.response?.data) {
                     output.innerHTML += JSON.stringify(err.response.data, null, 2);
                }
            }
        });

        // --- Individual Tests ---

        async function testFraud() {
            const amt = document.getElementById('test-fraud-amt').value;
            const output = document.getElementById('out-fraud');
            output.innerText = "Analyzing...";
            try {
                const res = await axios.post('/api/test/fraud', { amount: amt, hour: 12 });
                output.innerText = JSON.stringify(res.data, null, 2);
            } catch (e) {
                output.innerText = "Error: " + (e.response?.data?.error || e.message);
            }
        }

        async function testDecision() {
            const score = document.getElementById('test-dec-score').value;
            const output = document.getElementById('out-decision');
            output.innerText = "Deciding...";
            try {
                const res = await axios.post('/api/test/decision', { fraud_score: score, amount: 5000 });
                output.innerText = JSON.stringify(res.data, null, 2);
            } catch (e) {
                output.innerText = "Error: " + (e.response?.data?.error || e.message);
            }
        }

        async function testNotification() {
            const merchant = document.getElementById('test-notif-merchant').value;
            const output = document.getElementById('out-notification');
            output.innerText = "Notifying...";
            try {
                const res = await axios.post('/api/test/notification', { decision: "BLOCK", merchant: merchant });
                output.innerText = JSON.stringify(res.data, null, 2);
            } catch (e) {
                output.innerText = "Error: " + (e.response?.data?.error || e.message);
            }
        }

        async function fetchLogs() {
            const el = document.getElementById('logs-list');
            try {
                const res = await axios.get('/api/test/logs');
                console.log("Logs:", res.data);
                // The Python service returns a direct list of logs
                const logs = Array.isArray(res.data) ? res.data : [];
                
                if(logs.length > 0) {
                    el.innerHTML = logs.map(log => {
                        // Python model keys: log.risk_score, log.decision, log.merchant, log.timestamp
                        const decision = log.decision || 'UNKNOWN';
                        const isHighRisk = decision === 'BLOCK' || (log.risk_score > 0.8);
                        const colorClass = isHighRisk ? 'text-red-400 border-red-900/30 bg-red-900/10' : 'text-slate-300 border-slate-700 bg-slate-800';
                        
                        return `
                        <div class="p-3 rounded border ${colorClass} text-xs">
                            <div class="flex justify-between opacity-50 mb-1">
                                <span>#${log.id}</span>
                                <span>${log.timestamp || 'Just now'}</span>
                            </div>
                            <div class="font-bold flex justify-between">
                                <span>${log.merchant} ($${log.amount})</span>
                                <span>Score: ${log.risk_score}</span>
                            </div>
                            <div class="mt-1 opacity-75">Decision: ${decision}</div>
                        </div>`;
                    }).reverse().join('');
                } else {
                    el.innerHTML = '<div class="text-slate-500 text-center py-4">No logs found</div>';
                }
            } catch (e) {
                console.error(e);
                el.innerHTML = '<div class="text-red-500 text-center py-4">Failed to fetch logs</div>';
            }
        }

        // Init
        refreshHealth();
        fetchLogs();
    </script>
</body>
</html>
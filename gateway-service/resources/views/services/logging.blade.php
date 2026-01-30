@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Service Status & Control -->
    <div class="lg:col-span-1 space-y-6">
        <div class="bg-slate-800 rounded-xl border border-slate-700 p-6">
            <div class="flex items-center gap-4 mb-6">
                <div class="p-3 bg-orange-500/10 rounded-lg">
                    <svg class="w-8 h-8 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-white">Logging Service</h1>
                    <div class="flex items-center gap-2 mt-1">
                        <div id="status-indicator" class="w-2.5 h-2.5 rounded-full bg-slate-500"></div>
                        <span id="status-text" class="text-sm text-slate-400">Checking status...</span>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div class="p-4 bg-slate-900/50 rounded-lg border border-slate-700/50">
                    <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">Availability</h3>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-300">Service Status</span>
                        <button onclick="toggleChaos()" id="btn-toggle" class="px-4 py-2 rounded bg-slate-700 text-sm font-medium transition-colors hover:bg-slate-600">
                            Loading...
                        </button>
                    </div>
                    <p class="text-xs text-slate-500 mt-2">
                        Toggle to simulate service failure (Chaos Engineering).
                    </p>
                </div>

                <div class="p-4 bg-slate-900/50 rounded-lg border border-slate-700/50">
                    <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Technical Details</h3>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li class="flex justify-between"><span>Port:</span> <span class="text-white">7000</span></li>
                        <li class="flex justify-between"><span>Language:</span> <span class="text-white">Python 3.9</span></li>
                        <li class="flex justify-between"><span>Framework:</span> <span class="text-white">FastAPI</span></li>
                        <li class="flex justify-between"><span>Database:</span> <span class="text-white">SQLite (SQLAlchemy)</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Interactive Testing & Data -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-slate-800 rounded-xl border border-slate-700 p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-white">Transaction Logs</h2>
                <button onclick="fetchLogs()" class="text-sm bg-orange-600 hover:bg-orange-500 text-white px-3 py-1.5 rounded transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Refresh Data
                </button>
            </div>
            
            <p class="text-slate-400 mb-6">
                All processed transactions are stored here. This view fetches directly from the Logging Service database.
            </p>

            <!-- Output Table Style -->
            <div class="overflow-x-auto rounded-lg border border-slate-700">
                <table class="w-full text-left text-sm text-slate-400">
                    <thead class="bg-slate-900 text-slate-200 uppercase font-semibold">
                        <tr>
                            <th class="px-4 py-3">ID</th>
                            <th class="px-4 py-3">Timestamp</th>
                            <th class="px-4 py-3">Merchant</th>
                            <th class="px-4 py-3 text-right">Amount</th>
                            <th class="px-4 py-3 text-right">Score</th>
                            <th class="px-4 py-3 text-center">Decision</th>
                        </tr>
                    </thead>
                    <tbody id="logs-table-body" class="divide-y divide-slate-700 bg-slate-800/50">
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">Loading logs...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const SERVICE_NAME = 'logging-service';

    async function checkStatus() {
        try {
            const res = await axios.get('/api/chaos/status');
            const status = res.data[SERVICE_NAME];
            const isDown = status === 'DOWN';

            const indicator = document.getElementById('status-indicator');
            const text = document.getElementById('status-text');
            const btn = document.getElementById('btn-toggle');

            if (isDown) {
                indicator.className = "w-2.5 h-2.5 rounded-full bg-red-500 shadow-[0_0_8px_rgba(239,68,68,0.6)]";
                text.innerText = "Offline (Chaos Active)";
                text.className = "text-sm text-red-400 font-medium";
                
                btn.innerText = "Turn ON";
                btn.className = "px-4 py-2 rounded bg-emerald-600 hover:bg-emerald-500 text-sm font-medium text-white transition-colors";
            } else {
                indicator.className = "w-2.5 h-2.5 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.6)]";
                text.innerText = "Operational";
                text.className = "text-sm text-emerald-400 font-medium";

                btn.innerText = "Turn OFF";
                btn.className = "px-4 py-2 rounded bg-red-600 hover:bg-red-500 text-sm font-medium text-white transition-colors";
            }
        } catch (e) {
            console.error(e);
        }
    }

    async function toggleChaos() {
        try {
            await axios.post('/api/chaos/toggle', { service: SERVICE_NAME });
            await checkStatus();
        } catch (e) {
            alert('Failed to toggle service status.');
        }
    }

    async function fetchLogs() {
        const tbody = document.getElementById('logs-table-body');
        
        try {
            const res = await axios.get('/api/test/logs');
            const logs = Array.isArray(res.data) ? res.data : [];
            
            if(logs.length > 0) {
                tbody.innerHTML = logs.reverse().map(log => {
                    const decision = log.decision || 'UNKNOWN';
                    // Style
                    const isBlock = decision === 'BLOCK' || (log.risk_score > 0.8);
                    const decisionClass = isBlock 
                        ? 'bg-red-500/20 text-red-400 border border-red-500/30' 
                        : 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30';

                    return `
                        <tr class="hover:bg-slate-700/50 transition-colors">
                            <td class="px-4 py-3 font-mono text-slate-500">#${log.id}</td>
                            <td class="px-4 py-3">${log.timestamp ? new Date(log.timestamp).toLocaleTimeString() : 'N/A'}</td>
                            <td class="px-4 py-3 text-white font-medium">${log.merchant}</td>
                            <td class="px-4 py-3 text-right font-mono">$${log.amount}</td>
                            <td class="px-4 py-3 text-right font-mono">${log.risk_score}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-1 rounded-full text-xs font-bold ${decisionClass}">${decision}</span>
                            </td>
                        </tr>
                    `;
                }).join('');
            } else {
                tbody.innerHTML = '<tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No logs found in database.</td></tr>';
            }
        } catch (e) {
            tbody.innerHTML = '<tr><td colspan="6" class="px-4 py-8 text-center text-red-500">Failed to connect to Logging Service.</td></tr>';
        }
    }

    // Init
    checkStatus();
    fetchLogs();
    setInterval(checkStatus, 5000);
</script>
@endpush

@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Service Status & Control -->
    <div class="lg:col-span-1 space-y-6">
        <div class="bg-slate-800 rounded-xl border border-slate-700 p-6">
            <div class="flex items-center gap-4 mb-6">
                <div class="p-3 bg-purple-500/10 rounded-lg">
                    <svg class="w-8 h-8 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-white">Decision Service</h1>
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
                        <li class="flex justify-between"><span>Port:</span> <span class="text-white">6000</span></li>
                        <li class="flex justify-between"><span>Language:</span> <span class="text-white">Python 3.9</span></li>
                        <li class="flex justify-between"><span>Framework:</span> <span class="text-white">FastAPI</span></li>
                        <li class="flex justify-between"><span>Logic:</span> <span class="text-white">Rule Engine</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Interactive Testing -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-slate-800 rounded-xl border border-slate-700 p-6">
            <h2 class="text-xl font-bold text-white mb-4">Component Testing</h2>
            <p class="text-slate-400 mb-6">
                Evaluate the decision logic based on the risk score provided by the Fraud Service.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Risk Score (-1 to 1)</label>
                    <input id="test-score" type="number" value="-0.5" step="0.1" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-2 text-white focus:ring-2 focus:ring-purple-500 outline-none">
                    <p class="text-xs text-slate-500 mt-1">Negative usually means anomaly.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Transaction Amount ($)</label>
                    <input id="test-amount" type="number" value="5000" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-2 text-white focus:ring-2 focus:ring-purple-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Hour (0-23)</label>
                    <input id="test-hour" type="number" value="12" min="0" max="23" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-2 text-white focus:ring-2 focus:ring-purple-500 outline-none">
                    <p class="text-xs text-slate-500 mt-1">Hour of the transaction (0-5 is suspicious).</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Fraud Detected</label>
                    <select id="test-fraud" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-2 text-white focus:ring-2 focus:ring-purple-500 outline-none">
                        <option value="false">No</option>
                        <option value="true">Yes</option>
                    </select>
                    <p class="text-xs text-slate-500 mt-1">Whether AI model flagged as fraud.</p>
                </div>
            </div>

            <button onclick="testService()" class="mt-6 px-6 py-2 bg-purple-600 hover:bg-purple-500 text-white rounded-lg font-medium transition-colors flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                Make Decision
            </button>

            <!-- Output -->
            <div class="mt-8 bg-slate-900 rounded-lg border border-slate-700 p-4">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-slate-500 uppercase">Response Output</span>
                    <span class="text-xs text-slate-600">JSON</span>
                </div>
                <pre id="output" class="text-sm text-slate-300 font-mono whitespace-pre-wrap">Waiting for test run...</pre>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const SERVICE_NAME = 'decision-service';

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

    async function testService() {
        const score = parseFloat(document.getElementById('test-score').value);
        const amt = parseFloat(document.getElementById('test-amount').value);
        const hour = parseInt(document.getElementById('test-hour').value);
        const fraudDetected = document.getElementById('test-fraud').value === 'true';
        const output = document.getElementById('output');
        
        output.innerHTML = '<span class="animate-pulse text-purple-400">Contacting service...</span>';

        try {
            const res = await axios.post('/api/test/decision', {
                risk_score: score,
                amount: amt,
                hour: hour,
                fraud_detected: fraudDetected
            });
            output.innerHTML = JSON.stringify(res.data, null, 2);
        } catch (e) {
            output.innerHTML = `<span class="text-red-400">Error: ${e.response?.data?.error || e.message}</span>`;
        }
    }

    // Init
    checkStatus();
    setInterval(checkStatus, 5000);
</script>
@endpush

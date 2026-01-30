@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Service Status & Control -->
    <div class="lg:col-span-1 space-y-6">
        <div class="bg-slate-800 rounded-xl border border-slate-700 p-6">
            <div class="flex items-center gap-4 mb-6">
                <div class="p-3 bg-blue-500/10 rounded-lg">
                    <svg class="w-8 h-8 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-white">Fraud Service</h1>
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
                        <li class="flex justify-between"><span>Port:</span> <span class="text-white">5000</span></li>
                        <li class="flex justify-between"><span>Language:</span> <span class="text-white">Python 3.9</span></li>
                        <li class="flex justify-between"><span>Framework:</span> <span class="text-white">FastAPI</span></li>
                        <li class="flex justify-between"><span>Model:</span> <span class="text-white">Isolation Forest</span></li>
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
                Directly check the fraud detection logic without involving other services. This sends a request directly to the Fraud Service.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Transaction Amount ($)</label>
                    <input id="test-amount" type="number" value="6000" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-2 text-white focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Time of Day (Hour)</label>
                    <input id="test-hour" type="number" value="12" min="0" max="23" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-2 text-white focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>

            <button onclick="testService()" class="mt-6 px-6 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-lg font-medium transition-colors flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Run Analysis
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
    const SERVICE_NAME = 'fraud-service';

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
        const amt = document.getElementById('test-amount').value;
        const hr = document.getElementById('test-hour').value;
        const output = document.getElementById('output');
        
        output.innerHTML = '<span class="animate-pulse text-blue-400">Contacting service...</span>';

        try {
            const res = await axios.post('/api/test/fraud', { amount: amt, hour: hr });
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

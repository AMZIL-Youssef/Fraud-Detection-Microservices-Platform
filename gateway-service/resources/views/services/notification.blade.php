@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Service Status & Control -->
    <div class="lg:col-span-1 space-y-6">
        <div class="bg-slate-800 rounded-xl border border-slate-700 p-6">
            <div class="flex items-center gap-4 mb-6">
                <div class="p-3 bg-pink-500/10 rounded-lg">
                    <svg class="w-8 h-8 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-white">Notification Service</h1>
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
                        <li class="flex justify-between"><span>Port:</span> <span class="text-white">9000</span></li>
                        <li class="flex justify-between"><span>Language:</span> <span class="text-white">Python 3.9</span></li>
                        <li class="flex justify-between"><span>Framework:</span> <span class="text-white">FastAPI</span></li>
                        <li class="flex justify-between"><span>Pattern:</span> <span class="text-white">Fire & Forget</span></li>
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
                Trigger a manual notification event. Since this service generally prints to logs (stdout), checking container logs is often required to see the "email".
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Merchant Name</label>
                    <input id="test-merchant" type="text" value="TestStore" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-2 text-white focus:ring-2 focus:ring-pink-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Decision Type</label>
                    <select id="test-decision" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-2 text-white focus:ring-2 focus:ring-pink-500 outline-none">
                        <option value="BLOCK">BLOCK (Fraud Alert)</option>
                        <option value="ALLOW">ALLOW (Confirmation)</option>
                        <option value="MANUAL_REVIEW">MANUAL_REVIEW</option>
                    </select>
                </div>
            </div>

            <button onclick="testService()" class="mt-6 px-6 py-2 bg-pink-600 hover:bg-pink-500 text-white rounded-lg font-medium transition-colors flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                Send Notification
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
    const SERVICE_NAME = 'notification-service';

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
        const merchant = document.getElementById('test-merchant').value;
        const decision = document.getElementById('test-decision').value;
        const output = document.getElementById('output');
        
        output.innerHTML = '<span class="animate-pulse text-pink-400">Contacting service...</span>';

        try {
            const res = await axios.post('/api/test/notification', { decision: decision, merchant: merchant });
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

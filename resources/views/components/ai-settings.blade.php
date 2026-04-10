<div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mb-6">
    <div class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-600"></div>
        <div class="absolute -top-20 -right-20 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
        <div class="relative px-6 py-4 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-white flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                AI Settings
            </h2>
            <span id="aiStatusBadge" class="px-3 py-1 {{ auth()->user()->hasAiConfigured() ? 'bg-white/20 text-white' : 'bg-amber-500 text-amber-900' }} backdrop-blur text-xs font-semibold rounded-full flex items-center gap-1">
                <span class="w-1.5 h-1.5 {{ auth()->user()->hasAiConfigured() ? 'bg-green-400' : 'bg-amber-500' }} rounded-full animate-pulse"></span>
                {{ auth()->user()->hasAiConfigured() ? 'Configured' : 'Not Configured' }}
            </span>
        </div>
    </div>
    <div class="p-6">
        <p class="text-gray-600 mb-5">Configure your AI provider to generate professional bios. Choose from multiple AI services and enter your API key.</p>

        <!-- Provider Selection -->
        <div class="mb-5">
            <label class="block text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                Select AI Provider
            </label>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <label class="ai-provider-option cursor-pointer">
                    <input type="radio" name="aiProvider" value="gemini" {{ (auth()->user()->ai_provider ?? 'gemini') === 'gemini' ? 'checked' : '' }} class="sr-only peer" onchange="updateProvider('gemini')">
                    <div class="p-4 border-2 border-gray-200 rounded-xl peer-checked:border-blue-500 peer-checked:bg-blue-50 transition hover:border-gray-300">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                                <span class="text-white font-bold text-sm">G</span>
                            </div>
                            <div>
                                <span class="font-bold text-gray-800">Google Gemini</span>
                                <span class="block text-xs text-green-600 font-medium">Recommended</span>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500">Fast, capable, and cost-effective</p>
                    </div>
                </label>
                <label class="ai-provider-option cursor-pointer">
                    <input type="radio" name="aiProvider" value="openai" {{ auth()->user()->ai_provider === 'openai' ? 'checked' : '' }} class="sr-only peer" onchange="updateProvider('openai')">
                    <div class="p-4 border-2 border-gray-200 rounded-xl peer-checked:border-green-500 peer-checked:bg-green-50 transition hover:border-gray-300">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-teal-600 rounded-lg flex items-center justify-center">
                                <span class="text-white font-bold text-sm">O</span>
                            </div>
                            <div>
                                <span class="font-bold text-gray-800">OpenAI</span>
                                <span class="block text-xs text-gray-500">GPT-4 powered</span>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500">Industry standard AI assistant</p>
                    </div>
                </label>
                <label class="ai-provider-option cursor-pointer">
                    <input type="radio" name="aiProvider" value="anthropic" {{ auth()->user()->ai_provider === 'anthropic' ? 'checked' : '' }} class="sr-only peer" onchange="updateProvider('anthropic')">
                    <div class="p-4 border-2 border-gray-200 rounded-xl peer-checked:border-amber-500 peer-checked:bg-amber-50 transition hover:border-gray-300">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 bg-gradient-to-br from-amber-500 to-orange-600 rounded-lg flex items-center justify-center">
                                <span class="text-white font-bold text-sm">A</span>
                            </div>
                            <div>
                                <span class="font-bold text-gray-800">Anthropic</span>
                                <span class="block text-xs text-gray-500">Claude powered</span>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500">Advanced reasoning AI</p>
                    </div>
                </label>
            </div>
        </div>

        <!-- API Key Input -->
        <div class="mb-5">
            <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center gap-2">
                <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" /></svg>
                API Key
            </label>
            <div class="relative">
                <input type="password" id="aiApiKey" value="{{ auth()->user()->ai_api_key ? '••••••••••••••••' : '' }}" placeholder="Enter your API key" class="w-full px-4 py-3 pr-12 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition">
                <button type="button" onclick="toggleApiKeyVisibility()" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                    <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                </button>
            </div>
            <p class="mt-2 text-xs text-gray-500">
                <span id="apiKeyHint">Get your Gemini API key from <a href="https://makersuite.google.com/app/apikey" target="_blank" class="text-blue-600 hover:underline">Google AI Studio</a></span>
            </p>
        </div>

        <!-- Save Button & Test -->
        <div class="flex flex-col sm:flex-row gap-3">
            <button type="button" onclick="saveAiSettings()" id="saveAiSettingsBtn" class="flex-1 px-6 py-3 bg-gradient-to-r from-slate-600 to-gray-700 hover:from-slate-700 hover:to-gray-800 text-white font-bold rounded-xl transition shadow-lg hover:shadow-xl flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                Save Settings
            </button>
            <button type="button" onclick="testAiConnection()" id="testAiBtn" class="px-6 py-3 bg-white border-2 border-gray-200 hover:border-green-500 text-gray-700 font-bold rounded-xl transition flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                Test Connection
            </button>
        </div>

        <!-- Test Result -->
        <div id="aiTestResult" class="hidden mt-4 p-4 rounded-xl"></div>
    </div>
</div>

<script>
    let currentProvider = '{{ auth()->user()->ai_provider ?: "gemini" }}';

    function updateProvider(provider) {
        currentProvider = provider;
        updateApiKeyHint(provider);
    }

    function updateApiKeyHint(provider) {
        const hints = {
            gemini: 'Get your Gemini API key from <a href="https://makersuite.google.com/app/apikey" target="_blank" class="text-blue-600 hover:underline">Google AI Studio</a>',
            openai: 'Get your OpenAI API key from <a href="https://platform.openai.com/api-keys" target="_blank" class="text-green-600 hover:underline">OpenAI Platform</a>',
            anthropic: 'Get your Anthropic API key from <a href="https://console.anthropic.com/settings/keys" target="_blank" class="text-amber-600 hover:underline">Anthropic Console</a>'
        };
        document.getElementById('apiKeyHint').innerHTML = hints[provider] || hints.gemini;
    }

    function toggleApiKeyVisibility() {
        const input = document.getElementById('aiApiKey');
        if (input.type === 'password') {
            input.type = 'text';
        } else {
            input.type = 'password';
        }
    }

    function saveAiSettings() {
        const apiKey = document.getElementById('aiApiKey').value;
        const btn = document.getElementById('saveAiSettingsBtn');
        
        if (!apiKey || apiKey === '••••••••••••••••') {
            Toast.warning('Please enter a valid API key');
            return;
        }

        btn.disabled = true;
        btn.innerHTML = '<svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg> Saving...';

        fetch('{{ route("user.ai-settings.save") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                provider: currentProvider,
                api_key: apiKey
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Toast.success('AI settings saved successfully!');
                document.getElementById('aiApiKey').value = '••••••••••••••••';
                document.getElementById('aiStatusBadge').className = 'px-3 py-1 bg-green-500/20 text-green-300 backdrop-blur text-xs font-semibold rounded-full flex items-center gap-1';
                document.getElementById('aiStatusBadge').innerHTML = '<span class="w-1.5 h-1.5 bg-green-400 rounded-full animate-pulse"></span> Configured';
            } else {
                Toast.error(data.message || 'Failed to save settings');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Toast.error('Failed to save settings');
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Save Settings';
        });
    }

    function testAiConnection() {
        const apiKeyInput = document.getElementById('aiApiKey');
        const apiKey = apiKeyInput.value;
        const btn = document.getElementById('testAiBtn');
        const resultDiv = document.getElementById('aiTestResult');
        const hasSavedConfig = {{ auth()->user()->hasAiConfigured() ? 'true' : 'false' }};
        
        let keyToTest = apiKey;
        let providerToTest = currentProvider;
        
        if ((!apiKey || apiKey === '••••••••••••••••') && hasSavedConfig) {
            keyToTest = '__SAVED__';
        } else if (!apiKey || apiKey === '••••••••••••••••') {
            Toast.warning('Please enter an API key first');
            return;
        }

        btn.disabled = true;
        btn.innerHTML = '<svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg> Testing...';

        resultDiv.classList.add('hidden');

        fetch('{{ route("user.ai-settings.test") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                provider: providerToTest,
                api_key: keyToTest
            })
        })
        .then(response => response.json())
        .then(data => {
            resultDiv.classList.remove('hidden');
            if (data.success) {
                resultDiv.className = 'mt-4 p-4 rounded-xl bg-green-50 border-2 border-green-200';
                resultDiv.innerHTML = '<div class="flex items-center gap-3"><div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center"><svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg></div><div><p class="font-bold text-green-800">Connection Successful!</p><p class="text-sm text-green-600">' + data.message + '</p></div></div>';
                Toast.success('AI connection working!');
            } else {
                resultDiv.className = 'mt-4 p-4 rounded-xl bg-red-50 border-2 border-red-200';
                resultDiv.innerHTML = '<div class="flex items-center gap-3"><div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center"><svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg></div><div><p class="font-bold text-red-800">Connection Failed</p><p class="text-sm text-red-600">' + (data.message || 'Invalid API key or service unavailable') + '</p></div></div>';
                Toast.error('AI connection failed');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            resultDiv.classList.remove('hidden');
            resultDiv.className = 'mt-4 p-4 rounded-xl bg-red-50 border-2 border-red-200';
            resultDiv.innerHTML = '<p class="text-red-600">Error testing connection. Please try again.</p>';
            Toast.error('Connection test failed');
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg> Test Connection';
        });
    }

    // Initialize
    updateApiKeyHint(currentProvider);
</script>

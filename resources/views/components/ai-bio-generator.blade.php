@props(['card' => null])

<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden">
    <div class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-violet-600 via-indigo-600 to-purple-600"></div>
        <div class="absolute -top-20 -right-20 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
        <div class="relative px-6 py-5">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-xl flex items-center justify-center border border-white/20 shadow-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-white">AI Bio Generator</h3>
                        <p class="text-violet-100 text-sm">Create professional bios with AI</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 bg-white/20 backdrop-blur text-white text-xs font-semibold rounded-full flex items-center gap-1">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full animate-pulse"></span>
                        AI Powered
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="p-6">
        <div class="mb-6">
            <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-3 flex items-center gap-2">
                <svg class="w-4 h-4 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                </svg>
                Select Writing Style
            </label>
            <select id="toneSelect" onchange="setTone(this.value)" class="w-full px-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl dark:bg-gray-700 dark:text-white focus:border-violet-500 focus:ring-2 focus:ring-violet-200 outline-none transition bg-white dark:bg-gray-700">
                <option value="professional">💼 Professional</option>
                <option value="friendly">😊 Friendly</option>
                <option value="formal">🎩 Formal</option>
                <option value="casual">✨ Casual</option>
            </select>
        </div>

        <button type="button" onclick="generateBio()" id="generateBtn" class="w-full px-5 py-4 bg-gradient-to-r from-violet-600 via-indigo-600 to-purple-600 hover:from-violet-700 hover:via-indigo-700 hover:to-purple-700 text-white font-bold rounded-xl transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 flex items-center justify-center gap-3 relative overflow-hidden group">
            <div class="absolute inset-0 bg-white/0 group-hover:bg-white/10 transition-colors"></div>
            <svg class="w-5 h-5 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
            <span class="relative z-10">Generate Professional Bio</span>
        </button>

        <div id="loadingState" class="hidden mt-6">
            <div class="flex items-center justify-center gap-3 py-8">
                <div class="relative">
                    <div class="w-12 h-12 border-4 border-violet-200 rounded-full"></div>
                    <div class="absolute top-0 left-0 w-12 h-12 border-4 border-violet-600 rounded-full border-t-transparent animate-spin"></div>
                </div>
                <span class="text-gray-600 dark:text-gray-400 font-medium">AI is crafting your bio...</span>
            </div>
        </div>

        <div id="bioResults" class="hidden mt-6">
            <div class="flex items-center gap-2 mb-4">
                <div class="w-6 h-6 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center">
                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <p class="text-sm font-bold text-gray-700 dark:text-gray-300">Generated Bios</p>
            </div>
            <div id="bioOptions" class="space-y-3"></div>
        </div>
    </div>
</div>

<script>
    // Card data passed from server
    var cardFirstName = '{{ $card->first_name ?? "" }}';
    var cardLastName = '{{ $card->last_name ?? "" }}';
    var cardDesignation = '{{ $card->designation ?? "" }}';
    var cardCompanyName = '{{ $card->company_name ?? "" }}';
    
    let selectedTone = 'professional';

    function setTone(tone) {
        selectedTone = tone;
    }

    function generateBio() {
        const firstNameEl = document.getElementById('first_name');
        const lastNameEl = document.getElementById('last_name');
        const designationEl = document.getElementById('designation');
        const companyNameEl = document.getElementById('company_name');
        
        // Get values from form inputs
        let firstName = firstNameEl ? firstNameEl.value : '';
        let lastName = lastNameEl ? lastNameEl.value : '';
        let designation = designationEl ? designationEl.value : '';
        let companyName = companyNameEl ? companyNameEl.value : '';

        // If form is empty, try to get from card data (passed from server)
        if (!firstName && typeof cardFirstName !== 'undefined') {
            firstName = cardFirstName;
            lastName = cardLastName || '';
            designation = cardDesignation || '';
            companyName = cardCompanyName || '';
        }

        console.log('Generating bio for:', firstName, lastName);

        if (!firstName) {
            alert('Please enter your first name in the form above');
            return;
        }

        const services = [];
        document.querySelectorAll('[name^="services["][name$="[title]"]').forEach(input => {
            if (input.value) services.push({ title: input.value });
        });

        const btn = document.getElementById('generateBtn');
        const bioResults = document.getElementById('bioResults');
        const bioOptions = document.getElementById('bioOptions');
        const loadingState = document.getElementById('loadingState');

        btn.disabled = true;
        btn.innerHTML = '<svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg> Generating...';

        bioResults.classList.add('hidden');
        loadingState.classList.remove('hidden');

        fetch('{{ route("ai.generate-bio") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                first_name: firstName,
                last_name: lastName,
                designation: designation,
                company_name: companyName,
                services: services,
                tone: selectedTone
            })
        })
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            loadingState.classList.add('hidden');
            bioResults.classList.remove('hidden');
            bioOptions.innerHTML = '';

            if (data.error) {
                bioOptions.innerHTML = '<div class="p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg text-red-600 dark:text-red-400">' + data.error + '</div>';
                return;
            }

            const bios = [
                { label: 'Short Bio', text: data.short, icon: '📝' },
                { label: 'Medium Bio', text: data.medium, icon: '📄' },
                { label: 'Long Bio', text: data.long, icon: '📋' }
            ];

            bios.forEach(bio => {
                if (bio.text) {
                    const div = document.createElement('div');
                    div.className = 'group relative bg-gradient-to-br from-gray-50 to-white dark:from-gray-700/50 dark:to-gray-800/50 rounded-xl border border-gray-200 dark:border-gray-600 hover:border-violet-300 dark:hover:border-violet-500 transition-all p-4';
                    div.innerHTML = `
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="text-lg">${bio.icon}</span>
                                    <span class="text-xs font-bold text-violet-600 dark:text-violet-400 uppercase tracking-wide">${bio.label}</span>
                                </div>
                                <p class="text-sm text-gray-700 dark:text-gray-300 leading-relaxed">${bio.text}</p>
                            </div>
                            <button onclick="copyText('${bio.text.replace(/'/g, "\\'")}')" class="flex-shrink-0 px-4 py-2 bg-white dark:bg-gray-600 text-gray-700 dark:text-gray-200 text-sm font-semibold rounded-lg border border-gray-200 dark:border-gray-500 hover:bg-violet-600 hover:text-white hover:border-violet-600 transition-all flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                                </svg>
                                Copy
                            </button>
                        </div>
                    `;
                    bioOptions.appendChild(div);
                }
            });
        })
        .catch((error) => {
            console.error('Error:', error);
            loadingState.classList.add('hidden');
            bioResults.classList.remove('hidden');
            bioOptions.innerHTML = '<div class="p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg text-red-600 dark:text-red-400">Error generating bio. Please check console for details.</div>';
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg> Generate Professional Bio';
        });
    }

    function copyText(text) {
        navigator.clipboard.writeText(text).then(() => {
            alert('Copied to clipboard!');
        });
    }
</script>

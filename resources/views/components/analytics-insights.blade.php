<div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-100 dark:border-gray-700 overflow-hidden">
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-5">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-white/20 backdrop-blur rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-white">Analytics Insights</h3>
                    <p class="text-indigo-100 text-sm">AI-powered performance analysis</p>
                </div>
            </div>
            <div class="flex gap-2">
                <a id="exportCsv" href="#" class="px-3 py-1.5 bg-white/20 hover:bg-white/30 text-white text-sm rounded-lg transition flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    CSV
                </a>
                <a id="exportJson" href="#" class="px-3 py-1.5 bg-white/20 hover:bg-white/30 text-white text-sm rounded-lg transition flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    JSON
                </a>
            </div>
        </div>
    </div>

    <div class="p-6">
        <div id="analyticsLoading" class="text-center py-8">
            <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div>
            <p class="text-gray-500 mt-2">Loading insights...</p>
        </div>

        <div id="analyticsContent" class="hidden">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/30 dark:to-blue-800/20 rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-blue-600" id="totalViews">0</p>
                    <p class="text-sm text-blue-600/70">Total Views</p>
                </div>
                <div class="bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900/30 dark:to-green-800/20 rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-green-600" id="totalLeads">0</p>
                    <p class="text-sm text-green-600/70">Total Leads</p>
                </div>
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900/30 dark:to-purple-800/20 rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-purple-600" id="conversionRate">0%</p>
                    <p class="text-sm text-purple-600/70">Conversion</p>
                </div>
                <div class="bg-gradient-to-br from-orange-50 to-orange-100 dark:from-orange-900/30 dark:to-orange-800/20 rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-orange-600" id="viewsThisWeek">0</p>
                    <p class="text-sm text-orange-600/70">This Week</p>
                </div>
            </div>

            <div class="mb-5">
                <p class="text-sm font-bold text-gray-700 dark:text-gray-300 mb-3 flex items-center gap-2">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    AI Insights
                </p>
                <div id="insightsList" class="space-y-2"></div>
            </div>

            <div>
                <p class="text-sm font-bold text-gray-700 dark:text-gray-300 mb-3 flex items-center gap-2">
                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                    </svg>
                    Recommendations
                </p>
                <div id="recommendationsList" class="space-y-2"></div>
            </div>
        </div>
    </div>
</div>

<script>
    var cardId = {{ $card->id }};

    document.addEventListener('DOMContentLoaded', function() {
        loadAnalytics();
    });

    function loadAnalytics() {
        fetch('/cards/' + cardId + '/analytics')
            .then(response => response.json())
            .then(data => {
                document.getElementById('analyticsLoading').classList.add('hidden');
                document.getElementById('analyticsContent').classList.remove('hidden');
                
                document.getElementById('totalViews').textContent = data.overview.total_views;
                document.getElementById('totalLeads').textContent = data.overview.total_leads;
                document.getElementById('conversionRate').textContent = data.overview.conversion_rate + '%';
                document.getElementById('viewsThisWeek').textContent = data.overview.views_this_week;

                const insightsList = document.getElementById('insightsList');
                insightsList.innerHTML = '';
                data.insights.forEach(insight => {
                    insightsList.innerHTML += '<div class="p-2 bg-white dark:bg-gray-700 rounded text-sm">' + insight.message + '</div>';
                });

                const recList = document.getElementById('recommendationsList');
                recList.innerHTML = '';
                data.recommendations.forEach(rec => {
                    recList.innerHTML += '<div class="p-2 bg-white dark:bg-gray-700 rounded text-sm">' + rec.title + '</div>';
                });

                document.getElementById('exportCsv').href = '/cards/' + cardId + '/export?type=csv';
                document.getElementById('exportJson').href = '/cards/' + cardId + '/export?type=json';
            })
            .catch(error => {
                document.getElementById('analyticsLoading').innerHTML = '<p class="text-red-500">Error loading</p>';
            });
    }
</script>

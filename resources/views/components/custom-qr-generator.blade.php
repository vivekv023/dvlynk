<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden">
    <div class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-600 via-cyan-600 to-teal-600"></div>
        <div class="absolute -top-20 -right-20 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
        <div class="relative px-6 py-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white/20 backdrop-blur-md rounded-xl flex items-center justify-center border border-white/20">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-white">Custom QR Code</h3>
                    <p class="text-blue-100 text-xs">Create branded QR codes</p>
                </div>
            </div>
        </div>
    </div>

    <div class="p-4 md:p-5">
        <div class="grid md:grid-cols-2 gap-5">
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-2">Color Theme</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach($qrColors ?? [] as $index => $color)
                            <button type="button" onclick="setQrColors('{{ $color['foreground'] }}', '{{ $color['background'] }}')" 
                                class="qr-theme-btn w-8 h-8 rounded-md border-2 border-gray-200 dark:border-gray-600 hover:border-blue-500 hover:scale-110 transition-all shadow-sm"
                                data-fg="{{ $color['foreground'] }}" data-bg="{{ $color['background'] }}"
                                title="{{ $color['name'] }}"
                                style="background: linear-gradient(135deg, {{ $color['foreground'] }} 50%, {{ $color['background'] }} 50%)">
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1.5">QR Color</label>
                        <div class="flex items-center gap-2">
                            <input type="color" id="qrForeground" value="#000000" class="w-9 h-9 rounded-lg cursor-pointer border border-gray-300 dark:border-gray-600 p-0.5">
                            <input type="text" id="qrForegroundText" value="#000000" class="flex-1 border border-gray-300 dark:border-gray-600 rounded-lg px-2 py-1.5 dark:bg-gray-700 dark:text-white text-xs font-mono" onchange="document.getElementById('qrForeground').value = this.value; updateQrPreview()">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1.5">Background</label>
                        <div class="flex items-center gap-2">
                            <input type="color" id="qrBackground" value="#ffffff" class="w-9 h-9 rounded-lg cursor-pointer border border-gray-300 dark:border-gray-600 p-0.5">
                            <input type="text" id="qrBackgroundText" value="#ffffff" class="flex-1 border border-gray-300 dark:border-gray-600 rounded-lg px-2 py-1.5 dark:bg-gray-700 dark:text-white text-xs font-mono" onchange="document.getElementById('qrBackground').value = this.value; updateQrPreview()">
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1.5">Size</label>
                    <select id="qrSize" onchange="setQrSize(this.value)" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none bg-white dark:bg-gray-700">
                        <option value="200">Small (200px)</option>
                        <option value="300" selected>Medium (300px)</option>
                        <option value="400">Large (400px)</option>
                        <option value="500">Extra Large (500px)</option>
                    </select>
                </div>

                <button type="button" onclick="updateQrPreview()" class="w-full px-4 py-2.5 bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-700 hover:to-cyan-700 text-white font-semibold rounded-lg transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2 text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Generate QR Code
                </button>
            </div>

            <div class="flex flex-col items-center">
                <div id="qrPreview" class="bg-white dark:bg-gray-100 p-3 rounded-xl shadow-inner border border-gray-200 dark:border-gray-600">
                    <img id="qrImage" src="" alt="QR Code" class="w-32 h-32 object-contain hidden rounded">
                    <div id="qrPlaceholder" class="w-32 h-32 flex flex-col items-center justify-center text-gray-400 text-xs">
                        <svg class="w-10 h-10 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                        </svg>
                        <span>Preview</span>
                    </div>
                </div>
                <div class="mt-3 flex gap-2 w-full">
                    <a id="downloadPng" href="#" download="qrcode.png" class="flex-1 text-center px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition">PNG</a>
                    <a id="downloadSvg" href="#" download="qrcode.svg" class="flex-1 text-center px-3 py-2 bg-gray-500 hover:bg-gray-600 text-white text-xs font-medium rounded-lg transition">SVG</a>
                </div>
                <button onclick="copyQrLink()" class="mt-2 text-xs text-gray-500 hover:text-blue-600 font-medium">
                    Copy Link
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let currentQrUrl = '{{ route("card.show", $card->slug) }}';
    let debounceTimer;
    let currentSize = 300;

    function setQrColors(fg, bg) {
        document.getElementById('qrForeground').value = fg;
        document.getElementById('qrForegroundText').value = fg;
        document.getElementById('qrBackground').value = bg;
        document.getElementById('qrBackgroundText').value = bg;
        
        document.querySelectorAll('.qr-theme-btn').forEach(btn => {
            if (btn.dataset.fg === fg && btn.dataset.bg === bg) {
                btn.classList.add('ring-2', 'ring-blue-500', 'ring-offset-1');
            } else {
                btn.classList.remove('ring-2', 'ring-blue-500', 'ring-offset-1');
            }
        });
        
        updateQrPreview();
    }

    function setQrSize(size) {
        currentSize = size;
        updateQrPreview();
    }

    function updateQrPreview() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            const fg = document.getElementById('qrForeground').value;
            const bg = document.getElementById('qrBackground').value;
            const size = currentSize;

            fetch('{{ route("qr.preview") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    url: currentQrUrl,
                    foreground_color: fg,
                    background_color: bg,
                    size: parseInt(size)
                })
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('qrImage').src = data.qr_code;
                document.getElementById('qrImage').classList.remove('hidden');
                document.getElementById('qrPlaceholder').classList.add('hidden');
                
                const params = new URLSearchParams({
                    foreground_color: fg,
                    background_color: bg,
                    size: parseInt(size)
                });
                document.getElementById('downloadPng').href = '{{ route("qr.download", $card) }}?' + params.toString();
                document.getElementById('downloadSvg').href = '{{ route("qr.download", $card) }}?' + params.toString() + '&format=svg';
            })
            .catch(error => console.error('Error:', error));
        }, 300);
    }

    function copyQrLink() {
        navigator.clipboard.writeText(currentQrUrl).then(() => {
            alert('Link copied!');
        });
    }

    updateQrPreview();
</script>

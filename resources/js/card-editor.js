// Card Editor AJAX Utilities

// Toast Notification System
const Toast = {
    container: null,
    
    init() {
        if (!this.container) {
            this.container = document.createElement('div');
            this.container.id = 'toast-container';
            this.container.className = 'fixed top-4 right-4 z-50 flex flex-col gap-2';
            document.body.appendChild(this.container);
        }
    },
    
    show(message, type = 'success', duration = 3000) {
        this.init();
        
        const toast = document.createElement('div');
        const isSuccess = type === 'success';
        const isError = type === 'error';
        const isWarning = type === 'warning';
        const isInfo = type === 'info';
        
        let bgColor = 'bg-green-500';
        let icon = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>';
        
        if (isError) {
            bgColor = 'bg-red-500';
            icon = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>';
        } else if (isWarning) {
            bgColor = 'bg-yellow-500';
            icon = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>';
        } else if (isInfo) {
            bgColor = 'bg-blue-500';
            icon = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
        }
        
        toast.className = `${bgColor} text-white px-4 py-3 rounded-xl shadow-lg flex items-center gap-3 transform transition-all duration-300 translate-x-full opacity-0`;
        toast.innerHTML = `
            <div class="flex-shrink-0">${icon}</div>
            <p class="text-sm font-medium">${message}</p>
            <button onclick="this.parentElement.remove()" class="ml-2 text-white/80 hover:text-white">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        `;
        
        this.container.appendChild(toast);
        
        // Animate in
        setTimeout(() => {
            toast.classList.remove('translate-x-full', 'opacity-0');
        }, 10);
        
        // Auto remove
        setTimeout(() => {
            toast.classList.add('translate-x-full', 'opacity-0');
            setTimeout(() => toast.remove(), 300);
        }, duration);
    },
    
    success(message) {
        this.show(message, 'success');
    },
    
    error(message) {
        this.show(message, 'error', 5000);
    },
    
    warning(message) {
        this.show(message, 'warning', 4000);
    },
    
    info(message) {
        this.show(message, 'info');
    }
};

// Loading Overlay
const Loading = {
    show() {
        let overlay = document.getElementById('loading-overlay');
        if (!overlay) {
            overlay = document.createElement('div');
            overlay.id = 'loading-overlay';
            overlay.className = 'fixed inset-0 bg-black/50 z-50 flex items-center justify-center';
            overlay.innerHTML = `
                <div class="bg-white rounded-2xl p-6 shadow-2xl flex items-center gap-4">
                    <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span class="text-gray-700 font-medium">Loading...</span>
                </div>
            `;
            document.body.appendChild(overlay);
        }
        overlay.classList.remove('hidden');
    },
    
    hide() {
        const overlay = document.getElementById('loading-overlay');
        if (overlay) {
            overlay.classList.add('hidden');
        }
    }
};

// AJAX Form Handler
async function submitFormAjax(form, url, options = {}) {
    const formData = new FormData(form);
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    
    Loading.show();
    
    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: formData
        });
        
        const data = await response.json();
        
        Loading.hide();
        
        if (response.ok && data.success) {
            Toast.success(data.message);
            
            if (options.onSuccess) {
                options.onSuccess(data);
            }
            
            return data;
        } else {
            Toast.error(data.message || 'An error occurred');
            
            if (options.onError) {
                options.onError(data);
            }
            
            return null;
        }
    } catch (error) {
        Loading.hide();
        Toast.error('Network error. Please try again.');
        console.error('AJAX Error:', error);
        
        if (options.onError) {
            options.onError({ message: error.message });
        }
        
        return null;
    }
}

// AJAX Request without form
async function ajaxRequest(url, options = {}) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    const method = options.method || 'POST';
    const body = options.body || null;
    
    if (options.showLoading !== false) {
        Loading.show();
    }
    
    try {
        const response = await fetch(url, {
            method: method,
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: body ? JSON.stringify(body) : null
        });
        
        const data = await response.json();
        
        if (options.showLoading !== false) {
            Loading.hide();
        }
        
        if (response.ok && data.success) {
            if (options.showToast !== false) {
                Toast.success(data.message);
            }
            
            if (options.onSuccess) {
                options.onSuccess(data);
            }
            
            return data;
        } else {
            if (options.showToast !== false) {
                Toast.error(data.message || 'An error occurred');
            }
            
            if (options.onError) {
                options.onError(data);
            }
            
            return null;
        }
    } catch (error) {
        if (options.showLoading !== false) {
            Loading.hide();
        }
        
        if (options.showToast !== false) {
            Toast.error('Network error. Please try again.');
        }
        
        console.error('AJAX Error:', error);
        
        if (options.onError) {
            options.onError({ message: error.message });
        }
        
        return null;
    }
}

// Dynamic Form Builder
function createDynamicForm(container, itemTemplate, items, itemName) {
    container.innerHTML = '';
    
    items.forEach((item, index) => {
        const div = document.createElement('div');
        div.className = 'p-4 bg-gray-50 rounded-xl space-y-3';
        div.innerHTML = itemTemplate(item, index);
        
        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'text-red-500 text-sm hover:underline';
        removeBtn.textContent = 'Remove';
        removeBtn.onclick = () => div.remove();
        
        div.appendChild(removeBtn);
        container.appendChild(div);
    });
    
    if (items.length === 0) {
        const div = document.createElement('div');
        div.className = 'p-4 bg-gray-50 rounded-xl space-y-3';
        div.innerHTML = itemTemplate({}, 0);
        
        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'text-red-500 text-sm hover:underline';
        removeBtn.textContent = 'Remove';
        removeBtn.onclick = () => div.remove();
        
        div.appendChild(removeBtn);
        container.appendChild(div);
    }
}

// Card Preview Update
function updateCardPreview(html) {
    const previewContainer = document.getElementById('card-preview-container');
    if (previewContainer && html) {
        previewContainer.innerHTML = html;
    }
}

// Social Link Platforms
const socialPlatforms = [
    'facebook', 'twitter', 'instagram', 'linkedin', 
    'youtube', 'tiktok', 'github', 'dribbble', 'behance', 'pinterest'
];

// Animation Types
const animationTypes = [
    { value: 'none', label: 'None' },
    { value: 'fade', label: 'Fade In' },
    { value: 'slide', label: 'Slide Up' },
    { value: 'bounce', label: 'Bounce' },
    { value: 'pulse', label: 'Pulse' },
    { value: 'float', label: 'Float' }
];

// QR Code Styles
const qrStyles = [
    { value: 'square', label: 'Square' },
    { value: 'round', label: 'Round' },
    { value: 'dots', label: 'Dots' },
    { value: 'classy', label: 'Classy' },
    { value: 'classy-rounded', label: 'Classy Rounded' },
    { value: 'extra-rounded', label: 'Extra Rounded' }
];

// Color Picker Presets
const colorPresets = [
    '#4f46e5', '#7c3aed', '#db2777', '#dc2626',
    '#ea580c', '#d97706', '#65a30d', '#16a34a',
    '#0891b2', '#0284c7', '#2563eb', '#4338ca',
    '#6b21a8', '#be185d', '#9f1239', '#c2410c'
];

// Initialize on DOM ready
document.addEventListener('DOMContentLoaded', function() {
    // Auto-initialize forms with AJAX
    document.querySelectorAll('.ajax-form').forEach(form => {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const url = this.action;
            const onSuccess = (data) => {
                if (data.preview_html) {
                    updateCardPreview(data.preview_html);
                }
            };
            
            await submitFormAjax(this, url, { onSuccess });
        });
    });
});

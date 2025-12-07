<div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-3 pointer-events-none"></div>

<template id="toast-template">
    <div class="toast pointer-events-auto w-80 bg-white border-l-4 shadow-lg rounded-r-lg p-4 flex items-start transition-all duration-300 transform translate-x-full opacity-0">
        <div class="flex-shrink-0">
            <!-- Icon placeholder -->
            <svg class="icon h-5 w-5" viewBox="0 0 20 20" fill="currentColor"></svg>
        </div>
        <div class="ml-3 w-0 flex-1 pt-0.5">
            <p class="title text-sm font-medium text-gray-900"></p>
            <p class="message text-sm text-gray-500 mt-1"></p>
        </div>
        <div class="ml-4 flex-shrink-0 flex">
            <button class="bg-white rounded-md inline-flex text-gray-400 hover:text-gray-500 focus:outline-none transition-colors">
                <span class="sr-only">Close</span>
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </button>
        </div>
    </div>
</template>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        window.Toast = {
            container: document.getElementById('toast-container'),
            template: document.getElementById('toast-template'),
            
            show(type, title, message, duration = 5000) {
                if (!this.container || !this.template) return;

                const clone = this.template.content.cloneNode(true);
                const toast = clone.querySelector('.toast');
                const icon = toast.querySelector('.icon');
                const titleEl = toast.querySelector('.title');
                const messageEl = toast.querySelector('.message');
                const closeBtn = toast.querySelector('button');

                // Config based on type
                const config = {
                    success: { 
                        color: 'text-green-500', 
                        border: 'border-green-500', 
                        icon: '<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />' 
                    },
                    error: { 
                        color: 'text-red-500', 
                        border: 'border-red-500', 
                        icon: '<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />' 
                    },
                    warning: { 
                        color: 'text-yellow-500', 
                        border: 'border-yellow-500', 
                        icon: '<path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />' 
                    },
                    info: { 
                        color: 'text-blue-500', 
                        border: 'border-blue-500', 
                        icon: '<path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />' 
                    }
                };

                const typeConfig = config[type] || config.info;
                
                toast.classList.add(typeConfig.border);
                icon.classList.add(typeConfig.color);
                icon.innerHTML = typeConfig.icon;
                
                titleEl.textContent = title;
                messageEl.textContent = message;

                this.container.appendChild(toast);

                // Trigger reflow for transition
                void toast.offsetWidth;

                // Animate in
                toast.classList.remove('translate-x-full', 'opacity-0');

                // Auto remove
                let timeout = setTimeout(() => removeToast(), duration);

                // Close button
                closeBtn.addEventListener('click', () => {
                    clearTimeout(timeout);
                    removeToast();
                });

                function removeToast() {
                    toast.classList.add('translate-x-full', 'opacity-0');
                    setTimeout(() => {
                        if (toast.parentElement) {
                            toast.remove();
                        }
                    }, 300);
                }
            }
        };

        // Initialize Toasts from Session
        @if(session('success'))
            Toast.show('success', 'Success', @json(session('success')));
        @endif

        @if(session('error'))
            Toast.show('error', 'Error', @json(session('error')));
        @endif

        @if(session('warning'))
            Toast.show('warning', 'Warning', @json(session('warning')));
        @endif

        @if(session('message'))
            Toast.show('info', 'Info', @json(session('message')));
        @endif
    });
</script>

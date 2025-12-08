    <!-- Logo / Brand -->
    <div class="flex items-center h-16 flex-shrink-0 px-6 border-b border-gray-100 bg-white">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-green-600 font-bold text-xl tracking-tight">
            
            <span>Book Monitoring System</span>
        </a>
    </div>

    <!-- User Profile Snippet -->
    @auth
    <div class="p-4 border-b border-gray-100 bg-gray-50/50">
        <div class="flex items-center gap-3">
            <div class="h-10 w-10 rounded-full overflow-hidden border border-green-200 flex-shrink-0">
                <img src="{{ auth()->user()->profile_picture_url }}" alt="{{ auth()->user()->full_name ?? auth()->user()->name }}" class="h-full w-full object-cover block">
            </div>
            <div class="flex-1 min-w-0 flex flex-col justify-center">
                <p class="text-xs text-gray-1000 truncate">
                    {{ auth()->user()->email }}
                </p>
            </div>
            <a href="{{ route('profile.edit') }}" class="text-gray-400 hover:text-gray-600 transition-colors ml-auto p-1 rounded-full hover:bg-gray-100">
                <span class="sr-only">View profile</span>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
            </a>
        </div>
    </div>
    @endauth

    <!-- Navigation -->
    <div class="flex-1 overflow-y-auto px-4 py-6">
        <nav class="space-y-1">
            @php
                $navItems = [
                    ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />'],
                    ['route' => 'categories.index', 'label' => 'Categories', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />'],
                    ['route' => 'books.index', 'label' => 'Books', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />'],
                    ['route' => 'students.index', 'label' => 'Students', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />'],
                    ['route' => 'users.index', 'label' => 'Administrators', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />'],
                ];
                
                $transactionItems = [
                    ['route' => 'transactions.borrowForm', 'label' => 'Borrow Book', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />'],
                    ['route' => 'transactions.returnForm', 'label' => 'Return Book', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />'],
                ];
            @endphp

            @foreach($navItems as $item)
                <a href="{{ route($item['route']) }}" 
                   class="group flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs($item['route'].'*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <svg class="mr-3 h-5 w-5 flex-shrink-0 {{ request()->routeIs($item['route'].'*') ? 'text-green-600' : 'text-gray-400 group-hover:text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        {!! $item['icon'] !!}
                    </svg>
                    {{ $item['label'] }}
                </a>
            @endforeach

            <div class="pt-6 pb-2">
                <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                    Transactions
                </p>
            </div>

            @foreach($transactionItems as $item)
                <a href="{{ route($item['route']) }}" 
                   class="group flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs($item['route'].'*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <svg class="mr-3 h-5 w-5 flex-shrink-0 {{ request()->routeIs($item['route'].'*') ? 'text-green-600' : 'text-gray-400 group-hover:text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        {!! $item['icon'] !!}
                    </svg>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>
    </div>
    
    <!-- Footer / Version -->
    <div class="p-4 border-t border-gray-200">
        <p class="text-xs text-center text-gray-400">
            &copy; {{ date('Y') }} Book Monitoring System v1.0
        </p>
    </div>

<nav class="sidebar bg-white border-end d-flex flex-column" :class="{ 'toggled': toggled }">
    <div class="p-3 border-bottom d-flex align-items-center justify-content-between">
        <a href="{{ route('dashboard') }}" class="text-decoration-none d-flex align-items-center">
            <span class="fs-5 fw-bold text-dark">{{ config('app.name', 'Laravel') }}</span>
        </a>
        <button @click="toggled = false" class="btn btn-sm btn-light d-md-none border-0">
            <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>
    
    <div class="flex-grow-1 overflow-auto p-3">
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item mb-2">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-bold shadow-sm' : 'text-dark hover-bg-light' }}">
                    <svg style="width: 20px; height: 20px;" class="me-2 d-inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    {{ __('Dashboard') }}
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('barangs.index') }}" class="nav-link {{ request()->routeIs('barangs.*') ? 'active fw-bold shadow-sm' : 'text-dark hover-bg-light' }}">
                    <svg style="width: 20px; height: 20px;" class="me-2 d-inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    {{ __('Barang') }}
                </a>
            </li>
        </ul>
    </div>
    <div class="p-3 border-top">
        <div class="d-flex align-items-center mb-3 px-2 text-dark">
            <svg style="width: 24px; height: 24px;" class="me-2 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <div>
                <div class="fw-bold" style="line-height: 1;">{{ Auth::user()->name }}</div>
                <small class="text-muted">{{ Auth::user()->email }}</small>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="d-block w-100">
            @csrf
            <button type="submit" class="btn btn-outline-danger w-100 d-flex align-items-center justify-content-center fw-semibold shadow-sm">
                <svg style="width: 18px; height: 18px;" class="me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</nav>

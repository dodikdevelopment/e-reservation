<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bali Hotel')</title>
    <meta name="description" content="Bali Hotel Management System">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style type="text/tailwindcss">
        @theme inline {
            --color-primary: #EF3F09;
            --color-primary-hover: #d63608;
            --color-foreground: #0C1C3C;
            --color-muted: #F7F7F7;
            --color-border: #DCDEDD;
            --radius-card: 20px;
            --radius-button: 16px;
        }
        :root {
            --primary: #EF3F09;
            --primary-hover: #d63608;
            --foreground: #0C1C3C;
            --muted: #F7F7F7;
            --border: #DCDEDD;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>

<body class="font-sans bg-white min-h-screen overflow-x-hidden">

    <!-- Mobile Overlay -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-40 lg:hidden hidden" onclick="toggleSidebar()"></div>

    <div class="flex min-h-screen">
        <!-- SIDEBAR -->
        <aside id="sidebar" class="w-64 bg-muted fixed inset-y-0 left-0 flex flex-col z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-300">
            <!-- Logo Section -->
            <div class="px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-primary rounded-full flex items-center justify-center">
                            <i data-lucide="palm-tree" class="w-7 h-7 text-white"></i>
                        </div>
                        <div>
                            <h1 class="text-foreground text-lg font-bold">Bali Hotel</h1>
                            <p class="text-foreground text-xs font-normal">Management</p>
                        </div>
                    </div>
                    <button onclick="toggleSidebar()" aria-label="Close sidebar" class="lg:hidden p-2 rounded-lg hover:bg-gray-200 cursor-pointer transition-all duration-200">
                        <i data-lucide="x" class="w-5 h-5 text-gray-600"></i>
                    </button>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 px-6 py-4 space-y-6 overflow-y-auto">
                @auth
                <div>
                    <h3 class="text-foreground text-xs font-semibold uppercase tracking-wider mb-3">Menu</h3>
                    <div class="space-y-1">
                        @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="group cursor-pointer">
                            <div class="flex items-center gap-2.5 px-4 py-3 rounded-card {{ request()->routeIs('admin.dashboard') ? 'bg-primary text-white' : 'hover:bg-gray-100 text-gray-600' }}">
                                <i data-lucide="home" class="w-5 h-5 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'group-hover:text-primary' }}"></i>
                                <span class="{{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-foreground group-hover:text-primary' }}">Dashboard</span>
                            </div>
                        </a>
                        <a href="{{ route('admin.members.index') }}" class="group cursor-pointer">
                            <div class="flex items-center gap-2.5 px-4 py-3 rounded-card {{ request()->routeIs('admin.members.*') ? 'bg-primary text-white' : 'hover:bg-gray-100 text-gray-600' }}">
                                <i data-lucide="users" class="w-5 h-5 {{ request()->routeIs('admin.members.*') ? 'text-white' : 'group-hover:text-primary' }}"></i>
                                <span class="{{ request()->routeIs('admin.members.*') ? 'text-white' : 'text-foreground group-hover:text-primary' }}">Members</span>
                            </div>
                        </a>
                        <a href="{{ route('admin.rooms.index') }}" class="group cursor-pointer">
                            <div class="flex items-center gap-2.5 px-4 py-3 rounded-card {{ request()->routeIs('admin.rooms.*') ? 'bg-primary text-white' : 'hover:bg-gray-100 text-gray-600' }}">
                                <i data-lucide="bed-double" class="w-5 h-5 {{ request()->routeIs('admin.rooms.*') ? 'text-white' : 'group-hover:text-primary' }}"></i>
                                <span class="{{ request()->routeIs('admin.rooms.*') ? 'text-white' : 'text-foreground group-hover:text-primary' }}">Rooms</span>
                            </div>
                        </a>
                        <a href="{{ route('admin.facilities.index') }}" class="group cursor-pointer">
                            <div class="flex items-center gap-2.5 px-4 py-3 rounded-card {{ request()->routeIs('admin.facilities.*') ? 'bg-primary text-white' : 'hover:bg-gray-100 text-gray-600' }}">
                                <i data-lucide="utensils" class="w-5 h-5 {{ request()->routeIs('admin.facilities.*') ? 'text-white' : 'group-hover:text-primary' }}"></i>
                                <span class="{{ request()->routeIs('admin.facilities.*') ? 'text-white' : 'text-foreground group-hover:text-primary' }}">Facilities</span>
                            </div>
                        </a>
                        <a href="{{ route('admin.bookings.index') }}" class="group cursor-pointer">
                            <div class="flex items-center gap-2.5 px-4 py-3 rounded-card {{ request()->routeIs('admin.bookings.*') ? 'bg-primary text-white' : 'hover:bg-gray-100 text-gray-600' }}">
                                <i data-lucide="calendar-check" class="w-5 h-5 {{ request()->routeIs('admin.bookings.*') ? 'text-white' : 'group-hover:text-primary' }}"></i>
                                <span class="{{ request()->routeIs('admin.bookings.*') ? 'text-white' : 'text-foreground group-hover:text-primary' }}">Bookings</span>
                            </div>
                        </a>
                        @if(auth()->user()->isSuperAdmin())
                        <a href="{{ route('superadmin.admins.index') }}" class="group cursor-pointer">
                            <div class="flex items-center gap-2.5 px-4 py-3 rounded-card {{ request()->routeIs('superadmin.admins.*') ? 'bg-primary text-white' : 'hover:bg-gray-100 text-gray-600' }}">
                                <i data-lucide="user-cog" class="w-5 h-5 {{ request()->routeIs('superadmin.admins.*') ? 'text-white' : 'group-hover:text-primary' }}"></i>
                                <span class="{{ request()->routeIs('superadmin.admins.*') ? 'text-white' : 'text-foreground group-hover:text-primary' }}">Admins</span>
                            </div>
                        </a>
                        <a href="{{ route('superadmin.transfers.index') }}" class="group cursor-pointer">
                            <div class="flex items-center gap-2.5 px-4 py-3 rounded-card {{ request()->routeIs('superadmin.transfers.*') ? 'bg-primary text-white' : 'hover:bg-gray-100 text-gray-600' }}">
                                <i data-lucide="arrow-right-left" class="w-5 h-5 {{ request()->routeIs('superadmin.transfers.*') ? 'text-white' : 'group-hover:text-primary' }}"></i>
                                <span class="{{ request()->routeIs('superadmin.transfers.*') ? 'text-white' : 'text-foreground group-hover:text-primary' }}">Transfer Report</span>
                            </div>
                        </a>
                        @endif
                        @else
                        <a href="{{ route('member.dashboard') }}" class="group cursor-pointer">
                            <div class="flex items-center gap-2.5 px-4 py-3 rounded-card {{ request()->routeIs('member.dashboard') ? 'bg-primary text-white' : 'hover:bg-gray-100 text-gray-600' }}">
                                <i data-lucide="layout-dashboard" class="w-5 h-5 {{ request()->routeIs('member.dashboard') ? 'text-white' : 'group-hover:text-primary' }}"></i>
                                <span class="{{ request()->routeIs('member.dashboard') ? 'text-white' : 'text-foreground group-hover:text-primary' }}">Dashboard</span>
                            </div>
                        </a>
                        <a href="{{ route('member.profile') }}" class="group cursor-pointer">
                            <div class="flex items-center gap-2.5 px-4 py-3 rounded-card {{ request()->routeIs('member.profile') ? 'bg-primary text-white' : 'hover:bg-gray-100 text-gray-600' }}">
                                <i data-lucide="user" class="w-5 h-5 {{ request()->routeIs('member.profile') ? 'text-white' : 'group-hover:text-primary' }}"></i>
                                <span class="{{ request()->routeIs('member.profile') ? 'text-white' : 'text-foreground group-hover:text-primary' }}">Profile</span>
                            </div>
                        </a>
                        <a href="{{ route('member.timeshare') }}" class="group cursor-pointer">
                            <div class="flex items-center gap-2.5 px-4 py-3 rounded-card {{ request()->routeIs('member.timeshare') ? 'bg-primary text-white' : 'hover:bg-gray-100 text-gray-600' }}">
                                <i data-lucide="calendar" class="w-5 h-5 {{ request()->routeIs('member.timeshare') ? 'text-white' : 'group-hover:text-primary' }}"></i>
                                <span class="{{ request()->routeIs('member.timeshare') ? 'text-white' : 'text-foreground group-hover:text-primary' }}">Time Share</span>
                            </div>
                        </a>
                        <a href="{{ route('member.billing') }}" class="group cursor-pointer">
                            <div class="flex items-center gap-2.5 px-4 py-3 rounded-card {{ request()->routeIs('member.billing') ? 'bg-primary text-white' : 'hover:bg-gray-100 text-gray-600' }}">
                                <i data-lucide="credit-card" class="w-5 h-5 {{ request()->routeIs('member.billing') ? 'text-white' : 'group-hover:text-primary' }}"></i>
                                <span class="{{ request()->routeIs('member.billing') ? 'text-white' : 'text-foreground group-hover:text-primary' }}">Billing</span>
                            </div>
                        </a>
                        <a href="{{ route('rooms.index') }}" class="group cursor-pointer">
                            <div class="flex items-center gap-2.5 px-4 py-3 rounded-card {{ request()->routeIs('rooms.*') ? 'bg-primary text-white' : 'hover:bg-gray-100 text-gray-600' }}">
                                <i data-lucide="bed-double" class="w-5 h-5 {{ request()->routeIs('rooms.*') ? 'text-white' : 'group-hover:text-primary' }}"></i>
                                <span class="{{ request()->routeIs('rooms.*') ? 'text-white' : 'text-foreground group-hover:text-primary' }}">Book Room</span>
                            </div>
                        </a>
                        <a href="{{ route('member.bookings.index') }}" class="group cursor-pointer">
                            <div class="flex items-center gap-2.5 px-4 py-3 rounded-card {{ request()->routeIs('member.bookings.*') ? 'bg-primary text-white' : 'hover:bg-gray-100 text-gray-600' }}">
                                <i data-lucide="list-checks" class="w-5 h-5 {{ request()->routeIs('member.bookings.*') ? 'text-white' : 'group-hover:text-primary' }}"></i>
                                <span class="{{ request()->routeIs('member.bookings.*') ? 'text-white' : 'text-foreground group-hover:text-primary' }}">My Bookings</span>
                            </div>
                        </a>
                        @endif
                    </div>
                </div>
                @endauth
            </nav>

            <!-- User Profile at Bottom -->
            <div class="px-6 pb-6 mt-auto">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-gray-300 rounded-full flex items-center justify-center">
                        <i data-lucide="user" class="w-6 h-6 text-gray-600"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        @auth
                        <p class="text-foreground text-base font-semibold truncate">{{ auth()->user()->name }}</p>
                        <p class="text-foreground text-sm font-normal truncate">{{ auth()->user()->email }}</p>
                        @else
                        <p class="text-foreground text-base font-semibold truncate">Guest</p>
                        @endauth
                    </div>
                    @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="p-2 text-gray-500 hover:text-red-500">
                            <i data-lucide="log-out" class="w-5 h-5"></i>
                        </button>
                    </form>
                    @endauth
                </div>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 lg:ml-64 p-4 md:p-5 bg-white min-h-screen overflow-x-hidden">
            <!-- Mobile Header -->
            <div class="lg:hidden flex items-center justify-between mb-6 bg-muted rounded-card p-4">
                <button onclick="toggleSidebar()" aria-label="Open menu" class="p-2 rounded-lg hover:bg-gray-200 cursor-pointer transition-all duration-200">
                    <i data-lucide="menu" class="w-6 h-6 text-foreground"></i>
                </button>
                <h1 class="text-foreground text-lg font-bold">Bali Hotel</h1>
                <div class="w-10"></div>
            </div>

            @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-button flex items-center gap-2">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            @if(session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-button flex items-center gap-2">
                <i data-lucide="alert-circle" class="w-5 h-5"></i>
                <span>{{ session('error') }}</span>
            </div>
            @endif

            @yield('content')

        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();
        });

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
            document.body.classList.toggle('overflow-hidden');
        }
    </script>
</body>

</html>
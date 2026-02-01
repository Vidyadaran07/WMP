<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard - WMP Creative Agency')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        html, body { height: 100%; }
        /* Sidebar scrollbar */
        /* Enhance sidebar scroll behavior */
        .custom-scroll { -webkit-overflow-scrolling: touch; overscroll-behavior: contain; }
        .custom-scroll::-webkit-scrollbar { width: 8px; }
        .custom-scroll::-webkit-scrollbar-thumb { background-color: rgba(0,0,0,0.25); border-radius: 8px; }
        .custom-scroll::-webkit-scrollbar-track { background-color: transparent; }
        .admin-safe-area { width: 100%; }
        @media (min-width: 1024px) {
            .admin-safe-area {
                padding-left: 19rem !important;
                padding-right: 2.5rem !important;
            }
        }
        @media (min-width: 1280px) {
            .admin-safe-area {
                padding-left: 22rem !important;
                padding-right: 3rem !important;
            }
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen bg-gray-100">
        <!-- Sidebar -->
        <aside id="sidebar" class="bg-gray-900 w-72 fixed h-screen overflow-y-auto overflow-x-hidden transition-transform duration-300 transform -translate-x-full lg:translate-x-0 z-30 custom-scroll pr-1">
            <!-- Sidebar Header -->
            <div class="flex items-center justify-between h-16 px-6 bg-gray-900 border-b border-gray-800">
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-white">WMP</span>
                </div>
                <button id="sidebar-toggle" class="lg:hidden text-gray-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Sidebar Navigation -->
            <nav class="px-4 py-5" x-data="{ 
                openServices: {{ request()->routeIs('admin.services*') || request()->routeIs('admin.service-*') ? 'true' : 'false' }},
                openProducts: {{ request()->routeIs('admin.products*') || request()->routeIs('admin.product-*') ? 'true' : 'false' }} 
            }">
                <div class="space-y-1.5">
                    <!-- Dashboard -->
                    <a href="{{ route('admin.dashboard') }}" class="relative flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-gray-800 text-white' : '' }}">
                        @if (request()->routeIs('admin.dashboard'))
                            <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                        @endif
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        <span class="font-medium">Dashboard</span>
                    </a>

                    <!-- Business Management -->
                    <div class="pt-3">
                        <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Business Management</p>
                        <!-- Services root toggle -->
                        <button type="button" @click="openServices = !openServices" class="relative w-full flex items-center justify-between px-4 py-3 text-left text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition {{ request()->routeIs('admin.services*') || request()->routeIs('admin.service-*') ? 'bg-gray-800 text-white' : '' }}">
                            @if (request()->routeIs('admin.services*') || request()->routeIs('admin.service-*'))
                                <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                            @endif
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2z"></path>
                                </svg>
                                <span>Services</span>
                            </span>
                            <svg :class="{'rotate-180': openServices}" class="w-4 h-4 text-gray-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        
                        <!-- Services submenu -->
                        <div class="mt-1" x-show="openServices" x-collapse>
                            <ul class="space-y-0.5 border-l border-gray-800 ml-6 pl-3">
                                <li>
                                    <a href="{{ route('admin.services.index') }}" class="relative flex items-center px-3 py-2 text-sm text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition {{ request()->routeIs('admin.services.index') ? 'bg-gray-800 text-white' : '' }}">
                                        @if (request()->routeIs('admin.services.index'))
                                            <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                                        @endif
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                                        <span>All Services</span>
                                    </a>
                                </li>
                                <li>
                            <a href="{{ route('admin.service-categories.index') }}" class="flex items-center px-3 py-2 text-sm text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition {{ request()->routeIs('admin.service-categories*') ? 'bg-gray-800 text-white' : '' }}">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                                <span>Categories</span>
                            </a>
                                </li>
                                <li>
                            <a href="{{ route('admin.service-sub-categories.index') }}" class="flex items-center px-3 py-2 text-sm text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition {{ request()->routeIs('admin.service-sub-categories*') ? 'bg-gray-800 text-white' : '' }}">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                                <span>Subcategories</span>
                            </a>
                                </li>
                                <li>
                            <a href="{{ route('admin.service-tags.index') }}" class="flex items-center px-3 py-2 text-sm text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition {{ request()->routeIs('admin.service-tags*') ? 'bg-gray-800 text-white' : '' }}">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                                <span>Tags</span>
                            </a>
                                </li>
                            </ul>
                        </div>
                        
                        <button type="button" @click="openProducts = !openProducts" class="relative w-full flex items-center justify-between px-4 py-3 text-left text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition mt-1 {{ request()->routeIs('admin.products*') || request()->routeIs('admin.product-*') ? 'bg-gray-800 text-white' : '' }}">
                            @if (request()->routeIs('admin.products*') || request()->routeIs('admin.product-*'))
                                <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                            @endif
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                                <span>Products</span>
                            </span>
                            <svg :class="{'rotate-180': openProducts}" class="w-4 h-4 text-gray-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        
                        <!-- Product submenu -->
                        <div class="mt-1" x-show="openProducts" x-collapse>
                            <ul class="space-y-0.5 border-l border-gray-800 ml-6 pl-3">
                                <li>
                                    <a href="{{ route('admin.products.index') }}" class="relative flex items-center px-3 py-2 text-sm text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition {{ request()->routeIs('admin.products.index') ? 'bg-gray-800 text-white' : '' }}">
                                        @if (request()->routeIs('admin.products.index'))
                                            <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                                        @endif
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                                        <span>All Products</span>
                                    </a>
                                </li>
                                <li>
                            <a href="{{ route('admin.product-categories.index') }}" class="flex items-center px-3 py-2 text-sm text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition {{ request()->routeIs('admin.product-categories*') ? 'bg-gray-800 text-white' : '' }}">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                                <span>Categories</span>
                            </a>
                                </li>
                                <li>
                            <a href="{{ route('admin.product-sub-categories.index') }}" class="flex items-center px-3 py-2 text-sm text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition {{ request()->routeIs('admin.product-sub-categories*') ? 'bg-gray-800 text-white' : '' }}">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                                <span>Subcategories</span>
                            </a>
                                </li>
                                <li>
                            <a href="{{ route('admin.product-tags.index') }}" class="flex items-center px-3 py-2 text-sm text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition {{ request()->routeIs('admin.product-tags*') ? 'bg-gray-800 text-white' : '' }}">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                                <span>Tags</span>
                            </a>
                                </li>
                            </ul>
                        </div>
                        
                        <a href="{{ route('admin.leads.index') }}" class="relative flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition mt-1 {{ request()->routeIs('admin.leads*') ? 'bg-gray-800 text-white' : '' }}">
                            @if (request()->routeIs('admin.leads*'))
                                <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                            @endif
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            <span>Leads & Enquiries</span>
                        </a>
                        
                        <a href="{{ route('admin.quotations.index') }}" class="relative flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition mt-1 {{ request()->routeIs('admin.quotations*') ? 'bg-gray-800 text-white' : '' }}">
                            @if (request()->routeIs('admin.quotations*'))
                                <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                            @endif
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <span>Quotations</span>
                        </a>
                        
                        <a href="{{ route('admin.bills.index') }}" class="relative flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition mt-1 {{ request()->routeIs('admin.bills*') ? 'bg-gray-800 text-white' : '' }}">
                            @if (request()->routeIs('admin.bills*'))
                                <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                            @endif
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            <span>Bills & Invoicing</span>
                        </a>
                        
                        <a href="{{ route('admin.support-tickets.index') }}" class="relative flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition mt-1 {{ request()->routeIs('admin.support-tickets*') ? 'bg-gray-800 text-white' : '' }}">
                            @if (request()->routeIs('admin.support-tickets*'))
                                <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                            @endif
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9.247a4.75 4.75 0 014.75 4.75v.01m-4.75-.01a4.75 4.75 0 00-4.75 4.75v.01M8.228 9.247a4.75 4.75 0 00-4.75 4.75v.01m4.75-.01a4.75 4.75 0 014.75-4.75v.01m-4.75-.01v.01m-4.75-.01v.01m4.75-.01v.01m-4.75-.01v.01M12 18.75a6.75 6.75 0 100-13.5 6.75 6.75 0 000 13.5z"></path>
                            </svg>
                            <span>Support Tickets</span>
                        </a>
                    </div>

                    <!-- Project Management -->
                    <div class="pt-3">
                        <div class="h-px bg-gray-800 my-3"></div>
                        <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Project Management</p>
                        
                        <a href="{{ route('admin.projects.index') }}" class="relative flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition {{ request()->routeIs('admin.projects*') ? 'bg-gray-800 text-white' : '' }}">
                            @if (request()->routeIs('admin.projects*'))
                                <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                            @endif
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                            </svg>
                            <span>Projects</span>
                        </a>
                        
                        <a href="{{ route('admin.tasks.index') }}" class="relative flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition mt-1 {{ request()->routeIs('admin.tasks*') ? 'bg-gray-800 text-white' : '' }}">
                            @if (request()->routeIs('admin.tasks*'))
                                <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                            @endif
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>Tasks</span>
                        </a>
                    </div>

                    <!-- Staff Management -->
                    <div class="pt-3">
                        <div class="h-px bg-gray-800 my-3"></div>
                        <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Staff Management</p>
                        
                        <a href="{{ route('admin.staff.index') }}" class="relative flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition {{ request()->routeIs('admin.staff*') ? 'bg-gray-800 text-white' : '' }}">
                            @if (request()->routeIs('admin.staff*'))
                                <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                            @endif
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H2v-2a3 3 0 015.356-1.857M7 9v.01M7 13v.01M7 17v.01M12 9v.01M12 13v.01M12 17v.01M17 9v.01M17 13v.01"></path>
                            </svg>
                            <span>Staff</span>
                        </a>
                        
                        <a href="{{ route('admin.departments.index') }}" class="relative flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition mt-1 {{ request()->routeIs('admin.departments*') ? 'bg-gray-800 text-white' : '' }}">
                            @if (request()->routeIs('admin.departments*'))
                                <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                            @endif
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            <span>Departments</span>
                        </a>
                    </div>

                    <!-- Settings & Integrations -->
                    <div class="pt-3">
                        <div class="h-px bg-gray-800 my-3"></div>
                        <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Templates</p>
                        <a href="{{ route('admin.email-templates.index') }}" class="relative flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition {{ request()->routeIs('admin.email-templates*') ? 'bg-gray-800 text-white' : '' }}">
                            @if (request()->routeIs('admin.email-templates*'))
                                <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                            @endif
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <span>Email Templates</span>
                        </a>
                        <a href="{{ route('admin.whatsapp-templates.index') }}" class="relative flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition {{ request()->routeIs('admin.whatsapp-templates*') ? 'bg-gray-800 text-white' : '' }}">
                            @if (request()->routeIs('admin.whatsapp-templates*'))
                                <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                            @endif
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                            <span>WhatsApp Templates</span>
                        </a>
                    
                    <!-- Settings & Integrations -->
                    <div class="pt-3">
                        <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Settings & Integrations</p>
                        
                        <a href="{{ route('admin.settings.index') }}" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition {{ request()->routeIs('admin.settings*') ? 'bg-gray-800 text-white' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                            </svg>
                            <span>System Settings</span>
                        </a>
                        
                        <a href="{{ route('admin.settings.razorpay') }}" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition mt-1 {{ request()->routeIs('admin.settings.razorpay*') ? 'bg-gray-800 text-white' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                            </svg>
                            <span>Payment Gateway</span>
                        </a>
                        
                        <a href="{{ route('admin.settings.integrations') }}" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition mt-1 {{ request()->routeIs('admin.settings.integrations*') ? 'bg-gray-800 text-white' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            <span>Google Services</span>
                        </a>
                        
                        <a href="{{ route('admin.drip-campaigns.index') }}" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition mt-1 {{ request()->routeIs('admin.drip-campaigns*') ? 'bg-gray-800 text-white' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <span>Drip Campaigns</span>
                        </a>
                        
                        <a href="{{ route('admin.subscribers.index') }}" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition mt-1 {{ request()->routeIs('admin.subscribers*') ? 'bg-gray-800 text-white' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            <span>Subscribers</span>
                        </a>
                        
                        <a href="{{ route('admin.communications.index') }}" class="relative flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition mt-1 {{ request()->routeIs('admin.communications*') ? 'bg-gray-800 text-white' : '' }}">
                            @if (request()->routeIs('admin.communications*'))
                                <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                            @endif
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            <span>Email & SMS</span>
                        </a>
                        
                        <a href="{{ route('admin.automations.index') }}" class="relative flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition mt-1 {{ request()->routeIs('admin.automations*') ? 'bg-gray-800 text-white' : '' }}">
                            @if (request()->routeIs('admin.automations*'))
                                <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                            @endif
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            <span>Marketing Automation</span>
                        </a>
                    </div>
                </div>
            </nav>
        </aside>

        <!-- Main content -->
        <div class="flex-1 min-h-screen overflow-y-auto transition-all duration-300">
            <div class="admin-safe-area flex flex-col gap-6 px-4 py-6 sm:px-6 lg:px-10 xl:px-12">
                <!-- Top Navigation Bar -->
                <div class="bg-white border border-gray-200 rounded-xl shadow-sm">
                    <div class="px-4 py-4 sm:px-6 lg:px-8 flex items-center justify-between">
                        <!-- Left: Mobile menu toggle and breadcrumbs -->
                        <div class="flex items-center space-x-4">
                            <button id="mobile-sidebar-toggle" class="lg:hidden text-gray-600 hover:text-gray-900">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                                </svg>
                            </button>
                            <div class="hidden lg:flex items-center space-x-2 text-sm text-gray-600">
                                <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-900">Dashboard</a>
                            </div>
                        </div>

                        <!-- Right: Notifications, profile, and settings -->
                        <div class="flex items-center space-x-4">
                        <!-- Notifications -->
                        <div class="relative" x-data="{ open: false, count: 0, alerts: [] }" x-init="
                            async function fetchNotifications() {
                                try {
                                    const response = await fetch('{{ route('admin.notifications.count') }}');
                                    const data = await response.json();
                                    if (data.success) {
                                        count = data.count || 0;
                                    }
                                } catch (error) {
                                    console.error('Error fetching notifications:', error);
                                }
                            }
                            fetchNotifications();
                            setInterval(fetchNotifications, 30000); // Refresh every 30 seconds
                            
                            async function loadAlerts() {
                                try {
                                    const response = await fetch('{{ route('admin.notifications.list') }}');
                                    const data = await response.json();
                                    if (data.success) {
                                        alerts = data.data.alerts || [];
                                    }
                                } catch (error) {
                                    console.error('Error fetching alerts:', error);
                                }
                            }
                            if (open) loadAlerts();
                        ">
                            <button @click="open = !open; if (open) loadAlerts()" class="relative p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                                </svg>
                                <span x-show="count > 0" class="absolute top-0 right-0 block h-5 w-5 rounded-full bg-red-500 text-white text-xs flex items-center justify-center font-semibold" x-text="count > 99 ? '99+' : count" style="display: none;"></span>
                            </button>
                            
                            <!-- Notifications Dropdown -->
                            <div x-show="open" 
                                 @click.away="open = false"
                                 x-transition
                                 class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl border border-gray-200 z-50 max-h-96 overflow-y-auto"
                                 style="display: none;">
                                <div class="p-4 border-b border-gray-200 flex justify-between items-center">
                                    <h3 class="font-semibold text-gray-900">Alerts & Notifications</h3>
                                    <span x-show="count > 0" class="text-xs text-gray-500" x-text="count + ' new'"></span>
                                </div>
                                <div class="divide-y divide-gray-200">
                                    <template x-if="alerts.length === 0">
                                        <div class="p-4 text-center text-gray-500 text-sm">
                                            <p>No alerts at the moment</p>
                                        </div>
                                    </template>
                                    <template x-for="alert in alerts" :key="alert.id || alert.title">
                                        <a :href="alert.link || '#'" class="block p-4 hover:bg-gray-50 transition" :class="alert.priority === 'urgent' ? 'bg-red-50' : alert.priority === 'high' ? 'bg-orange-50' : 'bg-yellow-50'">
                                            <div class="flex items-start">
                                                <div class="flex-1">
                                                    <p class="text-sm font-semibold text-gray-900" x-text="alert.title"></p>
                                                    <p class="text-xs text-gray-600 mt-1" x-text="alert.message"></p>
                                                    <p class="text-xs text-gray-400 mt-1" x-text="alert.created_at ? new Date(alert.created_at).toLocaleString() : ''"></p>
                                                </div>
                                                <span class="text-xs px-2 py-1 rounded" 
                                                      :class="alert.priority === 'urgent' ? 'bg-red-100 text-red-800' : alert.priority === 'high' ? 'bg-orange-100 text-orange-800' : 'bg-yellow-100 text-yellow-800'"
                                                      x-text="alert.priority ? alert.priority.toUpperCase() : 'INFO'"></span>
                                            </div>
                                        </a>
                                    </template>
                                </div>
                                <div class="p-3 border-t border-gray-200 text-center">
                                    <a href="{{ route('admin.dashboard') }}" class="text-sm text-blue-600 hover:text-blue-700">View Dashboard</a>
                                </div>
                            </div>
                        </div>

                        <!-- Profile Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-2 p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition">
                                <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-semibold">
                                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                                </div>
                                <div class="hidden md:block text-left">
                                    <div class="text-sm font-medium text-gray-900">{{ auth()->user()->name ?? 'Admin' }}</div>
                                    <div class="text-xs text-gray-500">{{ ucfirst(auth()->user()->role ?? 'Admin') }}</div>
                                </div>
                                <svg class="w-4 h-4 hidden md:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <!-- Dropdown Menu -->
                            <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile Settings</a>
                                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Preferences</a>
                                <div class="border-t border-gray-200"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Logout</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Page Content -->
                <div class="bg-white/60 backdrop-blur-sm rounded-xl shadow-sm border border-gray-200/60">
                    <div class="px-4 py-6 sm:px-6 lg:px-8 xl:px-10">
                        <div class="w-full">
                            @yield('content')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar Overlay (Mobile) -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 hidden z-20 lg:hidden"></div>

    @yield('scripts')
    
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        // Mobile sidebar toggle
        document.getElementById('mobile-sidebar-toggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
            document.getElementById('sidebar-overlay').classList.toggle('hidden');
        });
        
        document.getElementById('sidebar-toggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.add('-translate-x-full');
            document.getElementById('sidebar-overlay').classList.add('hidden');
        });
        
        document.getElementById('sidebar-overlay')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.add('-translate-x-full');
            this.classList.add('hidden');
        });
    </script>
</body>
</html>


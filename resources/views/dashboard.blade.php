<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <style>
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            transition: all 0.2s ease;
        }

        .stat-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }

        .stat-icon.blue {
            background: linear-gradient(135deg, #1e3a5f, #2d5a8a);
        }

        .stat-icon.amber {
            background: linear-gradient(135deg, #f59e0b, #fbbf24);
        }

        .stat-icon.green {
            background: linear-gradient(135deg, #10b981, #34d399);
        }

        .stat-icon.red {
            background: linear-gradient(135deg, #ef4444, #f87171);
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.25rem;
        }

        .stat-label {
            color: #64748b;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .workload-bar {
            display: flex;
            gap: 1rem;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .workload-bar:last-child {
            border-bottom: none;
        }

        .workload-label {
            min-width: 120px;
            font-weight: 500;
            color: #1e293b;
        }

        .workload-progress {
            flex: 1;
            height: 8px;
            background: #f1f5f9;
            border-radius: 100px;
            overflow: hidden;
        }

        .workload-fill {
            height: 100%;
            border-radius: 100px;
            transition: width 0.3s ease;
        }

        .workload-fill.optimal {
            background: linear-gradient(90deg, #10b981, #34d399);
        }

        .workload-fill.warning {
            background: linear-gradient(90deg, #f59e0b, #fbbf24);
        }

        .workload-fill.overload {
            background: linear-gradient(90deg, #ef4444, #f87171);
        }

        .workload-value {
            min-width: 80px;
            text-align: right;
            font-weight: 600;
            font-size: 0.875rem;
        }

        .request-item {
            display: flex;
            align-items: center;
            padding: 1rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .request-item:last-child {
            border-bottom: none;
        }

        .request-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #1e3a5f, #2d5a8a);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            margin-right: 1rem;
        }

        .request-info {
            flex: 1;
        }

        .request-name {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.125rem;
        }

        .request-type {
            font-size: 0.875rem;
            color: #64748b;
        }

        .request-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 100px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .request-badge.pending {
            background: #fef3c7;
            color: #92400e;
        }

        .section-title {
            font-size: 1.125rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 1.5rem;
        }
    </style>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Faculty -->
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div class="stat-value">24</div>
                    <div class="stat-label">Total Faculty</div>
                </div>

                <!-- Active Subjects -->
                <div class="stat-card">
                    <div class="stat-icon amber">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div class="stat-value">10</div>
                    <div class="stat-label">Active Subjects</div>
                </div>

                <!-- Pending Requests -->
                <div class="stat-card">
                    <div class="stat-icon green">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div class="stat-value">0</div>
                    <div class="stat-label">Pending Requests</div>
                </div>

                <!-- Departments -->
                <div class="stat-card">
                    <div class="stat-icon red">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div class="stat-value">5</div>
                    <div class="stat-label">Departments</div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Workload Distribution -->
                <div class="lg:col-span-2">
                    <div class="stat-card">
                        <h3 class="section-title">Workload Distribution by Department</h3>
                        
                        <div class="workload-bar">
                            <span class="workload-label">Computer Science</span>
                            <div class="workload-progress">
                                <div class="workload-fill optimal" style="width: 75%;"></div>
                            </div>
                            <span class="workload-value" style="color: #10b981;">0 faculty</span>
                        </div>

                        <div class="workload-bar">
                            <span class="workload-label">Engineering</span>
                            <div class="workload-progress">
                                <div class="workload-fill optimal" style="width: 83%;"></div>
                            </div>
                            <span class="workload-value" style="color: #10b981;">5 faculty</span>
                        </div>

                        <div class="workload-bar">
                            <span class="workload-label">Business Admin</span>
                            <div class="workload-progress">
                                <div class="workload-fill warning" style="width: 65%;"></div>
                            </div>
                            <span class="workload-value" style="color: #f59e0b;">0 faculty</span>
                        </div>

                        <div class="workload-bar">
                            <span class="workload-label">Arts & Sciences</span>
                            <div class="workload-progress">
                                <div class="workload-fill optimal" style="width: 70%;"></div>
                            </div>
                            <span class="workload-value" style="color: #10b981;">5 faculty</span>
                        </div>

                        <div class="workload-bar">
                            <span class="workload-label">Education</span>
                            <div class="workload-progress">
                                <div class="workload-fill overload" style="width: 55%;"></div>
                            </div>
                            <span class="workload-value" style="color: #ef4444;">0 faculty</span>
                        </div>

                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <a href="#" class="text-sm font-semibold text-blue-600 hover:text-blue-700">
                                View all departments →
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Recent Requests -->
                <div class="lg:col-span-1">
                    <div class="stat-card">
                        <h3 class="section-title">Recent Requests</h3>
                        
                        <div style="text-align: center; padding: 3rem 1rem; color: #94a3b8;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" style="margin: 0 auto 1rem;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <p style="font-size: 0.875rem;">No recent requests.</p>
                        </div>

                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <a href="#" class="text-sm font-semibold text-blue-600 hover:text-blue-700">
                                View all →
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
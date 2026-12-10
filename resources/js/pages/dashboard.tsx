<<<<<<< HEAD

import { Head } from '@inertiajs/react';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
=======
import { PlaceholderPattern } from '@/components/ui/placeholder-pattern';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/react';
>>>>>>> 32205a5 (deployment)

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];

<<<<<<< HEAD
const statistics = [
    {
        title: 'Total Farmers',
        value: '250',
        icon: '👨‍🌾',
        description: 'Registered farmers',
        color: 'bg-blue-100 text-blue-700',
    },
    {
        title: 'Grain Deposits',
        value: '128',
        icon: '🌾',
        description: 'Recorded deposits',
        color: 'bg-green-100 text-green-700',
    },
    {
        title: 'Silo Bins',
        value: '35',
        icon: '🏭',
        description: 'Available storage bins',
        color: 'bg-orange-100 text-orange-700',
    },
    {
        title: 'Quality Inspections',
        value: '96',
        icon: '📋',
        description: 'Inspections recorded',
        color: 'bg-purple-100 text-purple-700',
    },
];

const recentDeposits = [
    {
        id: 'DEP-001',
        farmer: 'Juan Dela Cruz',
        grain: 'Rice',
        weight: '2,500 kg',
        bin: 'BIN-01',
        status: 'Accepted',
    },
    {
        id: 'DEP-002',
        farmer: 'Pedro Santos',
        grain: 'Corn',
        weight: '3,000 kg',
        bin: 'BIN-02',
        status: 'Accepted',
    },
    {
        id: 'DEP-003',
        farmer: 'Maria Garcia',
        grain: 'Rice',
        weight: '1,800 kg',
        bin: 'BIN-03',
        status: 'Pending',
    },
    {
        id: 'DEP-004',
        farmer: 'Jose Reyes',
        grain: 'Corn',
        weight: '2,200 kg',
        bin: 'BIN-04',
        status: 'Rejected',
    },
];

=======
>>>>>>> 32205a5 (deployment)
export default function Dashboard() {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Dashboard" />
<<<<<<< HEAD

            <div className="min-h-screen bg-gray-50 p-4 md:p-8">

                {/* Welcome Section */}
                <div className="mb-8">
                    <h1 className="text-3xl font-bold text-gray-800">
                        Grain Silo Dashboard
                    </h1>

                    <p className="mt-2 text-gray-500">
                        Welcome to the Regional Agricultural Grain Silo
                        Storage & Quality Log System.
                    </p>
                </div>

                {/* Statistics Cards */}
                <div className="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
                    {statistics.map((item) => (
                        <div
                            key={item.title}
                            className="rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md"
                        >
                            <div className="flex items-center justify-between">
                                <div>
                                    <p className="text-sm font-medium text-gray-500">
                                        {item.title}
                                    </p>

                                    <h2 className="mt-2 text-3xl font-bold text-gray-800">
                                        {item.value}
                                    </h2>

                                    <p className="mt-2 text-xs text-gray-400">
                                        {item.description}
                                    </p>
                                </div>

                                <div className={`rounded-xl p-4 text-3xl ${item.color}`}>
                                    {item.icon}
                                </div>
                            </div>
                        </div>
                    ))}
                </div>

                {/* Main Content */}
                <div className="grid grid-cols-1 gap-6 xl:grid-cols-3">

                    {/* Recent Deposits */}
                    <div className="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm xl:col-span-2">

                        <div className="flex items-center justify-between border-b border-gray-100 p-6">
                            <div>
                                <h2 className="text-lg font-bold text-gray-800">
                                    Recent Grain Deposits
                                </h2>

                                <p className="mt-1 text-sm text-gray-500">
                                    Latest recorded grain storage transactions
                                </p>
                            </div>

                            <span className="rounded-lg bg-green-100 px-3 py-2 text-xs font-semibold text-green-700">
                                Recent Records
                            </span>
                        </div>

                        <div className="overflow-x-auto">
                            <table className="w-full text-left text-sm">
                                <thead className="bg-gray-50 text-xs uppercase text-gray-500">
                                    <tr>
                                        <th className="px-6 py-4">Deposit ID</th>
                                        <th className="px-6 py-4">Farmer</th>
                                        <th className="px-6 py-4">Grain</th>
                                        <th className="px-6 py-4">Weight</th>
                                        <th className="px-6 py-4">Status</th>
                                    </tr>
                                </thead>

                                <tbody className="divide-y divide-gray-100">
                                    {recentDeposits.map((deposit) => (
                                        <tr
                                            key={deposit.id}
                                            className="transition hover:bg-gray-50"
                                        >
                                            <td className="whitespace-nowrap px-6 py-4 font-semibold text-gray-700">
                                                {deposit.id}
                                            </td>

                                            <td className="whitespace-nowrap px-6 py-4 text-gray-600">
                                                {deposit.farmer}
                                            </td>

                                            <td className="px-6 py-4 text-gray-600">
                                                {deposit.grain}
                                            </td>

                                            <td className="whitespace-nowrap px-6 py-4 text-gray-600">
                                                {deposit.weight}
                                            </td>

                                            <td className="px-6 py-4">
                                                <span
                                                    className={`rounded-full px-3 py-1 text-xs font-semibold ${
                                                        deposit.status === 'Accepted'
                                                            ? 'bg-green-100 text-green-700'
                                                            : deposit.status === 'Pending'
                                                              ? 'bg-yellow-100 text-yellow-700'
                                                              : 'bg-red-100 text-red-700'
                                                    }`}
                                                >
                                                    {deposit.status}
                                                </span>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {/* Storage Information */}
                    <div className="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                        <h2 className="text-lg font-bold text-gray-800">
                            Storage Information
                        </h2>

                        <p className="mt-1 text-sm text-gray-500">
                            Grain storage overview
                        </p>

                        <div className="mt-6 space-y-6">

                            <div>
                                <div className="mb-2 flex justify-between">
                                    <span className="text-sm text-gray-600">
                                        Rice Storage
                                    </span>
                                    <span className="text-sm font-semibold text-gray-800">
                                        75%
                                    </span>
                                </div>

                                <div className="h-3 overflow-hidden rounded-full bg-gray-100">
                                    <div className="h-full w-[75%] rounded-full bg-green-500"></div>
                                </div>
                            </div>

                            <div>
                                <div className="mb-2 flex justify-between">
                                    <span className="text-sm text-gray-600">
                                        Corn Storage
                                    </span>
                                    <span className="text-sm font-semibold text-gray-800">
                                        60%
                                    </span>
                                </div>

                                <div className="h-3 overflow-hidden rounded-full bg-gray-100">
                                    <div className="h-full w-[60%] rounded-full bg-yellow-500"></div>
                                </div>
                            </div>

                            <div>
                                <div className="mb-2 flex justify-between">
                                    <span className="text-sm text-gray-600">
                                        Available Capacity
                                    </span>
                                    <span className="text-sm font-semibold text-gray-800">
                                        40%
                                    </span>
                                </div>

                                <div className="h-3 overflow-hidden rounded-full bg-gray-100">
                                    <div className="h-full w-[40%] rounded-full bg-blue-500"></div>
                                </div>
                            </div>

                        </div>

                        <div className="mt-8 rounded-lg bg-green-50 p-4">
                            <p className="text-sm font-semibold text-green-800">
                                Storage Monitoring
                            </p>

                            <p className="mt-1 text-xs text-green-700">
                                Monitor grain capacity and quality to
                                maintain proper storage conditions.
                            </p>
                        </div>
                    </div>
                </div>

                {/* Bottom Information */}
                <div className="mt-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                    <h2 className="text-lg font-bold text-gray-800">
                        System Information
                    </h2>

                    <p className="mt-2 text-sm text-gray-500">
                        Manage farmers, grain types, silo bins, grain
                        deposits, and quality inspections in one system.
                    </p>

                    <div className="mt-4 flex flex-wrap gap-3">
                        <span className="rounded-lg bg-blue-50 px-4 py-2 text-sm text-blue-700">
                            Farmer Management
                        </span>

                        <span className="rounded-lg bg-green-50 px-4 py-2 text-sm text-green-700">
                            Grain Management
                        </span>

                        <span className="rounded-lg bg-orange-50 px-4 py-2 text-sm text-orange-700">
                            Silo Management
                        </span>

                        <span className="rounded-lg bg-purple-50 px-4 py-2 text-sm text-purple-700">
                            Quality Monitoring
                        </span>
                    </div>
                </div>

=======
            <div className="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">
                <div className="grid auto-rows-min gap-4 md:grid-cols-3">
                    <div className="border-sidebar-border/70 dark:border-sidebar-border relative aspect-video overflow-hidden rounded-xl border">
                        <PlaceholderPattern className="absolute inset-0 size-full stroke-neutral-900/20 dark:stroke-neutral-100/20" />
                    </div>
                    <div className="border-sidebar-border/70 dark:border-sidebar-border relative aspect-video overflow-hidden rounded-xl border">
                        <PlaceholderPattern className="absolute inset-0 size-full stroke-neutral-900/20 dark:stroke-neutral-100/20" />
                    </div>
                    <div className="border-sidebar-border/70 dark:border-sidebar-border relative aspect-video overflow-hidden rounded-xl border">
                        <PlaceholderPattern className="absolute inset-0 size-full stroke-neutral-900/20 dark:stroke-neutral-100/20" />
                    </div>
                </div>
                <div className="border-sidebar-border/70 dark:border-sidebar-border relative min-h-[100vh] flex-1 rounded-xl border md:min-h-min">
                    <PlaceholderPattern className="absolute inset-0 size-full stroke-neutral-900/20 dark:stroke-neutral-100/20" />
                </div>
>>>>>>> 32205a5 (deployment)
            </div>
        </AppLayout>
    );
}

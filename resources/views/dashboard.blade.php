
<x-layouts::app :title="__('Dashboard')">

    <div class="flex flex-col gap-6 p-4 md:p-6">

        {{-- WELCOME BANNER --}}
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-indigo-700 via-blue-600 to-cyan-500 p-8 text-white shadow-lg">

            <div class="relative z-10 max-w-xl">
                <p class="text-sm font-medium text-blue-100">
                    STUDENT ENROLLMENT MANAGEMENT SYSTEM
                </p>

                <h1 class="mt-3 text-3xl font-bold md:text-4xl">
                    Welcome to your Dashboard!
                </h1>

                <p class="mt-3 text-sm text-blue-100">
                    Manage students, courses, enrollments and payments
                    all in one place.
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ url('/students') }}"
                       class="rounded-lg bg-white px-5 py-2.5 text-sm font-semibold text-indigo-700 hover:bg-blue-50">
                        Manage Students
                    </a>

                    <a href="{{ url('/courses') }}"
                       class="rounded-lg border border-white/50 px-5 py-2.5 text-sm font-semibold text-white hover:bg-white/10">
                        View Courses
                    </a>
                </div>
            </div>

            <div class="absolute -right-10 -top-16 h-64 w-64 rounded-full bg-white/10"></div>
            <div class="absolute -bottom-24 right-32 h-64 w-64 rounded-full bg-white/10"></div>

        </div>


        {{-- STATISTICS CARDS --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

            {{-- STUDENTS --}}
            <div class="rounded-xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-neutral-500">Total Students</p>
                        <h2 class="mt-2 text-3xl font-bold text-neutral-800 dark:text-white">
                            {{ \App\Models\Student::count() }}
                        </h2>
                    </div>

                    <div class="rounded-xl bg-blue-100 p-4 text-2xl">
                        🎓
                    </div>
                </div>
                <p class="mt-4 text-sm text-blue-600">Registered students</p>
            </div>


            {{-- COURSES --}}
            <div class="rounded-xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-neutral-500">Total Courses</p>
                        <h2 class="mt-2 text-3xl font-bold text-neutral-800 dark:text-white">
                            {{ \App\Models\Course::count() }}
                        </h2>
                    </div>

                    <div class="rounded-xl bg-purple-100 p-4 text-2xl">
                        📚
                    </div>
                </div>
                <p class="mt-4 text-sm text-purple-600">Available courses</p>
            </div>


            {{-- ENROLLMENTS --}}
            <div class="rounded-xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-neutral-500">Total Enrollments</p>
                        <h2 class="mt-2 text-3xl font-bold text-neutral-800 dark:text-white">
                            {{ \App\Models\Enrollment::count() }}
                        </h2>
                    </div>

                    <div class="rounded-xl bg-green-100 p-4 text-2xl">
                        📝
                    </div>
                </div>
                <p class="mt-4 text-sm text-green-600">Student enrollments</p>
            </div>


            {{-- PAYMENTS --}}
            <div class="rounded-xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-neutral-500">Total Payments</p>
                        <h2 class="mt-2 text-3xl font-bold text-neutral-800 dark:text-white">
                            {{ \App\Models\Payment::count() }}
                        </h2>
                    </div>

                    <div class="rounded-xl bg-orange-100 p-4 text-2xl">
                        💰
                    </div>
                </div>
                <p class="mt-4 text-sm text-orange-600">Recorded payments</p>
            </div>

        </div>


        {{-- MAIN CONTENT --}}
        <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

            {{-- RECENT STUDENTS --}}
            <div class="rounded-xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-900 xl:col-span-2">

                <div class="mb-5 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-neutral-800 dark:text-white">
                            Recent Students
                        </h2>
                        <p class="text-sm text-neutral-500">
                            Latest registered students
                        </p>
                    </div>

                    <a href="{{ url('/students') }}"
                       class="text-sm font-semibold text-blue-600 hover:underline">
                        View All →
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">

                        <thead class="border-b bg-neutral-50 text-neutral-500 dark:border-neutral-700 dark:bg-neutral-800">
                            <tr>
                                <th class="px-4 py-3">Student</th>
                                <th class="px-4 py-3">Student Number</th>
                                <th class="px-4 py-3">Email</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-neutral-100 dark:divide-neutral-700">

                            @forelse(\App\Models\Student::latest()->take(5)->get() as $student)

                                <tr>
                                    <td class="px-4 py-4 font-medium text-neutral-800 dark:text-white">
                                        {{ $student->first_name }}
                                        {{ $student->last_name }}
                                    </td>

                                    <td class="px-4 py-4 text-neutral-500">
                                        {{ $student->student_number }}
                                    </td>

                                    <td class="px-4 py-4 text-neutral-500">
                                        {{ $student->email }}
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="3" class="px-4 py-8 text-center text-neutral-500">
                                        No students registered yet.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>
                </div>

            </div>


            {{-- QUICK ACTIONS --}}
            <div class="rounded-xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

                <h2 class="text-lg font-bold text-neutral-800 dark:text-white">
                    Quick Actions
                </h2>

                <p class="mb-5 text-sm text-neutral-500">
                    Frequently used functions
                </p>

                <div class="flex flex-col gap-3">

                    <a href="{{ url('/students/create') }}"
                       class="flex items-center gap-3 rounded-xl bg-blue-50 p-4 text-blue-700 transition hover:bg-blue-100 dark:bg-blue-950 dark:text-blue-300">

                        <span class="text-2xl">👨‍🎓</span>

                        <div>
                            <p class="font-semibold">Add Student</p>
                            <p class="text-xs">Register a new student</p>
                        </div>
                    </a>


                    <a href="{{ url('/courses/create') }}"
                       class="flex items-center gap-3 rounded-xl bg-purple-50 p-4 text-purple-700 transition hover:bg-purple-100 dark:bg-purple-950 dark:text-purple-300">

                        <span class="text-2xl">📖</span>

                        <div>
                            <p class="font-semibold">Add Course</p>
                            <p class="text-xs">Create a new course</p>
                        </div>
                    </a>


                    <a href="{{ url('/students') }}"
                       class="flex items-center gap-3 rounded-xl bg-green-50 p-4 text-green-700 transition hover:bg-green-100 dark:bg-green-950 dark:text-green-300">

                        <span class="text-2xl">📋</span>

                        <div>
                            <p class="font-semibold">Student Records</p>
                            <p class="text-xs">View all students</p>
                        </div>
                    </a>

                </div>

            </div>

        </div>


        {{-- BOTTOM SECTION --}}
        <div class="rounded-xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

            <h2 class="text-lg font-bold text-neutral-800 dark:text-white">
                System Overview
            </h2>

            <p class="mt-2 text-sm text-neutral-500">
                Your Student Enrollment Management System is ready
                to manage student records, courses, enrollments
                and payment information.
            </p>

            <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-3">

                <div class="rounded-lg bg-blue-50 p-4 dark:bg-blue-950">
                    <p class="text-sm text-blue-600">Student Management</p>
                    <p class="mt-1 font-bold text-blue-800 dark:text-blue-300">
                        Manage Records
                    </p>
                </div>

                <div class="rounded-lg bg-purple-50 p-4 dark:bg-purple-950">
                    <p class="text-sm text-purple-600">Course Management</p>
                    <p class="mt-1 font-bold text-purple-800 dark:text-purple-300">
                        Manage Courses
                    </p>
                </div>

                <div class="rounded-lg bg-green-50 p-4 dark:bg-green-950">
                    <p class="text-sm text-green-600">Enrollment Management</p>
                    <p class="mt-1 font-bold text-green-800 dark:text-green-300">
                        Track Enrollments
                    </p>
                </div>

            </div>

        </div>

    </div>

</x-layouts::app>

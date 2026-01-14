<x-mentor-layout>
    <div class="py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-800">Halo, {{ Auth::user()->name }}! 👋</h2>
                <p class="text-gray-500">Inilah statistik perkembangan kursus lo hari ini.</p>
            </div>

            <div class="mb-8 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
                <div class="flex items-center rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                    <div class="mr-4 rounded-lg bg-blue-50 p-3">
                        <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="Vector"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total Siswa</p>
                        <h3 class="text-xl font-bold text-gray-800">1,234</h3>
                    </div>
                </div>

                <div class="flex items-center rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                    <div class="mr-4 rounded-lg bg-green-50 p-3">
                        <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Pendapatan</p>
                        <h3 class="text-xl font-bold text-gray-800">Rp 12.5M</h3>
                    </div>
                </div>

                <div class="flex items-center rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                    <div class="mr-4 rounded-lg bg-purple-50 p-3">
                        <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Kursus Aktif</p>
                        <h3 class="text-xl font-bold text-gray-800">8</h3>
                    </div>
                </div>

                <div class="flex items-center rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                    <div class="mr-4 rounded-lg bg-yellow-50 p-3">
                        <svg class="h-6 w-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.175 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.382-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Rata-rata Rating</p>
                        <h3 class="text-xl font-bold text-gray-800">4.8</h3>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm lg:col-span-2">
                    <div class="flex items-center justify-between border-b border-gray-50 p-6">
                        <h3 class="font-bold text-gray-800">Kursus Terpopuler</h3>
                        <a href="#" class="text-sm font-semibold text-blue-600 hover:underline">Lihat Semua</a>
                    </div>
                    <div class="p-6">
                        <div class="space-y-6">
                            <div class="flex items-center">
                                <img src="https://via.placeholder.com/80x60" alt="Course Thumbnail" class="mr-4 h-12 w-16 rounded-lg object-cover">
                                <div class="flex-1">
                                    <h4 class="line-clamp-1 text-sm font-bold text-gray-800">Mastering Laravel 12 with Tailwind CSS</h4>
                                    <p class="text-xs text-gray-500">450 Siswa Baru bulan ini</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-bold text-green-600">Rp 45.000.000</p>
                                    <p class="text-xs text-gray-400">Total Revenue</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                    <div class="border-b border-gray-50 p-6">
                        <h3 class="font-bold text-gray-800">Siswa Terbaru</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <div class="mr-3 flex h-10 w-10 items-center justify-center rounded-full bg-indigo-100 text-sm font-bold text-indigo-700">
                                    JD
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-800">John Doe</p>
                                    <p class="text-xs italic text-gray-500">Baru saja bergabung</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <div class="mr-3 flex h-10 w-10 items-center justify-center rounded-full bg-pink-100 text-sm font-bold text-pink-700">
                                    AS
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-800">Alice Smith</p>
                                    <p class="text-xs italic text-gray-500">2 jam yang lalu</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-mentor-layout>

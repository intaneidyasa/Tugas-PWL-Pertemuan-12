<!DOCTYPE html>
<html class="h-full bg-gray-50 dark:bg-gray-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
    <title>Galeri</title>
</head>
<body class="h-full text-gray-900 dark:text-gray-100 antialiased">

    <div class="min-h-full">
        <nav class="bg-white border-b border-gray-200 dark:bg-gray-900 dark:border-gray-800 transition-colors">
            <div class="mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                    <div class="flex items-center">
                        <div class="shrink-0">
                            <img src="img/logo.png" alt="Your Company" class="h-8 w-auto" />
                        </div>
                        <div class="hidden md:block">
                            <div class="ml-10 flex items-baseline space-x-4">
                                <a href="/" class="rounded-md px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white">Home</a>
                                <a href="/about" class="rounded-md px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white">About</a>
                                <a href="/kreasi" class="rounded-md px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white">Contact</a>
                                <a href="/galeri" aria-current="page" class="rounded-md bg-gray-100 dark:bg-gray-800 px-3 py-2 text-sm font-medium text-gray-900 dark:text-white">Gallery</a>
                            </div>
                        </div>
                    </div>
                    <div class="hidden md:block">
                        <div class="ml-4 flex items-center md:ml-6">
                            <button type="button" class="relative rounded-full p-1 text-gray-400 hover:text-gray-500 dark:hover:text-gray-300 focus:outline-none">
                                <span class="sr-only">View notifications</span>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" class="h-6 w-6">
                                    <path d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>

                            <el-dropdown class="relative ml-3">
                                <button class="relative flex max-w-xs items-center rounded-full text-sm focus:outline-none">
                                    <img src="img/intan.jpeg" alt="Intan Pratama Meidyasari" class="h-8 w-8 rounded-full border border-gray-200 dark:border-gray-700 object-cover" />
                                </button>

                                <el-menu anchor="bottom end" popover class="w-48 origin-top-right rounded-md bg-white dark:bg-gray-800 py-1 shadow-lg border border-gray-100 dark:border-gray-700 focus:outline-none">
                                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700">Your profile</a>
                                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700">Settings</a>
                                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700">Sign out</a>
                                </el-menu>
                            </el-dropdown>
                        </div>
                    </div>
                    <div class="-mr-2 flex md:hidden">
                        <button type="button" command="--toggle" commandfor="mobile-menu" class="relative inline-flex items-center justify-center rounded-md p-2 text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none">
                            <span class="sr-only">Open main menu</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" class="h-6 w-6">
                                <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <el-disclosure id="mobile-menu" hidden class="md:hidden border-b border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900">
                <div class="space-y-1 px-2 pt-2 pb-3 sm:px-3">
                    <a href="/" class="block rounded-md px-3 py-2 text-base font-medium text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-800">Home</a>
                    <a href="/about" class="block rounded-md px-3 py-2 text-base font-medium text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-800">About</a>
                    <a href="/kreasi" class="block rounded-md px-3 py-2 text-base font-medium text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-800">Contact</a>
                    <a href="/galeri" aria-current="page" class="block rounded-md bg-gray-100 dark:bg-gray-800 px-3 py-2 text-base font-medium text-gray-900 dark:text-white">Gallery</a>
                </div>
                <div class="border-t border-gray-200 dark:border-gray-700 pt-4 pb-3">
                    <div class="flex items-center px-5">
                        <div class="shrink-0">
                            <img src="img/intan.jpeg" alt="Intan Pratama Meidyasari" class="h-10 w-10 rounded-full object-cover" />
                        </div>
                        <div class="ml-3">
                            <div class="text-base font-medium text-gray-800 dark:text-white">Intan Pratama Meidyasari</div>
                            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">meidyasariintanpratama@gmail.com</div>
                        </div>
                    </div>
                    <div class="mt-3 space-y-1 px-2">
                        <a href="#" class="block rounded-md px-3 py-2 text-base font-medium text-gray-500 hover:bg-gray-50 dark:text-gray-400 dark:hover:bg-gray-800">Your profile</a>
                        <a href="#" class="block rounded-md px-3 py-2 text-base font-medium text-gray-500 hover:bg-gray-50 dark:text-gray-400 dark:hover:bg-gray-800">Settings</a>
                        <a href="#" class="block rounded-md px-3 py-2 text-base font-medium text-gray-500 hover:bg-gray-50 dark:text-gray-400 dark:hover:bg-gray-800">Sign out</a>
                    </div>
                </div>
            </el-disclosure>
        </nav>

        <header class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 transition-colors">
            <div class="mx-auto px-4 py-6 sm:px-6 lg:px-8">
                <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Galeri Saya</h1>
            </div>
        </header>

        <main>
            <div class="mx-auto px-4 py-10 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-5xl rounded-2xl bg-white p-8 border border-gray-200 shadow-sm dark:bg-gray-800 dark:border-gray-700 transition-colors">

                    <div class="text-center mb-10">
                        <h2 class="text-3xl font-bold text-gray-900 dark:text-white">
                            My Creative Space
                        </h2>
                        <p class="mt-2 text-base text-gray-600 dark:text-gray-300">
                            Intip kumpulan momen kuliah, desain visual, dan kreasi seru lainnya di sini.
                        </p>
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">

                        <div class="group overflow-hidden rounded-xl bg-gray-50 border border-gray-100 dark:bg-gray-900/50 dark:border-gray-700/50 transition hover:shadow-md">
                            <div class="overflow-hidden aspect-video bg-gray-200 dark:bg-gray-700">
                                <img src="img/ok.png" alt="Dunia Perkuliahan" class="h-full w-full object-cover transition duration-300 group-hover:scale-105" />
                            </div>
                            <div class="p-5">
                                <span class="text-xs font-semibold uppercase tracking-wider text-rose-500 dark:text-rose-400">TRPL Life</span>
                                <h3 class="mt-2 text-lg font-bold text-gray-900 dark:text-white">Eksplorasi Perangkat Lunak</h3>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400 leading-relaxed">Momen-momen seru memecahkan logika kode, merancang basis data, dan membangun sistem.</p>
                            </div>
                        </div>

                        <div class="group overflow-hidden rounded-xl bg-gray-50 border border-gray-100 dark:bg-gray-900/50 dark:border-gray-700/50 transition hover:shadow-md">
                            <div class="overflow-hidden aspect-video bg-gray-200 dark:bg-gray-700">
                                <img src="img/ok1.png" alt="Karya Kreatif" class="h-full w-full object-cover transition duration-300 group-hover:scale-105" />
                            </div>
                            <div class="p-5">
                                <span class="text-xs font-semibold uppercase tracking-wider text-rose-500 dark:text-rose-400">Design</span>
                                <h3 class="mt-2 text-lg font-bold text-gray-900 dark:text-white">Kreativitas Tanpa Batas</h3>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400 leading-relaxed">Wadah eksperimen visual menggunakan Canva, mendesain aset digital, dan layout.</p>
                            </div>
                        </div>

                        <div class="group overflow-hidden rounded-xl bg-gray-50 border border-gray-100 dark:bg-gray-900/50 dark:border-gray-700/50 transition hover:shadow-md">
                            <div class="overflow-hidden aspect-video bg-gray-200 dark:bg-gray-700">
                                <img src="img/ok2.png" alt="Aktivitas Harian" class="h-full w-full object-cover transition duration-300 group-hover:scale-105" />
                            </div>
                            <div class="p-5">
                                <span class="text-xs font-semibold uppercase tracking-wider text-rose-500 dark:text-rose-400">Daily</span>
                                <h3 class="mt-2 text-lg font-bold text-gray-900 dark:text-white">Inspirasi & Cerita</h3>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400 leading-relaxed">Menangkap cerita-cerita kecil di keseharian, musik favorit, dan hal-hal yang memicu inspirasi.</p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </main>
    </div>

</body>
<footer class="bg-gray-900 text-gray-300 text-center py-5 mt-auto w-full">&copy; 2026 Intaneidyasa</footer>
</html>

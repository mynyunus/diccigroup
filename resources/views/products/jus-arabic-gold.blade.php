@extends('layouts.app')

@section('title', 'Jus Arabic Gold - Produk Kesihatan Dicci Group')
@section('description', 'Jus Arabic Gold ialah minuman kesihatan premium berasaskan ramuan Timur Tengah, kaya dengan antioksidan dan nutrien penting.')

@section('content')
    <section class="bg-gradient-to-br from-[#0A3D45]/10 via-white to-slate-50 bg-pattern relative overflow-hidden">
        <div class="decorative-shape shape-1"></div>
        <div class="decorative-shape shape-2"></div>
        <div class="grid-overlay"></div>

        <div class="container mx-auto px-4 lg:px-6 py-20 lg:py-24 relative z-10">
            <div class="max-w-6xl mx-auto">
                <nav class="mb-6 text-xs sm:text-sm animate-on-scroll fade-in">
                    <ol class="flex flex-wrap items-center gap-x-1 gap-y-1 text-slate-500">
                        <li><a href="{{ route('home') }}" class="hover:text-[#D6B467] transition-colors">Laman Utama</a></li>
                        <li class="text-slate-400">/</li>
                        <li><a href="{{ route('services') }}" class="hover:text-[#D6B467] transition-colors">Produk & Perkhidmatan</a></li>
                        <li class="text-slate-400">/</li>
                        <li class="text-slate-700 font-medium">Jus Arabic Gold</li>
                    </ol>
                </nav>

                <div class="grid lg:grid-cols-2 gap-10 lg:gap-14 items-start mb-12 animate-on-scroll fade-in">
                    <div class="bg-white/80 border border-slate-200 rounded-2xl p-6 lg:p-8 shadow-sm flex flex-col items-center justify-center">
                        <div class="relative w-full max-w-sm aspect-[4/5] flex items-center justify-center">
                            <img src="{{ asset('img/produk_img/Jag.jpeg') }}" alt="Jus Arabic Gold" class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-[#D6B467] mb-3 uppercase tracking-wide">
                            Produk Kesihatan Dicci Group
                        </p>
                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-slate-900 mb-4 leading-tight relative pb-3 inline-block">
                            Jus Arabic Gold
                            <span class="absolute bottom-0 left-0 w-20 h-1 bg-[#D6B467] rounded-full"></span>
                        </h1>
                        <p class="text-slate-600 text-base lg:text-lg mb-5 leading-relaxed">
                            Jus Arabic Gold ialah minuman kesihatan premium yang dihasilkan daripada ramuan terpilih
                            dari Timur Tengah. Dirumus untuk menyokong tenaga harian, kesihatan dalaman dan kesejahteraan
                            menyeluruh.
                        </p>
                        <ul class="space-y-2 text-sm lg:text-base text-slate-700 mb-6">
                            <li class="flex items-start">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#D6B467] mt-2 mr-2.5 flex-shrink-0"></span>
                                <span>Kaya dengan antioksidan semula jadi untuk membantu melawan radikal bebas.</span>
                            </li>
                            <li class="flex items-start">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#D6B467] mt-2 mr-2.5 flex-shrink-0"></span>
                                <span>Menggunakan ramuan yang diinspirasikan daripada tradisi kesihatan Timur Tengah.</span>
                            </li>
                            <li class="flex items-start">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#D6B467] mt-2 mr-2.5 flex-shrink-0"></span>
                                <span>Sesuai diamalkan sebagai minuman harian untuk seisi keluarga.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="grid lg:grid-cols-2 gap-8 lg:gap-12 mb-14 animate-on-scroll fade-in">
                    <div class="bg-white/80 border border-slate-200 rounded-2xl p-6 lg:p-8 shadow-sm">
                        <h2 class="text-xl lg:text-2xl font-bold text-slate-900 mb-4">Kelebihan Utama</h2>
                        <ul class="space-y-2 text-sm lg:text-base text-slate-700">
                            <li class="flex items-start">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#D6B467] mt-2 mr-2.5 flex-shrink-0"></span>
                                <span>Membantu menyokong sistem imun dan kesihatan dalaman.</span>
                            </li>
                            <li class="flex items-start">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#D6B467] mt-2 mr-2.5 flex-shrink-0"></span>
                                <span>Membantu meningkatkan tahap tenaga dan kecergasan harian.</span>
                            </li>
                            <li class="flex items-start">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#D6B467] mt-2 mr-2.5 flex-shrink-0"></span>
                                <span>Dirumus tanpa bahan pengawet tiruan mengikut standard kualiti Dicci Group.</span>
                            </li>
                        </ul>
                    </div>

                    <div class="bg-white/80 border border-slate-200 rounded-2xl p-6 lg:p-8 shadow-sm">
                        <h2 class="text-xl lg:text-2xl font-bold text-slate-900 mb-4">Cara Pengambilan (Cadangan)</h2>
                        <ul class="space-y-2 text-sm lg:text-base text-slate-700 mb-4">
                            <li class="flex items-start">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#D6B467] mt-2 mr-2.5 flex-shrink-0"></span>
                                <span>Diambil 1–2 kali sehari, sebaiknya selepas makan.</span>
                            </li>
                            <li class="flex items-start">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#D6B467] mt-2 mr-2.5 flex-shrink-0"></span>
                                <span>Goncang botol sebelum diminum untuk rasa yang lebih sekata.</span>
                            </li>
                            <li class="flex items-start">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#D6B467] mt-2 mr-2.5 flex-shrink-0"></span>
                                <span>Simpan di tempat yang sejuk dan kering, elakkan terdedah kepada cahaya matahari langsung.</span>
                            </li>
                        </ul>
                        <p class="text-xs text-slate-500">*Maklumat di atas adalah cadangan umum. Sila rujuk nasihat profesional kesihatan jika perlu.</p>
                    </div>
                </div>

                <div class="animate-on-scroll fade-in">
                    <h2 class="text-2xl lg:text-3xl font-bold text-slate-900 mb-4 text-center">Pilihan Pembelian</h2>
                    <p class="text-slate-600 text-sm lg:text-base mb-6 text-center max-w-2xl mx-auto">
                        Pilih platform pembelian yang paling mudah untuk anda. Kami sedang mengintegrasikan sistem
                        pembelian dalam talian Dicci Group untuk pengalaman yang lebih lancar.
                    </p>
                    <div class="flex flex-col sm:flex-row justify-center items-center gap-4 sm:gap-6">
                        <button class="px-6 py-2.5 rounded-xl bg-[#0A3D45] text-white text-sm font-semibold hover:bg-[#072a30] transition-colors shadow-md">
                            Beli di Website (Coming Soon)
                        </button>
                        <button class="px-6 py-2.5 rounded-xl bg-black text-white text-sm font-semibold hover:bg-slate-900 transition-colors shadow-md">
                            Beli di TikTok Shop
                        </button>
                        <button class="px-6 py-2.5 rounded-xl bg-[#f97316] text-white text-sm font-semibold hover:bg-[#ea580c] transition-colors shadow-md">
                            Beli di Shopee
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

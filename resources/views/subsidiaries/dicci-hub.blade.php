@extends('layouts.app')

@section('title', 'Dicci Hub - Logistik & Operasi')
@section('description', 'Dicci Hub menguruskan operasi logistik, inventori dan penghantaran produk Dicci Group.')

@section('content')
    <section class="bg-gradient-to-br from-[#0A3D45]/10 via-white to-slate-50 bg-pattern relative overflow-hidden">
        <div class="decorative-shape shape-1"></div>
        <div class="decorative-shape shape-2"></div>
        <div class="grid-overlay"></div>

        <div class="container mx-auto px-4 lg:px-6 py-20 lg:py-24 relative z-10">
            <div class="max-w-5xl mx-auto">
                <nav class="mb-6 text-xs sm:text-sm animate-on-scroll fade-in">
                    <ol class="flex flex-wrap items-center gap-x-1 gap-y-1 text-slate-500">
                        <li><a href="{{ route('home') }}" class="hover:text-[#D6B467] transition-colors">Laman Utama</a></li>
                        <li class="text-slate-400">/</li>
                        <li><a href="{{ route('services') }}" class="hover:text-[#D6B467] transition-colors">Produk & Perkhidmatan</a></li>
                        <li class="text-slate-400">/</li>
                        <li class="text-slate-700 font-medium">Dicci Hub</li>
                    </ol>
                </nav>

                <header class="mb-10 lg:mb-12 animate-on-scroll fade-in">
                    <p class="text-sm font-semibold text-[#D6B467] mb-3 uppercase tracking-wide">
                        Anak Syarikat Dicci Group
                    </p>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-slate-900 mb-4 leading-tight relative pb-3 inline-block">
                        Dicci Hub
                        <span class="absolute bottom-0 left-0 w-20 h-1 bg-[#D6B467] rounded-full"></span>
                    </h1>
                    <p class="text-slate-600 text-base lg:text-lg max-w-3xl">
                        Dicci Hub ialah pusat operasi yang menguruskan stok, pembungkusan dan penghantaran
                        produk Dicci Group ke seluruh pelanggan dan rakan niaga.
                    </p>
                </header>

                <div class="grid lg:grid-cols-3 gap-8 lg:gap-10 mb-14 animate-on-scroll fade-in">
                    <div class="lg:col-span-2 bg-white/80 border border-slate-200 rounded-2xl p-6 lg:p-8 shadow-sm">
                        <h2 class="text-xl lg:text-2xl font-bold text-slate-900 mb-4">
                            Peranan Dicci Hub
                        </h2>
                        <p class="text-slate-600 text-sm lg:text-base mb-4 leading-relaxed">
                            Dengan sistem pengurusan inventori dan logistik yang teratur, Dicci Hub memastikan
                            produk sentiasa berada dalam keadaan baik dan sampai kepada pelanggan dengan cepat
                            serta selamat.
                        </p>
                        <ul class="space-y-2 text-sm lg:text-base text-slate-600">
                            <li class="flex items-start">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#D6B467] mt-2 mr-2.5 flex-shrink-0"></span>
                                <span>Menguruskan simpanan stok di gudang dengan sistem yang teratur.</span>
                            </li>
                            <li class="flex items-start">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#D6B467] mt-2 mr-2.5 flex-shrink-0"></span>
                                <span>Menyelaras proses pembungkusan produk mengikut standard Dicci Group.</span>
                            </li>
                            <li class="flex items-start">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#D6B467] mt-2 mr-2.5 flex-shrink-0"></span>
                                <span>Bekerjasama dengan rakan kurier bagi memastikan penghantaran yang pantas.</span>
                            </li>
                            <li class="flex items-start">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#D6B467] mt-2 mr-2.5 flex-shrink-0"></span>
                                <span>Merekod dan memantau pergerakan stok masuk dan keluar secara sistematik.</span>
                            </li>
                        </ul>
                    </div>

                    <div class="bg-white/80 border border-slate-200 rounded-2xl p-6 shadow-sm flex flex-col justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900 mb-3">Ringkasan Syarikat</h3>
                            <dl class="space-y-2 text-sm text-slate-600">
                                <div class="flex justify-between">
                                    <dt class="font-medium text-slate-700">Syarikat Induk</dt>
                                    <dd class="text-right">Dicci Group Sdn Bhd</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="font-medium text-slate-700">Fokus</dt>
                                    <dd class="text-right">Logistik & Operasi</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="font-medium text-slate-700">Skop</dt>
                                    <dd class="text-right">Inventori, Gudang, Penghantaran</dd>
                                </div>
                            </dl>
                        </div>
                        <div class="mt-5 pt-4 border-t border-slate-200 text-xs text-slate-500">
                            Menjadi tulang belakang operasi produk Dicci Group dari gudang ke pelanggan.
                        </div>
                    </div>
                </div>

                <div class="mb-14 animate-on-scroll fade-in">
                    <h2 class="text-2xl lg:text-3xl font-bold text-slate-900 mb-6 relative inline-block pb-2">
                        Carta Organisasi Dicci Hub
                        <span class="absolute bottom-0 left-0 w-16 h-1 bg-[#D6B467] rounded-full"></span>
                    </h2>
                    <div class="bg-white/80 border border-slate-200 rounded-2xl p-6 lg:p-8 shadow-sm">
                        <div class="grid md:grid-cols-3 gap-6 text-sm text-slate-700">
                            <div class="md:col-span-3 flex flex-col items-center mb-4">
                                <div class="px-4 py-3 rounded-xl bg-[#0A3D45] text-white text-sm font-semibold shadow-md">
                                    Ketua Dicci Hub
                                </div>
                                <p class="mt-2 text-xs text-slate-500 text-center max-w-xs">
                                    Mengawal selia keseluruhan operasi logistik dan gudang.
                                </p>
                            </div>
                            <div class="space-y-3">
                                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Unit Gudang</p>
                                <div class="px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                                    <p class="font-semibold text-slate-900 mb-1">Pengurusan Stok</p>
                                    <p class="text-xs text-slate-600">Memastikan stok sentiasa mencukupi dan disusun dengan kemas.</p>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Unit Pembungkusan</p>
                                <div class="px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                                    <p class="font-semibold text-slate-900 mb-1">Pemeriksaan & Pembungkusan</p>
                                    <p class="text-xs text-slate-600">Memastikan setiap produk dibungkus mengikut standard kualiti.</p>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Unit Penghantaran</p>
                                <div class="px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                                    <p class="font-semibold text-slate-900 mb-1">Logistik & Courier</p>
                                    <p class="text-xs text-slate-600">Menguruskan penghantaran dan tracking parcel pelanggan.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="animate-on-scroll fade-in">
                    <div class="bg-gradient-to-r from-[#0A3D45] to-[#0d4f5a] rounded-2xl px-6 py-7 lg:px-10 lg:py-8 text-white shadow-lg flex flex-col md:flex-row items-start md:items-center gap-4 md:gap-8">
                        <div class="flex-1">
                            <h2 class="text-xl lg:text-2xl font-bold mb-2">Ada pertanyaan tentang penghantaran atau stok?</h2>
                            <p class="text-sm lg:text-base text-white/80">
                                Pasukan Dicci Hub boleh membantu menjawab soalan berkaitan stok, penghantaran
                                dan status pesanan.
                            </p>
                        </div>
                        <div class="flex flex-col sm:flex-row gap-3 sm:items-center">
                            <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-[#D6B467] text-[#0A3D45] font-semibold text-sm hover:bg-[#e8c885] transition-colors shadow-md">
                                Hubungi Kami
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

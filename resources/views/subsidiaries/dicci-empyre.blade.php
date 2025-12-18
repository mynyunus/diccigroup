@extends('layouts.app')

@section('title', 'Dicci Empyre - CRM & Pengalaman Pelanggan')
@section('description', 'Dicci Empyre menguruskan hubungan pelanggan, repeat order dan pengalaman pelanggan Dicci Group.')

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
                        <li class="text-slate-700 font-medium">Dicci Empyre</li>
                    </ol>
                </nav>

                <header class="mb-10 lg:mb-12 animate-on-scroll fade-in">
                    <p class="text-sm font-semibold text-[#D6B467] mb-3 uppercase tracking-wide">
                        Anak Syarikat Dicci Group
                    </p>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-slate-900 mb-4 leading-tight relative pb-3 inline-block">
                        Dicci Empyre
                        <span class="absolute bottom-0 left-0 w-20 h-1 bg-[#D6B467] rounded-full"></span>
                    </h1>
                    <p class="text-slate-600 text-base lg:text-lg max-w-3xl">
                        Dicci Empyre memberi tumpuan kepada pengalaman pelanggan, sistem CRM dan pengurusan
                        repeat order supaya pelanggan berpuas hati dan kekal bersama Dicci Group dalam jangka panjang.
                    </p>
                </header>

                <div class="grid lg:grid-cols-3 gap-8 lg:gap-10 mb-14 animate-on-scroll fade-in">
                    <div class="lg:col-span-2 bg-white/80 border border-slate-200 rounded-2xl p-6 lg:p-8 shadow-sm">
                        <h2 class="text-xl lg:text-2xl font-bold text-slate-900 mb-4">
                            Peranan Dicci Empyre
                        </h2>
                        <p class="text-slate-600 text-sm lg:text-base mb-4 leading-relaxed">
                            Dengan sistem CRM yang tersusun, Dicci Empyre membantu Dicci Group memahami keperluan
                            pelanggan, memudahkan proses repeat order dan memastikan setiap interaksi terasa
                            mesra dan profesional.
                        </p>
                        <ul class="space-y-2 text-sm lg:text-base text-slate-600">
                            <li class="flex items-start">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#D6B467] mt-2 mr-2.5 flex-shrink-0"></span>
                                <span>Merekod maklumat pelanggan dan sejarah pembelian untuk rujukan pantas.</span>
                            </li>
                            <li class="flex items-start">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#D6B467] mt-2 mr-2.5 flex-shrink-0"></span>
                                <span>Menguruskan follow up repeat order secara sistematik dan teratur.</span>
                            </li>
                            <li class="flex items-start">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#D6B467] mt-2 mr-2.5 flex-shrink-0"></span>
                                <span>Mengumpul maklum balas pelanggan untuk penambahbaikan produk dan servis.</span>
                            </li>
                            <li class="flex items-start">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#D6B467] mt-2 mr-2.5 flex-shrink-0"></span>
                                <span>Mewujudkan komunikasi yang konsisten melalui mesej, emel atau media sosial.</span>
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
                                    <dd class="text-right">CRM & Pengalaman Pelanggan</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="font-medium text-slate-700">Skop</dt>
                                    <dd class="text-right">Repeat Order, Feedback, Loyalty</dd>
                                </div>
                            </dl>
                        </div>
                        <div class="mt-5 pt-4 border-t border-slate-200 text-xs text-slate-500">
                            Memastikan setiap pelanggan rasa dihargai dan didengari oleh Dicci Group.
                        </div>
                    </div>
                </div>

                <div class="mb-14 animate-on-scroll fade-in">
                    <h2 class="text-2xl lg:text-3xl font-bold text-slate-900 mb-6 relative inline-block pb-2">
                        Carta Organisasi Dicci Empyre
                        <span class="absolute bottom-0 left-0 w-16 h-1 bg-[#D6B467] rounded-full"></span>
                    </h2>
                    <div class="bg-white/80 border border-slate-200 rounded-2xl p-6 lg:p-8 shadow-sm">
                        <div class="grid md:grid-cols-3 gap-6 text-sm text-slate-700">
                            <div class="md:col-span-3 flex flex-col items-center mb-4">
                                <div class="px-4 py-3 rounded-xl bg-[#0A3D45] text-white text-sm font-semibold shadow-md">
                                    Ketua Dicci Empyre
                                </div>
                                <p class="mt-2 text-xs text-slate-500 text-center max-w-xs">
                                    Menentukan standard layanan dan pengalaman pelanggan Dicci Group.
                                </p>
                            </div>
                            <div class="space-y-3">
                                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Unit CRM</p>
                                <div class="px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                                    <p class="font-semibold text-slate-900 mb-1">Pengurusan Data Pelanggan</p>
                                    <p class="text-xs text-slate-600">Mengurus rekod pelanggan dan segmentasi untuk kempen khusus.</p>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Unit Sokongan</p>
                                <div class="px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                                    <p class="font-semibold text-slate-900 mb-1">Sokongan Pelanggan</p>
                                    <p class="text-xs text-slate-600">Membantu pelanggan menyelesaikan isu berkaitan produk dan pesanan.</p>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Unit Engagement</p>
                                <div class="px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                                    <p class="font-semibold text-slate-900 mb-1">Loyalty & Follow Up</p>
                                    <p class="text-xs text-slate-600">Mengurus program kesetiaan dan follow up repeat order pelanggan.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="animate-on-scroll fade-in">
                    <div class="bg-gradient-to-r from-[#0A3D45] to-[#0d4f5a] rounded-2xl px-6 py-7 lg:px-10 lg:py-8 text-white shadow-lg flex flex-col md:flex-row items-start md:items-center gap-4 md:gap-8">
                        <div class="flex-1">
                            <h2 class="text-xl lg:text-2xl font-bold mb-2">Ada maklum balas tentang pengalaman anda?</h2>
                            <p class="text-sm lg:text-base text-white/80">
                                Dicci Empyre sedia mendengar cadangan dan maklum balas anda untuk kami terus
                                menambah baik servis dan produk.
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

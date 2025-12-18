@extends('layouts.app')

@section('title', 'Kerjaya Bersama Kami')
@section('description', 'Sertai pasukan Dicci Group Sdn Bhd dan bina kerjaya bersama kami.')

@section('content')
    <section class="bg-gradient-to-br from-[#0A3D45]/10 via-white to-slate-50 bg-pattern relative overflow-hidden">
        <!-- Decorative Shapes -->
        <div class="decorative-shape shape-1"></div>
        <div class="decorative-shape shape-2"></div>
        <div class="grid-overlay"></div>
        <div class="container mx-auto px-4 lg:px-6 py-20 relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center mb-14">
                <div>
                <p class="text-sm font-semibold text-[#D6B467] mb-4 uppercase tracking-wide">
                    Kerjaya Bersama Kami
                </p>
                <h1 class="text-4xl lg:text-5xl font-bold text-slate-900 mb-6 leading-tight relative pb-4 inline-block">
                    Bina Kerjaya Bersama Dicci Group
                    <span class="absolute bottom-0 left-0 w-20 h-1 bg-[#D6B467] rounded-full"></span>
                </h1>
                <p class="text-slate-600 text-base lg:text-lg leading-relaxed">
                    Dicci Group mencari individu yang berdedikasi dan bermotivasi untuk menyertai pasukan kami. 
                    Kami menawarkan peluang kerjaya yang menarik dalam persekitaran yang dinamik dan menyokong 
                    pertumbuhan profesional anda.
                </p>
                </div>
                
                <!-- Career Image -->
                <div class="relative animate-on-scroll slide-in-right">
                    <div class="absolute inset-0 bg-gradient-to-tr from-[#0A3D45]/20 via-transparent to-[#D6B467]/20 rounded-3xl blur-2xl opacity-70"></div>
                    <div class="relative rounded-3xl shadow-xl border border-slate-100 overflow-hidden">
                        <img src="{{ asset('img/homepage_img/meetingdc.jpg') }}" 
                             alt="Dicci Group Team Working" 
                             class="w-full h-full object-cover aspect-[4/3]">
                    </div>
                </div>
            </div>

            @php
                $positions = [
                    [
                        'title' => 'Content Creator',
                        'department' => 'Pemasaran & Media',
                        'description' => 'Kami mencari Content Creator yang kreatif dan berdedikasi untuk menghasilkan kandungan menarik untuk media sosial dan platform digital kami.',
                        'responsibilities' => [
                            'Mencipta dan menguruskan kandungan untuk media sosial',
                            'Membangunkan strategi kandungan yang menarik',
                            'Bekerjasama dengan pasukan pemasaran',
                            'Menganalisis prestasi kandungan dan membuat penambahbaikan'
                        ],
                        'requirements' => [
                            'Pengalaman dalam content creation',
                            'Kemahiran dalam editing dan design',
                            'Kreatif dan up-to-date dengan trend terkini',
                            'Boleh bekerja secara bebas dan dalam pasukan'
                        ],
                        'icon' => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z'
                    ],
                    [
                        'title' => 'Customer Services',
                        'department' => 'Perkhidmatan Pelanggan',
                        'description' => 'Sertai pasukan Customer Services kami untuk memberikan perkhidmatan terbaik kepada pelanggan dan memastikan kepuasan mereka.',
                        'responsibilities' => [
                            'Mengendalikan pertanyaan dan aduan pelanggan',
                            'Memberikan maklumat produk dan perkhidmatan',
                            'Menguruskan pesanan dan penghantaran',
                            'Mengekalkan hubungan baik dengan pelanggan'
                        ],
                        'requirements' => [
                            'Kemahiran komunikasi yang baik',
                            'Bersabar dan mesra pelanggan',
                            'Boleh bekerja dalam persekitaran yang pantas',
                            'Pengalaman dalam customer service adalah kelebihan'
                        ],
                        'icon' => 'M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z'
                    ],
                    [
                        'title' => 'Video Editing',
                        'department' => 'Pemasaran & Media',
                        'description' => 'Kami mencari Video Editor yang mahir untuk menghasilkan video berkualiti tinggi untuk promosi produk dan kandungan digital kami.',
                        'responsibilities' => [
                            'Mengedit video untuk media sosial dan platform digital',
                            'Mencipta video promosi produk',
                            'Bekerjasama dengan Content Creator',
                            'Memastikan kualiti dan konsistensi video'
                        ],
                        'requirements' => [
                            'Mahir dalam software editing video (Premiere Pro, Final Cut, dll)',
                            'Memahami trend video terkini',
                            'Kreatif dan mempunyai mata untuk detail',
                            'Portfolio video editing yang kuat'
                        ],
                        'icon' => 'M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z'
                    ],
                    [
                        'title' => 'Host Live',
                        'department' => 'Pemasaran & Media',
                        'description' => 'Sertai pasukan kami sebagai Host Live untuk menjalankan siaran langsung produk dan berinteraksi dengan penonton secara real-time.',
                        'responsibilities' => [
                            'Menjalankan siaran langsung produk di platform media sosial',
                            'Berinteraksi dengan penonton dan menjawab soalan',
                            'Mempromosikan produk dengan cara yang menarik',
                            'Menyediakan kandungan untuk siaran langsung'
                        ],
                        'requirements' => [
                            'Personaliti yang menarik dan bertenaga',
                            'Kemahiran komunikasi yang cemerlang',
                            'Selesa di hadapan kamera',
                            'Boleh bekerja pada waktu malam/hujung minggu jika perlu'
                        ],
                        'icon' => 'M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z M21 12a9 9 0 11-18 0 9 9 0 0118 0z'
                    ],
                ];
            @endphp

            <div class="grid md:grid-cols-2 gap-6 lg:gap-8 mb-16">
                @foreach ($positions as $index => $position)
                    <article class="bg-white border-2 border-slate-200 rounded-2xl p-7 lg:p-8 hover:shadow-xl hover:border-[#D6B467]/30 transition-all duration-300 card-animate hover-lift group flex flex-col h-full">
                        <div class="flex items-start mb-6">
                            <div class="h-16 w-16 rounded-xl bg-gradient-to-br from-[#0A3D45] to-[#072a30] text-[#D6B467] flex items-center justify-center mr-5 flex-shrink-0 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $position['icon'] }}" />
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs font-semibold text-[#D6B467] mb-2 uppercase tracking-wide">
                                    {{ $position['department'] }}
                                </p>
                                <h3 class="font-bold text-2xl text-slate-900 mb-2 group-hover:text-[#0A3D45] transition-colors">
                                    {{ $position['title'] }}
                                </h3>
                            </div>
                        </div>
                        
                        <div class="flex-1 flex flex-col">
                            <p class="text-slate-600 mb-6 leading-relaxed">
                                {{ $position['description'] }}
                            </p>

                            <div class="space-y-5 flex-1">
                                <div>
                                    <h4 class="font-bold text-slate-900 mb-3 text-sm uppercase tracking-wide">Tanggungjawab</h4>
                                    <ul class="text-sm text-slate-600 space-y-2">
                                        @foreach ($position['responsibilities'] as $responsibility)
                                            <li class="flex items-start">
                                                <span class="w-1.5 h-1.5 rounded-full bg-[#D6B467] mt-1.5 mr-2.5 flex-shrink-0"></span>
                                                <span>{{ $responsibility }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                                <div>
                                    <h4 class="font-bold text-slate-900 mb-3 text-sm uppercase tracking-wide">Keperluan</h4>
                                    <ul class="text-sm text-slate-600 space-y-2">
                                        @foreach ($position['requirements'] as $requirement)
                                            <li class="flex items-start">
                                                <span class="w-1.5 h-1.5 rounded-full bg-[#0A3D45] mt-1.5 mr-2.5 flex-shrink-0"></span>
                                                <span>{{ $requirement }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 pt-6 border-t border-slate-200">
                            <a href="{{ route('contact') }}" 
                               class="inline-flex items-center justify-center w-full px-6 py-3 rounded-xl bg-[#0A3D45] text-white font-semibold hover:bg-[#072a30] hover:shadow-lg transition-all duration-300 transform hover:scale-105">
                                Mohon Sekarang
                                <svg class="ml-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- CTA Section -->
            <div class="border-t border-slate-200 pt-14">
                <div class="bg-gradient-to-br from-[#0A3D45] to-[#072a30] rounded-3xl p-10 lg:p-14 text-center shadow-2xl">
                    <h2 class="text-3xl lg:text-4xl font-bold text-white mb-4">
                        Tidak Menemui Jawatan yang Sesuai?
                    </h2>
                    <p class="text-white/90 text-base lg:text-lg mb-8 max-w-2xl mx-auto leading-relaxed">
                        Kami sentiasa mencari bakat baharu untuk menyertai pasukan kami. Hantar resume anda dan kami akan 
                        menghubungi anda apabila terdapat peluang yang sesuai.
                    </p>
                    <a href="{{ route('contact') }}" 
                       class="inline-flex items-center px-8 py-4 rounded-xl bg-[#D6B467] text-[#0A3D45] font-bold shadow-lg hover:bg-[#e8c885] hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                        Hantar Resume
                        <svg class="ml-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

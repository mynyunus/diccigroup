@extends('layouts.app')

@section('title', 'Tentang Kami')
@section('description', 'Ketahui lebih lanjut tentang Dicci Group Sdn Bhd, sejarah kami, misi, dan nilai-nilai syarikat.')

@section('content')
    <section class="bg-gradient-to-br from-[#0A3D45]/10 via-white to-slate-50 bg-pattern relative overflow-hidden">
        <!-- Decorative Shapes -->
        <div class="decorative-shape shape-1"></div>
        <div class="decorative-shape shape-2"></div>
        <div class="grid-overlay"></div>
        <div class="container mx-auto px-4 lg:px-6 py-20 relative z-10">
            <div class="max-w-3xl mb-14">
                <p class="text-sm font-semibold text-[#D6B467] mb-4 uppercase tracking-wide">
                    Tentang Dicci Group
                </p>
                <h1 class="text-4xl lg:text-5xl font-bold text-slate-900 mb-6 leading-tight relative pb-4 inline-block">
                    Mengenai Dicci Group Sdn Bhd
                    <span class="absolute bottom-0 left-0 w-20 h-1 bg-[#D6B467] rounded-full"></span>
                </h1>
                <p class="text-slate-600 text-base lg:text-lg leading-relaxed">
                    Dicci Group Sdn Bhd merupakan syarikat Malaysia yang telah diasaskan oleh Zaid Ameer pada tahun 2019. 
                    Sejak penubuhannya, syarikat kami telah berkembang menjadi sebuah organisasi yang komited untuk membawa 
                    produk kesihatan berkualiti tinggi berasaskan ramuan tradisional Timur Tengah kepada masyarakat Malaysia. 
                    Dengan empat anak syarikat yang mengkhususkan dalam bidang masing-masing, kami terus berusaha untuk 
                    memberikan perkhidmatan terbaik dan memastikan kepuasan pelanggan adalah keutamaan utama kami.
                </p>
            </div>

            <!-- Company Image Section -->
            <div class="mb-16 animate-on-scroll fade-in">
                <div class="relative rounded-2xl lg:rounded-3xl overflow-hidden shadow-2xl border-2 border-slate-200">
                    <img src="{{ asset('img/homepage_img/pertubhandc.jpg') }}" 
                         alt="Dicci Group - Penubuhan Syarikat" 
                         class="w-full h-auto object-cover lg:object-cover"
                         style="max-height: 300px; min-height: 250px;">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0A3D45]/90 via-[#0A3D45]/60 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-4 sm:p-6 lg:p-8 xl:p-12">
                        <div class="bg-white/10 backdrop-blur-sm rounded-xl lg:rounded-2xl p-4 sm:p-5 lg:p-6 xl:p-8 border border-white/20 max-w-3xl">
                            <p class="text-xs sm:text-sm font-semibold text-[#D6B467] mb-1.5 sm:mb-2 uppercase tracking-wide drop-shadow-lg">Momen Bersejarah</p>
                            <h3 class="text-lg sm:text-xl lg:text-2xl xl:text-3xl font-bold text-white mb-2 sm:mb-3 drop-shadow-lg leading-tight">Penubuhan Dicci Group</h3>
                            <p class="text-white text-sm sm:text-base lg:text-lg leading-relaxed drop-shadow-md">
                                Dicci Group Sdn Bhd ditubuhkan pada tahun 2019 dengan visi untuk membawa produk kesihatan berkualiti tinggi 
                                berasaskan ramuan tradisional Timur Tengah kepada masyarakat Malaysia.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid lg:grid-cols-3 gap-8 lg:gap-12 mb-16">
                <div class="lg:col-span-2 space-y-8">
                    <div class="p-8 rounded-2xl bg-gradient-to-br from-slate-50 to-white border border-slate-200 shadow-sm hover:shadow-md transition-all duration-300 animate-on-scroll fade-in-up">
                        <h2 class="text-2xl font-bold text-slate-900 mb-4 relative pb-3 inline-block">
                            Sejarah Kami
                            <span class="absolute bottom-0 left-0 w-12 h-0.5 bg-[#D6B467] rounded-full"></span>
                        </h2>
                        <div class="space-y-4 text-slate-600 leading-relaxed">
                            <p>
                                Dicci Group telah ditubuhkan pada tahun 2019 oleh pengasasnya, Zaid Ameer, dengan visi 
                                untuk membawa produk kesihatan berkualiti tinggi berasaskan ramuan tradisional Timur Tengah 
                                kepada rakyat Malaysia. Bermula dengan komitmen untuk memberikan akses kepada produk kesihatan 
                                yang asli dan terbukti keberkesanannya, syarikat kami telah berkembang dengan pesat.
                            </p>
                            <p>
                                Sejak penubuhannya, Dicci Group telah mengembangkan operasinya dengan menubuhkan empat anak syarikat 
                                yang mengkhususkan dalam bidang masing-masing: Dicci Flux untuk pemasaran dan pemerkasaan produk, 
                                Dicci Impact untuk pengurusan seller dan networking, Dicci Hub untuk pengurusan produk dan pos, 
                                serta Dicci Empyre untuk pengurusan CRM dan hubungan pelanggan.
                            </p>
                            <p>
                                Sepanjang perjalanan kami, kami sentiasa mengekalkan komitmen untuk memberikan produk kesihatan yang terbaik 
                                dengan mengekalkan kualiti dan keaslian ramuan dari Timur Tengah. Kami percaya bahawa kesihatan adalah 
                                hak asasi setiap individu, dan oleh itu kami berusaha untuk memastikan aksesibiliti kepada semua lapisan masyarakat.
                            </p>
                        </div>
                    </div>

                    <div class="grid md:grid-cols-3 gap-5">
                        <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm hover:shadow-lg hover:border-[#D6B467]/30 transition-all duration-300 group">
                            <p class="text-xs font-semibold text-[#D6B467] mb-3 uppercase tracking-wide">Misi Kami</p>
                            <p class="text-sm text-slate-700 leading-relaxed group-hover:text-slate-900 transition-colors">
                                Membawa produk kesihatan berkualiti tinggi berasaskan ramuan tradisional Timur Tengah kepada 
                                semua lapisan masyarakat Malaysia dengan mengekalkan kualiti, keaslian, dan keberkesanan produk.
                            </p>
                        </div>
                        <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm hover:shadow-lg hover:border-[#D6B467]/30 transition-all duration-300 group">
                            <p class="text-xs font-semibold text-[#D6B467] mb-3 uppercase tracking-wide">Visi Kami</p>
                            <p class="text-sm text-slate-700 leading-relaxed group-hover:text-slate-900 transition-colors">
                                Menjadi syarikat terkemuka dan dipercayai dalam industri produk kesihatan tradisional di Malaysia, 
                                dengan menjadi pilihan utama masyarakat untuk produk kesihatan berkualiti tinggi.
                            </p>
                        </div>
                        <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm hover:shadow-lg hover:border-[#D6B467]/30 transition-all duration-300 group">
                            <p class="text-xs font-semibold text-[#D6B467] mb-3 uppercase tracking-wide">Nilai Teras</p>
                            <p class="text-sm text-slate-700 leading-relaxed group-hover:text-slate-900 transition-colors">
                                Kualiti tanpa kompromi, keaslian ramuan, komitmen kepada kesihatan pelanggan, dan integriti dalam 
                                setiap aspek operasi syarikat.
                            </p>
                        </div>
                    </div>
                </div>

                <aside class="space-y-6">
                    <div class="p-6 rounded-2xl bg-gradient-to-br from-slate-50 to-white border border-slate-200 shadow-sm hover:shadow-md transition-all duration-300">
                        <h3 class="text-base font-bold text-slate-900 mb-4 relative pb-2 inline-block">
                            Mengapa pilih Dicci Group
                            <span class="absolute bottom-0 left-0 w-10 h-0.5 bg-[#D6B467] rounded-full"></span>
                        </h3>
                        <ul class="text-sm text-slate-600 space-y-3">
                            <li class="flex items-start">
                                <span class="w-2 h-2 rounded-full bg-[#D6B467] mt-1.5 mr-3 flex-shrink-0"></span>
                                <span>Produk berkualiti tinggi dari Timur Tengah</span>
                            </li>
                            <li class="flex items-start">
                                <span class="w-2 h-2 rounded-full bg-[#D6B467] mt-1.5 mr-3 flex-shrink-0"></span>
                                <span>Ramuan asli dan terbukti keberkesanannya</span>
                            </li>
                            <li class="flex items-start">
                                <span class="w-2 h-2 rounded-full bg-[#D6B467] mt-1.5 mr-3 flex-shrink-0"></span>
                                <span>Sistem pengurusan yang teratur dan profesional</span>
                            </li>
                        </ul>
                    </div>

                    <div class="p-6 rounded-2xl bg-gradient-to-br from-[#0A3D45] to-[#072a30] text-white shadow-lg">
                        <h3 class="text-base font-bold mb-4 relative pb-2 inline-block">
                            Fakta Utama
                            <span class="absolute bottom-0 left-0 w-10 h-0.5 bg-[#D6B467] rounded-full"></span>
                        </h3>
                        <ul class="text-sm space-y-2.5 text-white/90">
                            <li class="flex items-start">
                                <span class="w-2 h-2 rounded-full bg-[#D6B467] mt-1.5 mr-3 flex-shrink-0"></span>
                                <span>Ditubuhkan pada tahun 2019</span>
                            </li>
                            <li class="flex items-start">
                                <span class="w-2 h-2 rounded-full bg-[#D6B467] mt-1.5 mr-3 flex-shrink-0"></span>
                                <span>Pengasas: Zaid Ameer</span>
                            </li>
                            <li class="flex items-start">
                                <span class="w-2 h-2 rounded-full bg-[#D6B467] mt-1.5 mr-3 flex-shrink-0"></span>
                                <span>4 anak syarikat aktif</span>
                            </li>
                            <li class="flex items-start">
                                <span class="w-2 h-2 rounded-full bg-[#D6B467] mt-1.5 mr-3 flex-shrink-0"></span>
                                <span>Produk utama: Jus Arabic Gold, Arabic Gold Massage, Kurma Mariami</span>
                            </li>
                        </ul>
                    </div>
                </aside>
            </div>

            <!-- Anak Syarikat -->
            <div class="border-t border-slate-200 pt-14 mb-16">
                <h2 class="text-3xl lg:text-4xl font-bold text-slate-900 mb-10 relative inline-block pb-3">
                    Anak Syarikat Kami
                    <span class="absolute bottom-0 left-0 w-16 h-1 bg-[#D6B467] rounded-full"></span>
                </h2>
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
                    <div class="p-6 lg:p-7 rounded-2xl bg-white border border-slate-200 shadow-sm hover:shadow-xl hover:border-[#D6B467]/30 transition-all duration-300 card-animate hover-lift group">
                        <div class="h-14 w-14 rounded-xl bg-[#0A3D45]/10 text-[#0A3D45] flex items-center justify-center mb-5 group-hover:bg-[#0A3D45] group-hover:text-white transition-colors duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-lg text-slate-900 mb-3 group-hover:text-[#0A3D45] transition-colors">Dicci Flux</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Khas untuk memarketkan dan memeraketingkan semua produk daripada Dicci Group.
                        </p>
                    </div>
                    <div class="p-6 lg:p-7 rounded-2xl bg-white border border-slate-200 shadow-sm hover:shadow-xl hover:border-[#D6B467]/30 transition-all duration-300 card-animate hover-lift delay-100 group">
                        <div class="h-14 w-14 rounded-xl bg-[#D6B467]/20 text-[#D6B467] flex items-center justify-center mb-5 group-hover:bg-[#D6B467] group-hover:text-white transition-colors duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-lg text-slate-900 mb-3 group-hover:text-[#0A3D45] transition-colors">Dicci Impact</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Khas untuk menjaga semua seller atau networking Dicci Group.
                        </p>
                    </div>
                    <div class="p-6 lg:p-7 rounded-2xl bg-white border border-slate-200 shadow-sm hover:shadow-xl hover:border-[#D6B467]/30 transition-all duration-300 card-animate hover-lift delay-200 group">
                        <div class="h-14 w-14 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center mb-5 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-lg text-slate-900 mb-3 group-hover:text-[#0A3D45] transition-colors">Dicci Hub</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Khas untuk menguruskan produk dan pos produk Dicci Group.
                        </p>
                    </div>
                    <div class="p-6 lg:p-7 rounded-2xl bg-white border border-slate-200 shadow-sm hover:shadow-xl hover:border-[#D6B467]/30 transition-all duration-300 card-animate hover-lift delay-300 group">
                        <div class="h-14 w-14 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center mb-5 group-hover:bg-purple-600 group-hover:text-white transition-colors duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-lg text-slate-900 mb-3 group-hover:text-[#0A3D45] transition-colors">Dicci Empyre</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Khas untuk menjaga CRM repeat order dan hubungan dengan pelanggan.
                        </p>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-200 pt-14">
                <h2 class="text-3xl lg:text-4xl font-bold text-slate-900 mb-10 relative inline-block pb-3">
                    Nilai-nilai kami
                    <span class="absolute bottom-0 left-0 w-16 h-1 bg-[#D6B467] rounded-full"></span>
                </h2>
                <div class="grid md:grid-cols-3 gap-6 lg:gap-8">
                    <div class="p-6 lg:p-7 rounded-2xl bg-white border border-slate-200 shadow-sm hover:shadow-lg hover:border-[#D6B467]/30 transition-all duration-300 group">
                        <h3 class="font-bold text-lg text-slate-900 mb-3 group-hover:text-[#0A3D45] transition-colors">Kualiti</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Kami komited untuk memberikan produk berkualiti tinggi dengan mengekalkan standard 
                            yang ketat dalam setiap aspek operasi.
                        </p>
                    </div>
                    <div class="p-6 lg:p-7 rounded-2xl bg-white border border-slate-200 shadow-sm hover:shadow-lg hover:border-[#D6B467]/30 transition-all duration-300 group">
                        <h3 class="font-bold text-lg text-slate-900 mb-3 group-hover:text-[#0A3D45] transition-colors">Keaslian</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Kami memastikan semua produk menggunakan ramuan asli dari Timur Tengah tanpa kompromi 
                            terhadap kualiti dan keberkesanan.
                        </p>
                    </div>
                    <div class="p-6 lg:p-7 rounded-2xl bg-white border border-slate-200 shadow-sm hover:shadow-lg hover:border-[#D6B467]/30 transition-all duration-300 group">
                        <h3 class="font-bold text-lg text-slate-900 mb-3 group-hover:text-[#0A3D45] transition-colors">Komitmen</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Kami berkomitmen untuk memberikan perkhidmatan terbaik dan memastikan kepuasan pelanggan 
                            adalah keutamaan utama kami.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

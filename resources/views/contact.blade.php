@extends('layouts.app')

@section('title', 'Hubungi Kami')
@section('description', 'Hubungi Dicci Group Sdn Bhd untuk maklumat lanjut tentang produk kesihatan kami.')

@section('content')
    <section class="bg-gradient-to-br from-[#0A3D45]/10 via-white to-slate-50 bg-pattern relative overflow-hidden">
        <!-- Decorative Shapes -->
        <div class="decorative-shape shape-1"></div>
        <div class="decorative-shape shape-2"></div>
        <div class="grid-overlay"></div>
        <div class="container mx-auto px-4 lg:px-6 py-20 relative z-10">
            <!-- Header -->
            <div class="max-w-3xl mb-14">
                <p class="text-sm font-semibold text-[#D6B467] mb-4 uppercase tracking-wide">
                    Hubungi Kami
                </p>
                <h1 class="text-4xl lg:text-5xl font-bold text-slate-900 mb-6 leading-tight relative pb-4 inline-block">
                    Kami sedia membantu anda
                    <span class="absolute bottom-0 left-0 w-20 h-1 bg-[#D6B467] rounded-full"></span>
                </h1>
                <p class="text-slate-600 text-base lg:text-lg leading-relaxed">
                    Ada soalan tentang produk kami? Ingin mengetahui lebih lanjut? Atau ingin menjadi sebahagian 
                    daripada rangkaian kami? Hubungi kami dan pasukan kami akan membantu anda.
                </p>
            </div>

            <!-- Contact Info & Form -->
            <div class="grid lg:grid-cols-2 gap-10 lg:gap-12 mb-16">
                <!-- Contact Information -->
                <div>
                    <h2 class="text-2xl font-bold text-slate-900 mb-6 relative pb-3 inline-block">
                        Maklumat Perhubungan
                        <span class="absolute bottom-0 left-0 w-12 h-0.5 bg-[#D6B467] rounded-full"></span>
                    </h2>
                    <div class="space-y-6 mb-8">
                        <div class="flex items-start group">
                            <div class="h-12 w-12 rounded-xl bg-[#0A3D45]/10 text-[#D6B467] flex items-center justify-center mr-4 group-hover:bg-[#0A3D45] group-hover:text-white transition-all duration-300 flex-shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-lg text-slate-900 mb-2">E-mel</h3>
                                <a href="mailto:diccigroup@gmail.com" class="text-slate-600 hover:text-[#D6B467] transition-colors text-base">
                                    diccigroup@gmail.com
                                </a>
                            </div>
                        </div>

                        <div class="flex items-start group">
                            <div class="h-12 w-12 rounded-xl bg-[#0A3D45]/10 text-[#D6B467] flex items-center justify-center mr-4 group-hover:bg-[#0A3D45] group-hover:text-white transition-all duration-300 flex-shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-lg text-slate-900 mb-2">Telefon</h3>
                                <a href="tel:+60123456789" class="text-slate-600 hover:text-[#D6B467] transition-colors text-base">
                                    +60 12-345 6789
                                </a>
                            </div>
                        </div>

                        <div class="flex items-start group">
                            <div class="h-12 w-12 rounded-xl bg-[#0A3D45]/10 text-[#D6B467] flex items-center justify-center mr-4 group-hover:bg-[#0A3D45] group-hover:text-white transition-all duration-300 flex-shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-lg text-slate-900 mb-2">Lokasi</h3>
                                <p class="text-slate-600 text-base leading-relaxed">
                                    No.15, Tingkat Atas, Jalan Keladan Indah 1/2,<br>
                                    Taman Keladan Indah<br>
                                    28000 Temerloh, Malaysia
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="bg-gradient-to-br from-slate-50 to-white border border-slate-200 rounded-2xl p-8 lg:p-10 shadow-lg animate-on-scroll scale-in">
                    <h2 class="text-2xl font-bold text-slate-900 mb-6 relative pb-3 inline-block">
                        Hantar Mesej
                        <span class="absolute bottom-0 left-0 w-12 h-0.5 bg-[#D6B467] rounded-full"></span>
                    </h2>
                    @if (session('status'))
                        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                            {{ session('status') }}
                        </div>
                    @endif
                    <form action="{{ route('contact.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                        @csrf
                        <div>
                            <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">
                                Nama
                            </label>
                            <input type="text" id="name" name="name" required
                                   value="{{ old('name') }}"
                                   class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 focus:border-[#D6B467] focus:ring-2 focus:ring-[#D6B467]/20 outline-none transition-all duration-300 @error('name') border-red-400 focus:border-red-500 focus:ring-red-200 @enderror">
                            @error('name')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                                E-mel
                            </label>
                            <input type="email" id="email" name="email" required
                                   value="{{ old('email') }}"
                                   class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 focus:border-[#D6B467] focus:ring-2 focus:ring-[#D6B467]/20 outline-none transition-all duration-300 @error('email') border-red-400 focus:border-red-500 focus:ring-red-200 @enderror">
                            @error('email')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="subject" class="block text-sm font-semibold text-slate-700 mb-2">
                                Subjek
                            </label>
                            <input type="text" id="subject" name="subject" required
                                   value="{{ old('subject') }}"
                                   class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 focus:border-[#D6B467] focus:ring-2 focus:ring-[#D6B467]/20 outline-none transition-all duration-300 @error('subject') border-red-400 focus:border-red-500 focus:ring-red-200 @enderror">
                            @error('subject')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="message" class="block text-sm font-semibold text-slate-700 mb-2">
                                Mesej
                            </label>
                            <textarea id="message" name="message" rows="5" required
                                      class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 focus:border-[#D6B467] focus:ring-2 focus:ring-[#D6B467]/20 outline-none transition-all duration-300 resize-none @error('message') border-red-400 focus:border-red-500 focus:ring-red-200 @enderror">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="attachment" class="block text-sm font-semibold text-slate-700 mb-2">
                                Lampiran (Pilihan)
                                <span class="text-xs font-normal text-slate-500 ml-1">(Gambar atau PDF - Resume, dokumen sokongan, dll)</span>
                            </label>
                            <input type="file" id="attachment" name="attachment" 
                                   accept="image/*,.pdf"
                                   class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 focus:border-[#D6B467] focus:ring-2 focus:ring-[#D6B467]/20 outline-none transition-all duration-300 @error('attachment') border-red-400 focus:border-red-500 focus:ring-red-200 @enderror">
                            <p class="mt-1 text-xs text-slate-500">
                                Format yang disokong: JPG, PNG, GIF, PDF. Saiz maksimum: 5MB
                            </p>
                            @error('attachment')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        @if(config('services.recaptcha.site_key'))
                            <div>
                                <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                                @error('g-recaptcha-response')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-2 text-xs text-slate-500">
                                    Sila lengkapkan verifikasi "I'm not a robot" untuk menghantar mesej.
                                </p>
                            </div>
                        @endif
                        <button type="submit"
                                class="w-full px-8 py-4 rounded-xl bg-[#0A3D45] text-white font-bold shadow-lg hover:bg-[#072a30] hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                            Hantar Mesej
                        </button>
                    </form>
                </div>
            </div>

            <!-- Google Maps -->
            <div class="mb-16">
                <h2 class="text-2xl font-bold text-slate-900 mb-6 relative pb-3 inline-block">
                    Lokasi Kami
                    <span class="absolute bottom-0 left-0 w-12 h-0.5 bg-[#D6B467] rounded-full"></span>
                </h2>
                <div class="rounded-2xl overflow-hidden shadow-xl border border-slate-200">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4388.144184023965!2d102.39536885178671!3d3.5123009254358517!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31ceb7693d886891%3A0xc0ca7b83f6d28efd!2sDICCI%20HQ!5e0!3m2!1sen!2smy!4v1765996728770!5m2!1sen!2smy" 
                        width="100%" 
                        height="450" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade"
                        class="w-full">
                    </iframe>
                </div>
            </div>
        </div>
    </section>

@push('scripts')
@if(config('services.recaptcha.site_key'))
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endif
@endpush
@endsection

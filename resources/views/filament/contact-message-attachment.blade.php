@php
    $record = $getRecord();
    $attachment = $record ? $record->attachment : null;
    $filePath = $attachment ? asset('storage/' . $attachment) : null;
    $fileName = $attachment ? basename($attachment) : null;
    $isImage = $attachment && in_array(strtolower(pathinfo($attachment, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif']);
    $isPdf = $attachment && strtolower(pathinfo($attachment, PATHINFO_EXTENSION)) === 'pdf';
@endphp

@if($attachment && $filePath)
    <div class="space-y-3">
        <div class="flex items-center gap-3 p-4 bg-slate-50 rounded-lg border border-slate-200">
            @if($isImage)
                <div class="flex-shrink-0">
                    <img src="{{ $filePath }}" alt="Attachment" class="w-20 h-20 object-cover rounded-lg border border-slate-200">
                </div>
            @elseif($isPdf)
                <div class="flex-shrink-0 w-20 h-20 bg-red-100 rounded-lg flex items-center justify-center">
                    <svg class="w-10 h-10 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                </div>
            @else
                <div class="flex-shrink-0 w-20 h-20 bg-slate-200 rounded-lg flex items-center justify-center">
                    <svg class="w-10 h-10 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
            @endif
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-slate-900 truncate">{{ $fileName }}</p>
                <p class="text-xs text-slate-500 mt-1">
                    @if($isImage)
                        Gambar
                    @elseif($isPdf)
                        Dokumen PDF
                    @else
                        Fail
                    @endif
                </p>
            </div>
            <div class="flex-shrink-0">
                <a href="{{ $filePath }}" target="_blank" 
                   class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-[#0A3D45] rounded-lg hover:bg-[#072a30] transition-colors">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    Lihat
                </a>
            </div>
        </div>
        <a href="{{ $filePath }}" download 
           class="inline-flex items-center text-sm text-[#0A3D45] hover:text-[#072a30] font-medium">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
            </svg>
            Muat Turun Lampiran
        </a>
    </div>
@else
    <p class="text-sm text-slate-500 italic">Tiada lampiran</p>
@endif


@if ($bahanList->hasPages())
    <div class="d-flex justify-content-between align-items-center mt-3">
        <div class="text-muted small">
            Menampilkan {{ $bahanList->firstItem() }} - {{ $bahanList->lastItem() }} dari {{ $bahanList->total() }} data
        </div>
        
        <nav aria-label="Pagination stok harian">
            <ul class="pagination pagination-sm mb-0">
                {{-- Previous --}}
                @if ($bahanList->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link" tabindex="-1" aria-disabled="true">
                            <i class="fas fa-chevron-left"></i>
                        </span>
                    </li>
                @else
                    <li class="page-item">
                        <button type="button" class="page-link pagination-link" data-page="{{ $bahanList->previousPageUrl() }}">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                    </li>
                @endif

                {{-- Page Numbers --}}
                @php
                    $onEachSide = 3;
                    $window = $onEachSide * 2;
                    
                    if ($bahanList->lastPage() < ($window + 6)) {
                        $block = ['start' => 1, 'end' => $bahanList->lastPage()];
                    } elseif ($bahanList->currentPage() <= $window) {
                        $block = ['start' => 1, 'end' => $window + 2];
                    } elseif ($bahanList->currentPage() > ($bahanList->lastPage() - $window)) {
                        $block = ['start' => $bahanList->lastPage() - $window - 2, 'end' => $bahanList->lastPage()];
                    } else {
                        $block = ['start' => $bahanList->currentPage() - $onEachSide, 'end' => $bahanList->currentPage() + $onEachSide];
                    }
                @endphp
                
                {{-- First page --}}
                @if ($block['start'] > 1)
                    <li class="page-item">
                        <button type="button" class="page-link pagination-link" data-page="{{ $bahanList->url(1) }}">1</button>
                    </li>
                    
                    @if ($block['start'] > 2)
                        <li class="page-item disabled">
                            <span class="page-link">...</span>
                        </li>
                    @endif
                @endif
                
                {{-- Page range --}}
                @for ($i = $block['start']; $i <= $block['end']; $i++)
                    @if ($i == $bahanList->currentPage())
                        <li class="page-item active" aria-current="page">
                            <span class="page-link">{{ $i }}</span>
                        </li>
                    @else
                        <li class="page-item">
                            <button type="button" class="page-link pagination-link" data-page="{{ $bahanList->url($i) }}">{{ $i }}</button>
                        </li>
                    @endif
                @endfor
                
                {{-- Last page --}}
                @if ($block['end'] < $bahanList->lastPage())
                    @if ($block['end'] < $bahanList->lastPage() - 1)
                        <li class="page-item disabled">
                            <span class="page-link">...</span>
                        </li>
                    @endif
                    
                    <li class="page-item">
                        <button type="button" class="page-link pagination-link" data-page="{{ $bahanList->url($bahanList->lastPage()) }}">{{ $bahanList->lastPage() }}</button>
                    </li>
                @endif

                {{-- Next --}}
                @if ($bahanList->hasMorePages())
                    <li class="page-item">
                        <button type="button" class="page-link pagination-link" data-page="{{ $bahanList->nextPageUrl() }}">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </li>
                @else
                    <li class="page-item disabled">
                        <span class="page-link" tabindex="-1" aria-disabled="true">
                            <i class="fas fa-chevron-right"></i>
                        </span>
                    </li>
                @endif
            </ul>
        </nav>
    </div>
@endif

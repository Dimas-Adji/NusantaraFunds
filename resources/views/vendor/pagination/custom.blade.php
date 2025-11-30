@if ($paginator->hasPages())
    <nav class="d-flex justify-content-between align-items-center" aria-label="Pagination navigation">
        <!-- Info Text -->
        <div class="text-muted">
            <span class="badge bg-light text-dark rounded-pill px-3 py-2">
                <i class="fas fa-list-ol me-2"></i>
                Menampilkan <strong>{{ $paginator->firstItem() }}</strong> - <strong>{{ $paginator->lastItem() }}</strong> 
                dari <strong>{{ $paginator->total() }}</strong> data
            </span>
        </div>

        <!-- Pagination Buttons -->
        <ul class="pagination mb-0 shadow-sm" style="gap: 0.25rem;">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true" aria-label="Previous">
                    <span class="page-link rounded" style="border: none; background: #f8f9fa; color: #6c757d;">
                        <i class="fas fa-chevron-left"></i>
                        <span class="d-none d-sm-inline ms-1">Previous</span>
                    </span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link rounded pagination-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous" 
                       style="border: none; background: white; color: #6c757d; transition: all 0.2s; box-shadow: 0 2px 4px rgba(0,0,0,0.1);"
                       onmouseover="this.style.background='#0d6efd'; this.style.color='white'; this.style.transform='translateY(-1px)';"
                       onmouseout="this.style.background='white'; this.style.color='#6c757d'; this.style.transform='translateY(0)';">
                        <i class="fas fa-chevron-left"></i>
                        <span class="d-none d-sm-inline ms-1">Previous</span>
                    </a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link rounded" style="border: none; background: #f8f9fa; color: #6c757d; min-width: 42px;">
                            {{ $element }}
                        </span>
                    </li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page">
                                <span class="page-link rounded" style="border: none; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; min-width: 42px; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4); font-weight: 600;">
                                    {{ $page }}
                                </span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link rounded pagination-link" href="{{ $url }}" style="border: none; background: white; color: #495057; min-width: 42px; transition: all 0.2s; box-shadow: 0 2px 4px rgba(0,0,0,0.1);"
                                   onmouseover="this.style.background='#e9ecef'; this.style.color='#212529'; this.style.transform='translateY(-1px)';"
                                   onmouseout="this.style.background='white'; this.style.color='#495057'; this.style.transform='translateY(0)';">
                                    {{ $page }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link rounded pagination-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next"
                       style="border: none; background: white; color: #6c757d; transition: all 0.2s; box-shadow: 0 2px 4px rgba(0,0,0,0.1);"
                       onmouseover="this.style.background='#0d6efd'; this.style.color='white'; this.style.transform='translateY(-1px)';"
                       onmouseout="this.style.background='white'; this.style.color='#6c757d'; this.style.transform='translateY(0)';">
                        <span class="d-none d-sm-inline me-1">Next</span>
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true" aria-label="Next">
                    <span class="page-link rounded" style="border: none; background: #f8f9fa; color: #6c757d;">
                        <span class="d-none d-sm-inline me-1">Next</span>
                        <i class="fas fa-chevron-right"></i>
                    </span>
                </li>
            @endif
        </ul>
    </nav>
@endif

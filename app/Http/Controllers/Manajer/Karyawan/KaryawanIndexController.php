<?php

namespace App\Http\Controllers\Manajer\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use App\Models\Karyawan;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KaryawanIndexController extends Controller
{
    public function __invoke(Request $request): View|JsonResponse
    {
        $searchQuery = $request->string('search')->toString();
        $jabatanFilter = $request->input('jabatan');

        $statsKaryawan = [
            'total_karyawan' => Karyawan::count(),
            'aktif' => Karyawan::where('status_aktif', 1)->count(),
            'non_aktif' => Karyawan::where('status_aktif', 0)->count(),
            'total_jabatan' => Jabatan::count(),
        ];

        $jabatanList = Jabatan::orderBy('nama_jabatan')->get();

        $karyawanQuery = Karyawan::query()
            ->with(['jabatan', 'shifts'])
            ->orderBy('nama');

        if ($searchQuery !== '') {
            $karyawanQuery->where(function ($query) use ($searchQuery) {
                $query
                    ->where('nama', 'like', "%{$searchQuery}%")
                    ->orWhereHas('jabatan', function ($q) use ($searchQuery) {
                        $q->where('nama_jabatan', 'like', "%{$searchQuery}%");
                    })
                    ->orWhere('no_hp', 'like', "%{$searchQuery}%")
                    ->orWhere('email', 'like', "%{$searchQuery}%");
            });
        }

        if (!empty($jabatanFilter)) {
            $karyawanQuery->where('id_jabatan', $jabatanFilter);
        }

        $karyawanList = $karyawanQuery->paginate(30)->withQueryString();
        $currentDate = Carbon::now()->format('d M Y');

        // Check for AJAX request using multiple methods
        $isAjaxRequest = $request->expectsJson() || 
                        $request->header('X-Requested-With') === 'XMLHttpRequest' ||
                        $request->ajax();

        // Debug logging (only for errors)
        \Log::info('KaryawanIndexController called', [
            'is_ajax' => $isAjaxRequest,
            'page' => $request->input('page', 1),
            'search' => $searchQuery,
            'jabatan_filter' => $jabatanFilter,
            'karyawan_count' => $karyawanList->count()
        ]);

        if ($isAjaxRequest) {
            try {
                // Check if the partial view file exists and has content
                $partialViewPath = resource_path('views/manajer/karyawan/partials/table-rows.blade.php');
                $backupPath = resource_path('views/manajer/karyawan/partials/table-rows.blade.backup');
                
                // Auto-restore from backup if main file is empty or missing
                if ((!file_exists($partialViewPath) || filesize($partialViewPath) === 0) && file_exists($backupPath) && filesize($backupPath) > 0) {
                    \Log::warning('Main partial view file is empty/missing, restoring from backup');
                    copy($backupPath, $partialViewPath);
                }
                
                // If file doesn't exist or is empty, create fallback content
                if (!file_exists($partialViewPath) || filesize($partialViewPath) === 0) {
                    \Log::warning('Partial view file is missing or empty, using fallback');
                    $rows = $this->generateFallbackTableRows($karyawanList);
                } else {
                    $rows = view('manajer.karyawan.partials.table-rows', compact('karyawanList'))->render();
                }
                
                $pagination = $karyawanList->links('pagination::custom')->toHtml();
                
                return response()->json([
                    'success' => true,
                    'data' => [
                        'rows' => $rows,
                        'pagination' => $pagination,
                        'stats' => [
                            'total_karyawan' => (int) ($statsKaryawan['total_karyawan'] ?? 0),
                            'aktif' => (int) ($statsKaryawan['aktif'] ?? 0),
                            'non_aktif' => (int) ($statsKaryawan['non_aktif'] ?? 0),
                            'total_jabatan' => (int) ($statsKaryawan['total_jabatan'] ?? 0),
                            'current_date' => $currentDate,
                        ],
                    ],
                ]);
            } catch (\Exception $e) {
                \Log::error('Error fetching karyawan data: ' . $e->getMessage());
                \Log::error($e->getTraceAsString());
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memuat data: ' . $e->getMessage(),
                    'debug' => config('app.debug') ? $e->getMessage() : null,
                ], 500);
            }
        }

        return view('manajer.karyawan.index', compact(
            'statsKaryawan',
            'karyawanList',
            'jabatanList',
            'searchQuery',
            'jabatanFilter',
            'currentDate'
        ));
    }

    /**
     * Generate fallback table rows HTML when partial view is missing
     */
    private function generateFallbackTableRows($karyawanList)
    {
        if ($karyawanList->isEmpty()) {
            return '
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                        <p class="text-muted mb-0">Belum ada data karyawan.</p>
                    </td>
                </tr>
            ';
        }

        $html = '';
        foreach ($karyawanList as $index => $karyawan) {
            $rowNumber = $karyawanList->firstItem() + $index;
            $nama = htmlspecialchars($karyawan->nama ?? '');
            $jabatan = htmlspecialchars($karyawan->jabatan?->nama_jabatan ?? '-');
            
            // Handle shifts
            $shiftsHtml = '<span class="text-muted">-</span>';
            if ($karyawan->shifts && $karyawan->shifts->count() > 0) {
                $shiftsHtml = '';
                foreach ($karyawan->shifts->take(2) as $shift) {
                    $shiftName = htmlspecialchars($shift->nama_shift ?? '');
                    $shiftsHtml .= "<span class=\"badge bg-primary me-1\">{$shiftName}</span>";
                }
                if ($karyawan->shifts->count() > 2) {
                    $remaining = $karyawan->shifts->count() - 2;
                    $shiftsHtml .= "<span class=\"badge bg-secondary\">+{$remaining}</span>";
                }
            }
            
            // Handle status
            $statusHtml = $karyawan->status_aktif 
                ? '<span class="badge bg-success">Aktif</span>'
                : '<span class="badge bg-danger">Non-Aktif</span>';
            
            // Handle photo
            $photoHtml = '
                <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center" 
                     style="width: 40px; height: 40px;">
                    <i class="fas fa-user text-white"></i>
                </div>
            ';
            if ($karyawan->poto_profile) {
                $photoUrl = $karyawan->foto_profil_url ?: asset('storage/foto_karyawan/' . $karyawan->poto_profile);
                $photoHtml = "<img src=\"{$photoUrl}\" alt=\"{$nama}\" class=\"rounded-circle\" style=\"width: 40px; height: 40px; object-fit: cover;\">";
            }
            
            $html .= "
                <tr>
                    <td>{$rowNumber}</td>
                    <td>{$photoHtml}</td>
                    <td>{$nama}</td>
                    <td>{$jabatan}</td>
                    <td>{$shiftsHtml}</td>
                    <td>{$statusHtml}</td>
                    <td>
                        <div class=\"d-flex gap-1\">
                            <a href=\"" . route('manajer.karyawan.show', $karyawan->id_karyawan) . "\" 
                               class=\"btn btn-sm btn-outline-info\" 
                               title=\"Detail\">
                                <i class=\"fas fa-eye\"></i>
                            </a>
                            <a href=\"" . route('manajer.karyawan.edit', $karyawan->id_karyawan) . "\" 
                               class=\"btn btn-sm btn-outline-warning\" 
                               title=\"Edit\">
                                <i class=\"fas fa-edit\"></i>
                            </a>
                            <button type=\"button\" 
                                    class=\"btn btn-sm btn-outline-danger btn-delete\" 
                                    data-id=\"" . $karyawan->id_karyawan . "\" 
                                    data-nama=\"{$nama}\" 
                                    data-bs-toggle=\"modal\" 
                                    data-bs-target=\"#confirmDeleteModal\" 
                                    title=\"Hapus\">
                                <i class=\"fas fa-trash\"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            ";
        }
        
        return $html;
    }
}

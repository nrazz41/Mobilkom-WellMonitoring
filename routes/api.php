use App\Http\Controllers\WellReportController;
use Illuminate\Support\Facades\Route;

// Endpoint untuk menyimpan data referensi baru (Finding/Action) via AJAX
Route::post('/reference-data', [WellReportController::class, 'storeReference']);

<?php

namespace App\Http\Controllers\Api\CmsBackend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\SystemApiConfigService;  

class SystemApiConfigController extends Controller
{
    // 建構子注入：要一個 Service，Laravel 自動準備好
    public function __construct(
        protected SystemApiConfigService $systemApiConfigService,
    ) {
    }

    public function index(Request $request)
    {
        // 從查詢字串讀「每頁幾筆」，沒傳就預設 10（還記得 ?number_per_page= 嗎）
        $perPage = (int) $request->input('number_per_page', 10);

        // 呼叫 Service 拿分頁結果（你來寫這行！）
        $paginator = $this->systemApiConfigService->getList($perPage);
        // 整理成前端要的格式回傳
        return response()->json([
            'status_code' => '0x00000000',
            'data' => $paginator->items(),          // 這一頁的資料（陣列）
            'total' => $paginator->total(),         // 總筆數
            'current_page' => $paginator->currentPage(),
            'number_per_page' => $paginator->perPage(),
            'total_page' => $paginator->lastPage(), // 總頁數
        ]);
    }
    public function store(Request $request)
{
    // 只取這幾個欄位（前端送的 JSON body），其他一律不收
    $attributes = $request->only([
        'source', 'app_id', 'aes_key', 'sign_key', 'enable_status',
    ]);

    // 呼叫 Service 新增
    $config = $this->systemApiConfigService->create($attributes);   // ← 你寫

    // 回傳剛新增的那筆
    return response()->json([
        'status_code' => '0x00000000',
        'data' => $config,
    ]);
}
}
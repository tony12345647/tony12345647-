<?php

namespace App\Repositories;       // 對應資料夾 app/Repositories
use App\Models\SystemApiConfig;   // 要用到 Model，先 import 進來

class SystemApiConfigRepository
{
    /**
     * 取得分頁列表
     */
    public function paginate(int $perPage = 10)
    {
     return SystemApiConfig::query()->orderBy('id')->paginate($perPage);
       
    }
    /**
 * 新增一筆
 */
public function create(array $data)
{
    return SystemApiConfig::create($data);   // ← 你寫：用 Model 的 create 把資料存進去
}
}



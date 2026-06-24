<?php
namespace App\Services;
use App\Repositories\SystemApiConfigRepository;


class SystemApiConfigService
{
    // 建構子注入：宣告「我需要一個 Repository」，Laravel 自動幫我建好塞進來
    public function __construct(
        protected SystemApiConfigRepository $systemApiConfigRepository,
    ) {
    }

    /**
     * 取得列表
     */
    public function getList(int $perPage = 10)
    {
       return $this->systemApiConfigRepository->paginate($perPage);
        // 你來寫：呼叫 repository 的 paginate，把結果回傳
        // 提示：$this->systemApiConfigRepository->paginate($perPage)
    }
    public function create(array $attributes)
    {
    return $this->systemApiConfigRepository->create($attributes);   // ← 你寫：呼叫 repo 的 create
    }
}
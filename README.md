# 🍣 壽司點餐系統（Sushiro-style Ordering System）

一個 Laravel 後端 API + 純前端畫面的點餐 / 廚房出餐 / 收銀系統練習專案。
涵蓋一張訂單的完整生命週期：**點餐中 → 完成 → 結帳中 → 已付款**。

## 功能流程

```
 客人端                    廚房端                   收銀端
   │                        │                       │
 入座 ───→ 點餐 ──────→ 廚房抓單 ──→ 出餐 ──(全出完)→ 完成
                                                     │
            結帳(算總額) ───────────────────────→ 結帳中 ──→ 收銀清單
                                                              │
                                                        收款 ──→ 已付款
```

## 技術 / 架構

- **後端**：Laravel（Controller → Service → Repository 三層架構）
- **前端**：單檔 HTML + 原生 JS（無需打包），位於 `frontend/index.html`
- **資料庫**：MySQL

## API 端點

| 角色 | 方法 | 路徑 | 說明 |
|---|---|---|---|
| 客人 | POST | `/api/orders/start` | 入座、開新訂單 |
| 客人 | POST | `/api/orders/items` | 點餐（記錄當下單價） |
| 客人 | POST | `/api/orders/checkout` | 結帳、計算總額（未全出餐會擋下） |
| 廚房 | GET | `/api/kitchen/orders` | 列出未出餐品項 |
| 廚房 | POST | `/api/orders/serve` | 出餐（全部出完自動標記訂單完成） |
| 收銀 | GET | `/api/cashier/orders` | 列出結帳中的訂單 |
| 收銀 | POST | `/api/orders/payment` | 收款、回傳帳單明細 |
| 共用 | GET | `/api/menu` | 列出菜單 |

## 安裝與啟動

```bash
# 1. 安裝依賴
composer install

# 2. 設定環境
cp .env.example .env
php artisan key:generate
# 編輯 .env 設定資料庫（DB_DATABASE、DB_USERNAME、DB_PASSWORD）

# 3. 建表 + 塞入菜單
php artisan migrate --seed

# 4. 啟動後端（http://127.0.0.1:8000）
php artisan serve

# 5. 啟動前端（另開一個終端，http://127.0.0.1:5500）
php -S 127.0.0.1:5500 -t frontend
```

開瀏覽器進 **http://127.0.0.1:5500**，即可看到「點餐台 / 廚房 / 收銀台」三個畫面。

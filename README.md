# TODO アプリ

Symfony + KnockoutJS + Docker + MySQL で構築した TODO アプリケーションです。

## 技術スタック

- **バックエンド**: PHP 8.3 / Symfony 7.1 (REST API)
- **フロントエンド**: KnockoutJS 3.5 (単一 HTML)
- **データベース**: MySQL 8.0
- **インフラ**: Docker / Docker Compose (PHP-FPM + Nginx)

## 前提条件

- Docker
- Docker Compose

## 起動手順

```bash
# 1. コンテナを起動
docker compose up -d

# 2. 依存パッケージをインストール
docker compose exec php composer install

# 3. データベースマイグレーションを実行
docker compose exec php bin/console doctrine:migrations:migrate --no-interaction

# 4. ブラウザでアクセス
open http://localhost:8080
```

## 機能

- TODO の一覧表示（作成日の降順）
- TODO の追加（Enter キーまたは追加ボタン）
- TODO の完了/未完了切り替え（チェックボックス）
- TODO の削除
- フィルター: すべて / 未完了 / 完了済み

## API 仕様

| Method | Path | 説明 |
|--------|------|------|
| GET | `/api/todos` | TODO 一覧取得 |
| POST | `/api/todos` | TODO 新規作成 |
| PATCH | `/api/todos/{id}/toggle` | 完了/未完了切り替え |
| DELETE | `/api/todos/{id}` | TODO 削除 |

### レスポンス形式

```json
{
  "success": true,
  "data": { ... },
  "error": null
}
```

## テスト実行

```bash
docker compose exec php vendor/bin/phpunit
```

## ポート

| サービス | ポート |
|---------|------|
| Nginx (HTTP) | 8080 |
| MySQL | 3306 |

## 停止

```bash
docker compose down
# データも削除する場合
docker compose down -v
```

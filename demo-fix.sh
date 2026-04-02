#!/bin/bash
# ===========================================
# デモ用：エラーを元に戻すスクリプト
# 使い方: bash demo-fix.sh
# ===========================================

set -e
cd "$(dirname "$0")"

echo "🔧 エラーを元に戻します..."

# --- エラー1 を戻す ---
sed -i.bak 's/use App\\Models\\WeeklyReports;/use App\\Models\\WeeklyReport;/' \
    app/Http/Controllers/WeeklyReportController.php

# --- エラー2 を戻す ---
sed -i.bak 's/\$report->author }}/\$report->author_name }}/g' \
    resources/views/reports/index.blade.php

# バックアップファイルを削除
find . -name "*.bak" -delete

echo ""
echo "✅ 元に戻しました！"
echo "   php artisan serve でサーバーを再起動して確認してください。"

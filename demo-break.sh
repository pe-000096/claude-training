#!/bin/bash
# ===========================================
# デモ用：意図的にエラーを発生させるスクリプト
# 使い方: bash demo-break.sh
# 戻す時: bash demo-fix.sh
# ===========================================

set -e
cd "$(dirname "$0")"

echo "🔧 デモ用のエラーを仕込みます..."

# --- エラー1: コントローラーのメソッド名を間違える ---
# index() 内の WeeklyReport を WeeklyReports（存在しないクラス）に変更
sed -i.bak 's/use App\\Models\\WeeklyReport;/use App\\Models\\WeeklyReports;/' \
    app/Http/Controllers/WeeklyReportController.php

# --- エラー2: ビューで存在しないプロパティを参照 ---
# index.blade.php の $report->author_name を $report->author に変更
sed -i.bak 's/\$report->author_name/\$report->author/' \
    resources/views/reports/index.blade.php

# バックアップファイルを削除
find . -name "*.bak" -delete

echo ""
echo "✅ エラーを仕込みました！"
echo ""
echo "【デモ手順】"
echo "  1. php artisan serve でサーバーを起動"
echo "  2. ブラウザで http://localhost:8000 を開く → エラーが表示される"
echo "  3. Claude Code で以下を入力："
echo ""
echo '     > ブラウザで http://localhost:8000 にアクセスするとエラーになる。直して'
echo ""
echo "  4. Claude Code が原因を特定して修正してくれる"
echo ""
echo "【元に戻す】"
echo "  bash demo-fix.sh"

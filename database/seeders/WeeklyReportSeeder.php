<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Comment;
use App\Models\Like;
use App\Models\WeeklyReport;
use Illuminate\Database\Seeder;

class WeeklyReportSeeder extends Seeder
{
    public function run(): void
    {
        WeeklyReport::create([
            'author_name' => '田中太郎',
            'week_start' => '2026-03-23',
            'content' => '## 今週の実績\n- API設計レビュー完了\n- 認証モジュールの実装（80%）\n\n## 来週の予定\n- 認証モジュール完成\n- 結合テスト開始',
            'status' => 'approved',
        ]);

        WeeklyReport::create([
            'author_name' => '鈴木花子',
            'week_start' => '2026-03-23',
            'content' => '## 今週の実績\n- フロントエンド画面3画面実装\n- コードレビュー対応\n\n## 来週の予定\n- 残り2画面の実装\n- E2Eテスト作成',
            'status' => 'submitted',
        ]);

        WeeklyReport::create([
            'author_name' => '佐藤次郎',
            'week_start' => '2026-03-23',
            'content' => '## 今週の実績\n- CI/CDパイプライン改善\n- デプロイ時間を50%短縮\n\n## 来週の予定\n- ステージング環境構築\n- 監視アラート設定',
            'status' => 'submitted',
        ]);

        WeeklyReport::create([
            'author_name' => '田中太郎',
            'week_start' => '2026-03-16',
            'content' => '## 今週の実績\n- 要件定義ミーティング参加\n- API設計書作成\n\n## 来週の予定\n- API設計レビュー\n- 認証モジュール着手',
            'status' => 'approved',
        ]);

        WeeklyReport::create([
            'author_name' => '山田美咲',
            'week_start' => '2026-03-23',
            'content' => '## 今週の実績\n- データベース設計\n- マイグレーションスクリプト作成\n\n## 来週の予定\n- シーダー作成\n- リポジトリ層の実装',
            'status' => 'draft',
        ]);

        // 2026-03-16 週
        WeeklyReport::create([
            'author_name' => '鈴木花子',
            'week_start' => '2026-03-16',
            'content' => '## 今週の実績\n- デザインカンプ確認\n- コンポーネント設計\n\n## 来週の予定\n- フロントエンド実装開始\n- スタイルガイド整備',
            'status' => 'approved',
        ]);

        WeeklyReport::create([
            'author_name' => '佐藤次郎',
            'week_start' => '2026-03-16',
            'content' => '## 今週の実績\n- インフラ構成図作成\n- AWS環境のコスト見直し\n\n## 来週の予定\n- CI/CDパイプライン改善着手\n- セキュリティグループ見直し',
            'status' => 'approved',
        ]);

        WeeklyReport::create([
            'author_name' => '伊藤健一',
            'week_start' => '2026-03-23',
            'content' => '## 今週の実績\n- オンボーディング完了\n- 既存コードのリーディング\n\n## 来週の予定\n- 軽微なバグ修正に着手\n- チームミーティング参加',
            'status' => 'submitted',
        ]);

        WeeklyReport::create([
            'author_name' => '伊藤健一',
            'week_start' => '2026-03-16',
            'content' => '## 今週の実績\n- 入社・環境構築\n- 開発フローのキャッチアップ\n\n## 来週の予定\n- コードリーディング継続\n- 担当機能の確認',
            'status' => 'approved',
        ]);

        // 2026-03-09 週
        WeeklyReport::create([
            'author_name' => '田中太郎',
            'week_start' => '2026-03-09',
            'content' => '## 今週の実績\n- 仕様書レビュー\n- プロジェクトキックオフ参加\n\n## 来週の予定\n- 要件定義ミーティング\n- タスク分解',
            'status' => 'approved',
        ]);

        WeeklyReport::create([
            'author_name' => '鈴木花子',
            'week_start' => '2026-03-09',
            'content' => '## 今週の実績\n- UI/UXデザイン確認\n- ワイヤーフレームレビュー\n\n## 来週の予定\n- デザインカンプ作成\n- コンポーネント洗い出し',
            'status' => 'approved',
        ]);

        WeeklyReport::create([
            'author_name' => '佐藤次郎',
            'week_start' => '2026-03-09',
            'content' => '## 今週の実績\n- AWS構成の検討\n- 技術選定ドキュメント作成\n\n## 来週の予定\n- インフラ構成図作成\n- 見積もり提出',
            'status' => 'approved',
        ]);

        WeeklyReport::create([
            'author_name' => '山田美咲',
            'week_start' => '2026-03-16',
            'content' => '## 今週の実績\n- ER図作成\n- テーブル定義書レビュー\n\n## 来週の予定\n- マイグレーション作成\n- サンプルデータ準備',
            'status' => 'approved',
        ]);

        WeeklyReport::create([
            'author_name' => '山田美咲',
            'week_start' => '2026-03-09',
            'content' => '## 今週の実績\n- プロジェクト参加\n- 既存DBスキーマ確認\n\n## 来週の予定\n- ER図作成\n- テーブル定義書ドラフト',
            'status' => 'approved',
        ]);

        // 2026-03-02 週
        WeeklyReport::create([
            'author_name' => '田中太郎',
            'week_start' => '2026-03-02',
            'content' => '## 今週の実績\n- プロジェクト計画策定\n- チーム体制の確認\n\n## 来週の予定\n- 仕様書レビュー\n- キックオフ準備',
            'status' => 'approved',
        ]);

        WeeklyReport::create([
            'author_name' => '鈴木花子',
            'week_start' => '2026-03-02',
            'content' => '## 今週の実績\n- 技術選定調査\n- フレームワーク比較資料作成\n\n## 来週の予定\n- UI/UXデザイン確認\n- ワイヤーフレームレビュー',
            'status' => 'approved',
        ]);

        WeeklyReport::create([
            'author_name' => '佐藤次郎',
            'week_start' => '2026-03-02',
            'content' => '## 今週の実績\n- AWS アカウント準備\n- VPC・サブネット設計\n\n## 来週の予定\n- AWS構成の検討\n- 技術選定ドキュメント作成',
            'status' => 'approved',
        ]);

        WeeklyReport::create([
            'author_name' => '山田美咲',
            'week_start' => '2026-03-02',
            'content' => '## 今週の実績\n- 既存システムのDB調査\n- テーブル一覧の整理\n\n## 来週の予定\n- 新規DBスキーマ検討\n- ER図ドラフト作成',
            'status' => 'approved',
        ]);

        // 2026-03-30 週
        WeeklyReport::create([
            'author_name' => '田中太郎',
            'week_start' => '2026-03-30',
            'content' => '## 今週の実績\n- 認証モジュール完成\n- 結合テスト実施\n\n## 来週の予定\n- パフォーマンステスト\n- リリース準備',
            'status' => 'draft',
        ]);

        WeeklyReport::create([
            'author_name' => '鈴木花子',
            'week_start' => '2026-03-30',
            'content' => '## 今週の実績\n- 残り2画面の実装完了\n- E2Eテスト作成\n\n## 来週の予定\n- バグ修正\n- コードレビュー対応',
            'status' => 'submitted',
        ]);

        WeeklyReport::create([
            'author_name' => '佐藤次郎',
            'week_start' => '2026-03-30',
            'content' => '## 今週の実績\n- ステージング環境構築完了\n- 監視アラート設定\n\n## 来週の予定\n- 本番環境準備\n- デプロイ手順書作成',
            'status' => 'submitted',
        ]);

        WeeklyReport::create([
            'author_name' => '山田美咲',
            'week_start' => '2026-03-30',
            'content' => '## 今週の実績\n- シーダー作成完了\n- リポジトリ層の実装\n\n## 来週の予定\n- サービス層の実装\n- ユニットテスト作成',
            'status' => 'draft',
        ]);

        WeeklyReport::create([
            'author_name' => '伊藤健一',
            'week_start' => '2026-03-30',
            'content' => '## 今週の実績\n- バグ修正3件完了\n- チームミーティング参加\n\n## 来週の予定\n- 新規機能の担当開始\n- 設計レビュー参加',
            'status' => 'submitted',
        ]);

        WeeklyReport::create([
            'author_name' => '伊藤健一',
            'week_start' => '2026-03-02',
            'content' => '## 今週の実績\n- 入社前オリエンテーション\n- 開発環境の事前準備\n\n## 来週の予定\n- 入社・環境構築\n- 開発フローのキャッチアップ',
            'status' => 'approved',
        ]);

        // いいね
        Like::create(['weekly_report_id' => 1, 'user_name' => '鈴木花子']);
        Like::create(['weekly_report_id' => 1, 'user_name' => '佐藤次郎']);
        Like::create(['weekly_report_id' => 1, 'user_name' => '山田美咲']);
        Like::create(['weekly_report_id' => 2, 'user_name' => '田中太郎']);
        Like::create(['weekly_report_id' => 2, 'user_name' => '伊藤健一']);
        Like::create(['weekly_report_id' => 6, 'user_name' => '田中太郎']);
        Like::create(['weekly_report_id' => 6, 'user_name' => '佐藤次郎']);
        Like::create(['weekly_report_id' => 3, 'user_name' => '田中太郎']);

        // コメント
        Comment::create(['weekly_report_id' => 1, 'user_name' => '鈴木花子', 'body' => '認証モジュール、順調そうですね！結合テストで何か手伝えることがあれば言ってください。']);
        Comment::create(['weekly_report_id' => 1, 'user_name' => '佐藤次郎', 'body' => 'CI/CD側でテスト環境の準備進めておきます。']);
        Comment::create(['weekly_report_id' => 2, 'user_name' => '田中太郎', 'body' => '3画面完了お疲れさまです。E2Eテストの件、来週一緒に設計しましょう。']);
        Comment::create(['weekly_report_id' => 3, 'user_name' => '山田美咲', 'body' => 'デプロイ時間50%短縮すごいですね！どうやったか今度教えてください。']);
        Comment::create(['weekly_report_id' => 6, 'user_name' => '伊藤健一', 'body' => 'コンポーネント設計、参考にさせてもらっています。']);

        // アクティビティログ
        ActivityLog::create(['user_name' => '田中太郎', 'action' => 'created', 'description' => '田中太郎が週報を作成しました', 'target_type' => 'WeeklyReport', 'target_id' => 1, 'created_at' => '2026-03-27 09:00:00']);
        ActivityLog::create(['user_name' => '田中太郎', 'action' => 'submitted', 'description' => '田中太郎が週報を提出しました', 'target_type' => 'WeeklyReport', 'target_id' => 1, 'created_at' => '2026-03-27 09:05:00']);
        ActivityLog::create(['user_name' => '管理者', 'action' => 'approved', 'description' => '管理者が田中太郎の週報を承認しました', 'target_type' => 'WeeklyReport', 'target_id' => 1, 'created_at' => '2026-03-27 14:00:00']);
        ActivityLog::create(['user_name' => '鈴木花子', 'action' => 'submitted', 'description' => '鈴木花子が週報を提出しました', 'target_type' => 'WeeklyReport', 'target_id' => 2, 'created_at' => '2026-03-27 10:30:00']);
        ActivityLog::create(['user_name' => '佐藤次郎', 'action' => 'submitted', 'description' => '佐藤次郎が週報を提出しました', 'target_type' => 'WeeklyReport', 'target_id' => 3, 'created_at' => '2026-03-27 11:00:00']);
        ActivityLog::create(['user_name' => '鈴木花子', 'action' => 'liked', 'description' => '鈴木花子が田中太郎の週報にいいねしました', 'target_type' => 'WeeklyReport', 'target_id' => 1, 'created_at' => '2026-03-27 15:00:00']);
        ActivityLog::create(['user_name' => '鈴木花子', 'action' => 'commented', 'description' => '鈴木花子が田中太郎の週報にコメントしました', 'target_type' => 'WeeklyReport', 'target_id' => 1, 'created_at' => '2026-03-27 15:05:00']);
        ActivityLog::create(['user_name' => '田中太郎', 'action' => 'commented', 'description' => '田中太郎が鈴木花子の週報にコメントしました', 'target_type' => 'WeeklyReport', 'target_id' => 2, 'created_at' => '2026-03-28 09:00:00']);
        ActivityLog::create(['user_name' => '山田美咲', 'action' => 'commented', 'description' => '山田美咲が佐藤次郎の週報にコメントしました', 'target_type' => 'WeeklyReport', 'target_id' => 3, 'created_at' => '2026-03-28 10:00:00']);
        ActivityLog::create(['user_name' => '伊藤健一', 'action' => 'submitted', 'description' => '伊藤健一が週報を提出しました', 'target_type' => 'WeeklyReport', 'target_id' => 8, 'created_at' => '2026-03-28 11:00:00']);
    }
}

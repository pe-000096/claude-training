<?php

namespace Tests\Feature;

use App\Models\WeeklyReport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WeeklyReportTest extends TestCase
{
    use RefreshDatabase;

    private function createReport(array $overrides = []): WeeklyReport
    {
        return WeeklyReport::create(array_merge([
            'author_name' => 'テストユーザー',
            'week_start' => '2026-03-23',
            'content' => 'テスト内容です',
            'status' => 'draft',
        ], $overrides));
    }

    public function test_一覧ページが表示される(): void
    {
        $this->createReport();

        $response = $this->get('/reports');

        $response->assertStatus(200);
        $response->assertSee('テストユーザー');
    }

    public function test_詳細ページが表示される(): void
    {
        $report = $this->createReport();

        $response = $this->get("/reports/{$report->id}");

        $response->assertStatus(200);
        $response->assertSee('テスト内容です');
    }

    public function test_新規作成フォームが表示される(): void
    {
        $response = $this->get('/reports/create');

        $response->assertStatus(200);
        $response->assertSee('週報を新規作成');
    }

    public function test_週報を作成できる(): void
    {
        $response = $this->post('/reports', [
            'author_name' => '新規ユーザー',
            'week_start' => '2026-03-23',
            'content' => '新しい週報です',
            'status' => 'draft',
        ]);

        $response->assertRedirect('/reports');
        $this->assertDatabaseHas('weekly_reports', [
            'author_name' => '新規ユーザー',
        ]);
    }

    public function test_編集フォームが表示される(): void
    {
        $report = $this->createReport();

        $response = $this->get("/reports/{$report->id}/edit");

        $response->assertStatus(200);
        $response->assertSee('週報を編集');
    }

    public function test_週報を更新できる(): void
    {
        $report = $this->createReport();

        $response = $this->put("/reports/{$report->id}", [
            'author_name' => '更新ユーザー',
            'week_start' => '2026-03-23',
            'content' => '更新された内容',
            'status' => 'submitted',
        ]);

        $response->assertRedirect("/reports/{$report->id}");
        $this->assertDatabaseHas('weekly_reports', [
            'author_name' => '更新ユーザー',
            'status' => 'submitted',
        ]);
    }

    public function test_週報を削除できる(): void
    {
        $report = $this->createReport();

        $response = $this->get("/reports/{$report->id}/delete");

        $response->assertRedirect('/reports');
        $this->assertDatabaseMissing('weekly_reports', [
            'id' => $report->id,
        ]);
    }

    public function test_存在しない週報は404(): void
    {
        $response = $this->get('/reports/9999');

        $response->assertStatus(404);
    }

    public function test_トップページはreportsにリダイレクト(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/reports');
    }
}

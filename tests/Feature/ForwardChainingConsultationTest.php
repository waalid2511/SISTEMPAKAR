<?php

namespace Tests\Feature;

use App\Models\Consultation;
use App\Models\Fact;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ForwardChainingConsultationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /**
     * Helper untuk mengirim konsultasi berdasarkan daftar kode fakta.
     *
     * @param  array<int, string>  $factCodes
     */
    private function submitConsultation(array $factCodes): Consultation
    {
        $facts = Fact::whereIn('code', $factCodes)->get();

        $checkboxIds = $facts->whereIn('category', ['usage', 'condition'])->pluck('id')->all();
        $budgetId = $facts->firstWhere('category', 'budget')?->id;

        $payload = [
            'facts' => $checkboxIds,
        ];

        if ($budgetId !== null) {
            $payload['budget_fact_id'] = $budgetId;
        }

        $response = $this->post(route('consultation.store'), $payload);
        $response->assertRedirect();

        $consultation = Consultation::latest('id')->firstOrFail();
        $this->get(route('consultation.show', $consultation->session_code))
            ->assertOk();

        return $consultation;
    }

    public function test_case_1_f01_and_f07_produce_h01_and_h07(): void
    {
        $consultation = $this->submitConsultation(['F01', 'F07']);

        $hypothesisCodes = $consultation->results->pluck('hypothesis.code')->sort()->values()->all();

        $this->assertTrue($consultation->has_recommendation);
        $this->assertSame(['H01', 'H07'], $hypothesisCodes);
        $this->assertSame('Core i3 / Ryzen 3', $consultation->final_processor);
        $this->assertSame('Minimal 8 GB', $consultation->final_ram);
        $this->assertSame('SSD minimal 256 GB', $consultation->final_storage);
        $this->assertSame('Grafis terintegrasi mencukupi', $consultation->final_gpu);
    }

    public function test_case_2_f03_produces_h03(): void
    {
        $consultation = $this->submitConsultation(['F03']);

        $hypothesisCodes = $consultation->results->pluck('hypothesis.code')->sort()->values()->all();

        $this->assertTrue($consultation->has_recommendation);
        $this->assertSame(['H03'], $hypothesisCodes);
        $this->assertSame('Minimal Core i5 / Ryzen 5', $consultation->final_processor);
        $this->assertSame('Minimal 16 GB', $consultation->final_ram);
        $this->assertSame('SSD minimal 512 GB', $consultation->final_storage);
    }

    public function test_case_3_f05_produces_h05_and_h08(): void
    {
        $consultation = $this->submitConsultation(['F05']);

        $hypothesisCodes = $consultation->results->pluck('hypothesis.code')->sort()->values()->all();

        $this->assertTrue($consultation->has_recommendation);
        $this->assertSame(['H05', 'H08'], $hypothesisCodes);
        $this->assertSame('Minimal Core i5 / Ryzen 5 kelas performa', $consultation->final_processor);
        $this->assertSame('GPU dedicated', $consultation->final_gpu);
    }

    public function test_case_4_f06_and_f09_produce_h06_h08_and_h09(): void
    {
        $consultation = $this->submitConsultation(['F06', 'F09']);

        $hypothesisCodes = $consultation->results->pluck('hypothesis.code')->sort()->values()->all();

        $this->assertTrue($consultation->has_recommendation);
        $this->assertSame(['H06', 'H08', 'H09'], $hypothesisCodes);
        $this->assertSame('Minimal Core i5 / Ryzen 5', $consultation->final_processor);
        $this->assertSame('GPU dedicated (NVIDIA GeForce RTX atau setara sesuai game)', $consultation->final_gpu);
        $this->assertCount(1, $consultation->notes_summary);
        $this->assertSame('H09', $consultation->notes_summary[0]['code']);
    }

    public function test_case_5_f01_f03_f07_produce_h01_h03_h07_with_final_specs_from_h03(): void
    {
        $consultation = $this->submitConsultation(['F01', 'F03', 'F07']);

        $hypothesisCodes = $consultation->results->pluck('hypothesis.code')->sort()->values()->all();

        $this->assertTrue($consultation->has_recommendation);
        $this->assertSame(['H01', 'H03', 'H07'], $hypothesisCodes);
        $this->assertSame('Minimal Core i5 / Ryzen 5', $consultation->final_processor);
        $this->assertSame('Minimal 16 GB', $consultation->final_ram);
        $this->assertSame('SSD minimal 512 GB', $consultation->final_storage);
        $this->assertSame('Grafis terintegrasi mencukupi', $consultation->final_gpu);
    }

    public function test_case_6_f02_f07_f10_produce_h02_h07_and_h10(): void
    {
        $consultation = $this->submitConsultation(['F02', 'F07', 'F10']);

        $hypothesisCodes = $consultation->results->pluck('hypothesis.code')->sort()->values()->all();

        $this->assertTrue($consultation->has_recommendation);
        $this->assertSame(['H02', 'H07', 'H10'], $hypothesisCodes);
        $this->assertSame('Core i3 / Ryzen 3', $consultation->final_processor);
        $this->assertSame('8 GB', $consultation->final_ram);
        $this->assertSame('SSD 256 GB', $consultation->final_storage);
        $this->assertSame('Grafis terintegrasi mencukupi', $consultation->final_gpu);
        $this->assertSame('H10', $consultation->notes_summary[0]['code']);
    }

    public function test_case_7_f01_only_produces_no_recommendation(): void
    {
        $consultation = $this->submitConsultation(['F01']);

        $this->assertFalse($consultation->has_recommendation);
        $this->assertCount(0, $consultation->results);
        $this->assertNull($consultation->final_processor);
        $this->assertNull($consultation->final_ram);
        $this->assertNull($consultation->final_storage);
        $this->assertNull($consultation->final_gpu);

        $this->get(route('consultation.show', $consultation->session_code))
            ->assertOk()
            ->assertSee('Tidak Ada Rekomendasi yang Dapat Dihasilkan');
    }

    public function test_admin_can_login_and_access_dashboard_and_crud_pages(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $admin = User::where('email', 'admin@laptoppakar.test')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dasbor Administrator');

        $this->actingAs($admin)->get(route('admin.facts.index'))->assertOk()->assertSee('F01');
        $this->actingAs($admin)->get(route('admin.hypotheses.index'))->assertOk()->assertSee('H01');
        $this->actingAs($admin)->get(route('admin.rules.index'))->assertOk()->assertSee('R14');
        $this->actingAs($admin)->get(route('admin.consultations.index'))->assertOk();
    }
}

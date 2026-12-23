<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Medicine;
class SaleValidationTest extends TestCase
{
    use RefreshDatabase;
    public function test_sale_requires_valid_quantity_and_price(): void
    {
        $medicine = Medicine::create(['name'=>'Test Medicine']);
        $response = $this->post(route('sales.store'), [
            'invoice_number'=>'INV-TEST-1','medicine_id'=>$medicine->id,
            'quantity'=>0,'unit_price'=>0,'sale_date'=>now()->toDateString()
        ]);
        $response->assertSessionHasErrors(['quantity','unit_price']);
    }
}

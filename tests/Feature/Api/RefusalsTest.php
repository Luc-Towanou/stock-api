<?php

namespace Tests\Feature\Api;

use App\Actions\Stock\SellArticle;
use App\Actions\Stock\TransferStock;
use App\Http\Requests\SaleRequest;
use App\Http\Requests\TransferRequest;
use App\Http\Resources\StockOperationResource;
use App\Models\Article;
use App\Models\Seller;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\Store;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\JsonResponse;
use Tests\TestCase;

class RefusalsTest extends TestCase
{
    use RefreshDatabase;


    public function test_requests_without_a_token_are_rejected(): void
    {
        $this->getJson('/api/stores')->assertStatus(401);
    }

    public function test_login_returns_a_token(): void
    {
        $seller = Seller::factory()->create(['email' => 'a@example.com', 'password' => 'secret123']);

        $this->postJson('/api/login', ['email' => 'a@example.com', 'password' => 'secret123'])
            ->assertOk()->assertJsonStructure(['token', 'seller' => ['id', 'email']]);
    }

    public function test_login_with_a_wrong_password_is_refused(): void
    {
        Seller::factory()->create(['email' => 'a@example.com', 'password' => 'secret123']);

        $this->postJson('/api/login', ['email' => 'a@example.com', 'password' => 'wrong'])
            ->assertStatus(401)->assertJsonPath('code', 'invalid_credentials');
    }

    public function test_inactive_seller_cannot_log_in(): void
    {
        Seller::factory()->inactive()->create(['email' => 'a@example.com', 'password' => 'secret123']);

        $this->postJson('/api/login', ['email' => 'a@example.com', 'password' => 'secret123'])
            ->assertStatus(403)->assertJsonPath('code', 'seller_inactive');
    }
   
}
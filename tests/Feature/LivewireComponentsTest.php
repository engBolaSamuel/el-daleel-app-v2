<?php

use App\Models\User;
use Livewire\Livewire;
use Illuminate\Foundation\Testing\RefreshDatabase;

// Public Components
use App\Livewire\Public\Home;
use App\Livewire\Public\Search;
use App\Livewire\Public\JobIndex;
use App\Livewire\Public\MerchantDetail;

// Auth Components
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;

// User Components
use App\Livewire\User\Dashboard as UserDashboard;

// Admin Components
use App\Livewire\Dashboard as AdminDashboard;
use App\Livewire\Geography\ProvinceIndex;
use App\Livewire\Geography\AreaIndex;
use App\Livewire\Geography\CenterIndex;
use App\Livewire\Geography\StreetIndex;
use App\Livewire\Catalog\CategoryIndex;
use App\Livewire\Catalog\SubCategoryIndex;
use App\Livewire\Catalog\MerchantIndex;
use App\Livewire\Sales\OrderIndex;
use App\Livewire\Sales\OrderShow;
use App\Livewire\Recruitment\JobIndex as RecruitmentJobIndex;
use App\Livewire\Recruitment\JobShow;

// Models
use Modules\Catalog\Models\Merchant;
use Modules\Sales\Models\Order;
use Modules\Recruitment\Models\Job;

// Public Tests
uses(RefreshDatabase::class);

test('public home renders', function () {
    Livewire::test(Home::class)->assertStatus(200);
});

test('public search renders', function () {
    Livewire::test(Search::class)->assertStatus(200);
});

test('public job index renders', function () {
    Livewire::test(JobIndex::class)->assertStatus(200);
});

test('public merchant detail renders', function () {
    $merchant = Merchant::factory()->create();
    Livewire::test(MerchantDetail::class, ['id' => $merchant->id])->assertStatus(200);
});

// Auth Tests
test('login renders', function () {
    Livewire::test(Login::class)->assertStatus(200);
});

test('register renders', function () {
    Livewire::test(Register::class)->assertStatus(200);
});

// User Tests
test('user dashboard renders', function () {
    $user = User::factory()->create();
    
    Livewire::actingAs($user)
        ->test(UserDashboard::class)
        ->assertStatus(200);
});

// Admin Tests
test('admin dashboard renders', function () {
    $user = User::factory()->create();
    
    Livewire::actingAs($user)
        ->test(AdminDashboard::class)
        ->assertStatus(200);
});

test('admin geography province index renders', function () {
    $user = User::factory()->create();
    
    Livewire::actingAs($user)
        ->test(ProvinceIndex::class)
        ->assertStatus(200);
});

test('admin geography area index renders', function () {
    $user = User::factory()->create();
    
    Livewire::actingAs($user)
        ->test(AreaIndex::class)
        ->assertStatus(200);
});

test('admin geography center index renders', function () {
    $user = User::factory()->create();
    
    Livewire::actingAs($user)
        ->test(CenterIndex::class)
        ->assertStatus(200);
});

test('admin geography street index renders', function () {
    $user = User::factory()->create();
    
    Livewire::actingAs($user)
        ->test(StreetIndex::class)
        ->assertStatus(200);
});

test('admin catalog category index renders', function () {
    $user = User::factory()->create();
    
    Livewire::actingAs($user)
        ->test(CategoryIndex::class)
        ->assertStatus(200);
});

test('admin catalog sub category index renders', function () {
    $user = User::factory()->create();
    
    Livewire::actingAs($user)
        ->test(SubCategoryIndex::class)
        ->assertStatus(200);
});

test('admin catalog merchant index renders', function () {
    $user = User::factory()->create();
    
    Livewire::actingAs($user)
        ->test(MerchantIndex::class)
        ->assertStatus(200);
});

test('admin sales order index renders', function () {
    $user = User::factory()->create();
    
    Livewire::actingAs($user)
        ->test(OrderIndex::class)
        ->assertStatus(200);
});

test('admin sales order show renders', function () {
    $user = User::factory()->create();
    $order = Order::factory()->create();
    
    Livewire::actingAs($user)
        ->test(OrderShow::class, ['id' => $order->id])
        ->assertStatus(200);
});

test('admin recruitment job index renders', function () {
    $user = User::factory()->create();
    
    Livewire::actingAs($user)
        ->test(RecruitmentJobIndex::class)
        ->assertStatus(200);
});

test('admin recruitment job show renders', function () {
    $user = User::factory()->create();
    $job = Job::factory()->create();
    
    Livewire::actingAs($user)
        ->test(JobShow::class, ['id' => $job->id])
        ->assertStatus(200);
});

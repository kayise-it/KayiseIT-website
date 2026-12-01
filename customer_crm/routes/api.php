<?php

use Illuminate\Support\Facades\Route;
use Kayise\CustomerCrm\Http\Controllers\CommissionController;
use Kayise\CustomerCrm\Http\Controllers\CompanyController;
use Kayise\CustomerCrm\Http\Controllers\CustomerController;
use Kayise\CustomerCrm\Http\Controllers\PartnerCommissionController;
use Kayise\CustomerCrm\Http\Controllers\PartnerWebhookController;
use Kayise\CustomerCrm\Http\Controllers\PartnerCompanyController;
use Kayise\CustomerCrm\Http\Controllers\PartnerCustomerController;

/*
|--------------------------------------------------------------------------
| Customer CRM REST API
|--------------------------------------------------------------------------
|
| Staff (Sanctum):   /api/v1/customer-crm/*
| Partners (M2M):    /api/v1/integrations/customer-crm/*
|
| Individuals: clients table (party_type=individual)
| Companies:   crm_companies (party_type=company) + representatives pivot
|
*/

Route::prefix('api/v1/customer-crm')
    ->middleware(['api', 'auth:sanctum', 'throttle:api'])
    ->name('api.v1.customer-crm.')
    ->group(function () {
        Route::get('/metrics/summary', [CustomerController::class, 'metrics'])->name('metrics.summary');
        Route::get('/follow-ups/overdue', [CustomerController::class, 'followUpsOverdue'])->name('follow-ups.overdue');
        Route::get('/follow-ups/today', [CustomerController::class, 'followUpsToday'])->name('follow-ups.today');

        Route::get('/commission/plan', [CommissionController::class, 'plan'])->name('commission.plan');
        Route::get('/commission/me', [CommissionController::class, 'mySummary'])->name('commission.me');
        Route::get('/commission/deals', [CommissionController::class, 'indexDeals'])->name('commission.deals.index');
        Route::post('/commission/deals', [CommissionController::class, 'storeDeal'])->name('commission.deals.store');
        Route::get('/commission/deals/{id}', [CommissionController::class, 'showDeal'])->whereNumber('id')->name('commission.deals.show');
        Route::post('/commission/deals/{id}/payments', [CommissionController::class, 'applyPayment'])->whereNumber('id')->name('commission.deals.payments');
        Route::post('/commission/deals/{id}/cancel', [CommissionController::class, 'cancelDeal'])->whereNumber('id')->name('commission.deals.cancel');
        Route::get('/commission/events', [CommissionController::class, 'indexEvents'])->name('commission.events.index');

        Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
        Route::post('/companies', [CompanyController::class, 'store'])->name('companies.store');
        Route::get('/companies/{id}', [CompanyController::class, 'show'])->whereNumber('id')->name('companies.show');
        Route::put('/companies/{id}', [CompanyController::class, 'update'])->whereNumber('id')->name('companies.update');
        Route::patch('/companies/{id}', [CompanyController::class, 'update'])->whereNumber('id')->name('companies.patch');
        Route::delete('/companies/{id}', [CompanyController::class, 'destroy'])->whereNumber('id')->name('companies.destroy');
        Route::post('/companies/{id}/archive', [CompanyController::class, 'archive'])->whereNumber('id')->name('companies.archive');
        Route::post('/companies/{id}/restore', [CompanyController::class, 'restore'])->whereNumber('id')->name('companies.restore');
        Route::post('/companies/{id}/representatives', [CompanyController::class, 'addRepresentative'])->whereNumber('id')->name('companies.representatives.store');
        Route::patch('/companies/{id}/representatives/{customerId}', [CompanyController::class, 'updateRepresentative'])
            ->whereNumber('id')->whereNumber('customerId')->name('companies.representatives.update');
        Route::delete('/companies/{id}/representatives/{customerId}', [CompanyController::class, 'removeRepresentative'])
            ->whereNumber('id')->whereNumber('customerId')->name('companies.representatives.destroy');

        Route::get('/', [CustomerController::class, 'index'])->name('index');
        Route::post('/', [CustomerController::class, 'store'])->name('store');
        Route::get('/{id}', [CustomerController::class, 'show'])->whereNumber('id')->name('show');
        Route::put('/{id}', [CustomerController::class, 'update'])->whereNumber('id')->name('update');
        Route::patch('/{id}', [CustomerController::class, 'update'])->whereNumber('id')->name('patch');
        Route::delete('/{id}', [CustomerController::class, 'destroy'])->whereNumber('id')->name('destroy');

        Route::patch('/{id}/stage', [CustomerController::class, 'setStage'])->whereNumber('id')->name('stage');
        Route::patch('/{id}/assign', [CustomerController::class, 'assign'])->whereNumber('id')->name('assign');
        Route::post('/{id}/archive', [CustomerController::class, 'archive'])->whereNumber('id')->name('archive');
        Route::post('/{id}/restore', [CustomerController::class, 'restore'])->whereNumber('id')->name('restore');
        Route::post('/{id}/convert', [CustomerController::class, 'convert'])->whereNumber('id')->name('convert');
        Route::post('/{id}/share-to-kit', [CustomerController::class, 'shareToKit'])->whereNumber('id')->name('share-to-kit');
        Route::post('/{id}/notes', [CustomerController::class, 'addNote'])->whereNumber('id')->name('notes.store');
        Route::post('/{id}/tasks', [CustomerController::class, 'addTask'])->whereNumber('id')->name('tasks.store');
    });

Route::prefix('api/v1/integrations/customer-crm')
    ->middleware(['api', 'crm.m2m', 'throttle:customer-crm-m2m'])
    ->name('api.v1.integrations.customer-crm.')
    ->group(function () {
        Route::get('/customers', [PartnerCustomerController::class, 'index'])->name('customers.index');
        Route::post('/customers', [PartnerCustomerController::class, 'store'])->name('customers.store');
        Route::get('/customers/{id}', [PartnerCustomerController::class, 'show'])->whereNumber('id')->name('customers.show');
        Route::put('/customers/{id}', [PartnerCustomerController::class, 'update'])->whereNumber('id')->name('customers.update');
        Route::delete('/customers/{id}', [PartnerCustomerController::class, 'destroy'])->whereNumber('id')->name('customers.destroy');

        Route::get('/companies', [PartnerCompanyController::class, 'index'])->name('companies.index');
        Route::post('/companies', [PartnerCompanyController::class, 'store'])->name('companies.store');
        Route::get('/companies/{id}', [PartnerCompanyController::class, 'show'])->whereNumber('id')->name('companies.show');
        Route::put('/companies/{id}', [PartnerCompanyController::class, 'update'])->whereNumber('id')->name('companies.update');
        Route::delete('/companies/{id}', [PartnerCompanyController::class, 'destroy'])->whereNumber('id')->name('companies.destroy');
        Route::post('/companies/{id}/representatives', [PartnerCompanyController::class, 'addRepresentative'])->whereNumber('id')->name('companies.representatives.store');
        Route::delete('/companies/{id}/representatives/{customerId}', [PartnerCompanyController::class, 'removeRepresentative'])
            ->whereNumber('id')->whereNumber('customerId')->name('companies.representatives.destroy');

        Route::get('/commission/plan', [PartnerCommissionController::class, 'plan'])->name('commission.plan');
        Route::post('/commission/payments', [PartnerCommissionController::class, 'applyPayment'])->name('commission.payments');
    });

// Signed Kit events (HMAC) — not M2M Bearer; verify X-Kayise-Signature only.
Route::prefix('api/v1/integrations/customer-crm')
    ->middleware(['api', 'throttle:customer-crm-m2m'])
    ->name('api.v1.integrations.customer-crm.')
    ->group(function () {
        Route::post('/webhooks/kit', [PartnerWebhookController::class, 'handle'])->name('webhooks.kit');
    });

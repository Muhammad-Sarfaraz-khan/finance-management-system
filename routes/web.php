<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

    // demos
    Route::controller(HomeController::class)->group(function () {
        Route::get('/', 'index')->name('index');
    });

    Route::prefix('home')->group(function () {
        Route::controller(HomeController::class)->group(function () {
            Route::get('/index','index')->name('index');
            Route::get('/add-bank','addBank')->name('addBank');
            Route::get('/add-card','addCard')->name('addCard');
            Route::get('/add-new-account','addNewAccount')->name('addNewAccount');
            Route::get('/affiliates','affiliates')->name('affiliates');
            Route::get('/analytics','analytics')->name('analytics');
            Route::get('/analytics-balance','analyticsBalance')->name('analyticsBalance');
            Route::get('/analytics-expenses','analyticsExpenses')->name('analyticsExpenses');
            Route::get('/analytics-income','analyticsIncome')->name('analyticsIncome');
            Route::get('/analytics-income-vs-expenses','analyticsIncomeVsExpenses')->name('analyticsIncomeVsExpenses');
            Route::get('/analytics-transaction-history','analyticsTransactionHistory')->name('analyticsTransactionHistory');
            Route::get('/bank-add-successful','bankAddSuccessful')->name('bankAddSuccessful');
            Route::get('/blank','blank')->name('blank');
            Route::get('/budgets','budgets')->name('budgets');
            Route::get('/chart','chart')->name('chart');
            Route::get('/demo','demo')->name('demo');
            Route::get('/goals','goals')->name('goals');
            Route::get('/id-front-and-back-upload','idFrontAndBackUpload')->name('idFrontAndBackUpload');
            Route::get('/locked','locked')->name('locked');
            Route::get('/notifications','notifications')->name('notifications');
            Route::get('/otp-code','otpCode')->name('otpCode');
            Route::get('/otp-phone','otpPhone')->name('otpPhone');
            Route::get('/privacy','privacy')->name('privacy');
            Route::get('/page-error','pageError')->name('pageError');
            Route::get('/profile','profile')->name('profile');
            Route::get('/reset','reset')->name('reset');
            Route::get('/settings','settings')->name('settings');
            Route::get('/settings-api','settingsApi')->name('settingsApi');
            Route::get('/settings-bank','settingsBank')->name('settingsBank');
            Route::get('/settings-categories','settingsCategories')->name('settingsCategories');
            Route::get('/settings-currencies','settingsCurrencies')->name('settingsCurrencies');
            Route::get('/settings-general','settingsGeneral')->name('settingsGeneral');
            Route::get('/settings-profile','settingsProfile')->name('settingsProfile');
            Route::get('/settings-security','settingsSecurity')->name('settingsSecurity');
            Route::get('/settings-session','settingsSession')->name('settingsSession');
            Route::get('/signin','signin')->name('signin');
            Route::get('/signup','signup')->name('signup');
            Route::get('/support','support')->name('support');
            Route::get('/support-create-ticket','supportCreateTicket')->name('supportCreateTicket');
            Route::get('/support-ticket-details','supportTicketDetails')->name('supportTicketDetails');
            Route::get('/support-tickets','supportTickets')->name('supportTickets');
            Route::get('/verified-id','verifiedId')->name('verifiedId');
            Route::get('/verify-email','verifyEmail')->name('verifyEmail');
            Route::get('/verify-id','verifyId')->name('verifyId');
            Route::get('/verifying-id','verifyingId')->name('verifyingId');
            Route::get('/wallets','wallets')->name('wallets');
        });
    });

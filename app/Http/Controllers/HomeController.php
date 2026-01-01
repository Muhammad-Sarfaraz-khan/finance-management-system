<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function pageError()
    {
        return view('home/pageError');
    }

    public function addBank()
    {
        return view('home/addBank');
    }

    public function addCard()
    {
        return view('home/addCard');
    }

    public function addNewAccount()
    {
        return view('home/addNewAccount');
    }

    public function affiliates()
    {
        return view('home/affiliates');
    }

    public function analytics()
    {
        return view('home/analytics');
    }

    public function analyticsBalance()
    {
        return view('home/analyticsBalance');
    }

    public function analyticsExpenses()
    {
        return view('home/analyticsExpenses');
    }

    public function analyticsIncome()
    {
        return view('home/analyticsIncome');
    }

    public function analyticsIncomeVsExpenses()
    {
        return view('home/analyticsIncomeVsExpenses');
    }

    public function analyticsTransactionHistory()
    {
        return view('home/analyticsTransactionHistory');
    }

    public function bankAddSuccessful()
    {
        return view('home/bankAddSuccessful');
    }

    public function blank()
    {
        return view('home/blank');
    }

    public function budgets()
    {
        return view('home/budgets');
    }

    public function chart()
    {
        return view('home/chart');
    }

    public function demo()
    {
        return view('home/demo');
    }

    public function goals()
    {
        return view('home/goals');
    }

    public function idFrontAndBackUpload()
    {
        return view('home/idFrontAndBackUpload');
    }

    public function index()
    {
        return view('home/index');
    }

    public function locked()
    {
        return view('home/locked');
    }

    public function notifications()
    {
        return view('home/notifications');
    }

    public function otpCode()
    {
        return view('home/otpCode');
    }

    public function otpPhone()
    {
        return view('home/otpPhone');
    }

    public function privacy()
    {
        return view('home/privacy');
    }

    public function profile()
    {
        return view('home/profile');
    }

    public function reset()
    {
        return view('home/reset');
    }

    public function settings()
    {
        return view('home/settings');
    }

    public function settingsApi()
    {
        return view('home/settingsApi');
    }

    public function settingsBank()
    {
        return view('home/settingsBank');
    }

    public function settingsCategories()
    {
        return view('home/settingsCategories');
    }

    public function settingsCurrencies()
    {
        return view('home/settingsCurrencies');
    }

    public function settingsGeneral()
    {
        return view('home/settingsGeneral');
    }

    public function settingsProfile()
    {
        return view('home/settingsProfile');
    }

    public function settingsSecurity()
    {
        return view('home/settingsSecurity');
    }

    public function settingsSession()
    {
        return view('home/settingsSession');
    }

    public function signin()
    {
        return view('home/signin');
    }

    public function signup()
    {
        return view('home/signup');
    }

    public function support()
    {
        return view('home/support');
    }

    public function supportCreateTicket()
    {
        return view('home/supportCreateTicket');
    }

    public function supportTicketDetails()
    {
        return view('home/supportTicketDetails');
    }

    public function supportTickets()
    {
        return view('home/supportTickets');
    }

    public function verifiedId()
    {
        return view('home/verifiedId');
    }

    public function verifyEmail()
    {
        return view('home/verifyEmail');
    }

    public function verifyId()
    {
        return view('home/verifyId');
    }

    public function verifyingId()
    {
        return view('home/verifyingId');
    }

    public function wallets()
    {
        return view('home/wallets');
    }
}

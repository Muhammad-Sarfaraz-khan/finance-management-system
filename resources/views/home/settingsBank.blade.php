@extends('layouts.layout')

@section('content')

    <div class="content-body">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="page-title">
                        <div class="row align-items-center justify-content-between">
                            <div class="col-xl-4">
                                <div class="page-title-content">
                                    <h3>Bank</h3>
                                    <p class="mb-2">Welcome Ekash Finance Management</p>
                                </div>
                            </div>
                            <div class="col-auto">
                                <div class="breadcrumbs"><a href="#">Home </a>
                                    <span><i class="fi fi-rr-angle-small-right"></i></span>
                                    <a href="#">Bank</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xxl-12 col-xl-12">
                    <div class="settings-menu">
                        <a href="{{ route('settings') }}">Account</a>
                        <a href="{{ route('settingsGeneral') }}">General</a>
                        <a href="{{ route('settingsProfile') }}">Profile</a>
                        <a href="{{ route('settingsBank') }}">Add Bank</a>
                        <a href="{{ route('settingsSecurity') }}">Security</a>
                        <a href="{{ route('settingsSession') }}">Session</a>
                        <a href="{{ route('settingsCategories') }}">Categories</a>
                        <a href="{{ route('settingsCurrencies') }}">Currencies</a>
                        <a href="{{ route('settingsApi') }}">Api</a>
                        <a href="{{ route('support') }}">Support</a>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Add Bank Account or Card</h4>
                        </div>
                        <div class="card-body">
                            <div class="verify-content">
                                <div class="d-flex align-items-center">
                                    <span class="me-3 icon-circle bg-primary text-white">
                                        <i class="fi fi-rs-bank"></i></span>
                                    <div class="primary-number">
                                        <h5 class="mb-0">Bank of America</h5>
                                        <small>Bank **************5421</small>
                                        <br>
                                        <span class="text-success">Verified</span>
                                    </div>
                                </div>
                                <button class=" btn btn-outline-primary">Manage</button>
                            </div>
                            <hr class="border opacity-1">
                            <div class="verify-content">
                                <div class="d-flex align-items-center">
                                    <span class="me-3 icon-circle bg-primary text-white"><i
                                            class="fi fi-rr-credit-card"></i></span>
                                    <div class="primary-number">
                                        <h5 class="mb-0">Master Card</h5>
                                        <small>Credit Card *********5478</small>
                                        <br>
                                        <span class="text-success">Verified</span>
                                    </div>
                                </div>
                                <button class=" btn btn-outline-primary">Manage</button>
                            </div>
                            <div class="mt-5">
                                <a href="{{ route('addBank') }}" class="btn btn-primary m-2">Add New Bank</a>
                                <a href="{{ route('addCard') }}" class="btn btn-primary m-2">Add New Card</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
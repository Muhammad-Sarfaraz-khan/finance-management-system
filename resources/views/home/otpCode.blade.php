<!DOCTYPE html>

<!--
 // Name: ekash
 // Description: Personal Finance Management Admin Dashboard App Template
 // Version: 1.0.0
 // Developed on 2025-05-28
 // Email : pixcelsthemes@gmail.com
 // Author: Prexius
 // Website: https://pixcelsthemes.com
 // Themeforest Profile : https://themeforest.net/user/pixcelsthemes
 // License: ISC
-->

<html lang="en">

@include('components.head')

<body class="dashboard">

    @include('components.preloader')

    <div class="authincation">
        <div class="container h-100">
            <div class="row justify-content-center h-100 align-items-center">
                <div class="col-xl-5 col-md-6">
                    <div class="mini-logo text-center my-5">
                        <a href="{{ route('index') }}"><img src="{{ asset('assets/images/logo.png') }}" alt=""></a>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <a class="page-back text-muted" href="{{ route('otpPhone') }}">
                                <span><i class="fi fi-ss-angle-small-left"></i></span> Back</a>
                            <h3 class="text-center">OTP Verification</h3>
                            <p class="text-center mb-5">We will send one time code on ending in +xxx xxxxxxxx60.</p>
                            <form action="settings-security">
                                <div class="mb-3  mb-3">
                                    <label class="mb-3">Your OTP Code</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fi fi-sr-phone-call"></i>
                                            </span>
                                        </div>
                                        <input type="text" class="form-control" value="11 22 33">
                                    </div>
                                </div>
                                <div class="text-center">
                                    <button type="submit" class="btn btn-success w-100">Verify</button>
                                </div>
                            </form>
                            <div class="info mt-3">
                                <p class="text-muted">You dont recommended to save password to browsers!</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('components.script')

</body>

</html>
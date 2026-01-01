<div class="sidebar">
    <div class="brand-logo"><a class="full-logo" href="{{ route('index') }}"><img src="{{ asset('assets/images/logoi.png') }}" alt=""
                width="30"></a></div>
    <div class="menu">
        <ul>
            <li>
                <a href="{{ route('index') }}">
                    <span>
                        <i class="fi fi-rr-dashboard"></i>
                    </span>
                    <span class="nav-text">Home</span>
                </a>
            </li>
            <li>
                <a href="{{ route('wallets') }}">
                    <span>
                        <i class="fi fi-rr-wallet"></i>
                    </span>
                    <span class="nav-text">Wallets</span>
                </a>
            </li>
            <li>
                <a href="{{ route('budgets') }}">
                    <span>
                        <i class="fi fi-rr-donate"></i>
                    </span>
                    <span class="nav-text">Budgets</span>
                </a>
            </li>
            <li>
                <a href="{{ route('goals') }}">
                    <span>
                        <i class="fi fi-sr-bullseye-arrow"></i>
                    </span>
                    <span class="nav-text">Goals</span>
                </a>
            </li>
            <li>
                <a href="{{ route('profile') }}">
                    <span>
                        <i class="fi fi-rr-user"></i>
                    </span>
                    <span class="nav-text">Profile</span>
                </a>
            </li>
            <li>
                <a href="{{ route('analytics') }}">
                    <span>
                        <i class="fi fi-rr-chart-histogram"></i>
                    </span>
                    <span class="nav-text">Analytics</span>
                </a>
            </li>
            <li>
                <a href="{{ route('support') }}">
                    <span>
                        <i class="fi fi-rr-user-headset"></i>
                    </span>
                    <span class="nav-text">Support</span>
                </a>
            </li>
            <li>
                <a href="{{ route('affiliates') }}">
                    <span>
                        <i class="fi fi-rs-link-alt"></i>
                    </span>
                    <span class="nav-text">Affiliates</span>
                </a>
            </li>
            <li>
                <a href="{{ route('settings') }}">
                    <span>
                        <i class="fi fi-rs-settings"></i>
                    </span>
                    <span class="nav-text">Settings</span>
                </a>
            </li>
        </ul>
    </div>
</div>
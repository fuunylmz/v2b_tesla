<!doctype html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1,minimum-scale=1,user-scalable=no" />
    <title>Tesla Account</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600&family=Orbitron:wght@500;700;900&display=swap');

        :root {
            --tesla-red: #e82127;
            --tesla-blue: #3e6ae1;
            --tesla-dark: #171a20;
            --tesla-gray: #f4f4f4;
            --tesla-text: #fff;
            --n-color-modal: #171a20 !important;
        }

        body, html {
            margin: 0;
            padding: 0;
            font-family: "Montserrat", "Gotham", "Proxima Nova", "Roboto", sans-serif;
            height: 100%;
            width: 100%;
            overflow: hidden;
            background-color: #000;
        }
        
        /* Dashboard Global Styles */
        #app {
            height: 100%;
            font-family: "Montserrat", sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        /* Naive UI Overrides for Tesla Style */
        /* Global Background */
        .n-layout, .n-layout-sider, .n-layout-header, .n-layout-content, .n-layout-footer {
            background-color: #000 !important;
            color: #fff !important;
        }

        /* Sidebar */
        /* Sidebar */
        .n-layout-sider {
            border-right: 1px solid rgba(255, 255, 255, 0.1) !important;
            background: rgba(23, 26, 32, 0.95) !important;
            backdrop-filter: blur(20px);
        }

        /* Force all text in sidebar to be white */
        .n-layout-sider * {
            color: rgba(255, 255, 255, 0.9);
        }

        .n-menu-item-content {
            border-radius: 8px !important;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1) !important;
        }

        /* Normal State */
        .n-menu-item-content {
            color: rgba(255, 255, 255, 0.8) !important;
        }

        /* Hover State */
        .n-menu-item-content:hover {
            background-color: rgba(255, 255, 255, 0.1) !important;
            color: #fff !important;
        }

        /* Selected State */
        .n-menu-item-content--selected {
            background-color: var(--tesla-blue) !important;
            color: #ffffff !important;
        }

        /* Force children of selected item (icon, label) to be white */
        .n-menu-item-content--selected * {
            color: #ffffff !important;
        }

        .n-menu-item-content--selected::before {
            display: none !important; /* Remove the default bar if we use full background */
        }
        
        /* Fix for the Logo/Title 'Vehicle manage center' */
        .n-layout-sider .logo, .n-layout-sider .title, .n-layout-sider h1, .n-layout-sider a {
            color: #fff !important;
        }

        /* Header */
        .n-layout-header {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
            background: rgba(23, 26, 32, 0.8) !important;
            backdrop-filter: blur(10px);
            height: 64px !important;
        }

        /* Cards */
        .n-card {
            background: rgba(30, 30, 30, 0.6) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            border-radius: 16px !important;
            backdrop-filter: blur(12px);
            color: #fff !important;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3) !important;
            transition: transform 0.3s ease, box-shadow 0.3s ease !important;
        }

        .n-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 40px 0 rgba(0, 0, 0, 0.5) !important;
            border-color: rgba(62, 106, 225, 0.5) !important;
        }

        .n-card-header__main {
            color: #fff !important;
            font-family: "Orbitron", sans-serif !important;
            letter-spacing: 1px;
            font-weight: 700 !important;
        }

        /* Buttons */
        .n-button {
            border-radius: 999px !important;
            font-weight: 600 !important;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .n-button--primary-type {
            background-color: var(--tesla-blue) !important;
            border-color: var(--tesla-blue) !important;
            box-shadow: 0 4px 14px 0 rgba(62, 106, 225, 0.39) !important;
        }
        
        .n-button--primary-type:hover {
            background-color: #3458b9 !important;
            border-color: #3458b9 !important;
            box-shadow: 0 6px 20px rgba(62, 106, 225, 0.23) !important;
        }

        /* Inputs */
        .n-input, .n-input__input-el, .n-input-wrapper {
            background-color: rgba(255, 255, 255, 0.05) !important;
            border-radius: 8px !important;
            color: #fff !important;
        }
        
        .n-input:hover, .n-input--focus {
            background-color: rgba(255, 255, 255, 0.1) !important;
            border: 1px solid var(--tesla-blue) !important;
        }

        /* Tables */
        .n-data-table {
            background: transparent !important;
        }
        
        .n-data-table th {
            background: rgba(255, 255, 255, 0.05) !important;
            color: rgba(255, 255, 255, 0.8) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
            font-family: "Orbitron", sans-serif;
            letter-spacing: 1px;
        }
        
        .n-data-table td {
            background: transparent !important;
            color: #fff !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
        }
        
        .n-data-table tr:hover td {
            background: rgba(62, 106, 225, 0.1) !important;
        }

        /* Modals/Dialogs */
        .n-modal, .n-dialog {
            background: rgba(23, 26, 32, 0.95) !important;
            backdrop-filter: blur(20px) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            border-radius: 16px !important;
        }

        .n-dialog__title {
            color: #fff !important;
            font-family: "Orbitron", sans-serif !important;
        }

        .n-dialog__content {
            color: rgba(255, 255, 255, 0.8) !important;
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #000; 
        }
        
        ::-webkit-scrollbar-thumb {
            background: #333; 
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #555; 
        }

        /* Dark Mode Compatibility Fixes - Advanced */
        /* Override Naive UI CSS Variables Global Scope */
        body, #app {
            --n-text-color: #ffffff !important;
            --n-text-color-1: #ffffff !important;
            --n-text-color-2: rgba(255, 255, 255, 0.82) !important;
            --n-text-color-3: rgba(255, 255, 255, 0.52) !important;
            --n-text-color-disabled: rgba(255, 255, 255, 0.38) !important;
            --n-placeholder-color: rgba(255, 255, 255, 0.38) !important;
            --n-icon-color: rgba(255, 255, 255, 0.9) !important;
            --n-border-color: rgba(255, 255, 255, 0.24) !important;
            --n-divider-color: rgba(255, 255, 255, 0.09) !important;
            --n-title-text-color: #ffffff !important;
            --n-group-header-text-color: #ffffff !important;
        }

        /* Force text color in content area with high specificity */
        .n-layout-content, .n-card, .n-modal, .n-drawer {
            color: rgba(255, 255, 255, 0.9) !important;
        }

        /* Target all text elements inside layout content */
        .n-layout-content *:not(i):not(.n-icon) {
            color: inherit;
        }

        /* Specific Component Fixes */
        .n-statistic .n-statistic-value__content {
            color: #fff !important;
        }
        .n-thing-main__header-title {
            color: #fff !important;
        }
        .n-thing-main__description {
            color: rgba(255, 255, 255, 0.8) !important;
        }
        .n-empty__description {
            color: rgba(255, 255, 255, 0.8) !important;
        }

        /* Override Tailwind Text Colors */
        [class*="text-gray-"], [class*="text-black"], .text-slate-500, .text-slate-600, .text-slate-700, .text-slate-800, .text-slate-900 {
            color: rgba(255, 255, 255, 0.85) !important;
        }
        
        /* Override Backgrounds */
        .bg-white, .bg-gray-50, .bg-gray-100, .bg-slate-50, .bg-slate-100 {
            background-color: rgba(255, 255, 255, 0.05) !important;
            color: #fff !important;
        }

        /* Fix links */
        a {
            color: var(--tesla-blue);
            transition: color 0.3s;
        }
        a:hover {
            color: #5e8bf7;
        }

        /* Tesla Disguise Styles */
        #tesla-disguise {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #000;
            background-image: url('/theme/{{$theme}}/assets/images/image.png');
            background-size: cover;
            background-position: center;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        .tesla-header {
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            box-sizing: border-box;
            z-index: 10;
        }

        .tesla-logo {
            width: 120px;
            color: #fff;
        }

        .tesla-content {
            flex: 1;
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            padding: 80px 10%;
            height: 100%;
            box-sizing: border-box;
            width: 100%;
        }

        .login-container, .register-container {
            width: 400px;
            flex-shrink: 0;
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 40px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            font-family: 'Orbitron', sans-serif;
        }
        
        .hero-text {
            flex: 1;
            color: #fff;
            text-align: right;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            justify-content: center;
            padding-left: 10%;
        }
        
        .hero-text h2 {
            font-family: 'Orbitron', sans-serif;
            font-size: 80px;
            font-weight: 900;
            margin-bottom: 24px;
            line-height: 1;
            letter-spacing: 2px;
            text-transform: uppercase;
            text-shadow: 4px 4px 0px rgba(0,0,0,0.5);
            font-style: italic;
        }
        
        .hero-text p {
            font-size: 24px;
            line-height: 1.6;
            font-weight: 500;
            opacity: 1;
            text-shadow: 0 2px 4px rgba(0,0,0,0.8);
            font-family: 'Montserrat', sans-serif;
            max-width: 600px;
        }

        @media (max-width: 1024px) {
            .tesla-content {
                flex-direction: column;
                justify-content: center;
                padding: 40px 24px;
            }
            
            .login-container, .register-container {
                width: 100%;
                max-width: 400px;
                margin-bottom: 40px;
            }
            
            .hero-text {
                display: none;
            }
        }

        h1 {
            font-size: 34px;
            font-weight: 500;
            color: #171a20;
            margin-bottom: 30px;
            text-align: left;
            width: 100%;
            font-family: 'Orbitron', sans-serif;
        }

        .input-group {
            margin-bottom: 20px;
            width: 100%;
        }

        .input-label {
            display: block;
            color: #ffffffff;
            font-size: 14px;
            margin-bottom: 8px;
            font-weight: 500;
            padding-left: 12px;
            font-family: 'Orbitron', sans-serif;
            letter-spacing: 1px;
        }

        .tesla-input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #e2e2e2;
            border-radius: 20px;
            background-color: #f4f4f4;
            font-size: 14px;
            color: #171a20;
            outline: none;
            transition: border-color 0.2s;
            box-sizing: border-box;
            height: 40px;
            font-family: 'Orbitron', sans-serif;
        }

        .tesla-input:focus {
            border-color: #171a20;
            background-color: #fff;
        }

        .tesla-btn {
            width: 100%;
            padding: 10px;
            background-color: #3e6ae1;
            color: white;
            border: none;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            margin-top: 10px;
            transition: background-color 0.2s;
            height: 40px;
            font-family: 'Orbitron', sans-serif;
            letter-spacing: 1px;
        }

        .tesla-btn:hover {
            background-color: #3458b9;
        }

        .tesla-btn:disabled {
            background-color: #a0a0a0;
            cursor: not-allowed;
        }

        .tesla-footer {
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #fff;
            position: absolute;
            bottom: 0;
            width: 100%;
            text-shadow: 0 1px 2px rgba(0,0,0,0.5);
        }

        .error-msg {
            color: #b00020;
            font-size: 13px;
            margin-bottom: 15px;
            display: none;
        }

        /* App Hidden Logic */
        #app {
            display: none;
        }
        
        @media (min-width: 768px) {
            .tesla-content {
                justify-content: flex-start;
                padding-top: 80px;
            }
        }
    </style>
    <script>
        // Check for token immediately
        (function() {
            try {
                const TOKEN_KEY = 'VUE_NAIVE_ACCESS_TOKEN';
                const item = localStorage.getItem(TOKEN_KEY);
                let hasToken = false;
                
                if (item) {
                    const data = JSON.parse(item);
                    if (data.value && (!data.expire || data.expire > Date.now())) {
                        hasToken = true;
                    }
                }

                if (hasToken) {
                    document.write('<style>#tesla-disguise { display: none !important; } #app { display: block !important; }</style>');
                }
            } catch (e) {
                console.error(e);
            }
        })();
    </script>
    <script type="module" crossorigin src="/theme/{{$theme}}/assets/umi.js"></script>
</head>

<body>
    <script>
        window.routerBase = "/";
        window.settings = {
            title: '{{$title}}',
            assets_path: '/theme/{{$theme}}/assets',
            theme: {
                color: '{{ $theme_config['theme_color'] ?? "default" }}',
            },
            version: '{{$version}}',
            background_url: '{{$theme_config['background_url']}}',
            description: '{{$description}}',
            i18n: [
                'zh-CN',
                'en-US',
                'ja-JP',
                'vi-VN',
                'ko-KR',
                'zh-TW',
                'fa-IR'
            ],
            logo: '{{$logo}}'
        }
    </script>

    <div id="tesla-disguise">
        <header class="tesla-header">
            <div class="tesla-logo">
                <svg viewBox="0 0 342 35" xmlns="http://www.w3.org/2000/svg">
                    <path fill="currentColor" d="M0 .1a9.7 9.7 0 0 0 7 7h11l.5.1v27.6h6.8V7.3L26 7h11a9.8 9.8 0 0 0 7-7H0zm238.6 0h-6.8v34.8H263a9.7 9.7 0 0 0 6-6.8h-30.3V0zm-52.3 6.8c3.6-1 6.6-3.8 7.4-6.9l-38.1.1v20.6h31.1v7.2h-24.4a13.6 13.6 0 0 0-8.7 7h39.9v-21h-31.2v-7zm116.2 28h6.7v-14h24.6v14h6.7v-21h-38zM85.3 7h26a9.6 9.6 0 0 0 7.1-7H78.3a9.6 9.6 0 0 0 7 7m0 13.8h26a9.6 9.6 0 0 0 7.1-7H78.3a9.6 9.6 0 0 0 7 7m0 14.1h26a9.6 9.6 0 0 0 7.1-7H78.3a9.6 9.6 0 0 0 7 7M308.5 7h26a9.6 9.6 0 0 0 7-7h-40a9.6 9.6 0 0 0 7 7"></path>
                </svg>
            </div>
            <div style="font-size: 13px; font-weight: 500; color: #fff; cursor: pointer;">
                <svg viewBox="0 0 24 24" style="width: 24px; height: 24px; vertical-align: middle;">
                    <path fill="none" d="M0 0h24v24H0z"/>
                    <path fill="currentColor" d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                </svg>
            </div>
        </header>
        <div class="tesla-content">
            <div class="login-container">
                <h1>登录</h1>
                <div id="error-msg" class="error-msg"></div>
                <form id="tesla-login-form">
                    <div class="input-group">
                        <label class="input-label">Email Address</label>
                        <input type="email" id="email" class="tesla-input" required>
                    </div>
                    <div class="input-group">
                        <label class="input-label">Password</label>
                        <input type="password" id="password" class="tesla-input" required>
                    </div>
                    <button type="submit" id="submit-btn" class="tesla-btn">Sign In</button>
                </form>
                <div style="margin-top: 20px; text-align: center;">
                    <a href="#" style="color: #ffffffff; font-size: 13px; text-decoration: underline;">Trouble Signing In?</a>
                </div>
                <div style="margin-top: 40px; display: flex; align-items: center; justify-content: center;">
                    <div style="height: 1px; background: #e2e2e2; flex: 1;"></div>
                    <span style="padding: 0 10px; color: #5c5e62; font-size: 13px;">Or</span>
                    <div style="height: 1px; background: #e2e2e2; flex: 1;"></div>
                </div>
                 <button type="button" id="to-register-btn" class="tesla-btn" style="background-color: transparent; border: 3px solid #171a20; color: #171a20; margin-top: 20px;">Create Account</button>
            </div>
            
            <div class="register-container" style="display: none;">
                <h1>创建账号</h1>
                <div id="register-error-msg" class="error-msg"></div>
                <form id="tesla-register-form">
                    <div class="input-group">
                        <label class="input-label">Email Address</label>
                        <input type="email" id="reg-email" class="tesla-input" required>
                    </div>
                    <div class="input-group" style="position: relative;">
                        <label class="input-label">Email Verification Code</label>
                        <input type="text" id="email_code" class="tesla-input" style="padding-right: 100px;" required>
                        <button type="button" id="send-code-btn" class="tesla-btn" style="position: absolute; right: 0; bottom: 0; width: auto; height: 40px; margin: 0; border-radius: 0 20px 20px 0; padding: 0 20px; font-size: 12px; background-color: #333; z-index: 10; cursor: pointer;">Send</button>
                    </div>
                    <div class="input-group">
                        <label class="input-label">Password</label>
                        <input type="password" id="reg-password" class="tesla-input" required>
                    </div>
                    <div class="input-group">
                        <label class="input-label">Invite Code (Optional)</label>
                        <input type="text" id="invite_code" class="tesla-input">
                    </div>
                    <button type="submit" id="register-btn" class="tesla-btn">Create Account</button>
                </form>
                <div style="margin-top: 20px; text-align: center;">
                    <a href="#" id="back-to-login" style="color: #ffffffff; font-size: 13px; text-decoration: underline;">Back to Sign In</a>
                </div>
            </div>
            
            <div class="hero-text">
                <h2>Redefining the<br>Pickup Truck</h2>
                <p>Whatever the task, terrain or weather—Cybertruck was designed to do it all.</p>
            </div>
        </div>
        <footer class="tesla-footer">
            Tesla © {{ date('Y') }} &nbsp; Privacy & Legal &nbsp; Vehicle Recalls &nbsp; Contact
        </footer>
    </div>

    <div id="app"></div>

    <script>
        document.getElementById('tesla-login-form').addEventListener('submit', async function(e) {
            e.preventDefault();
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const btn = document.getElementById('submit-btn');
            const errorDiv = document.getElementById('error-msg');

            btn.disabled = true;
            btn.innerText = 'Signing In...';
            errorDiv.style.display = 'none';

            try {
                const response = await fetch('/api/v1/passport/auth/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ email, password })
                });

                const data = await response.json();

                if (response.ok && data.data) {
                    // Success
                    const token = data.data.auth_data; // This is "Bearer ..."
                    // Save to localStorage as VUE_NAIVE_ACCESS_TOKEN
                    // Format: { value: "...", time: ..., expire: ... }
                    const storageData = {
                        value: token,
                        time: Date.now(),
                        expire: null
                    };
                    localStorage.setItem('VUE_NAIVE_ACCESS_TOKEN', JSON.stringify(storageData));
                    
                    // Also save user info if needed, but token is most important
                    
                    // Reload page to let umi.js take over
                    window.location.reload();
                } else {
                    throw new Error(data.message || 'Authentication failed');
                }
            } catch (err) {
                errorDiv.innerText = err.message || 'Could not sign in. Please check your credentials.';
                errorDiv.style.display = 'block';
                btn.disabled = false;
                btn.innerText = 'Sign In';
            }
        });
        // Switch Views
        document.getElementById('to-register-btn').addEventListener('click', () => {
            document.querySelector('.login-container').style.display = 'none';
            document.querySelector('.register-container').style.display = 'block';
        });

        document.getElementById('back-to-login').addEventListener('click', (e) => {
            e.preventDefault();
            document.querySelector('.register-container').style.display = 'none';
            document.querySelector('.login-container').style.display = 'block';
        });

        // Send Email Code
        document.getElementById('send-code-btn').addEventListener('click', async function() {
            const email = document.getElementById('reg-email').value;
            const btn = this;
            const errorDiv = document.getElementById('register-error-msg');
            
            if (!email) {
                errorDiv.innerText = 'Please enter email address first.';
                errorDiv.style.display = 'block';
                return;
            }
            
            // Basic email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                errorDiv.innerText = 'Please enter a valid email address.';
                errorDiv.style.display = 'block';
                return;
            }
            
            btn.disabled = true;
            btn.innerText = 'Sending...';
            errorDiv.style.display = 'none';

            try {
                const response = await fetch('/api/v1/passport/comm/sendEmailVerify', {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ email })
                });
                
                const data = await response.json();
                
                if (!response.ok) {
                    throw new Error(data.message || 'Failed to send code');
                }

                // Countdown
                let count = 60;
                btn.innerText = `${count}s`;
                const interval = setInterval(() => {
                    count--;
                    btn.innerText = `${count}s`;
                    if (count <= 0) {
                        clearInterval(interval);
                        btn.disabled = false;
                        btn.innerText = 'Send';
                    }
                }, 1000);

            } catch (err) {
                errorDiv.innerText = err.message || 'Unknown error occurred';
                errorDiv.style.display = 'block';
                btn.disabled = false;
                btn.innerText = 'Send';
            }
        });

        // Register Submit
        document.getElementById('tesla-register-form').addEventListener('submit', async function(e) {
            e.preventDefault();
            const email = document.getElementById('reg-email').value;
            const password = document.getElementById('reg-password').value;
            const email_code = document.getElementById('email_code').value;
            const invite_code = document.getElementById('invite_code').value;
            const btn = document.getElementById('register-btn');
            const errorDiv = document.getElementById('register-error-msg');

            btn.disabled = true;
            btn.innerText = 'Creating Account...';
            errorDiv.style.display = 'none';

            try {
                const response = await fetch('/api/v1/passport/auth/register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ email, password, email_code, invite_code })
                });

                const data = await response.json();

                if (response.ok && data.data) {
                    // Success - Auto Login
                    const token = data.data.auth_data; 
                    const storageData = {
                        value: token,
                        time: Date.now(),
                        expire: null
                    };
                    localStorage.setItem('VUE_NAIVE_ACCESS_TOKEN', JSON.stringify(storageData));
                    window.location.reload();
                } else {
                    throw new Error(data.message || 'Registration failed');
                }
            } catch (err) {
                errorDiv.innerText = err.message;
                errorDiv.style.display = 'block';
                btn.disabled = false;
                btn.innerText = 'Create Account';
            }
        });
    </script>
    
    {!! $theme_config['custom_html'] ?? '' !!}
</body>
</html>

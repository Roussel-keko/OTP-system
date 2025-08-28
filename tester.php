<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gmail OTP Verification System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #4285f4, #34a853, #fbbc05, #ea4335);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            display: flex;
            max-width: 1000px;
            width: 100%;
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }
        
        .left-panel {
            flex: 1;
            background: #f8f9fa;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .right-panel {
            flex: 1;
            background: white;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .logo img {
            width: 80px;
            height: 80px;
        }
        
        .logo h1 {
            color: #4285f4;
            margin-top: 10px;
            font-size: 24px;
        }
        
        .panel-title {
            font-size: 24px;
            color: #202124;
            margin-bottom: 10px;
        }
        
        .panel-subtitle {
            color: #5f6368;
            margin-bottom: 30px;
            font-size: 16px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #202124;
            font-weight: 500;
        }
        
        input {
            width: 100%;
            padding: 14px;
            border: 1px solid #dadce0;
            border-radius: 8px;
            font-size: 16px;
            transition: border 0.3s;
        }
        
        input:focus {
            outline: none;
            border-color: #4285f4;
            box-shadow: 0 0 0 2px rgba(66, 133, 244, 0.2);
        }
        
        .btn {
            background: #1a73e8;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            width: 100%;
            transition: background 0.3s;
        }
        
        .btn:hover {
            background: #1669c7;
        }
        
        .btn:disabled {
            background: #c2e7ff;
            cursor: not-allowed;
        }
        
        .otp-container {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
        }
        
        .otp-input {
            width: 50px;
            height: 60px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
        }
        
        .email-simulator {
            background: #f1f3f4;
            border-radius: 10px;
            padding: 20px;
            margin-top: 30px;
            border: 1px solid #dadce0;
        }
        
        .email-header {
            border-bottom: 1px solid #dadce0;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }
        
        .email-subject {
            font-size: 18px;
            font-weight: 500;
            margin-bottom: 10px;
        }
        
        .email-info {
            color: #5f6368;
            font-size: 14px;
        }
        
        .otp-code {
            font-size: 28px;
            font-weight: bold;
            text-align: center;
            letter-spacing: 5px;
            color: #1a73e8;
            padding: 20px;
            background: white;
            border-radius: 8px;
            margin: 20px 0;
        }
        
        .resend-link {
            text-align: center;
            margin-top: 20px;
            color: #1a73e8;
            cursor: pointer;
            font-weight: 500;
        }
        
        .resend-link:hover {
            text-decoration: underline;
        }
        
        .success-message {
            background: #e6f4ea;
            color: #137333;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            margin-top: 20px;
            display: none;
        }
        
        .error-message {
            background: #fce8e6;
            color: #c5221f;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            margin-top: 20px;
            display: none;
        }
        
        .step-indicator {
            display: flex;
            margin-bottom: 30px;
        }
        
        .step {
            flex: 1;
            text-align: center;
            padding: 10px;
            position: relative;
        }
        
        .step:not(:last-child):after {
            content: '';
            position: absolute;
            top: 20px;
            right: 0;
            width: 100%;
            height: 2px;
            background: #dadce0;
            z-index: 1;
        }
        
        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #dadce0;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 10px;
            position: relative;
            z-index: 2;
        }
        
        .step.active .step-number {
            background: #1a73e8;
            color: white;
        }
        
        .step.completed .step-number {
            background: #34a853;
            color: white;
        }
        
        .step-text {
            font-size: 14px;
            color: #5f6368;
        }
        
        .step.active .step-text {
            color: #202124;
            font-weight: 500;
        }
        
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="left-panel">
            <div class="logo">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="80px" height="80px">
                    <path fill="#4285f4" d="M45.12 24.5c0-1.56-.14-3.06-.4-4.5H24v8.51h11.84c-.51 2.75-2.06 5.08-4.39 6.64v5.52h7.11c4.16-3.83 6.56-9.47 6.56-16.17z"/>
                    <path fill="#34a853" d="M24 46c5.94 0 10.92-1.97 14.56-5.33l-7.11-5.52c-1.97 1.32-4.49 2.1-7.45 2.1-5.73 0-10.58-3.87-12.31-9.07H4.34v5.7C7.96 41.07 15.4 46 24 46z"/>
                    <path fill="#fbbc05" d="M11.69 28.18C11.25 26.86 11 25.45 11 24s.25-2.86.69-4.18v-5.7H4.34C2.85 17.09 2 20.45 2 24c0 3.55.85 6.91 2.34 9.88l7.35-5.7z"/>
                    <path fill="#ea4335" d="M24 10.75c3.23 0 6.13 1.11 8.41 3.29l6.31-6.31C34.91 4.18 29.93 2 24 2 15.4 2 7.96 6.93 4.34 14.12l7.35 5.7c1.73-5.2 6.58-9.07 12.31-9.07z"/>
                </svg>
                <h1>Gmail OTP Verification</h1>
            </div>
            
            <div class="step-indicator">
                <div class="step active completed">
                    <div class="step-number">1</div>
                    <div class="step-text">Enter Email</div>
                </div>
                <div class="step active">
                    <div class="step-number">2</div>
                    <div class="step-text">Verify OTP</div>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-text">Success</div>
                </div>
            </div>
            
            <div id="emailForm">
                <div class="panel-title">Secure Your Account</div>
                <div class="panel-subtitle">Enter your email to receive a one-time verification code</div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" placeholder="your.email@example.com">
                </div>
                
                <button id="sendOtpBtn" class="btn">Send OTP</button>
            </div>
            
            <div id="otpForm" style="display: none;">
                <div class="panel-title">Verify Your Identity</div>
                <div class="panel-subtitle">Enter the 6-digit code sent to <span id="userEmail"></span></div>
                
                <div class="form-group">
                    <label for="otp">Verification Code</label>
                    <div class="otp-container">
                        <input type="text" maxlength="1" class="otp-input" data-index="0">
                        <input type="text" maxlength="1" class="otp-input" data-index="1">
                        <input type="text" maxlength="1" class="otp-input" data-index="2">
                        <input type="text" maxlength="1" class="otp-input" data-index="3">
                        <input type="text" maxlength="1" class="otp-input" data-index="4">
                        <input type="text" maxlength="1" class="otp-input" data-index="5">
                    </div>
                    <input type="hidden" id="otp">
                </div>
                
                <button id="verifyOtpBtn" class="btn" disabled>Verify OTP</button>
                <div class="resend-link" id="resendOtp">Resend Code</div>
                
                <div id="successMessage" class="success-message">
                    <i class="fas fa-check-circle"></i> OTP verified successfully!
                </div>
                
                <div id="errorMessage" class="error-message">
                    <i class="fas fa-exclamation-circle"></i> Invalid OTP. Please try again.
                </div>
            </div>
        </div>
        
        <div class="right-panel">
            <div class="panel-title">Email Simulator</div>
            <div class="panel-subtitle">This simulates the email containing your OTP</div>
            
            <div class="email-simulator">
                <div class="email-header">
                    <div class="email-subject">Your Gmail Verification Code</div>
                    <div class="email-info">From: <strong>noreply@google.com</strong></div>
                    <div class="email-info">To: <span id="simulatedEmail">your.email@example.com</span></div>
                </div>
                
                <p>Hello,</p>
                <p>You are receiving this email because you requested a one-time password for your Google Account.</p>
                <p>Your verification code is:</p>
                
                <div class="otp-code" id="simulatedOtp">------</div>
                
                <p>This code will expire in 10 minutes. If you didn't request this code, you can safely ignore this email.</p>
                <p>Thanks,<br>The Google Team</p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // DOM Elements
            const emailForm = document.getElementById('emailForm');
            const otpForm = document.getElementById('otpForm');
            const emailInput = document.getElementById('email');
            const sendOtpBtn = document.getElementById('sendOtpBtn');
            const verifyOtpBtn = document.getElementById('verifyOtpBtn');
            const resendOtp = document.getElementById('resendOtp');
            const userEmailSpan = document.getElementById('userEmail');
            const simulatedEmailSpan = document.getElementById('simulatedEmail');
            const simulatedOtpSpan = document.getElementById('simulatedOtp');
            const successMessage = document.getElementById('successMessage');
            const errorMessage = document.getElementById('errorMessage');
            const otpInputs = document.querySelectorAll('.otp-input');
            const otpHiddenInput = document.getElementById('otp');
            
            // Generate a random 6-digit OTP
            function generateOTP() {
                return Math.floor(100000 + Math.random() * 900000).toString();
            }
            
            // Store OTP in localStorage (simulating database storage)
            function storeOTP(email, otp) {
                localStorage.setItem('otp_email', email);
                localStorage.setItem('otp_code', otp);
                localStorage.setItem('otp_time', new Date().getTime());
            }
            
            // Get stored OTP
            function getStoredOTP() {
                return {
                    email: localStorage.getItem('otp_email'),
                    code: localStorage.getItem('otp_code'),
                    time: parseInt(localStorage.getItem('otp_time'))
                };
            }
            
            // Validate email format
            function isValidEmail(email) {
                const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return re.test(email);
            }
            
            // Send OTP to email (simulated)
            function sendOTP(email) {
                if (!isValidEmail(email)) {
                    alert('Please enter a valid email address');
                    return;
                }
                
                const otp = generateOTP();
                storeOTP(email, otp);
                
                // Show OTP in simulator
                simulatedEmailSpan.textContent = email;
                simulatedOtpSpan.textContent = otp;
                
                // Show OTP form
                emailForm.style.display = 'none';
                otpForm.style.display = 'block';
                userEmailSpan.textContent = email;
                
                // Update step indicator
                document.querySelectorAll('.step')[1].classList.add('active');
            }
            
            // Verify OTP
            function verifyOTP() {
                const enteredOtp = otpHiddenInput.value;
                const storedOTP = getStoredOTP();
                
                if (!storedOTP.code) {
                    showError('No OTP requested. Please request a new OTP.');
                    return;
                }
                
                // Check if OTP is expired (10 minutes)
                const currentTime = new Date().getTime();
                const timeDiff = (currentTime - storedOTP.time) / 1000 / 60; // in minutes
                
                if (timeDiff > 10) {
                    showError('OTP has expired. Please request a new OTP.');
                    return;
                }
                
                if (enteredOtp === storedOTP.code) {
                    // Success
                    successMessage.style.display = 'block';
                    errorMessage.style.display = 'none';
                    
                    // Update step indicator
                    document.querySelectorAll('.step')[2].classList.add('active', 'completed');
                    
                    // Disable verify button
                    verifyOtpBtn.disabled = true;
                    
                    // Show success state
                    setTimeout(function() {
                        document.querySelector('.panel-title').textContent = 'Verification Successful!';
                        document.querySelector('.panel-subtitle').textContent = 'Your email has been successfully verified.';
                        otpForm.style.display = 'none';
                    }, 2000);
                } else {
                    showError('Invalid OTP. Please try again.');
                }
            }
            
            // Show error message
            function showError(message) {
                errorMessage.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
                errorMessage.style.display = 'block';
                successMessage.style.display = 'none';
            }
            
            // Handle OTP input navigation
            otpInputs.forEach(input => {
                input.addEventListener('input', function() {
                    const index = parseInt(this.getAttribute('data-index'));
                    
                    // Move to next input if current has value
                    if (this.value.length === 1 && index < 5) {
                        otpInputs[index + 1].focus();
                    }
                    
                    // Update hidden OTP value
                    updateHiddenOtp();
                });
                
                input.addEventListener('keydown', function(e) {
                    const index = parseInt(this.getAttribute('data-index'));
                    
                    // Move to previous input on backspace
                    if (e.key === 'Backspace' && this.value === '' && index > 0) {
                        otpInputs[index - 1].focus();
                    }
                });
            });
            
            // Update hidden OTP input value
            function updateHiddenOtp() {
                let otp = '';
                otpInputs.forEach(input => {
                    otp += input.value;
                });
                otpHiddenInput.value = otp;
                
                // Enable/disable verify button
                verifyOtpBtn.disabled = otp.length !== 6;
            }
            
            // Event Listeners
            sendOtpBtn.addEventListener('click', function() {
                sendOTP(emailInput.value);
            });
            
            emailInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    sendOTP(emailInput.value);
                }
            });
            
            verifyOtpBtn.addEventListener('click', verifyOTP);
            
            resendOtp.addEventListener('click', function() {
                const email = localStorage.getItem('otp_email');
                if (email) {
                    sendOTP(email);
                    successMessage.style.display = 'none';
                    errorMessage.style.display = 'none';
                    
                    // Clear OTP inputs
                    otpInputs.forEach(input => {
                        input.value = '';
                    });
                    otpHiddenInput.value = '';
                    verifyOtpBtn.disabled = true;
                    
                    // Focus first OTP input
                    otpInputs[0].focus();
                }
            });
        });
    </script>
</body>
</html>

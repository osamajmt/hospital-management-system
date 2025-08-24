<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>One Health Registration</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #07be94;
            --primary-dark: #07be94;
            --accent: #26a69a;
            --light: #f8f9fa;
            --gray: #6c757d;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f8ff;
            background-image: linear-gradient(135deg, #f5f7fa 0%, #e4edf9 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .auth-container {
            max-width: 500px;
            width: 100%;
            margin: 0 auto;
        }

        .auth-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(41, 98, 255, 0.1);
            overflow: hidden;
            transition: all 0.4s ease;
        }

        .auth-card:hover {
            box-shadow: 0 20px 40px rgba(41, 98, 255, 0.15);
            transform: translateY(-5px);
        }

        .auth-header {
            background: var(--primary);
            color: white;
            padding: 25px 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .auth-header::before {
            content: '';
            position: absolute;
            top: -50px;
            left: -50px;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
        }

        .auth-header::after {
            content: '';
            position: absolute;
            bottom: -80px;
            right: -80px;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
        }

        .auth-header h2 {
            font-weight: 700;
            margin-bottom: 5px;
            position: relative;
            z-index: 1;
        }

        .auth-header p {
            opacity: 0.9;
            font-size: 0.95rem;
            position: relative;
            z-index: 1;
        }

        .auth-body {
            padding: 30px;
        }

        .form-control {
            padding: 14px 18px;
            border-radius: 10px;
            border: 1px solid #e1e5eb;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(45, 108, 192, 0.2);
        }

        .password-container {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--gray);
        }

        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
            padding: 12px;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-2px);
        }

        .auth-footer {
            text-align: center;
            margin-top: 20px;
            font-size: 0.95rem;
            color: var(--gray);
        }

        .auth-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }

        .health-icon {
            width: 80px;
            height: 80px;
            background: rgba(45, 108, 192, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: var(--primary);
            font-size: 2rem;
        }

        .page-switch {
            text-align: center;
            margin-top: 30px;
            padding: 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .page-switch a {
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
        }

        .page-switch a:hover {
            text-decoration: underline;
        }

        .logo {
            text-align: center;
            margin-bottom: 25px;
        }

        .logo h3 {
            font-weight: 800;
            color: var(--primary);
            margin-top: 15px;
        }

        .logo i {
            background: var(--primary);
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            font-size: 1.8rem;
        }
        .invalid-feedback {
            display: block;
            color: #dc3545;
        }

        .is-invalid {
            border-color: #dc3545;
            padding-right: calc(1.5em + 0.75rem);
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='none' stroke='%23dc3545' viewBox='0 0 12 12'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right calc(0.375em + 0.1875rem) center;
            background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <!-- Registration Page -->
        <div id="register-page">
            <div class="logo">
                <i class="fas fa-heartbeat"></i>
                <h3>One Health</h3>
            </div>

            <div class="auth-card">
                <div class="auth-header">
                    <h2><i class="fas fa-user-plus me-2"></i>Create Account</h2>
                    <p>Join our health community</p>
                </div>
                <div class="auth-body">
                    @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
                    <form method="POST" action="/register">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">First Name</label>
                               <input type="text" name="firstName" class="form-control @error('firstName') is-invalid @enderror"
                               placeholder="Enter first name" value="{{ old('firstName') }}" required>
                                @error('firstName')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Last Name</label>
                              <input type="text" name="lastName" class="form-control @error('lastName') is-invalid @enderror"
                               placeholder="Enter last name" value="{{ old('lastName') }}" required>
                                @error('lastName')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                           <input type="email" name="emailAddress" class="form-control @error('emailAddress') is-invalid @enderror"
                           placeholder="Enter your email" value="{{ old('emailAddress') }}" required>
                            @error('emailAddress')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                             <input type="tel" name="phoneNumber" class="form-control @error('phoneNumber') is-invalid @enderror"
                           placeholder="Enter phone number" value="{{ old('phoneNumber') }}">
                                @error('phoneNumber')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Password</label>
                                <div class="password-container">
                             <input name="password" type="password" class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Create password" required>
                            <span class="password-toggle">
                                <i class="fas fa-eye"></i>
                            </span>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Confirm Password</label>
                                <div class="password-container">
                                    <input name="password_confirmation" type="password" class="form-control" placeholder="Confirm password" required>
                                    <span class="password-toggle">
                                        <i class="fas fa-eye"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                           <input name="address" type="text" class="form-control"
                           value="{{ old('address') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Date of Birth</label>
                            <input name="dateOfBirth" type="date" class="form-control @error('dateOfBirth') is-invalid @enderror"
                           value="{{ old('dateOfBirth') }}">
                            @error('dateOfBirth')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label"> Blood Type </label>
                                 <select name="bloodType" class="form-control custom-select">
                        <option value="a+" {{ old('bloodType') == 'a+' ? 'selected' : '' }}>A+</option>
                        <option value="a-" {{ old('bloodType') == 'a-' ? 'selected' : '' }}>A-</option>
                        <option value="b+" {{ old('bloodType') == 'b+' ? 'selected' : '' }}>B+</option>
                        <option value="b-" {{ old('bloodType') == 'b-' ? 'selected' : '' }}>B-</option>
                        <option value="o+" {{ old('bloodType') == 'o+' ? 'selected' : '' }}>O+</option>
                        <option value="o-" {{ old('bloodType') == 'o-' ? 'selected' : '' }}>O-</option>
                        <option value="ab+" {{ old('bloodType') == 'ab+' ? 'selected' : '' }}>AB+</option>
                        <option value="ab-" {{ old('bloodType') == 'ab-' ? 'selected' : '' }}>AB-</option>
                    </select>
                        </div>
                         <div class="mb-3">
                            <label class="form-label">Medical history</label>
                         <input name="medicalHistory" type="text" class="form-control"
                           value="{{ old('medicalHistory') }}">
                        </div>




                        <button type="submit" class="btn btn-primary w-100 py-2">
                            <i class="fas fa-user-plus me-2"></i>Create Account
                        </button>
                    </form>
                </div>
            </div>

            <div class="page-switch">
                Already have an account? <a href="/login">Sign in</a>
            </div>
        </div>
    </div>


</body>
</html>

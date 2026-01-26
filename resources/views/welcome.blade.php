<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tarlac Vehicle Detection API</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            color: #333;
            line-height: 1.6;
        }
        
        header {
            background: #30ad20;
            color: white;
            padding: 1.5rem 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        
        .nav-links a {
            color: white;
            margin-left: 2rem;
            text-decoration: none;
            font-size: 0.95rem;
            transition: opacity 0.3s;
        }
        
        .nav-links a:hover {
            opacity: 0.8;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .hero {
            text-align: center;
            padding: 3rem 2rem;
            background: white;
            border-radius: 8px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .hero h1 {
            font-size: 2.5rem;
            color: #30ad20;
            margin-bottom: 1rem;
        }
        
        .hero p {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 2rem;
        }
        
        .status-badge {
            display: inline-block;
            background: #4ade80;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .endpoints {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .endpoint-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            border-left: 4px solid #30ad20;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .endpoint-card:hover {
            transform: translateY(-4px);
        }
        
        .endpoint-card h3 {
            color: #30ad20;
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
        }
        
        .endpoint-card .method {
            display: inline-block;
            background: #30ad20;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 3px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
        }
        
        .endpoint-card p {
            color: #666;
            font-size: 0.95rem;
            margin-bottom: 0.75rem;
        }
        
        .endpoint-url {
            background: #f5f5f5;
            padding: 0.75rem;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            color: #333;
            font-size: 0.85rem;
            word-break: break-all;
        }
        
        .quick-start {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .quick-start h2 {
            color: #30ad20;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }
        
        .quick-start ol {
            margin-left: 1.5rem;
        }
        
        .quick-start li {
            margin-bottom: 1rem;
            color: #666;
        }
        
        .quick-start code {
            background: #f5f5f5;
            padding: 0.25rem 0.5rem;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
            color: #30ad20;
        }
        
        footer {
            background: #30ad20;
            color: white;
            text-align: center;
            padding: 2rem;
            margin-top: 3rem;
        }
        
        footer p {
            margin: 0.5rem 0;
            font-size: 0.95rem;
        }
        
        .login-form {
            display: none;
            background: white;
            padding: 2rem;
            border-radius: 8px;
            max-width: 400px;
            margin: 0 auto 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .login-form.active {
            display: block;
        }
        
        .login-form h2 {
            color: #30ad20;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            color: #333;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        
        .form-group input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
            font-family: 'Inter', sans-serif;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #30ad20;
            box-shadow: 0 0 0 3px rgba(48, 173, 32, 0.1);
        }
        
        .login-btn {
            width: 100%;
            background: #30ad20;
            color: white;
            padding: 0.75rem;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .login-btn:hover {
            background: #248a1a;
        }
        
        .error-msg {
            color: #dc2626;
            margin-bottom: 1rem;
            padding: 0.75rem;
            background: #fee2e2;
            border-radius: 4px;
            display: none;
            text-align: center;
        }
        
        .error-msg.show {
            display: block;
        }
        
        .content-section {
            display: none;
        }
        
        .content-section.active {
            display: block;
        }
        
        .logout-btn {
            background: #dc2626;
            color: white;
            padding: 0.5rem 1.5rem;
            border: none;
            border-radius: 4px;
            font-size: 0.9rem;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .logout-btn:hover {
            background: #b91c1c;
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo">🚗 TARLAC VEHICLE DETECTION API</div>
            <div class="nav-links" id="headerNav">
                <a href="#endpoints">Endpoints</a>
                <a href="#quickstart">Quick Start</a>
                <button class="logout-btn" id="logoutBtn" style="display: none; margin-left: 1.5rem;">Logout</button>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="login-form active" id="loginForm">
            <h2>API Access Login</h2>
            <div class="error-msg" id="errorMsg"></div>
            <form onsubmit="handleLogin(event)">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" placeholder="admin" value="admin" required>
                </div>
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" placeholder="admin" value="admin" required>
                </div>
                <button type="submit" class="login-btn">Login</button>
            </form>
            <p style="text-align: center; margin-top: 1rem; color: #999; font-size: 0.9rem;">Demo credentials - Email: admin | Password: admin</p>
        </div>

        <div class="hero content-section" id="welcomeSection">
            <h1>Welcome to the Tarlac Vehicle Detection API</h1>
            <p>Real-time vehicle detection and logging system for the Municipal Government of Tarlac</p>
            <div class="status-badge">✓ API Online & Ready</div>
        </div>

        <section id="endpoints" class="content-section">
            <div class="endpoints">
                <div class="endpoint-card">
                    <h3>User Login</h3>
                    <div class="method">POST</div>
                    <p>Authenticate user and receive a bearer token for API access.</p>
                    <div class="endpoint-url">/api/login</div>
                    <p style="font-size: 0.85rem; margin-top: 1rem;"><strong>Auth:</strong> None (Public)</p>
                </div>

                <div class="endpoint-card">
                    <h3>Get Current User</h3>
                    <div class="method">GET</div>
                    <p>Retrieve authenticated user information and profile details.</p>
                    <div class="endpoint-url">/api/me</div>
                    <p style="font-size: 0.85rem; margin-top: 1rem;"><strong>Auth:</strong> Bearer Token Required</p>
                </div>

                <div class="endpoint-card">
                    <h3>User Logout</h3>
                    <div class="method">POST</div>
                    <p>Logout user and revoke the current bearer token.</p>
                    <div class="endpoint-url">/api/logout</div>
                    <p style="font-size: 0.85rem; margin-top: 1rem;"><strong>Auth:</strong> Bearer Token Required</p>
                </div>

                <div class="endpoint-card">
                    <h3>Detect Vehicle</h3>
                    <div class="method">POST</div>
                    <p>Submit vehicle detection data including type, color, and confidence level.</p>
                    <div class="endpoint-url">/api/vehicle-detect</div>
                    <p style="font-size: 0.85rem; margin-top: 1rem;"><strong>Auth:</strong> Bearer Token Required</p>
                </div>

                <div class="endpoint-card">
                    <h3>Get Vehicle Logs</h3>
                    <div class="method">GET</div>
                    <p>Retrieve all recorded vehicle detection logs with details and timestamps.</p>
                    <div class="endpoint-url">/api/vehicle-logs</div>
                    <p style="font-size: 0.85rem; margin-top: 1rem;"><strong>Auth:</strong> Bearer Token Required</p>
                </div>
            </div>
        </section>

        <section id="quickstart" class="quick-start content-section">
            <h2>Quick Start Guide</h2>
            <ol>
                <li><strong>Login:</strong> Send credentials to <code>/api/login</code> to receive a bearer token.</li>
                <li><strong>Store Token:</strong> Save the token in localStorage or session storage on your client application.</li>
                <li><strong>Add Authorization Header:</strong> Include <code>Authorization: Bearer YOUR_TOKEN</code> in all subsequent API requests.</li>
                <li><strong>Start Using:</strong> Access protected endpoints like <code>/api/vehicle-logs</code> and <code>/api/vehicle-detect</code>.</li>
            </ol>
        </section>
    </div>

    <footer>
        <p><strong>Tarlac Vehicle Detection System</strong></p>
        <p>Municipal Government of Tarlac | Vehicle Monitoring & Detection Platform</p>
        <p style="font-size: 0.85rem; margin-top: 1rem; opacity: 0.9;">API v1.0 | Powered by Laravel Sanctum</p>
    </footer>

    <script>
        function handleLogin(event) {
            event.preventDefault();
            
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            const errorMsg = document.getElementById('errorMsg');
            
            // Simple validation for demo
            if (username === 'admin' && password === 'admin') {
                // Hide login form
                document.getElementById('loginForm').classList.remove('active');
                
                // Show welcome section and other content
                document.getElementById('welcomeSection').classList.add('active');
                document.getElementById('endpoints').classList.add('active');
                document.getElementById('quickstart').classList.add('active');
                
                // Show logout button
                document.getElementById('logoutBtn').style.display = 'block';
                
                // Store login state
                localStorage.setItem('isLoggedIn', 'true');
                localStorage.setItem('username', username);
                
                // Clear error message
                errorMsg.classList.remove('show');
            } else {
                // Show error message
                errorMsg.textContent = 'Invalid credentials. Use admin / admin';
                errorMsg.classList.add('show');
            }
        }
        
        function handleLogout() {
            // Clear login state
            localStorage.removeItem('isLoggedIn');
            localStorage.removeItem('userEmail');
            
            // Show login form
            document.getElementById('loginForm').classList.add('active');
            
            // Hide welcome section and other content
            document.getElementById('welcomeSection').classList.remove('active');
            document.getElementById('endpoints').classList.remove('active');
            document.getElementById('quickstart').classList.remove('active');
            
            // Hide logout button
            document.getElementById('logoutBtn').style.display = 'none';
            
            // Clear form
            document.getElementById('username').value = 'admin';
            document.getElementById('password').value = 'admin';
            document.getElementById('errorMsg').classList.remove('show');
        }
        
        // Check if user is already logged in
        window.addEventListener('load', function() {
            if (localStorage.getItem('isLoggedIn') === 'true') {
                // Simulate logged in state
                document.getElementById('loginForm').classList.remove('active');
                document.getElementById('welcomeSection').classList.add('active');
                document.getElementById('endpoints').classList.add('active');
                document.getElementById('quickstart').classList.add('active');
                document.getElementById('logoutBtn').style.display = 'block';
            }
        });
        
        // Add logout button click handler
        document.getElementById('logoutBtn').addEventListener('click', handleLogout);
    </script>
</body>
</html>

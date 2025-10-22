<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - User Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
        }
        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        .navbar-brand {
            font-weight: 700;
            color: #212529 !important;
        }
        .welcome-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            margin-top: 2rem;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        .welcome-header {
            background: linear-gradient(135deg, #212529 0%, #343a40 100%);
            color: white;
            border-radius: 20px 20px 0 0;
            padding: 2rem;
            text-align: center;
        }
        .btn-logout {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            border: none;
            border-radius: 10px;
            padding: 8px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
            color: white;
        }
        .btn-logout:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #c82333 0%, #bd2130 100%);
            color: white;
        }
        .btn-admin {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            border: none;
            border-radius: 10px;
            padding: 8px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
            color: white;
            text-decoration: none;
        }
        .btn-admin:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #495057 0%, #343a40 100%);
            color: white;
        }
        .user-info {
            background: rgba(108, 117, 125, 0.1);
            border-radius: 15px;
            padding: 1.5rem;
            margin: 1rem 0;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        .loading {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 200px;
        }
        .spinner-border {
            color: #6c757d;
        }
        .text-primary {
            color: #495057 !important;
        }
        .btn-outline-primary {
            border-color: #6c757d;
            color: #6c757d;
        }
        .btn-outline-primary:hover {
            background-color: #6c757d;
            border-color: #6c757d;
            color: white;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-users me-2"></i>User Management System
            </a>
            <div class="navbar-nav ms-auto">
                <button class="btn btn-logout" onclick="logout()">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </button>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="welcome-container">
                    <div class="welcome-header">
                        <i class="fas fa-home fa-3x mb-3"></i>
                        <h3 class="mb-0">Welcome to Your Dashboard</h3>
                        <p class="mb-0">Manage your account and explore the system</p>
                    </div>
                    <div class="p-4">
                        <div id="loading" class="loading">
                            <div class="spinner-border" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        <div id="userContent" style="display: none;">
                            <div class="user-info">
                                <h4 class="text-primary mb-3">
                                    <i class="fas fa-user-circle me-2"></i>Hello there, <span id="username"></span>!
                                </h4>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-2"><strong>Full Name:</strong> <span id="fullname"></span></p>
                                        <p class="mb-2"><strong>Username:</strong> <span id="userUsername"></span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-2"><strong>Account Type:</strong> 
                                            <span id="accountType" class="badge"></span>
                                        </p>
                                        <p class="mb-0"><strong>Member Since:</strong> <span id="memberSince"></span></p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="text-center mt-4">
                                <a href="#" id="adminPanel" class="btn btn-admin me-3" style="display: none;">
                                    <i class="fas fa-cog me-2"></i>Admin Panel
                                </a>
                                <button class="btn btn-outline-primary" onclick="refreshUserInfo()">
                                    <i class="fas fa-sync-alt me-2"></i>Refresh Info
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentUser = null;
        
        // Check authentication and load user info
        async function checkAuthAndLoadUser() {
            try {
                console.log('Checking authentication...');
                const response = await fetch('api.php?action=check_auth');
                const data = await response.json();
                console.log('Auth response:', data);
                
                if (data.success) {
                    currentUser = data.user;
                    console.log('User authenticated:', currentUser);
                    loadUserInfo();
                } else {
                    console.log('Not authenticated, redirecting to login');
                    window.location.href = 'login.php';
                }
            } catch (error) {
                console.error('Auth check failed:', error);
                window.location.href = 'login.php';
            }
        }
        
        // Load user information
        async function loadUserInfo() {
            if (!currentUser) {
                window.location.href = 'login.php';
                return;
            }
            
            try {
                console.log('Loading user info...');
                // Get current user details
                const response = await fetch('api.php?action=get_user_info');
                const data = await response.json();
                console.log('User info response:', data);
                
                if (data.success) {
                    console.log('Displaying user info:', data.user);
                    displayUserInfo(data.user);
                } else {
                    console.error('Failed to load user info:', data.message);
                    // Fallback to session data
                    displayUserInfo({
                        username: currentUser.username,
                        firstname: 'User',
                        lastname: 'Name',
                        is_admin: currentUser.is_admin,
                        date_added: new Date().toISOString()
                    });
                }
            } catch (error) {
                console.error('Error loading user info:', error);
                // Fallback to session data
                displayUserInfo({
                    username: currentUser.username,
                    firstname: 'User',
                    lastname: 'Name',
                    is_admin: currentUser.is_admin,
                    date_added: new Date().toISOString()
                });
            }
        }
        
        // Display user information
        function displayUserInfo(user) {
            document.getElementById('username').textContent = user.username;
            document.getElementById('fullname').textContent = `${user.firstname} ${user.lastname}`;
            document.getElementById('userUsername').textContent = user.username;
            
            const accountType = user.is_admin ? 'Administrator' : 'Regular User';
            const badgeClass = user.is_admin ? 'bg-danger' : 'bg-primary';
            document.getElementById('accountType').textContent = accountType;
            document.getElementById('accountType').className = `badge ${badgeClass}`;
            
            const memberSince = new Date(user.date_added).toLocaleDateString();
            document.getElementById('memberSince').textContent = memberSince;
            
            // Show admin panel if user is admin
            if (user.is_admin) {
                document.getElementById('adminPanel').style.display = 'inline-block';
                document.getElementById('adminPanel').href = 'all_users.php';
            }
            
            // Hide loading and show content
            document.getElementById('loading').style.display = 'none';
            document.getElementById('userContent').style.display = 'block';
        }
        
        // Logout function
        async function logout() {
            try {
                const response = await fetch('api.php?action=logout');
                const data = await response.json();
                
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Logged Out',
                        text: 'You have been successfully logged out.',
                        confirmButtonColor: '#6c757d',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = 'login.php';
                    });
                }
            } catch (error) {
                console.error('Logout failed:', error);
                window.location.href = 'login.php';
            }
        }
        
        // Refresh user info
        function refreshUserInfo() {
            document.getElementById('loading').style.display = 'flex';
            document.getElementById('userContent').style.display = 'none';
            checkAuthAndLoadUser();
        }
        
        // Initialize page
        window.addEventListener('load', checkAuthAndLoadUser);
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Admin Panel</title>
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
        .main-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            margin-top: 2rem;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        .page-header {
            background: linear-gradient(135deg, #212529 0%, #343a40 100%);
            color: white;
            border-radius: 20px 20px 0 0;
            padding: 2rem;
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
        .btn-add-user {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
            color: white;
        }
        .btn-add-user:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #495057 0%, #343a40 100%);
            color: white;
        }
        .search-container {
            background: rgba(108, 117, 125, 0.1);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        .table-container {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        .table th {
            background: linear-gradient(135deg, #212529 0%, #343a40 100%);
            color: white;
            border: none;
            font-weight: 600;
        }
        .table td {
            vertical-align: middle;
            border-color: #e9ecef;
        }
        .badge-admin {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        }
        .badge-user {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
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
        .no-users {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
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
        .form-label {
            color: #495057;
            font-weight: 500;
        }
        .form-control {
            border: 1px solid #dee2e6;
            border-radius: 8px;
        }
        .form-control:focus {
            border-color: #6c757d;
            box-shadow: 0 0 0 0.2rem rgba(108, 117, 125, 0.15);
        }
        .form-text {
            color: #6c757d;
        }
        .password-match {
            color: #28a745;
            font-weight: 500;
        }
        .password-mismatch {
            color: #dc3545;
            font-weight: 500;
        }
        .password-indicator {
            font-size: 0.875rem;
            margin-top: 0.25rem;
            display: none;
        }
        .password-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6c757d;
            cursor: pointer;
            padding: 5px;
            z-index: 10;
        }
        .password-toggle:hover {
            color: #495057;
        }
        .password-field-container {
            position: relative;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-users me-2"></i>User Management System
            </a>
            <div class="navbar-nav ms-auto">
                <a href="index.php" class="btn btn-outline-primary me-2">
                    <i class="fas fa-home me-2"></i>Dashboard
                </a>
                <button class="btn btn-logout" onclick="logout()">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </button>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="main-container">
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h3 class="mb-0">
                            <i class="fas fa-users-cog me-2"></i>User Management
                        </h3>
                        <p class="mb-0">Manage all system users and their permissions</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <button class="btn btn-add-user" data-bs-toggle="modal" data-bs-target="#addUserModal">
                            <i class="fas fa-user-plus me-2"></i>Add New User
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="p-4">
                <!-- Search Container -->
                <div class="search-container">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-search"></i>
                                </span>
                                <input type="text" class="form-control" id="searchInput" placeholder="Search users by username, first name, or last name...">
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <button class="btn btn-outline-primary" onclick="refreshUsers()">
                                <i class="fas fa-sync-alt me-2"></i>Refresh
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Users Table -->
                <div class="table-container">
                    <div id="loading" class="loading">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                    <div id="usersTable" style="display: none;">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Username</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Account Type</th>
                                    <th>Date Added</th>
                                </tr>
                            </thead>
                            <tbody id="usersTableBody">
                            </tbody>
                        </table>
                    </div>
                    <div id="noUsers" class="no-users" style="display: none;">
                        <i class="fas fa-users fa-3x mb-3"></i>
                        <h5>No users found</h5>
                        <p>Try adjusting your search criteria or add a new user.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add User Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #212529 0%, #343a40 100%); color: white;">
                    <h5 class="modal-title">
                        <i class="fas fa-user-plus me-2"></i>Add New User
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addUserForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="addFirstname" class="form-label">
                                    <i class="fas fa-user me-2"></i>First Name
                                </label>
                                <input type="text" class="form-control" id="addFirstname" name="firstname" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="addLastname" class="form-label">
                                    <i class="fas fa-user me-2"></i>Last Name
                                </label>
                                <input type="text" class="form-control" id="addLastname" name="lastname" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="addUsername" class="form-label">
                                <i class="fas fa-at me-2"></i>Username
                            </label>
                            <input type="text" class="form-control" id="addUsername" name="username" required>
                            <div class="form-text">Username must be unique</div>
                        </div>
                        <div class="mb-3">
                            <label for="addPassword" class="form-label">
                                <i class="fas fa-lock me-2"></i>Password
                            </label>
                            <div class="password-field-container">
                                <input type="password" class="form-control" id="addPassword" name="password" required style="padding-right: 45px;">
                                <button type="button" class="password-toggle" onclick="togglePassword('addPassword', 'togglePassword1')">
                                    <i class="fas fa-eye" id="togglePassword1"></i>
                                </button>
                            </div>
                            <div class="form-text">Password must be at least 8 characters long</div>
                        </div>
                        <div class="mb-3">
                            <label for="addConfirmPassword" class="form-label">
                                <i class="fas fa-lock me-2"></i>Confirm Password
                            </label>
                            <div class="password-field-container">
                                <input type="password" class="form-control" id="addConfirmPassword" name="confirm_password" required style="padding-right: 45px;">
                                <button type="button" class="password-toggle" onclick="togglePassword('addConfirmPassword', 'togglePassword2')">
                                    <i class="fas fa-eye" id="togglePassword2"></i>
                                </button>
                            </div>
                            <div class="form-text">Re-enter the password to confirm</div>
                            <div id="passwordMatchIndicator" class="password-indicator">
                                <i class="fas fa-check-circle me-1"></i>Passwords match
                            </div>
                            <div id="passwordMismatchIndicator" class="password-indicator">
                                <i class="fas fa-times-circle me-1"></i>Passwords do not match
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="addIsAdmin" name="is_admin">
                                <label class="form-check-label" for="addIsAdmin">
                                    <i class="fas fa-crown me-2"></i>Administrator Account
                                </label>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="addUser()">
                        <i class="fas fa-user-plus me-2"></i>Add User
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentUser = null;
        let allUsers = [];
        
        // Check authentication and admin status
        async function checkAuthAndLoadUsers() {
            try {
                const response = await fetch('api.php?action=check_auth');
                const data = await response.json();
                
                if (data.success && data.user.is_admin) {
                    currentUser = data.user;
                    loadUsers();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Access Denied',
                        text: 'You must be an administrator to access this page.',
                        confirmButtonColor: '#6c757d'
                    }).then(() => {
                        window.location.href = 'index.php';
                    });
                }
            } catch (error) {
                console.error('Auth check failed:', error);
                window.location.href = 'login.php';
            }
        }
        
        // Load all users
        async function loadUsers(searchTerm = '') {
            try {
                const url = searchTerm ? `api.php?action=get_users&search=${encodeURIComponent(searchTerm)}` : 'api.php?action=get_users';
                const response = await fetch(url);
                const data = await response.json();
                
                if (data.success) {
                    allUsers = data.users;
                    displayUsers(allUsers);
                } else {
                    console.error('Failed to load users:', data.message);
                }
            } catch (error) {
                console.error('Error loading users:', error);
            }
        }
        
        // Display users in table
        function displayUsers(users) {
            const tbody = document.getElementById('usersTableBody');
            const usersTable = document.getElementById('usersTable');
            const noUsers = document.getElementById('noUsers');
            const loading = document.getElementById('loading');
            
            loading.style.display = 'none';
            
            if (users.length === 0) {
                usersTable.style.display = 'none';
                noUsers.style.display = 'block';
                return;
            }
            
            noUsers.style.display = 'none';
            usersTable.style.display = 'block';
            
            tbody.innerHTML = users.map(user => `
                <tr>
                    <td>${user.id}</td>
                    <td><strong>${user.username}</strong></td>
                    <td>${user.firstname}</td>
                    <td>${user.lastname}</td>
                    <td>
                        <span class="badge ${user.is_admin ? 'badge-admin' : 'badge-user'}">
                            ${user.is_admin ? 'Administrator' : 'Regular User'}
                        </span>
                    </td>
                    <td>${new Date(user.date_added).toLocaleDateString()}</td>
                </tr>
            `).join('');
        }
        
        // Search functionality
        let searchTimeout;
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.trim();
            
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                loadUsers(searchTerm);
            }, 300);
        });
        
        // Add user functionality
        async function addUser() {
            const firstname = document.getElementById('addFirstname').value.trim();
            const lastname = document.getElementById('addLastname').value.trim();
            const username = document.getElementById('addUsername').value.trim();
            const password = document.getElementById('addPassword').value;
            const confirm_password = document.getElementById('addConfirmPassword').value;
            const is_admin = document.getElementById('addIsAdmin').checked;
            
            // Validation
            if (!firstname || !lastname || !username || !password || !confirm_password) {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: 'Please fill in all required fields',
                    confirmButtonColor: '#6c757d'
                });
                return;
            }
            
            if (password.length < 8) {
                Swal.fire({
                    icon: 'error',
                    title: 'Password Too Short',
                    text: 'Password must be at least 8 characters long',
                    confirmButtonColor: '#6c757d'
                });
                return;
            }
            
            if (password !== confirm_password) {
                Swal.fire({
                    icon: 'error',
                    title: 'Password Mismatch',
                    text: 'Passwords do not match. Please try again.',
                    confirmButtonColor: '#6c757d'
                });
                return;
            }
            
            try {
                const response = await fetch('api.php?action=add_user', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        firstname: firstname,
                        lastname: lastname,
                        username: username,
                        password: password,
                        is_admin: is_admin
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message,
                        confirmButtonColor: '#6c757d'
                    }).then(() => {
                        // Close modal and reset form
                        const modal = bootstrap.Modal.getInstance(document.getElementById('addUserModal'));
                        modal.hide();
                        document.getElementById('addUserForm').reset();
                        
                        // Refresh users list
                        loadUsers();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message,
                        confirmButtonColor: '#6c757d'
                    });
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred. Please try again.',
                    confirmButtonColor: '#6c757d'
                });
            }
        }
        
        // Password toggle functionality
        function togglePassword(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const toggleIcon = document.getElementById(iconId);
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.className = 'fas fa-eye-slash';
            } else {
                passwordInput.type = 'password';
                toggleIcon.className = 'fas fa-eye';
            }
        }
        
        // Password confirmation validation
        document.getElementById('addConfirmPassword').addEventListener('input', function() {
            const password = document.getElementById('addPassword').value;
            const confirmPassword = this.value;
            const matchIndicator = document.getElementById('passwordMatchIndicator');
            const mismatchIndicator = document.getElementById('passwordMismatchIndicator');
            
            if (confirmPassword.length === 0) {
                matchIndicator.style.display = 'none';
                mismatchIndicator.style.display = 'none';
                return;
            }
            
            if (password === confirmPassword) {
                matchIndicator.style.display = 'block';
                matchIndicator.className = 'password-indicator password-match';
                mismatchIndicator.style.display = 'none';
            } else {
                matchIndicator.style.display = 'none';
                mismatchIndicator.style.display = 'block';
                mismatchIndicator.className = 'password-indicator password-mismatch';
            }
        });
        
        // Also check when password field changes
        document.getElementById('addPassword').addEventListener('input', function() {
            const confirmPassword = document.getElementById('addConfirmPassword').value;
            if (confirmPassword.length > 0) {
                document.getElementById('addConfirmPassword').dispatchEvent(new Event('input'));
            }
        });
        
        // Username availability check for add user modal
        let addUsernameTimeout;
        document.getElementById('addUsername').addEventListener('input', function() {
            const username = this.value.trim();
            
            clearTimeout(addUsernameTimeout);
            addUsernameTimeout = setTimeout(async () => {
                if (username.length > 0) {
                    try {
                        const response = await fetch('api.php?action=check_username', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({ username: username })
                        });
                        
                        const data = await response.json();
                        
                        if (data.exists) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Username Taken',
                                text: 'This username is already in use. Please choose another one.',
                                confirmButtonColor: '#6c757d'
                            });
                            document.getElementById('addUsername').value = '';
                        }
                    } catch (error) {
                        console.log('Username check failed');
                    }
                }
            }, 500);
        });
        
        // Refresh users
        function refreshUsers() {
            document.getElementById('loading').style.display = 'flex';
            document.getElementById('usersTable').style.display = 'none';
            document.getElementById('noUsers').style.display = 'none';
            loadUsers();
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
        
        // Reset password indicators when modal is closed
        document.getElementById('addUserModal').addEventListener('hidden.bs.modal', function() {
            document.getElementById('passwordMatchIndicator').style.display = 'none';
            document.getElementById('passwordMismatchIndicator').style.display = 'none';
        });
        
        // Initialize page
        window.addEventListener('load', checkAuthAndLoadUsers);
    </script>
</body>
</html>

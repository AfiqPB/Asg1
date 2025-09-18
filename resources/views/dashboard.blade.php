<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management CRUD System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: #333;
            min-height: 100vh;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .container {
            width: 100%;
            max-width: 900px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            margin-top: 20px;
        }
        
        header {
            background: linear-gradient(90deg, #ff7e5f 0%, #feb47b 100%);
            color: white;
            padding: 25px;
            text-align: center;
        }
        
        h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }
        
        .subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        
        .content {
            display: flex;
            flex-wrap: wrap;
            padding: 20px;
        }
        
        .form-section {
            flex: 1;
            min-width: 300px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            margin-right: 20px;
        }
        
        .users-section {
            flex: 1;
            min-width: 300px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            max-height: 500px;
            overflow-y: auto;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #444;
        }
        
        input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        input:focus {
            border-color: #6a11cb;
            outline: none;
            box-shadow: 0 0 0 3px rgba(106, 17, 203, 0.2);
        }
        
        .btn-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        button {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-create {
            background: linear-gradient(to right, #00b09b, #96c93d);
            color: white;
        }
        
        .btn-update {
            background: linear-gradient(to right, #ff7e5f, #feb47b);
            color: white;
        }
        
        .btn-delete {
            background: linear-gradient(to right, #ff416c, #ff4b2b);
            color: white;
        }
        
        .btn-clear {
            background: linear-gradient(to right, #8e9eab, #eef2f3);
            color: #444;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }
        
        button:active {
            transform: translateY(0);
        }
        
        .user-card {
            background: white;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            border-left: 5px solid #6a11cb;
            transition: transform 0.3s;
        }
        
        .user-card:hover {
            transform: translateX(5px);
        }
        
        .user-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .user-id {
            background: #6a11cb;
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
        }
        
        .user-name {
            font-size: 18px;
            font-weight: 700;
            color: #333;
        }
        
        .user-email {
            color: #666;
            word-break: break-all;
        }
        
        .user-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        
        .action-btn {
            padding: 8px 12px;
            font-size: 14px;
        }
        
        .search-box {
            margin-bottom: 20px;
            position: relative;
        }
        
        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
        }
        
        .search-box input {
            padding-left: 40px;
        }
        
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 8px;
            color: white;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transform: translateX(100%);
            transition: transform 0.3s ease-in-out;
            z-index: 1000;
        }
        
        .notification.show {
            transform: translateX(0);
        }
        
        .notification.success {
            background: linear-gradient(to right, #00b09b, #96c93d);
        }
        
        .notification.error {
            background: linear-gradient(to right, #ff416c, #ff4b2b);
        }
        
        .empty-state {
            text-align: center;
            padding: 30px;
            color: #777;
        }
        
        .empty-state i {
            font-size: 50px;
            margin-bottom: 15px;
            color: #ccc;
        }
        
        @media (max-width: 768px) {
            .content {
                flex-direction: column;
            }
            
            .form-section {
                margin-right: 0;
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>User Management System</h1>
            <p class="subtitle">Create, Read, Update & Delete Users</p>
        </header>
        
        <div class="content">
            <div class="form-section">
                <h2><i class="fas fa-user-edit"></i> User Form</h2>
                <form id="userForm">
                    <div class="form-group">
                        <label for="userId">ID</label>
                        <input type="text" id="userId" placeholder="Enter user ID" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="userName">Full Name</label>
                        <input type="text" id="userName" placeholder="Enter full name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="userEmail">Email Address</label>
                        <input type="email" id="userEmail" placeholder="Enter email address" required>
                    </div>
                    
                    <div class="btn-group">
                        <button type="submit" class="btn-create">
                            <i class="fas fa-plus-circle"></i> Create
                        </button>
                        <button type="button" id="updateBtn" class="btn-update">
                            <i class="fas fa-sync-alt"></i> Update
                        </button>
                        <button type="button" id="clearBtn" class="btn-clear">
                            <i class="fas fa-broom"></i> Clear
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="users-section">
                <h2><i class="fas fa-users"></i> Users List</h2>
                
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" placeholder="Search users...">
                </div>
                
                <div id="usersList">
                    <!-- Users will be displayed here -->
                    <div class="empty-state">
                        <i class="fas fa-user-slash"></i>
                        <p>No users found. Add some users to get started!</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div id="notification" class="notification"></div>

    <script>
        // Data storage
        let users = JSON.parse(localStorage.getItem('users')) || [];
        let currentUserId = null;
        
        // DOM elements
        const userForm = document.getElementById('userForm');
        const userIdInput = document.getElementById('userId');
        const userNameInput = document.getElementById('userName');
        const userEmailInput = document.getElementById('userEmail');
        const usersList = document.getElementById('usersList');
        const searchInput = document.getElementById('searchInput');
        const updateBtn = document.getElementById('updateBtn');
        const clearBtn = document.getElementById('clearBtn');
        const notification = document.getElementById('notification');
        
        // Initialize
        function init() {
            renderUsers();
            
            // Event listeners
            userForm.addEventListener('submit', createUser);
            updateBtn.addEventListener('click', updateUser);
            clearBtn.addEventListener('click', clearForm);
            searchInput.addEventListener('input', renderUsers);
        }
        
        // Show notification
        function showNotification(message, type = 'success') {
            notification.textContent = message;
            notification.className = `notification ${type}`;
            notification.classList.add('show');
            
            setTimeout(() => {
                notification.classList.remove('show');
            }, 3000);
        }
        
        // Create a new user
        function createUser(e) {
            e.preventDefault();
            
            const id = userIdInput.value.trim();
            const name = userNameInput.value.trim();
            const email = userEmailInput.value.trim();
            
            // Validate inputs
            if (!id || !name || !email) {
                showNotification('Please fill in all fields', 'error');
                return;
            }
            
            // Check if ID already exists
            if (users.some(user => user.id === id)) {
                showNotification('User ID already exists', 'error');
                return;
            }
            
            // Validate email format
            if (!isValidEmail(email)) {
                showNotification('Please enter a valid email address', 'error');
                return;
            }
            
            // Add user to array
            users.push({ id, name, email });
            
            // Save to localStorage
            saveUsers();
            
            // Re-render user list
            renderUsers();
            
            // Clear form
            clearForm();
            
            // Show success message
            showNotification('User created successfully!');
        }
        
        // Read and render users
        function renderUsers() {
            const searchTerm = searchInput.value.toLowerCase();
            
            // Filter users based on search term
            const filteredUsers = users.filter(user => 
                user.id.toLowerCase().includes(searchTerm) ||
                user.name.toLowerCase().includes(searchTerm) ||
                user.email.toLowerCase().includes(searchTerm)
            );
            
            // Clear users list
            usersList.innerHTML = '';
            
            if (filteredUsers.length === 0) {
                usersList.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-user-slash"></i>
                        <p>No users found. Try a different search or add new users!</p>
                    </div>
                `;
                return;
            }
            
            // Add users to list
            filteredUsers.forEach(user => {
                const userElement = document.createElement('div');
                userElement.className = 'user-card';
                userElement.innerHTML = `
                    <div class="user-header">
                        <span class="user-name">${user.name}</span>
                        <span class="user-id">ID: ${user.id}</span>
                    </div>
                    <div class="user-email">
                        <i class="fas fa-envelope"></i> ${user.email}
                    </div>
                    <div class="user-actions">
                        <button class="action-btn btn-update" data-id="${user.id}">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button class="action-btn btn-delete" data-id="${user.id}">
                            <i class="fas fa-trash-alt"></i> Delete
                        </button>
                    </div>
                `;
                
                usersList.appendChild(userElement);
            });
            
            // Add event listeners to action buttons
            document.querySelectorAll('.btn-edit').forEach(btn => {
                btn.addEventListener('click', () => editUser(btn.dataset.id));
            });
            
            document.querySelectorAll('.btn-delete').forEach(btn => {
                btn.addEventListener('click', () => deleteUser(btn.dataset.id));
            });
        }
        
        // Edit user (populate form)
        function editUser(id) {
            const user = users.find(user => user.id === id);
            
            if (user) {
                userIdInput.value = user.id;
                userNameInput.value = user.name;
                userEmailInput.value = user.email;
                
                // Make ID field read-only when editing
                userIdInput.setAttribute('readonly', true);
                
                // Set current user ID
                currentUserId = user.id;
            }
        }
        
        // Update user
        function updateUser() {
            if (!currentUserId) {
                showNotification('Please select a user to edit first', 'error');
                return;
            }
            
            const name = userNameInput.value.trim();
            const email = userEmailInput.value.trim();
            
            // Validate inputs
            if (!name || !email) {
                showNotification('Please fill in all fields', 'error');
                return;
            }
            
            // Validate email format
            if (!isValidEmail(email)) {
                showNotification('Please enter a valid email address', 'error');
                return;
            }
            
            // Find user and update
            const userIndex = users.findIndex(user => user.id === currentUserId);
            
            if (userIndex !== -1) {
                users[userIndex].name = name;
                users[userIndex].email = email;
                
                // Save to localStorage
                saveUsers();
                
                // Re-render user list
                renderUsers();
                
                // Clear form
                clearForm();
                
                // Show success message
                showNotification('User updated successfully!');
            }
        }
        
        // Delete user
        function deleteUser(id) {
            if (confirm('Are you sure you want to delete this user?')) {
                // Filter out the user
                users = users.filter(user => user.id !== id);
                
                // Save to localStorage
                saveUsers();
                
                // Re-render user list
                renderUsers();
                
                // Clear form if the deleted user was being edited
                if (currentUserId === id) {
                    clearForm();
                }
                
                // Show success message
                showNotification('User deleted successfully!');
            }
        }
        
        // Clear form
        function clearForm() {
            userForm.reset();
            userIdInput.removeAttribute('readonly');
            currentUserId = null;
        }
        
        // Save users to localStorage
        function saveUsers() {
            localStorage.setItem('users', JSON.stringify(users));
        }
        
        // Validate email format
        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }
        
        // Initialize the app
        init();
       
    </script>
</body>
</html>
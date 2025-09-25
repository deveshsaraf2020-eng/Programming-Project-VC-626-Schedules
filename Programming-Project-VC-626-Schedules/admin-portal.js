// Admin Portal JavaScript - Perfect & Functional

// Global variables
let currentUser = null;
let users = [];
let activeDropdown = null;

// DOM Content Loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeEventListeners();
    initializeSearch();
    initializeUserData();
});

// Initialize event listeners
function initializeEventListeners() {
    // Search functionality
    const searchInput = document.getElementById('searchUsers');
    if (searchInput) {
        searchInput.addEventListener('input', handleSearch);
    }

    // Close dropdowns when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.more-options-btn') && !e.target.closest('.options-dropdown')) {
            closeAllDropdowns();
        }
    });
}

// Initialize search functionality
function initializeSearch() {
    const searchInput = document.getElementById('searchUsers');
    if (searchInput) {
        searchInput.addEventListener('input', handleSearch);
    }
}

// Initialize user data from PHP
function initializeUserData() {
    // Get all user cards and store their data
    const userCards = document.querySelectorAll('.user-card');
    userCards.forEach(card => {
        const userId = card.dataset.userId;
        const userName = card.querySelector('h3').textContent;
        const userEmail = card.querySelector('.user-email').textContent;
        const userRole = card.querySelector('.role-tag').textContent;
        const userStatus = card.querySelector('.status-tag').textContent;
        
        users.push({
            id: userId,
            name: userName,
            email: userEmail,
            role: userRole,
            status: userStatus,
            element: card
        });
    });
}

// Handle search functionality
function handleSearch(e) {
    const searchTerm = e.target.value.toLowerCase();
    
    users.forEach(user => {
        const matches = user.name.toLowerCase().includes(searchTerm) || 
                       user.email.toLowerCase().includes(searchTerm) || 
                       user.role.toLowerCase().includes(searchTerm) ||
                       user.status.toLowerCase().includes(searchTerm);
        
        user.element.style.display = matches ? 'flex' : 'none';
    });
}

// Toggle add user form visibility
function toggleAddUserForm() {
    const addUserSection = document.getElementById('addUserSection');
    const addUserBtn = document.querySelector('.add-user-btn');
    
    if (addUserSection.style.display === 'none') {
        addUserSection.style.display = 'block';
        addUserBtn.innerHTML = '<i class="fas fa-times"></i> Hide Form';
        addUserBtn.style.background = '#6c757d';
        
        // Initialize form submission handler when form is shown
        handleAddUserForm();
    } else {
        addUserSection.style.display = 'none';
        addUserBtn.innerHTML = '<i class="fas fa-user-plus"></i> Add User';
        addUserBtn.style.background = '#e74c3c';
    }
}

// Handle add user form submission
function handleAddUserForm() {
    const form = document.querySelector('.add-user-form');
    if (form) {
        // Remove existing event listener to avoid duplicates
        form.removeEventListener('submit', handleAddUserSubmit);
        form.addEventListener('submit', handleAddUserSubmit);
    }
}

// Add user form submit handler
async function handleAddUserSubmit(e) {
    e.preventDefault();
    
    const formData = {
        name: document.getElementById('fullName').value,
        username: document.getElementById('username').value,
        email: document.getElementById('email').value,
        role: document.getElementById('role').value,
        contact: document.getElementById('contact').value
    };
    
    try {
        const response = await fetch('api/users/add.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(formData)
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification('User added successfully!', 'success');
            
            // Show temporary password in alert
            setTimeout(() => {
                alert(`User Added Successfully!\n\nTemporary Password: ${result.temp_password}\n\nPlease save this password and share it with the user securely.`);
            }, 1000);
            
            // Refresh the page to show new user
            window.location.reload();
        } else {
            showNotification(result.message || 'Failed to add user', 'error');
        }
    } catch (error) {
        console.error('Error adding user:', error);
        showNotification('Error adding user. Please try again.', 'error');
    }
}

// Toggle user status (activate/deactivate)
async function toggleUserStatus(userId, newStatus) {
    try {
        // Call API to update database
        const response = await fetch('api/users/update-status.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                user_id: userId,
                new_status: newStatus ? 1 : 0
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            // Update UI only after successful API call
            const userCard = document.querySelector(`[data-user-id="${userId}"]`);
            if (!userCard) return;
            
            const statusTag = userCard.querySelector('.status-tag');
            const actionBtn = userCard.querySelector('.deactivate-btn, .activate-btn');
            
            if (newStatus) {
                // Activate user
                statusTag.textContent = 'Active';
                statusTag.className = 'status-tag active';
                actionBtn.className = 'deactivate-btn';
                actionBtn.innerHTML = '<i class="fas fa-eye-slash"></i> Deactivate';
                actionBtn.onclick = () => toggleUserStatus(userId, false);
            } else {
                // Deactivate user
                statusTag.textContent = 'Inactive';
                statusTag.className = 'status-tag inactive';
                actionBtn.className = 'activate-btn';
                actionBtn.innerHTML = '<i class="fas fa-eye"></i> Activate';
                actionBtn.onclick = () => toggleUserStatus(userId, true);
            }
            
            // Update users array
            const userIndex = users.findIndex(u => u.id === userId);
            if (userIndex !== -1) {
                users[userIndex].status = newStatus ? 'Active' : 'Inactive';
            }
            
            showNotification(`User ${newStatus ? 'activated' : 'deactivated'} successfully!`, 'success');
        } else {
            showNotification(result.message || 'Failed to update user status', 'error');
        }
    } catch (error) {
        console.error('Error updating user status:', error);
        showNotification('Error updating user status. Please try again.', 'error');
    }
}

// Show more options dropdown
function showMoreOptions(userId) {
    // Close any existing dropdown
    closeAllDropdowns();
    
    // Create dropdown menu
    const userCard = document.querySelector(`[data-user-id="${userId}"]`);
    const moreOptionsBtn = userCard.querySelector('.more-options-btn');
    
    // Create new dropdown
    const dropdown = document.createElement('div');
    dropdown.className = 'options-dropdown';
    dropdown.style.cssText = `
        position: absolute;
        top: 100%;
        right: 0;
        background: white;
        border: 1px solid #ddd;
        border-radius: 6px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 1000;
        min-width: 160px;
        margin-top: 5px;
    `;
    
    dropdown.innerHTML = `
        <button onclick="editUser(${userId})" style="width: 100%; padding: 10px 15px; border: none; background: none; text-align: left; cursor: pointer; border-bottom: 1px solid #eee; font-size: 14px; color: #333;">
            <i class="fas fa-edit" style="margin-right: 10px; color: #666;"></i> Edit User
        </button>
        <button onclick="resetPassword(${userId})" style="width: 100%; padding: 10px 15px; border: none; background: none; text-align: left; cursor: pointer; font-size: 14px; color: #333;">
            <i class="fas fa-key" style="margin-right: 10px; color: #666;"></i> Reset Password
        </button>
    `;
    
    // Add hover effects to dropdown buttons
    const dropdownButtons = dropdown.querySelectorAll('button');
    dropdownButtons.forEach(btn => {
        btn.addEventListener('mouseenter', function() {
            this.style.background = '#f8f9fa';
        });
        btn.addEventListener('mouseleave', function() {
            this.style.background = 'none';
        });
    });
    
    // Position dropdown
    moreOptionsBtn.style.position = 'relative';
    moreOptionsBtn.appendChild(dropdown);
    
    // Store reference to active dropdown
    activeDropdown = dropdown;
    
    // Close dropdown when clicking outside
    setTimeout(() => {
        document.addEventListener('click', function closeDropdown(e) {
            if (!dropdown.contains(e.target) && !moreOptionsBtn.contains(e.target)) {
                closeAllDropdowns();
                document.removeEventListener('click', closeDropdown);
            }
        });
    }, 100);
}

// Close all dropdowns
function closeAllDropdowns() {
    if (activeDropdown) {
        activeDropdown.remove();
        activeDropdown = null;
    }
}

// Edit user
async function editUser(userId) {
    // Get current user data
    const userCard = document.querySelector(`[data-user-id="${userId}"]`);
    const userName = userCard.querySelector('h3').textContent;
    const userEmail = userCard.querySelector('.user-email').textContent;
    const userRole = userCard.querySelector('.role-tag').textContent.toLowerCase().replace(' ', '-');
    
    // Create edit modal
    const modal = document.createElement('div');
    modal.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10000;
    `;
    
    modal.innerHTML = `
        <div style="background: white; padding: 30px; border-radius: 8px; width: 90%; max-width: 500px; max-height: 90vh; overflow-y: auto;">
            <h2 style="margin-bottom: 20px; color: #333;">Edit User</h2>
            <form id="editUserForm">
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 500;">Full Name*</label>
                    <input type="text" id="editName" value="${userName}" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 500;">Email*</label>
                    <input type="email" id="editEmail" value="${userEmail}" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 500;">Role*</label>
                    <select id="editRole" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                        <option value="site-manager" ${userRole === 'site-manager' ? 'selected' : ''}>Site Manager</option>
                        <option value="site-worker" ${userRole === 'site-worker' ? 'selected' : ''}>Site Worker</option>
                    </select>
                </div>
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 500;">Contact*</label>
                    <input type="text" id="editContact" placeholder="Enter contact information" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                </div>
                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" onclick="closeEditModal()" style="padding: 10px 20px; background: #6c757d; color: white; border: none; border-radius: 4px; cursor: pointer;">Cancel</button>
                    <button type="submit" style="padding: 10px 20px; background: #e74c3c; color: white; border: none; border-radius: 4px; cursor: pointer;">Update User</button>
                </div>
            </form>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    // Handle form submission
    document.getElementById('editUserForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = {
            user_id: userId,
            name: document.getElementById('editName').value,
            email: document.getElementById('editEmail').value,
            role: document.getElementById('editRole').value,
            contact: document.getElementById('editContact').value
        };
        
        try {
            const response = await fetch('api/users/edit.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(formData)
            });
            
            const result = await response.json();
            
            if (result.success) {
                showNotification('User updated successfully!', 'success');
                
                // Update the user card in the UI
                updateUserCard(userId, formData);
                
                closeEditModal();
            } else {
                showNotification(result.message || 'Failed to update user', 'error');
            }
        } catch (error) {
            console.error('Error updating user:', error);
            showNotification('Error updating user. Please try again.', 'error');
        }
    });
    
    closeAllDropdowns();
}

// Close edit modal
function closeEditModal() {
    const modal = document.querySelector('div[style*="position: fixed"]');
    if (modal) {
        modal.remove();
    }
}

// Update user card in UI
function updateUserCard(userId, userData) {
    const userCard = document.querySelector(`[data-user-id="${userId}"]`);
    if (userCard) {
        userCard.querySelector('h3').textContent = userData.name;
        userCard.querySelector('.user-email').textContent = userData.email;
        userCard.querySelector('.role-tag').textContent = userData.role.replace('-', ' ');
        userCard.querySelector('.role-tag').className = `role-tag ${userData.role}`;
    }
}

// Reset user password
async function resetPassword(userId) {
    if (confirm('Are you sure you want to send a password reset email to this user?')) {
        try {
            const response = await fetch('api/users/reset-password.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ user_id: userId })
            });
            
            const result = await response.json();
            
            if (result.success) {
                showNotification('Password reset email sent successfully!', 'success');
                
                // For demo purposes, show the reset link
                // In production, this would be removed
                setTimeout(() => {
                    alert(`Password Reset Email Sent!\n\nA password reset email has been sent to the user.\n\nFor demo purposes, here's the reset link:\n${result.reset_link}\n\nThis link expires in 1 hour.`);
                }, 1000);
            } else {
                showNotification(result.message || 'Failed to send password reset email', 'error');
            }
        } catch (error) {
            console.error('Error sending password reset email:', error);
            showNotification('Error sending password reset email. Please try again.', 'error');
        }
    }
    closeAllDropdowns();
}


// Logout functionality
function logout() {
    if (confirm('Are you sure you want to logout?')) {
        showNotification('Logging out...', 'info');
        setTimeout(() => {
            // Redirect to logout handler
            window.location.href = 'functions/logout.php';
        }, 1500);
    }
}

// Show notification
function showNotification(message, type = 'info') {
    // Remove existing notification
    const existingNotification = document.querySelector('.notification');
    if (existingNotification) {
        existingNotification.remove();
    }
    
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 6px;
        color: white;
        font-weight: 500;
        z-index: 10000;
        animation: slideIn 0.3s ease forwards;
        max-width: 300px;
        word-wrap: break-word;
    `;
    
    // Set notification colors
    switch (type) {
        case 'success':
            notification.style.background = '#27ae60';
            break;
        case 'error':
            notification.style.background = '#e74c3c';
            break;
        case 'info':
            notification.style.background = '#3498db';
            break;
        default:
            notification.style.background = '#95a5a6';
    }
    
    notification.textContent = message;
    document.body.appendChild(notification);
    
    // Auto-hide after 5 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease forwards';
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 5000);
}

// Add CSS animations
function addAnimations() {
    if (!document.getElementById('admin-portal-animations')) {
        const style = document.createElement('style');
        style.id = 'admin-portal-animations';
        style.textContent = `
            @keyframes slideIn {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            
            @keyframes slideOut {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(100%);
                    opacity: 0;
                }
            }
            
            .user-card {
                transition: all 0.3s ease;
            }
            
            .user-card:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            }
            
            .btn, .logout-btn, .add-user-btn, .send-registration-btn, .cancel-btn {
                transition: all 0.3s ease;
            }
            
            .btn:hover, .logout-btn:hover, .add-user-btn:hover, .send-registration-btn:hover, .cancel-btn:hover {
                transform: translateY(-1px);
                box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            }
        `;
        document.head.appendChild(style);
    }
}

// Initialize animations
addAnimations();

// Export functions for global access
window.toggleAddUserForm = toggleAddUserForm;
window.toggleUserStatus = toggleUserStatus;
window.showMoreOptions = showMoreOptions;
window.editUser = editUser;
window.resetPassword = resetPassword;
window.logout = logout;
window.closeEditModal = closeEditModal;

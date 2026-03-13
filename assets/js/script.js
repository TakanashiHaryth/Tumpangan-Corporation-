// Document ready function
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('#usersTableBody tr');
            
            tableRows.forEach(function(row) {
                // Assuming Name is the 2nd column (index 1)
                const nameCell = row.cells[1].textContent.toLowerCase();
                if (nameCell.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
    
    const genderFilter = document.getElementById('genderFilter');
    if (genderFilter) {
        genderFilter.addEventListener('change', function() {
            const selectedGender = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('#usersTableBody tr');
            
            tableRows.forEach(function(row) {
                const genderCell = row.cells[4] ? row.cells[4].textContent.toLowerCase() : ""; 
                
                if (selectedGender === '' || genderCell === selectedGender) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
    
    const gameFilter = document.getElementById('gameFilter');
    if (gameFilter) {
        gameFilter.addEventListener('change', function() {
            const selectedGame = this.value;
            const tableRows = document.querySelectorAll('#usersTableBody tr');
            
            tableRows.forEach(function(row) {
                const gameCell = row.cells[2].textContent; 
                
                if (selectedGame === '' || gameCell === selectedGame) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
    
    // Confirmation for delete actions
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(function(button) {
        button.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this item?')) {
                e.preventDefault();
            }
        });
    });
    
    // Gallery hover effects
    const galleryItems = document.querySelectorAll('.gallery-item');
    galleryItems.forEach(function(item) {
        item.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.02)';
            this.style.transition = 'transform 0.3s ease';
        });
        
        item.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });
});

// Form validation for registration
function validateRegistrationForm() {
    const name = document.getElementById('name').value;
    const age = document.getElementById('age').value;
    const email = document.getElementById('email').value;
    const gender = document.querySelector('[name="gender"]').value; 
    const game = document.getElementById('game').value;
    
    if (!name || !age || !email || !gender || !game) {
        alert('Please fill in all required fields.');
        return false;
    }
    
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alert('Please enter a valid email address.');
        return false;
    }
    
    if (age < 18 || age > 100) {
        alert('Age must be between 18 and 100.');
        return false;
    }
    
    return true;
}

function validateLoginForm() {
    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;
    
    if (!username || !password) {
        alert('Please enter both username and password.');
        return false;
    }
    
    return true;
}

function validateCatalogueForm() {
    const title = document.getElementById('title').value;
    
    if (!title) {
        alert('Please enter a title for the catalogue item.');
        return false;
    }
    
    return true;
}
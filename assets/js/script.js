
document.addEventListener('DOMContentLoaded', function() {
    

    const loginForm = document.getElementById('login-form');
    const registerForm = document.getElementById('register-form');
    const showRegisterBtn = document.getElementById('show-register');
    const showLoginBtn = document.getElementById('show-login');
    
    if (showRegisterBtn && showLoginBtn) {
        showRegisterBtn.addEventListener('click', function(e) {
            e.preventDefault();
            loginForm.classList.add('d-none');
            registerForm.classList.remove('d-none');
        });
        
        showLoginBtn.addEventListener('click', function(e) {
            e.preventDefault();
            registerForm.classList.add('d-none');
            loginForm.classList.remove('d-none');
        });
    }
    
    
    const dateInputs = document.querySelectorAll('.date-picker');
    if (dateInputs.length > 0) {
        dateInputs.forEach(input => {
            input.valueAsDate = new Date();
        });
    }
    
    
    const colorPicker = document.getElementById('category-color');
    const colorPreview = document.getElementById('color-preview');
    
    if (colorPicker && colorPreview) {
        colorPicker.addEventListener('input', function() {
            colorPreview.style.backgroundColor = this.value;
        });
        
      
        colorPreview.style.backgroundColor = colorPicker.value;
    }
    

    const transactionType = document.getElementById('transaction-type');
    const categorySelect = document.getElementById('category-id');
    
    if (transactionType && categorySelect) {
        transactionType.addEventListener('change', function() {
            const selectedType = this.value;
            
            
            const options = categorySelect.querySelectorAll('option');
            
            options.forEach(option => {
                if (option.value === '') {
                    return; 
                }
                
                const optionType = option.getAttribute('data-type');
                
                if (selectedType === '' || optionType === selectedType) {
                    option.style.display = '';
                } else {
                    option.style.display = 'none';
                }
            });
            
            
            if (categorySelect.selectedOptions[0].style.display === 'none') {
                categorySelect.value = '';
            }
        });
        
        
        if (transactionType.value) {
            transactionType.dispatchEvent(new Event('change'));
        }
    }
    
    
    initCharts();
});


function initCharts() {
   
    const expenseBreakdownChart = document.getElementById('expense-breakdown-chart');
    if (expenseBreakdownChart) {
        const labels = JSON.parse(expenseBreakdownChart.getAttribute('data-labels'));
        const values = JSON.parse(expenseBreakdownChart.getAttribute('data-values'));
        const colors = JSON.parse(expenseBreakdownChart.getAttribute('data-colors'));
        
        new Chart(expenseBreakdownChart, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: values,
                    backgroundColor: colors,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right'
                    }
                }
            }
        });
    }
    
    
    const monthlyComparisonChart = document.getElementById('monthly-comparison-chart');
    if (monthlyComparisonChart) {
        const months = JSON.parse(monthlyComparisonChart.getAttribute('data-months'));
        const incomeData = JSON.parse(monthlyComparisonChart.getAttribute('data-income'));
        const expenseData = JSON.parse(monthlyComparisonChart.getAttribute('data-expense'));
        const savingsData = JSON.parse(monthlyComparisonChart.getAttribute('data-savings'));
        
        new Chart(monthlyComparisonChart, {
            type: 'bar',
            data: {
                labels: months,
                datasets: [
                    {
                        label: 'Income',
                        data: incomeData,
                        backgroundColor: 'rgba(39, 174, 96, 0.7)',
                        borderColor: 'rgba(39, 174, 96, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Expense',
                        data: expenseData,
                        backgroundColor: 'rgba(231, 76, 60, 0.7)',
                        borderColor: 'rgba(231, 76, 60, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Savings',
                        data: savingsData,
                        backgroundColor: 'rgba(52, 152, 219, 0.7)',
                        borderColor: 'rgba(52, 152, 219, 1)',
                        borderWidth: 1,
                        type: 'line'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '$' + value;
                            }
                        }
                    }
                }
            }
        });
    }
}


function confirmDelete(message) {
    return confirm(message || 'Are you sure you want to delete this item?');
}







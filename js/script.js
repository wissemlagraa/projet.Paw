// Attendance System - JavaScript/jQuery Functions

$(document).ready(function() {
    // Initialize tooltips or any global functionality
    console.log('Attendance System Loaded');
    
    // Add smooth scrolling for anchor links
    $('a[href^="#"]').on('click', function(event) {
        var target = $(this.getAttribute('href'));
        if( target.length ) {
            event.preventDefault();
            $('html, body').stop().animate({
                scrollTop: target.offset().top
            }, 1000);
        }
    });
    
    // Add fade-in animation for tables
    $('table').hide().fadeIn(500);
    
    // Add hover effects for buttons
    $('.btn').hover(
        function() {
            $(this).css('transform', 'translateY(-2px)');
        },
        function() {
            $(this).css('transform', 'translateY(0)');
        }
    );
    
    // Form validation helper
    $('form').on('submit', function(e) {
        const requiredFields = $(this).find('[required]');
        let isValid = true;
        
        requiredFields.each(function() {
            if (!$(this).val()) {
                isValid = false;
                $(this).css('border-color', '#f56565');
            } else {
                $(this).css('border-color', '#e2e8f0');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Please fill in all required fields');
        }
    });
    
    // Auto-reset form field borders on input
    $('input, select').on('input change', function() {
        if ($(this).val()) {
            $(this).css('border-color', '#e2e8f0');
        }
    });
    
    // Add loading state to buttons on form submit
    $('form').on('submit', function() {
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.text();
        submitBtn.prop('disabled', true).text('Saving...');
        
        // Re-enable after 3 seconds as fallback (in case of error)
        setTimeout(function() {
            submitBtn.prop('disabled', false).text(originalText);
        }, 3000);
    });
    
    // Add confirmation for delete actions
    $(document).on('click', '.btn-danger', function(e) {
        if (!confirm('Are you sure you want to delete this item?')) {
            e.preventDefault();
            return false;
        }
    });
    
    // Add success notification (simple alert for now, can be enhanced)
    function showNotification(message, type = 'success') {
        // You can enhance this with a toast notification library
        if (type === 'success') {
            console.log('Success: ' + message);
        } else {
            console.error('Error: ' + message);
        }
    }
    
    // Make notification function globally available
    window.showNotification = showNotification;
    
    // Add date formatting helper
    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    }
    
    // Make formatDate globally available
    window.formatDate = formatDate;
    
    // Add number formatting helper
    function formatNumber(num) {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }
    
    // Make formatNumber globally available
    window.formatNumber = formatNumber;
    
    // Add AJAX error handler
    $(document).ajaxError(function(event, xhr, settings, thrownError) {
        console.error('AJAX Error:', {
            url: settings.url,
            status: xhr.status,
            error: thrownError
        });
        
        if (xhr.status === 0) {
            alert('Network error. Please check your connection.');
        } else if (xhr.status === 404) {
            alert('Resource not found. Please check the URL.');
        } else if (xhr.status === 500) {
            alert('Server error. Please try again later.');
        } else {
            alert('An error occurred: ' + thrownError);
        }
    });
    
    // Add success handler for AJAX requests
    $(document).ajaxSuccess(function(event, xhr, settings) {
        if (xhr.status === 200) {
            console.log('AJAX Success:', settings.url);
        }
    });
    
    // Add keyboard shortcuts
    $(document).keydown(function(e) {
        // ESC to close modals
        if (e.keyCode === 27) {
            $('.modal').hide();
        }
        
        // Ctrl/Cmd + S to save (when in a form)
        if ((e.ctrlKey || e.metaKey) && e.keyCode === 83) {
            e.preventDefault();
            const activeForm = $('form:visible');
            if (activeForm.length) {
                activeForm.submit();
            }
        }
    });
    
    // Add table row highlight on hover
    $('tbody tr').hover(
        function() {
            $(this).css('background-color', '#f7fafc');
        },
        function() {
            $(this).css('background-color', '');
        }
    );
    
    // Add input focus effects
    $('input, select, textarea').focus(function() {
        $(this).parent().addClass('focused');
    }).blur(function() {
        $(this).parent().removeClass('focused');
    });
});

// Utility function to show loading spinner
function showLoading(element) {
    $(element).addClass('loading');
}

function hideLoading(element) {
    $(element).removeClass('loading');
}

// Utility function to format JSON responses
function handleAPIResponse(response, successCallback, errorCallback) {
    if (response.success) {
        if (successCallback) successCallback(response);
    } else {
        if (errorCallback) {
            errorCallback(response);
        } else {
            alert('Error: ' + (response.error || 'Unknown error occurred'));
        }
    }
}

// Make utility functions globally available
window.showLoading = showLoading;
window.hideLoading = hideLoading;
window.handleAPIResponse = handleAPIResponse;


$(document).ready(function() {
    $('#registrationForm').submit(function(e) {
        e.preventDefault();

        var btn = $('#submitBtn');
        var originalText = btn.html();

        btn.addClass('loading').html('Processing Application...');

        var formData = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: 'submit.php',
            data: formData,
            success: function(response) {
                setTimeout(function(){
                    $('#registrationForm').fadeOut(300, function(){
                        $('#resultContainer').html(response).fadeIn();
                    });
                }, 1000); 
            },
            error: function() {
                alert('Connection error. Please try again.');
                btn.removeClass('loading').html(originalText);
            }
        });
    });
});
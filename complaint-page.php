<?php
/**
 * Template Name: Complaint Form
 */
get_header();
session_start();

// ✅ Enqueue AJAX Script
add_action('wp_footer', function() {
    ?>
    <script type="text/javascript">
    jQuery(document).ready(function($){
        // Send OTP
        
        $('#submit-btn').prop('disabled', true);
          
           let timer;
        let countdown = 60;

        function startTimer(){
            countdown = 60;
            $('#send-otp').prop('disabled', true).text('Resend OTP (' + countdown + 's)');
            timer = setInterval(function(){
                countdown--;
                $('#send-otp').text('Resend OTP (' + countdown + 's)');
                if(countdown <= 0){
                    resetTimer();
                }
            }, 1000);
        }

        function resetTimer(){
            clearInterval(timer);
            $('#send-otp').prop('disabled', false).text('Send OTP');
        }
          
        $('#send-otp').on('click', function(e){
            e.preventDefault();
            var email = $('#email').val();
            if(email === ''){
                alert('Please enter an email first');
                return;
            }
             startTimer();
            $.ajax({
                url: "<?php echo admin_url('admin-ajax.php'); ?>",
                type: 'POST',
                data: {
                    action: 'send_otp_email',
                    email: email
                },
                success: function(response){
                    alert(response.data.message);
                    if(response.success){
                        $('#otp-section').show();
                    }else{
                         resetTimer();
                    }
                },
                error: function(){
                    alert('Error sending OTP.');
                    resetTimer();
                }
            });
        });

        // Verify OTP
        $('#verify-otp-btn').on('click', function(e){
            e.preventDefault();
            var otp = $('#otp').val();
            $.ajax({
                url: "<?php echo admin_url('admin-ajax.php'); ?>",
                type: 'POST',
                data: {
                    action: 'verify_otp_email',
                    otp: otp
                },
                success: function(response){
                    alert(response.data.message);
                    if(response.success){
                        $('#email').prop('readonly', true);
                        $('#send-otp').prop('disabled', true);
                        $('#otp-section').hide();
                        $('#otp_verified').val('1');
                         $('#submit-btn').prop('disabled', false);
                        
                        
                    }
                }
            });
        });
        
        $('#phone_number').on('input', function(){
            let val = $(this).val().replace(/\D/g, '');
            if(val.length < 10){
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid');
            }
        });
         $('form').on('submit', function(e){
            let phone = $('#phone_number').val().replace(/\D/g, '');
            if(phone.length < 10){
                alert('Please enter a valid 10-digit phone number.');
                e.preventDefault();
            }
            if($('#otp_verified').val() !== '1'){
                alert('Please verify your email before submitting the form.');
                e.preventDefault();
            }
        });
    });
    </script>
    <?php
});

?>
<div class="wrapper">
    <div class="container-fluid default_page">
        
         <h1 class="text-center mt-4 mb-4 my-4">Having Hiccups in your home interior <br> we are attching in next 48 hrs</h1>
        <form action="<?= esc_url($_SERVER['REQUEST_URI']);?>" method="post" enctype="multipart/form-data">
           <div class="complaint-form">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="problem"><?php esc_html_e('Problem', 'ci');?></label>
                        <textarea name="problem" id="problem" class="form-control" required></textarea>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="area_furniture"><?php esc_html_e('Area/ Furniture');?></label>
                        <input type="text" name="area_furniture" id="area_furniture" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" id="name" class="form-control" name="name" required>
                    </div>                    
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="project_name"><?php esc_html_e('Project/ Apartment name');?></label>
                        <input type="text" id="project_name" class="form-control" name="project_name" required>
                    </div>                    
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="flat_no"><?php esc_html_e('Flat / House no');?></label>
                        <input type="text" id="flat_no" class="form-control" name="flat_no" required>
                    </div>                    
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="phone_number">Phone</label>
                        <input type="tel" id="phone_number" class="form-control" name="phone_number" required>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <div class="d-flex gap-3">
                            <input type="email" class="form-control" id="email" name="email" required>
                            <button id="send-otp" class="btn btn-secondary" type="button">Send OTP</button>
                        </div>
                        <div id="otp-section" style="display:none;" class="mt-2">
                            <input type="text" id="otp" class="form-control mb-2" placeholder="Enter OTP">
                            <button id="verify-otp-btn" type="button" class="btn btn-success btn-sm">Verify OTP</button>
                        </div>
                    </div>
                </div>

                <input type="hidden" id="otp_verified" name="otp_verified" value="0">

                <div class="col-md-12">
                    <div class="form-group">
                        <label for="upload-file">Upload File (optional)</label>
                        <input type="file" name="upload-file" id="upload-file" class="form-control">
                    </div>
                </div>

                <div class="col-md-12 text-right">
                    <input type="submit" id="submit-btn" name="submit_complaint" value="Submit your query" class="btn btn-primary">
                </div>
                
                      <?php
                if($_SESSION['complaint_success'] == true){
                    echo '<div class="container"><div class="alert alert-success text-center mt-3">✅ Complaint sent successfully!</div></div>';
                    session_destroy();
                }
                ?>


            </div>
           </div>
       </form>
    </div>
</div>

<?php get_footer(); ?>

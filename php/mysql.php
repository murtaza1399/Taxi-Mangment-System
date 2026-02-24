<?php
        $con = mysqli_connect("localhost","root","","con");
        if(isset($_POST["cname"])){
            $get_name = $_POST["cname"];
            $get_email = $_POST["cemail"];
            $get_subject = $_POST["csubject"];
            $get_msg = $_POST["cmessage"];
            
            $sql = "insert into msg  
            values('$get_name','$get_email','$get_subject','$get_msg')";
        
            if(mysqli_query($con,$sql)==true){
                header("location:conn.php");
            }else{
                
                echo mysqli_error($con);
            }
            
        }
        mysqli_close($con);
    
   
?>

<form method="post">
								<div class="row">	
									<div class="col-lg-6 form-group">
										<input name="cname" placeholder="Enter your name" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Enter your name'" class="common-input mb-20 form-control" required="" type="text"><br>
									
										<input name="cemail" placeholder="Enter email address" pattern="[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{1,63}$" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Enter email address'" class="common-input mb-20 form-control" required="" type="email"><br>

										<input name="csubject" placeholder="Enter subject" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Enter subject'" class="common-input mb-20 form-control" required="" type="text"><br>
									</div>
									<div class="col-lg-6 form-group">
										<textarea class="common-textarea form-control" name="cmessage" placeholder="Enter Messege" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Enter Messege'" required=""></textarea><br>				
									</div>
									<div class="col-lg-12"><div class="alert-msg" style="text-align: left;"></div>
										<button class="genric-btn primary">Send Message</button>											
									</div>
									
								</div>
							</form>	
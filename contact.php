<?php
include_once('hms/include/config.php');
if(isset($_POST['submit']))
{
    $name = $_POST['fullname'];
    $email = $_POST['emailid'];
    $mobileno = $_POST['mobileno'];
    $dscrption = $_POST['description'];
    $query = mysqli_query($con, "insert into tblcontactus(fullname,email,contactno,message) value('$name','$email','$mobileno','$dscrption')");
    echo "<script>alert('tu información se envió exitosamente');</script>";
    echo "<script>window.location.href ='contact.php'</script>";
}
?>
<!DOCTYPE HTML>
<html>
<head>
    <title>Hospital Medicate | Contáctanos</title>
    <link href="css/style.css" rel="stylesheet" type="text/css" media="all" />
    <link href='https://fonts.googleapis.com/css?family=Ropa+Sans' rel='stylesheet' type='text/css'>
</head>
<body>
    <!--start-wrap-->
    <!--start-header-->
    <div class="header">
        <div class="wrap">
            <!--start-logo-->
            <div class="logo">
                <a href="index.html" style="font-size: 30px;">Hospital Medicate</a>
            </div>
            <!--end-logo-->
            <!--start-top-nav-->
            <div class="top-nav">
                <ul>
                    <li><a href="index.html">Inicio</a></li>
                </ul>
            </div>
            <div class="clear"></div>
            <!--end-top-nav-->
        </div>
    </div>
    <div class="clear"></div>
    <!--end-header-->
    <div class="wrap">
        <div class="contact">
            <div class="section group">
                <div class="col span_1_of_3">
                    <div class="company_address">
                        <h2>Dirección:</h2>
                        <p>Ciudad satélite,</p>
                        <p>22-56-2-9,</p>
                        <p>Bolivia</p>
                        <p>Teléfono: 61200497</p>
                        <p>Fax: (000) 000 00 00 0</p>
                        <p>email: <span>medicate@mycompany.com</span></p>
                    </div>
                </div>
                <div class="col span_2_of_3">
                    <div class="contact-form">
                        <h2>Contáctanos</h2>
                        <form name="contactus" method="post">
                            <div>
                                <span><label>Nombre</label></span>
                                <span><input type="text" name="fullname" required value=""></span>
                            </div>
                            <div>
                                <span><label>e-mail</label></span>
                                <span><input type="email" name="emailid" required value=""></span>
                            </div>
                            <div>
                                <span><label>Teléfono</label></span>
                                <span><input type="text" name="mobileno" required value=""></span>
                            </div>
                            <div>
                                <span><label>Descripción</label></span>
                                <span><textarea name="description" required></textarea></span>
                            </div>
                            <div>
                                <span><input type="submit" name="submit" value="Enviar"></span>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="clear"></div>
        </div>
    </div>
    <div class="footer">
        <div class="wrap">
            <div class="footer-left">
                <ul>
                    <li><a href="index.html">Inicio</a></li>
                </ul>
            </div>
            <div class="clear"></div>
        </div>
    </div>
    <!--end-wrap-->
</body>
</html>

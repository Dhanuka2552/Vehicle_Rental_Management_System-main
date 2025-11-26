<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['alogin']) == 0) {
    header('Location: index.php');
    exit();
} else { 
    $error = "";
    $msg = "";
    
    if(isset($_REQUEST['bid'])) {
        $bid = intval($_GET['bid']);
        $status = 1;
        $sql = "UPDATE rentals SET status=:status WHERE id=:bid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':status', $status, PDO::PARAM_INT);
        $query->bindParam(':bid', $bid, PDO::PARAM_INT);
        if ($query->execute()) {
            $msg = "Booking successfully marked as read.";
        } else {
            $error = "Failed to update booking status.";
        }
    }
?>
<!DOCTYPE HTML>
<html>
<head>
<title>Manage Rental Bookings</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<link href="css/bootstrap.min.css" rel='stylesheet' type='text/css' />
<link href="css/style.css" rel='stylesheet' type='text/css' />
<link rel="stylesheet" href="css/morris.css" type="text/css"/>
<link href="css/font-awesome.css" rel="stylesheet"> 
<script src="js/jquery-2.1.4.min.js"></script>
<link rel="stylesheet" type="text/css" href="css/table-style.css" />
<link rel="stylesheet" type="text/css" href="css/basictable.css" />
<script type="text/javascript" src="js/jquery.basictable.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
      $('#table').basictable();
    });
</script>
<link href='//fonts.googleapis.com/css?family=Roboto:700,500,300,100italic,100,400' rel='stylesheet' type='text/css'/>
<link href='//fonts.googleapis.com/css?family=Montserrat:400,700' rel='stylesheet' type='text/css'>
<link rel="stylesheet" href="css/icon-font.min.css" type='text/css' />
<style>
    .errorWrap {
        padding: 10px;
        margin: 0 0 20px 0;
        background: #fff;
        border-left: 4px solid #dd3d36;
        -webkit-box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
        box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
    }
    .succWrap{
        padding: 10px;
        margin: 0 0 20px 0;
        background: #fff;
        border-left: 4px solid #5cb85c;
        -webkit-box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
        box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
    }
</style>
</head> 
<body>
   <div class="page-container">
   <!--/content-inner-->
<div class="left-content">
       <div class="mother-grid-inner">
             <!--header start here-->
            <?php include('includes/header.php');?>
                      <div class="clearfix"> </div>  
                  </div>
<!--heder end here-->
<ol class="breadcrumb">
                 <li class="breadcrumb-item"><a href="dashboard.php">Home</a><i class="fa fa-angle-right"></i>Manage Rental Bookings</li>
             </ol>
<div class="agile-grids">   
                 <!-- tables -->
                <?php if(!empty($msg)){?><div class="succWrap"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php } else if(!empty($error)){?><div class="errorWrap"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php }?>
                <div class="agile-tables">
                    <div class="w3l-table-info">
                     <h2>Manage Rental Bookings</h2>
                        <table id="table">
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Full name</th>
                                <th>Mail</th>
                                <th>Phone</th>
                                <th>Car Model</th>
                                <th>Pickup Date</th>
                                <th>Return Date</th>
                                <th>Notes</th>
                                <th>Booking Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
<?php 
$sql = "SELECT * from rentals";
$query = $dbh->prepare($sql);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);

if($query->rowCount() > 0) {
    foreach($results as $result) { ?>
                            <tr>
                                <td width="120">#BOOK-<?php echo htmlentities($result->id);?></td>
                                <td><?php echo htmlentities($result->full_name);?></td>
                                <td><?php echo htmlentities($result->email);?></td>
                                <td><?php echo htmlentities($result->phone);?></td>
                                <td><?php echo htmlentities($result->car_model);?></td>
                                <td><?php echo htmlentities($result->pickup_date);?></td>
                                <td><?php echo htmlentities($result->return_date);?></td>
                                <td><?php echo htmlentities($result->notes);?></td>
                                <td><?php echo htmlentities($result->created_at);?></td>
                                <?php if(isset($result->status) && $result->status == 1) { ?>
                                    <td>Read</td>
                                <?php } else {?>
                                    <td><a href="manage-rental-bookings.php?bid=<?php echo htmlentities($result->id);?>" onclick="return confirm('Do you want to mark this as read?')" >Pending</a></td>
                                <?php } ?>
                            </tr>
<?php } } ?>
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>
<!-- script-for sticky-nav -->
        <script>
        $(document).ready(function() {
             var navoffeset=$(".header-main").offset().top;
             $(window).scroll(function(){
                 var scrollpos=$(window).scrollTop(); 
                 if(scrollpos >=navoffeset){
                     $(".header-main").addClass("fixed");
                 }else{
                     $(".header-main").removeClass("fixed");
                 }
             });
        });
        </script>
        <!-- /script-for sticky-nav -->
<!--inner block start here-->
<div class="inner-block">

</div>
<!--inner block end here-->
<!--copy rights start here-->
<?php include('includes/footer.php');?>
<!--COPY rights end here-->
</div>
</div>
  <!--//content-inner-->
         <!--/sidebar-menu-->
                         <?php include('includes/sidebarmenu.php');?>
                                 <div class="clearfix"></div>      
                             </div>
                             <script>
                             var toggle = true;
                                             
                             $(".sidebar-icon").click(function() {                 
                                 if (toggle)
                                 {
                                   $(".page-container").addClass("sidebar-collapsed").removeClass("sidebar-collapsed-back");
                                   $("#menu span").css({"position":"absolute"});
                                 }
                                 else
                                 {
                                   $(".page-container").removeClass("sidebar-collapsed").addClass("sidebar-collapsed-back");
                                   setTimeout(function() {
                                     $("#menu span").css({"position":"relative"});
                                   }, 400);
                                 }
                                                 
                                                 toggle = !toggle;
                                             });
                             </script>
<!--js -->
<script src="js/jquery.nicescroll.js"></script>
<script src="js/scripts.js"></script>
<!-- Bootstrap Core JavaScript -->
   <script src="js/bootstrap.min.js"></script>
   <!-- /Bootstrap Core JavaScript -->     
</body>
</html>
<?php } ?>

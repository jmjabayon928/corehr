<?php

include("db.php");
include("corehr-db.php");
include("fxns.php");

delete_inactive();

session_start();

if (isset($_SESSION['UserID'])) {
  // redirect the user to index page
  header("Location: index.php");
  exit();
} else {

  // get the company name
  $sql = "SELECT BusinessName, ClientID FROM account";
  $res = query($sql); $row = fetch_array($res); 
  $company = $row[0]; $ClientID = $row[1]; 
  free_result($res); 

  ?>
  <!DOCTYPE html>
  <html lang="en">

  <head>
    <meta charset="utf-8" />
    <!-- <link rel="icon" type="image/png" href="assets/img/icon.png"/> -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <title>
      Login Page 
    </title>
    <meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
    <!--     Fonts and icons     -->
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700|Roboto+Slab:400,700|Material+Icons" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css">
    <!-- CSS Files -->
    <link href="assets/css/material-dashboard.css?v=2.1.2" rel="stylesheet" />
  </head>

  <body class="off-canvas-sidebar">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-transparent navbar-absolute fixed-top text-white">
      <div class="container">
        <div class="navbar-wrapper">
          <a class="navbar-brand" href="javascript:;"><?php echo $company ?></a>
        </div>
        <button class="navbar-toggler" type="button" data-toggle="collapse" aria-controls="navigation-index" aria-expanded="false" aria-label="Toggle navigation">
          <span class="sr-only">Toggle navigation</span>
          <span class="navbar-toggler-icon icon-bar"></span>
          <span class="navbar-toggler-icon icon-bar"></span>
          <span class="navbar-toggler-icon icon-bar"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a href="timein.php" class="nav-link">
                <i class="material-icons">schedule</i>
                Time In / Out
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <!-- End Navbar -->
    <div class="wrapper wrapper-full-page">
      <div class="page-header login-page header-filter" filter-color="black" style="background-image: url('assets/img/login.jpg'); background-size: cover; background-position: top center;">
        <div class="container">
          <div class="row">
            <div class="col-lg-4 col-md-6 col-sm-8 ml-auto mr-auto">
              <?php
              // check if subscription is not expired
              $sql = "SELECT TO_DAYS(ValidUntil) FROM clients WHERE ClientID = '$ClientID'";
              $res = query2($sql); $row = fetch_array($res); $int_validty = $row[0];
              free_result($res); 

              // get to_days of curdate()
              $sql = "SELECT TO_DAYS(CURDATE())";
              $res = query($sql); $row = fetch_array($res); $int_sysdate = $row[0]; 
              free_result($res); 

              if ($int_validty >= $int_sysdate) {

                if (isset($_GET['error'])) {
                  if (isset($_GET['login_error'])) {
                    $login_error = $_GET['login_error'];
                    if ($login_error == 1) { $num_error = '1st'; 
                    } elseif ($login_error == 2) { $num_error = '2nd'; 
                    } elseif ($login_error == 3) { $num_error = '3rd'; 
                    } else { $num_error = $login_error.'th';
                    }
                  }
                  if ($_GET['error'] == 1) {
                    ?><div class="alert alert-warning" role="alert">Please enter both username and password!</div><?php
                  } elseif ($_GET['error'] == 2) {
                    ?><div class="alert alert-warning" role="alert">Username and password do not match!</div><?php
                  } elseif ($_GET['error'] == 3) {
                    ?><div class="alert alert-danger" role="alert">Account is LOCKED!</div>
                    <div class="alert alert-default" role="alert"><a href="reset_password.php"><b>Click to Reset Password</b></a></div><?php
                  } elseif ($_GET['error'] == 4) {
                    ?><div class="alert alert-danger" role="alert">Incorrect password! <?php echo $num_error ?> failed attempt.</div>
                    <div class="alert alert-warning" role="alert"><a href="reset.php"><b>Click to Reset Password</b></a></div><?php
                  } elseif ($_GET['error'] == 5) {
                    ?><div class="alert alert-warning" role="alert">There is an error in sessions or in users-table or in logs-table. Please contact the system administrator.</div><?php
                  }
                }
                if (isset($_GET['expire'])) {
                  ?><p class="change_link">You have been inactive for <?php echo number_format($_GET['expire'], 2) ?> minutes! You have been logged out. Please log in again.</p><?php
                }
                if (isset($_GET['mismatched'])) {
                  if ($_GET['mismatched'] == 1) {
                    ?><div class="alert alert-warning" role="alert">Mismatched User Sessions! <br />You have been logged out. Please log in again.</div><?php
                  } elseif ($_GET['mismatched'] == 2) {
                    ?><div class="alert alert-warning" role="alert">Mismatched User Keys! <br />You have been logged out. Please log in again.</div><?php
                  } elseif ($_GET['mismatched'] == 3) {
                    ?><div class="alert alert-warning" role="alert">Mismatched User Tokens! <br />You have been logged out. Please log in again.</div><?php
                  } elseif ($_GET['mismatched'] == 4) {
                    ?><div class="alert alert-warning" role="alert">Mismatched User IDs! <br />You have been logged out. Please log in again.</div><?php
                  }
                }
                ?>
                <br /><br />
                <form class="form" method="post" action="validate_user.php">
                  <div class="card card-login card-hidden">
                    <div class="card-header card-header-info text-center">
                      <h4 class="card-title">Login</h4>
                    </div>
                    <div class="card-body ">
                      <span class="bmd-form-group">
                        <div class="input-group">
                          <div class="input-group-prepend">
                            <span class="input-group-text">
                              <i class="material-icons">email</i>
                            </span>
                          </div>
                          <input type="password" name="user_email" class="form-control">
                        </div>
                      </span>
                      <span class="bmd-form-group">
                        <div class="input-group">
                          <div class="input-group-prepend">
                            <span class="input-group-text">
                              <i class="material-icons">lock_outline</i>
                            </span>
                          </div>
                          <input type="password" name="password" class="form-control" placeholder="Password...">
                        </div>
                      </span>
                    </div>
                    <div class="card-footer justify-content-center">
                      <button class="btn btn-info btn-sm">Submit</button>
                    </div>
                  </div>
                </form>
                <?php
              } else {
                
                ?><div class="alert alert-warning" role="alert">Your subscription has expired!<br /><br />Please settle your account with the admin.</div><?php

              }

              ?>
            </div>
          </div>
        </div>
        <footer class="footer">
          <div class="container">
            <nav class="float-left">
            </nav>
            <div class="copyright float-right">
              &copy;
              <script>
                document.write(new Date().getFullYear())
              </script> capstone-systems.com
            </div>
          </div>
        </footer>
      </div>
    </div>
    <!--   Core JS Files   -->
    <script src="assets/js/core/jquery.min.js"></script>
    <script src="assets/js/core/bootstrap-material-design.min.js"></script>
    <!-- Control Center for Material Dashboard: parallax effects, scripts for the example pages etc -->
    <script src="assets/js/material-dashboard.js?v=2.1.2" type="text/javascript"></script>
    <script>
      $(document).ready(function() {
        $().ready(function() {
          $sidebar = $('.sidebar');

          $sidebar_img_container = $sidebar.find('.sidebar-background');

          $full_page = $('.full-page');

          $sidebar_responsive = $('body > .navbar-collapse');

          window_width = $(window).width();

          fixed_plugin_open = $('.sidebar .sidebar-wrapper .nav li.active a p').html();

          if (window_width > 767 && fixed_plugin_open == 'Dashboard') {
            if ($('.fixed-plugin .dropdown').hasClass('show-dropdown')) {
              $('.fixed-plugin .dropdown').addClass('open');
            }

          }

          $('.fixed-plugin a').click(function(event) {
            // Alex if we click on switch, stop propagation of the event, so the dropdown will not be hide, otherwise we set the  section active
            if ($(this).hasClass('switch-trigger')) {
              if (event.stopPropagation) {
                event.stopPropagation();
              } else if (window.event) {
                window.event.cancelBubble = true;
              }
            }
          });

          $('.fixed-plugin .active-color span').click(function() {
            $full_page_background = $('.full-page-background');

            $(this).siblings().removeClass('active');
            $(this).addClass('active');

            var new_color = $(this).data('color');

            if ($sidebar.length != 0) {
              $sidebar.attr('data-color', new_color);
            }

            if ($full_page.length != 0) {
              $full_page.attr('filter-color', new_color);
            }

            if ($sidebar_responsive.length != 0) {
              $sidebar_responsive.attr('data-color', new_color);
            }
          });

          $('.fixed-plugin .background-color .badge').click(function() {
            $(this).siblings().removeClass('active');
            $(this).addClass('active');

            var new_color = $(this).data('background-color');

            if ($sidebar.length != 0) {
              $sidebar.attr('data-background-color', new_color);
            }
          });

          $('.fixed-plugin .img-holder').click(function() {
            $full_page_background = $('.full-page-background');

            $(this).parent('li').siblings().removeClass('active');
            $(this).parent('li').addClass('active');


            var new_image = $(this).find("img").attr('src');

            if ($sidebar_img_container.length != 0 && $('.switch-sidebar-image input:checked').length != 0) {
              $sidebar_img_container.fadeOut('fast', function() {
                $sidebar_img_container.css('background-image', 'url("' + new_image + '")');
                $sidebar_img_container.fadeIn('fast');
              });
            }

            if ($full_page_background.length != 0 && $('.switch-sidebar-image input:checked').length != 0) {
              var new_image_full_page = $('.fixed-plugin li.active .img-holder').find('img').data('src');

              $full_page_background.fadeOut('fast', function() {
                $full_page_background.css('background-image', 'url("' + new_image_full_page + '")');
                $full_page_background.fadeIn('fast');
              });
            }

            if ($('.switch-sidebar-image input:checked').length == 0) {
              var new_image = $('.fixed-plugin li.active .img-holder').find("img").attr('src');
              var new_image_full_page = $('.fixed-plugin li.active .img-holder').find('img').data('src');

              $sidebar_img_container.css('background-image', 'url("' + new_image + '")');
              $full_page_background.css('background-image', 'url("' + new_image_full_page + '")');
            }

            if ($sidebar_responsive.length != 0) {
              $sidebar_responsive.css('background-image', 'url("' + new_image + '")');
            }
          });


        });
      });
    </script>
    <script>
      $(document).ready(function() {
        md.checkFullPageBackgroundImage();
        setTimeout(function() {
          // after 1000 ms we add the class animated to the login/register card
          $('.card').removeClass('card-hidden');
        }, 700);
      });
    </script>
  </body>

  </html>
  <?php  
}



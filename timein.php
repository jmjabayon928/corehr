<?php

include("db.php");
include("corehr-db.php");
include("fxns.php");

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <link rel="icon" type="image/png" href="assets/img/logo.png"/>
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
  <title>Time In / Out</title>
  <meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
  <!--     Fonts and icons     -->
  <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700|Roboto+Slab:400,700|Material+Icons" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css">
  <!-- CSS Files -->
  <link href="assets/css/material-dashboard.css?v=2.1.2" rel="stylesheet" />
  <!-- CSS Just for demo purpose, don't include it in your project -->
  <link href="assets/demo/demo.css" rel="stylesheet" />
</head>

<body class="off-canvas-sidebar">
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-transparent navbar-absolute fixed-top text-white">
    <div class="container">
      <div class="navbar-wrapper">
        <a class="navbar-brand" href="javascript:;">Time In / Attendance</a>
      </div>
      <button class="navbar-toggler" type="button" data-toggle="collapse" aria-controls="navigation-index" aria-expanded="false" aria-label="Toggle navigation">
        <span class="sr-only">Toggle navigation</span>
        <span class="navbar-toggler-icon icon-bar"></span>
        <span class="navbar-toggler-icon icon-bar"></span>
        <span class="navbar-toggler-icon icon-bar"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end">
        <ul class="navbar-nav">
          <li class="nav-item ">
            <a href="login.php" class="nav-link">
              <i class="material-icons">fingerprint</i>
              Login
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <!-- End Navbar -->
  <div class="wrapper wrapper-full-page">
    <div class="page-header register-page header-filter" filter-color="black" style="background-image: url('assets/img/login.jpg')">
      <div class="container">
        <div class="row">
          <div class="col-md-12 ml-auto mr-auto">
            <div class="card card-signup">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-4 mr-auto">
                    <div class="social text-center">
                      <div class="col align-self-center">
                        <?php
                        if ( isset ($_GET['success']) && isset ($_GET['EmployeeID']) ) {
                          $EmployeeID = $_GET['EmployeeID'];
                          // get the picture
                          $sql = "SELECT e.Picture, DATE_FORMAT(a.in1, '%h:%i %p'),
                                    DATE_FORMAT(a.out1, '%h:%i %p'),
                                    DATE_FORMAT(a.in2, '%h:%i %p'),
                                    DATE_FORMAT(a.out2, '%h:%i %p') 
                                  FROM employees e INNER JOIN attendance a ON e.EmployeeID = a.EmployeeID 
                                  WHERE e.EmployeeID = '$EmployeeID' AND TO_DAYS(a.adate) = TO_DAYS(CURDATE())";
                          $res = query($sql); 
                          $row = fetch_array($res); 
                          // show message and picture
                          ?>
                            <img src="employees/<?php echo $row[0] ?>" class="img-thumbnail">
                            <table border="1" width="100%" style="font-size: medium;">
                            <tr>
                              <td colspan="4" align="center">Daily Record Details</td>
                            </tr>
                            <tr>
                              <td width="25%" align="center">AM In</td>
                              <td width="25%" align="center">AM Out</td>
                              <td width="25%" align="center">PM In</td>
                              <td width="25%" align="center">PM Out</td>
                            </tr>
                            <tr>
                              <td align="center"><?php echo $row[1] == '12:00 AM' ? '' : $row[1] ?></td>
                              <td align="center"><?php echo $row[2] == '12:00 AM' ? '' : $row[2] ?></td>
                              <td align="center"><?php echo $row[3] == '12:00 AM' ? '' : $row[3] ?></td>
                              <td align="center"><?php echo $row[4] == '12:00 AM' ? '' : $row[4] ?></td>
                            </tr>
                          </table>
                          <?php
                        } elseif ( isset ($_GET['mismatched']) ) {
                          ?><div class="alert alert-danger"><span>Employee NOT found!</span></div><?php
                        } elseif ( isset ($_GET['invalid']) ) {
                          ?><div class="alert alert-warning"><span>Invalid Time In! It is beyound work hours!</span></div><?php
                        } elseif ( isset ($_GET['failed']) ) {
                          ?><div class="alert alert-danger"><span>System ERROR! Failed to update attendance. Please inform system administrator.</span></div><?php
                        }
                        ?>
                      </div><br /><br />
                      <script src="https://code.jquery.com/jquery-2.2.4.min.js" type="text/javascript"></script>
                      <script>
                      $(document).ready(function(){
                        setInterval(function(){
                          $("#clockbox").load('datetime.php')
                        }, 2500);
                      });
                      </script>
                      <div id="clockbox" style="font:14pt verdana; color:#000;"></div>
                      <h4 class="mt-3">Time In / Out</h4>
                    </div>
                    <form class="form" method="post" action="getattendance.php">
                      <div class="form-group has-default">
                        <div class="input-group">
                          <div class="input-group-prepend">
                            <span class="input-group-text">
                              <i class="material-icons">assignment_ind</i>
                            </span>
                          </div>
                          <input type="text" name="EmployeeCode" class="form-control" placeholder="Employee Code...">
                        </div>
                      </div><br />
                      <div class="text-center">
                        <button class="btn btn-info btn-round">Submit</button>
                      </div>
                    </form>
                  </div>
                  <div class="col-md-8 ml-auto">

                    <div class="card">
                      <div class="card-header card-header-info card-header-icon">
                        <div class="card-icon">
                            <i class="material-icons">schedule</i>
                        </div>
                        <h3 class="card-title text-info">Attendance</h3>
                      </div>
                      <div class="card-body">
                        <div class="material-datatables">
                          <table class="table table-striped" cellspacing="0" width="100%" style="width:100%">
                            <thead>
                                <tr>
                                    <th rowspan="2" width="40%">Employee</th>
                                    <th colspan="2">AM</th>
                                    <th colspan="2">PM</th>
                                    <th rowspan="2" width="10%">Late +<br />Undertime</th>
                                </tr>
                                <tr>
                                    <th width="12.5%">IN</th>
                                    <th width="12.5%">OUT</th>
                                    <th width="12.5%">IN</th>
                                    <th width="12.5%">OUT</th>
                                </tr>
                            </thead>
                            <tbody>
                              <?php
                              $sql = "SELECT CONCAT(e.LastName,', ',e.FirstName), DATE_FORMAT(a.in1, '%h:%i %p'), 
                                          DATE_FORMAT(a.out1, '%h:%i %p'), DATE_FORMAT(a.in2, '%h:%i %p'), 
                                          DATE_FORMAT(a.out2, '%h:%i %p'), a.tardiness + a.undertime 
                                      FROM attendance a INNER JOIN employees e ON a.EmployeeID = e.EmployeeID
                                      WHERE TO_DAYS(a.adate) = TO_DAYS(CURDATE()) 
                                      ORDER BY a.in1 DESC";
                              $res = query($sql); 
                              while ($row = fetch_array($res)) {
                                ?>
                                <tr>
                                  <td><?PHP echo $row[0] ?></td>
                                  <td class="text-center"><?PHP echo $row[1] == '12:00 AM' ? '' : $row[1] ?></td>
                                  <td class="text-center"><?PHP echo $row[2] == '12:00 AM' ? '' : $row[2] ?></td>
                                  <td class="text-center"><?PHP echo $row[3] == '12:00 AM' ? '' : $row[3] ?></td>
                                  <td class="text-center"><?PHP echo $row[4] == '12:00 AM' ? '' : $row[4] ?></td>
                                  <td class="text-center"><?PHP echo $row[5] ?></td>
                                </tr>
                                <?php
                              }
                              free_result($res); 
                              ?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                    
                  </div>
                </div>
              </div>
            </div>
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

        $('.switch-sidebar-image input').change(function() {
          $full_page_background = $('.full-page-background');

          $input = $(this);

          if ($input.is(':checked')) {
            if ($sidebar_img_container.length != 0) {
              $sidebar_img_container.fadeIn('fast');
              $sidebar.attr('data-image', '#');
            }

            if ($full_page_background.length != 0) {
              $full_page_background.fadeIn('fast');
              $full_page.attr('data-image', '#');
            }

            background_image = true;
          } else {
            if ($sidebar_img_container.length != 0) {
              $sidebar.removeAttr('data-image');
              $sidebar_img_container.fadeOut('fast');
            }

            if ($full_page_background.length != 0) {
              $full_page.removeAttr('data-image', '#');
              $full_page_background.fadeOut('fast');
            }

            background_image = false;
          }
        });

        $('.switch-sidebar-mini input').change(function() {
          $body = $('body');

          $input = $(this);

          if (md.misc.sidebar_mini_active == true) {
            $('body').removeClass('sidebar-mini');
            md.misc.sidebar_mini_active = false;

            $('.sidebar .sidebar-wrapper, .main-panel').perfectScrollbar();

          } else {

            $('.sidebar .sidebar-wrapper, .main-panel').perfectScrollbar('destroy');

            setTimeout(function() {
              $('body').addClass('sidebar-mini');

              md.misc.sidebar_mini_active = true;
            }, 300);
          }

          // we simulate the window Resize so the charts will get updated in realtime.
          var simulateWindowResize = setInterval(function() {
            window.dispatchEvent(new Event('resize'));
          }, 180);

          // we stop the simulation of Window Resize after the animations are completed
          setTimeout(function() {
            clearInterval(simulateWindowResize);
          }, 1000);

        });
      });
    });
  </script>
  <script>
    $(document).ready(function() {
      md.checkFullPageBackgroundImage();
    });
  </script>
</body>

</html>
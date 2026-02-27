<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>particles.js</title>
  <meta name="description" content="particles.js is a lightweight JavaScript library for creating particles.">
  <meta name="author" content="Vincent Garreau" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <link rel="stylesheet" media="screen" href="css/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
  
<!-- count particles -->
<!-- <div class="count-particles">
  <span class="js-count-particles">--</span> particles
</div> -->

<!-- particles.js container -->
<div id="particles-js">
  <div class="container-fluid position-absolute top-50 translate-middle-y">
    <div class="col-8 d-flex mx-auto text-light bg-transparent rounded-3">               
                <div class="col-6 border-end d-flex align-items-center justify-content-center">
                    <div>
                      <h1 class="display-4">Welcome!</h1>
                      <p class="lead">Login to dashboard</p>
                    </div>
                  </div>
                <div class="col-6 border-start text-end">
                 <div class="text-center">
                    <i class="bi bi-people" style="font-size: 100px;"></i>
                 </div>                              
                
  <form class="modal-content animate p-3" action="../../Dashboard/server/check_login.php" method="post">
                  <div class="d-flex align-items-center bg-light rounded-3 p-1 my-3">
                    <i class="bi bi-person-circle fs-3 text-secondary mx-2"></i>
                    <input type="text" class="border-start rounded-0 form-control shadow-none border-0 bg-transparent" name="txtuser" placeholder="Username">
                  </div>
                  <div class="d-flex align-items-center bg-light rounded-3 p-1 my-3">
                    <i class="bi bi-key fs-3 text-secondary mx-2"></i>
                    <input type="text" class="border-start rounded-0 form-control shadow-none border-0 bg-transparent" name="txtpwd" placeholder="Password">
                    if(isset)
                  </div>
                  <div class="d-flex justify-content-between mt-2">
                    <div class="d-flex align-items-center">
                      <input type="checkbox" class="form-check-input mt-0 shadow-none">
                      <p class="ms-1 mb-0">Remember me</p>
                    </div>
                    <div>
                      <a href="#" class="nav-link">Forgot password?</a>
                    </div>
                  </div>
                
                  <button type="submit" class="login btn btn-primary w-100 rounded-3 my-3" name="submit">Login</button>
                </form>
              </div>  
      </div>
  </div>
</div>

<!-- scripts -->
<script src="../particles.js"></script>
<script src="js/app.js"></script>

<!-- stats.js -->
<!-- <script src="js/lib/stats.js"></script> -->
<!-- <script>
  var count_particles, stats, update;
  stats = new Stats;
  stats.setMode(0);
  stats.domElement.style.position = 'absolute';
  stats.domElement.style.left = '0px';
  stats.domElement.style.top = '0px';
  document.body.appendChild(stats.domElement);
  count_particles = document.querySelector('.js-count-particles');
  update = function() {
    stats.begin();
    stats.end();
    if (window.pJSDom[0].pJS.particles && window.pJSDom[0].pJS.particles.array) {
      count_particles.innerText = window.pJSDom[0].pJS.particles.array.length;
    }
    requestAnimationFrame(update);
  };
  requestAnimationFrame(update);
</script> -->

</body>
</html>
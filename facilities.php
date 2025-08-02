<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Himstar Hotel - FACILITIES</title>

  <?php require('inc/links.php'); ?>
  <style>
    :root {
      --teal: #20c997;
    }

    .pop {
      border-top: 3px solid transparent;
      transition: border-top-color 0.3s ease;
    }

    .pop:hover {
      border-top-color: var(--teal) !important;
    }

    .h-line {
      width: 150px;
      height: 2px;
      background-color: black;
      margin: 10px auto 0 auto;
    }
  </style>

</head>

<body class="bg-light">

  <?php require('inc/header.php'); ?>

  <div class="my-5 px-4">
    <h2 class="fw-bold h-font text-center">OUR FACILITIES</h2>
    <div class="h-line"></div>
    <p class="text-center mt-3">
      Lorem ipsum, dolor sit amet consectetur adipisicing elit.
      Iste, itaque, eveniet quis reiciendis saepe molestiae architecto delectus culpa at blanditiis perferendis vero
      similique harum temporibus omnis corrupti consequatur? Cupiditate, magni?
    </p>
  </div>

  <div class="container">
    <div class="row">
      <?php 
        $res = selectAll(('facilities'));
        $path = FACILITIES_IMG_PATH;

        while($row = mysqli_fetch_assoc($res)){
          echo<<<data
            <div class="col-lg-4 col-md-6 mb-5 px-4">
                  <div class="bg-white rounded shadow p-4 border-top border-4 border-dark pop">
                    <div class="d-flex align-items-center mb-2">
                      <img src="$path$row[icon]" width="40px">
                      <h5 class="m-0 ms-3">$row[name]</h5>
                    </div>
                    <p>$row[description]</p>
                  </div>
                </div>
data;
        }
      ?>

    </div>
  </div>

  <?php require('inc/footer.php') ?>

</body>

</html>
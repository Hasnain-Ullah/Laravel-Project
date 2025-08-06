<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
  <title>Food Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

  <style>
    body {
      background-color: #fffdf9;
      font-family: 'Segoe UI', sans-serif;
    }

    h2.section-heading {
      font-size: 2.5rem;
      font-weight: 700;
      color: #e65300;
    }

    h3.section-sub-heading {
      font-size: 1.5rem;
      font-weight: 500;
      color: #444;
      margin-bottom: 2rem;
    }

    .category-box {
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      overflow: hidden;
      transition: all 0.3s ease-in-out;
      margin-bottom: 30px;
    }

    .category-box:hover {
      transform: translateY(20px);
      box-shadow: 0 6px 25px rgba(0, 0, 0, 0.1);
      opacity: 0.7;
    }

    .category-box img {
      width: 100%;
      height: 230px;
      object-fit: cover;
    }

    .category-box .content {
      padding: 15px 20px;
      background: #f8f8f8;
    }

    .category-box h4 a {
      text-decoration: none;
      color: #333;
      font-weight: 600;
    }

    .category-box .read-more i {
      font-size: 1.2rem;
      color: #e65300;
      transition: transform 0.3s ease;
    }

    .category-box:hover .read-more i {
      transform: translateX(5px);
    }
  </style>
</head>
<body>
    <div>
        <img src="images\image1.png" alt="">
    </div>

  <div class="container text-center py-5">
    <h2 class="section-heading">Our Popular Food</h2>
    <h3 class="section-sub-heading">Our Category</h3>
  </div>

  <section id="category-section" class="pb-5">
    <div class="container">
      <div class="row">
        <!-- CATEGORY ITEMS START -->
        <!-- Repeat for each category -->
        <div class="col-lg-4 col-md-6">
          <div class="category-box">
            <img src="https://project.yahoobaba.net/restaurant-management/public/manage_category/ilya-mashkov-mkVa2hLJgnI-unsplash.jpg" alt="Burger">
            <div class="content d-flex justify-content-between align-items-center">
              <h4 class="m-0">>Burger</a></h4>
              <a href="" class="read-more">Read More<i class="fa fa-angle-right"></i></a>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-6">
          <div class="category-box">
            <img src="https://project.yahoobaba.net/restaurant-management/public/manage_category/lai-yuching-WxePxgrIJbQ-unsplash.jpg" alt="Indian">
            <div class="content d-flex justify-content-between align-items-center">
              <h4 class="m-0"><a href="#">Indian</a></h4>
              <a href="" class="read-more">Read More<i class="fa fa-angle-right"></i></a>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-6">
          <div class="category-box">
            <img src="https://project.yahoobaba.net/restaurant-management/public/manage_category/kelvin-t-AcA8moIiD3g-unsplash.jpg" alt="Pizza">
            <div class="content d-flex justify-content-between align-items-center">
              <h4 class="m-0"><a href="#">Pizza</a></h4>
              <a href="" class="read-more">Read More<i class="fa fa-angle-right"></i></a>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-6">
          <div class="category-box">
            <img src="https://project.yahoobaba.net/restaurant-management/public/manage_category/bluebird-provisions-CjmlUpo3eAw-unsplash.jpg" alt="Soups">
            <div class="content d-flex justify-content-between align-items-center">
              <h4 class="m-0"><a href="#">Soups</a></h4>
              <a href="" class="read-more">Read More<i class="fa fa-angle-right"></i></a>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-6">
          <div class="category-box">
            <img src="https://project.yahoobaba.net/restaurant-management/public/manage_category/katherine-sousa-ln2R1wJ8TCM-unsplash.jpg" alt="Drinks">
            <div class="content d-flex justify-content-between align-items-center">
              <h4 class="m-0"><a href="#">Drinks</a></h4>
              <a href="" class="read-more">Read More<i class="fa fa-angle-right"></i></a>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-6">
          <div class="category-box">
            <img src="https://project.yahoobaba.net/restaurant-management/public/manage_category/david-holifield-kPxsqUGneXQ-unsplash.jpg" alt="Cake">
            <div class="content d-flex justify-content-between align-items-center">
              <h4 class="m-0"><a href="#">Cake</a></h4>
              <a href="" class="read-more">Read More<i class="fa fa-angle-right"></i></a>
            </div>
          </div>
        </div>
        <!-- CATEGORY ITEMS END -->
      </div>
    </div>
  </section>
 
<div>
    <img src="images\Screenshot 2025-07-23 at 20-38-46 Yb Restaurant.png" alt="Duration Image" style="margin-top: -75px">
</div>

</body>
</html>

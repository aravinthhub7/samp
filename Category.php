<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blog Category Page</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <nav class="navbar navbar-expand-lg bg-body-tertiary navbar-light" style="background-color: #e3f2fd;">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">Logo</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll" aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarScroll">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0 " style="--bs-scroll-height: 100px;">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="about.php">About</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="Contact.php">Contact</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="blog.php">Blog</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Category
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="Category.php">Category 1</a></li>
              <li><a class="dropdown-item" href="Category.php">Category 2</a></li>
            </ul>
          </li>
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="admin-login.php">Login | Signup</a>
          </li>
        </ul>
        <form class="d-flex" role="search">
          <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
          <button class="btn btn-outline-success" type="submit">Search</button>
        </form>
      </div>
    </div>
  </nav>

  <!-- ======================================= NAVBAR END ===================================== -->

  <div class="container mt-5">
    <h1 class="display-4 mb-4 fs-3">Category 1</h1>
    <section class="d-flex">
      <main class="main-blog">
        <div class="card main-blog-card mb-3">
          <img src="uploads/pic1.jpeg" class="card-img-top" alt="...">
          <div class="card-body">
            <h5 class="card-title">Card title</h5>
            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
            <p class="card-text">
              <small class="text-body-secondary">
                Last update
              </small>
            </p>
            <a href="#" class="btn btn-primary">Read more</a>
          </div>
        </div>

        <div class="card main-blog-card mb-3">
          <img src="uploads/pic1.jpeg" class="card-img-top" alt="...">
          <div class="card-body">
            <h5 class="card-title">Card title</h5>
            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
            <p class="card-text">
              <small class="text-body-secondary">
                Last update
              </small>
            </p>
            <a href="#" class="btn btn-primary">Read more</a>
          </div>
        </div>

        <div class="card main-blog-card mb-3">
          <img src="uploads/pic1.jpeg" class="card-img-top" alt="...">
          <div class="card-body">
            <h5 class="card-title">Card title</h5>
            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
            <p class="card-text">
              <small class="text-body-secondary">
                Last update
              </small>
            </p>
            <a href="#" class="btn btn-primary">Read more</a>
          </div>
        </div>
      </main>
      <aside class="aside-main">
        <div class="list-group category-aside">
          <a href="#" class="list-group-item list-group-item-action active" aria-current="true">Category</a>
          <a href="#" class="list-group-item list-group-item-action">Category 1</a>
          <a href="#" class="list-group-item list-group-item-action">Category 2</a>
          <a href="#" class="list-group-item list-group-item-action">Category 3</a>
        </div>
      </aside>
    </section>
  </div>



  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>


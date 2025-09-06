<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Resume Page</title>

  <!-- Bootstrap CSS (You can include it from a CDN or your local files) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons (for the button icon) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

  <!-- Your content -->
  <div class="container">
    <div class="page">
      <h1>Welcome to My Resume</h1>
      <p>Here's my professional resume.</p>
    </div>
  </div>

  <!-- Button to open the theme settings -->
  <button class="btn btn-light btn-sm" data-bs-toggle="offcanvas" data-bs-target="#theme">
    <i class="bi bi-backpack4-fill"></i> Theme
  </button>

  <!-- Offcanvas for theme settings -->
  <div class="offcanvas offcanvas-bottom" tabindex="-1" id="theme" aria-labelledby="offcanvasBottomLabel">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="offcanvasBottomLabel">Change Theme</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <h6>Select a Theme:</h6>
      <button class="btn btn-light w-100" id="theme-light">Light Theme</button>
      <button class="btn btn-dark w-100 mt-2" id="theme-dark">Dark Theme</button>
      <button class="btn btn-warning w-100 mt-2" id="theme-yellow">Yellow Theme</button>
      <button class="btn btn-success w-100 mt-2" id="theme-green">Green Theme</button>
    </div>
  </div>

  <!-- JavaScript for handling theme change -->
  <script>
    // Light Theme
    document.getElementById('theme-light').addEventListener('click', function() {
      document.body.style.background = 'white';
      document.body.style.color = 'black';
      document.querySelector('.page').style.backgroundColor = 'white';
      document.querySelector('.page').style.color = 'black';
    });

    // Dark Theme
    document.getElementById('theme-dark').addEventListener('click', function() {
      document.body.style.background = '#2c2c2c';
      document.body.style.color = 'white';
      document.querySelector('.page').style.backgroundColor = '#333';
      document.querySelector('.page').style.color = 'white';
    });

    // Yellow Theme
    document.getElementById('theme-yellow').addEventListener('click', function() {
      document.body.style.background = '#f9f9f9';
      document.body.style.color = 'black';
      document.querySelector('.page').style.backgroundColor = '#f0e87f';
      document.querySelector('.page').style.color = 'black';
    });

    // Green Theme
    document.getElementById('theme-green').addEventListener('click', function() {
      document.body.style.background = '#e1f7e1';
      document.body.style.color = 'black';
      document.querySelector('.page').style.backgroundColor = '#d0f0d0';
      document.querySelector('.page').style.color = 'black';
    });
  </script>

  <!-- Bootstrap JS (Include at the end of the body tag) -->
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
  
</body>
</html>

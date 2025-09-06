<?php
require 'assets/class/database.class.php';
require 'assets/class/function.class.php';

$fn->authPage();
$slug=$_GET['resume']??'';
$resumes = $db->query("SELECT * FROM resumes WHERE ( slug='$slug' ) ");
if(!$resumes){
    die("Query error: " . $db->error);
}
$resume = $resumes->fetch_assoc();
if(!$resume){
    $fn->redirect('myresumes.php');
} 

$exps = $db->query("SELECT * FROM experiences WHERE ( resume_id=".$resume['id']." ) ");
$exps = $exps->fetch_all(1); 

$edus = $db->query("SELECT * FROM educations WHERE ( resume_id=".$resume['id']." ) ");
$edus = $edus->fetch_all(1); 

$skills = $db->query("SELECT * FROM skills WHERE ( resume_id=".$resume['id']." ) ");
$skills = $skills->fetch_all(1); 
?>
<?php
// Database connection (example with PDO)
$host = 'localhost';
$db = 'your_database';
$user = 'your_username';
$pass = 'your_password';

// try {
//     $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
//     $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

//     // Get the user_id from the URL
//     $user_id = $_GET['user_id'];

//     // Fetch user details from the database
//     $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :user_id");
//     $stmt->execute(['user_id' => $user_id]);
//     $user = $stmt->fetch(PDO::FETCH_ASSOC);

//     if ($user) {
//         // Display user profile picture
//         echo '<img src="' . $user['profile_pic'] . '" alt="Profile Picture">';
//     } else {
//         echo "User not found!";
//     }
// } catch (PDOException $e) {
//     echo "Error: " . $e->getMessage();
// }
try {
  $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  // Get the user_id from the URL
  $user_id = $_GET['user_id'];

  // Fetch user details from the database
  $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :user_id");
  $stmt->execute(['user_id' => $user_id]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($user) {
      // Display user profile picture
      echo '<img src="' . $user['profile_pic'] . '" alt="Profile Picture">';
  } else {
      echo "User not found!";
  }
} catch (PDOException $e) {
  // Silence the error by not showing it on the webpage
  // Optionally, log the error for debugging purposes
  error_log($e->getMessage());  // Logs the error to the server logs
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400..700&family=Dancing+Script:wght@400..700&family=Exo:ital,wght@0,100..900;1,100..900&family=Fuggles&family=Gloria+Hallelujah&family=Inria+Sans:ital,wght@0,300;0,400;0,700;1,300;1,400;1,700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Mooli&family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Roboto:ital,wght@0,100..900;1,100..900&family=Zilla+Slab:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet">

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="icon" href="./assets/images/logo.png">
    <title><?=$resume['full_name'].' | '.$resume['resume_title']?></title>
</head>

<body>

    <style>
        body {
    margin: 0;
    padding: 0;
    background-color: #FAFAFA;
    font-family: 'Poppins', sans-serif;
    font-size: 12pt;

    background: rgb(249, 249, 249);
    background: radial-gradient(circle, rgba(249, 249, 249, 1) 0%, rgba(240, 232, 127, 1) 49%, rgba(246, 243, 132, 1) 100%);
    background-image: url('./assets/images/back.png');
    background-size: cover;
    background-repeat: no-repeat;
    /* Remove the background attachment fixed */
    /* background-attachment: fixed; */
}

/* Removed * {} duplicate selectors */
* {
    margin: 0px;
    padding: 0px;
    box-sizing: border-box;
    -moz-box-sizing: border-box;
    transition: all .2s;
}

table {
    border-collapse: collapse;
}

/* Ensure that the .page class is active */
.page {
  width: 100%;  /* Allow it to take the full available width */
  min-height: 100%;
  padding: 20px;
  margin: 0 auto;  /* Center the content */
  background: white;
  overflow: visible;  /* Allow overflow if necessary */
  display: flex;
  justify-content: center;  /* Center the content horizontally */
  align-items: center;  /* Center the content vertically */
}



/* Media queries for print - ensure clean print styles */
/* @media print {
    .page {
        margin: 0;
        border: initial;
        border-radius: initial;
        width: initial;
        min-height: initial;
        box-shadow: initial;
        background: initial;
        page-break-after: always;
    }
} */
@media print {
  body, .page, .subpage {
    -webkit-print-color-adjust: exact !important;
    print-color-adjust: exact !important;

    /* Keep the gradient */
    background: radial-gradient(circle, rgba(249, 249, 249, 1) 0%, rgba(240, 232, 127, 1) 49%, rgba(246, 243, 132, 1) 100%) !important;

    /* Remove the background image */
    background-image: none !important;

    background-size: cover !important;
    background-repeat: no-repeat !important;
    background-attachment: fixed !important;
  }
}





    </style>

<?php
  if($fn->Auth()!=false && $fn->Auth()['id']==$resume['user_id']){
    ?>
      <div class="extra">  
 <div class=" w-100 py-2 bg-dark d-flex justify-content-center gap-3">
    <?php
       $actual_link = (empty($_SERVER['HTTPS']) ? 'http' : 'https') . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
    ?>
    <!-- <a href="whatsapp://send?text=<?=$actual_link?>" class="btn btn-light btn-sm"><i class="bi bi-whatsapp"></i>Share</a> -->
    <button class="btn btn-light btn-sm" id="print"><i class="bi bi-printer"></i>Print</button>
    <button class="btn btn-light btn-sm" data-bs-toggle="offcanvas" data-bs-target="#theme"><i class="bi bi-backpack4-fill"></i>Theme</button>
    <button class="btn btn-light btn-sm" data-bs-toggle="offcanvas" data-bs-target="#font"><i class="bi bi-file-earmark-font"></i>Font</button>
    <button class="btn btn-light btn-sm" id="downloadpdf"><i class="bi bi-file-earmark-pdf"></i>Download</button>
 </div>   
      </div> 


    <?php
  }
?>
 
<div class="page" style="font-family:<?=$resume['font']?>">
    <!-- <div class="subpage"> -->
        
  <div class="resume" id="resumeContent">

  <div class="resume-body d-flex" id="resumeBody">
  <div class="resume-left p-3" id="resumeLeft">
    <div class="fw-bold name"><?=$resume['full_name']?></div>
    <div>Mobile: +91-<?=$resume['mobile_no']?></div>
    <div>Email: <?=$resume['email_id']?></div>
    <div>Address: <?=$resume['address']?></div>
    <hr>
    <div class="fw-bold">Skills</div>
    <div class="skills">
      <?php
      if($skills){
        foreach($skills as $skill){
          echo "<div>- {$skill['skill']}</div>";
        }
      } else {
        echo "<div>- No skills added!</div>";
      }
      ?>
    </div>
    <hr>
    <div class="fw-bold">Languages</div>
    <div><?=$resume['languages']?></div>
  </div>

  <div class="resume-right p-3" id="resumeRight">
    <div class="fw-bold fs-4 mb-3 text-center">Resume</div>

    <div class="fw-bold">Objective</div>
    <div><?=$resume['objective']?></div>
    <hr>

    <div class="fw-bold">Experience</div>
    <?php
    if($exps){
      foreach($exps as $exp){
        echo "<div class='mb-2'><strong>- {$exp['position']}</strong> at {$exp['company']} ({$exp['started']} – {$exp['ended']})<br>{$exp['job_desc']}</div>";
      }
    } else {
      echo "<div>I am a Fresher.</div>";
    }
    ?>
    <hr>

    <div class="fw-bold">Education</div>
    <?php
    if($edus){
      foreach($edus as $edu){
        echo "<div class='mb-2'><strong>- {$edu['course']}</strong> at {$edu['institute']} ({$edu['started']} – {$edu['ended']})</div>";
      }
    } else {
      echo "<div>No Education Info.</div>";
    }
    ?>
    <hr>

    <div class="fw-bold">Personal Details</div>
    <table>
      <tr><td>Date of Birth</td><td>: <?=date('d F Y',strtotime($resume['dob']))?></td></tr>
      <tr><td>Gender</td><td>: <?=$resume['gender']?></td></tr>
      <tr><td>Religion</td><td>: <?=$resume['religion']?></td></tr>
      <tr><td>Nationality</td><td>: <?=$resume['nationality']?></td></tr>
      <tr><td>Marital Status</td><td>: <?=$resume['marital_status']?></td></tr>
      <tr><td>Hobbies</td><td>: <?=$resume['hobbies']?></td></tr>
    </table>
    <hr>

    <div class="fw-bold">Declaration</div>
    <div>I hereby declare that the above information is correct to the best of my knowledge.</div>
    <div class="d-flex justify-content-between mt-4">
      <div>Date: <?=date('d F, Y',$resume['updated_at'])?></div>
      <div><?=$resume['full_name']?></div>
    </div>
  </div>
</div>
</div></
    </div>

</div>

<div class="offcanvas offcanvas-bottom" tabindex="-1" id="font" aria-labelledby="offcanvasBottomLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="offcanvasBottomLabel">Change Font</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  
  <div class="offcanvas-body">
    <select class="form-control" id="font">
        <option value="oo" <?=$resume['font']=='oo'?'selected':''?>>System Font</option>
        <option value="'Poppins', sans-serif" style="font-family:'Poppins', sans-serif" <?=$resume['font']=="'Poppins', sans-serif"?'selected':''?>>'Poppins', sans-serif</option>
        <option value="'Fuggles', cursive" style="font-family:'Fuggles', cursive" <?=$resume['font']=="'Fuggles', cursive"?'selected':''?>>'Fuggles', cursive</option>
        <option value="'Mooli', sans-serif" style="font-family:'Mooli', sans-serif" <?=$resume['font']=="'Mooli', sans-serif"?'selected':''?>>'Mooli', sans-serif</option>
        <option value="'Nunito', sans-serif" style="font-family:'Nunito', sans-serif;" <?=$resume['font']=="'Nunito', sans-serif"?'selected':''?>>'Nunito', sans-serif</option>
        <option value="'Dancing Script', cursive" style="font-family:'Dancing Script', cursive" <?=$resume['font']=="'Dancing Script', cursive"?'selected':''?>>'Dancing Script', cursive</option>
        <option value="'Caveat', cursive" style="font-family:'Caveat', cursive" <?=$resume['font']=="'Caveat', cursive"?'selected':''?>>'Caveat', cursive</option>
        <option value="'Zilla Slab', serif" style="font-family:'Zilla Slab', serif" <?=$resume['font']=="'Zilla Slab"?'selected':''?>>'Zilla Slab', serif</option>
        <option value="'Exo', sans-serif" style="font-family:'Exo', sans-serif"<?=$resume['font']=="'Exo', sans-serif"?'selected':''?>>'Exo', sans-serif</option>
        <option value="'Gloria Hallelujah', cursive" style="font-family:'Gloria Hallelujah', cursive" <?=$resume['font']=="'Gloria Hallelujah', cursive"?'selected':''?>>'Gloria Hallelujah', cursive</option>
        <option value="'Inter', sans-serif" style="font-family:'Inter', sans-serif"<?=$resume['font']=="'Inter', sans-serif"?'selected':''?>>'Inter', sans-serif</option>
        <option value="'Roboto', sans-serif" style="font-family:'Roboto', sans-serif" <?=$resume['font']=="'Roboto', sans-serif"?'selected':''?>>'Roboto', sans-serif</option>
        <option value="'Inria Sans', sans-serif" style="font-family:'Inria Sans', sans-serif"<?=$resume['font']=="'Inria Sans', sans-serif"?'selected':''?>>'Inria Sans', sans-serif</option>
    </select>
    ...
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

<script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
<script src="https://unpkg.com/jspdf@latest/dist/jspdf.umd.min.js"></script>
<scrip>

<!-- <script>
  window.addEventListener("DOMContentLoaded", function () {
    const { jsPDF } = window.jspdf;

    
    const downloadBtn = document.getElementById("downloadpdf");

    if (downloadBtn) {
      downloadBtn.addEventListener("click", function () {
        const doc = new jsPDF("p", "mm", "a4");
        const page = document.querySelector(".page");

        doc.html(page, {
          callback: function (doc) {
            
            const filename = "<?= $resume['full_name'] ?> - <?= $resume['resume_title'] ?>.pdf";
            doc.save(filename);
          },
          margin: [2, 2, 2, 2],
          autoPaging: "text", -->
  <!-- //         x: 0,
  //         y: 0,
  //         html2canvas: {
  //           scale: 0.5,
  //           useCORS: true 
  //         }
  //       });
  //     });
  //   } else {
  //     console.error("Download button not found.");
  //   }
  // }); -->



  <script>
  window.addEventListener("DOMContentLoaded", function () {
    const { jsPDF } = window.jspdf;
    const downloadBtn = document.getElementById("downloadpdf");

    if (downloadBtn) {
      downloadBtn.addEventListener("click", function () {
        const page = document.querySelector(".page");

        // Temporarily modify page style to ensure no overflow or clipping
        const originalStyle = {
          width: page.style.width,
          height: page.style.height,
          overflow: page.style.overflow,
        };

        // Temporarily set to ensure we capture full width and height
        page.style.width = "100%";  // Ensure the content fills the available width
        page.style.overflow = "visible";  // Allow content to overflow if necessary

        // Get the full dimensions of the page content
        const pageWidth = page.scrollWidth;
        const pageHeight = page.scrollHeight;

        // Capture the content using html2canvas
        html2canvas(page, {
          scale: 3,  // Increase the resolution for better quality
          width: pageWidth,  // Force full width capture
          height: pageHeight,  // Force full height capture
          useCORS: true,  // Handle external resources (images, fonts, etc.)
          scrollY: -window.scrollY,  // Adjust for any page scrolling
          logging: false,  // Disable logging for cleaner output
          x: 0,  // Start capturing from the top-left corner
          y: 0,  // Start capturing from the top-left corner
        }).then((canvas) => {
          const imgData = canvas.toDataURL('image/png');

          // Convert pixels to millimeters for the PDF
          const pxToMm = (px) => px * 0.264583;
          const pdfWidth = pxToMm(canvas.width);
          const pdfHeight = pxToMm(canvas.height);

          // Create a new PDF document with the dimensions of the content
          const pdf = new jsPDF('p', 'mm', [pdfWidth, pdfHeight]);

          // Calculate the margins for centering the content
          const marginX = (pdf.internal.pageSize.width - pdfWidth) / 2;
          const marginY = (pdf.internal.pageSize.height - pdfHeight) / 2;

          // Add the image to the PDF at the calculated position
          pdf.addImage(imgData, 'PNG', marginX, marginY, pdfWidth, pdfHeight);

          // Save the PDF with dynamic filename
          const filename = "<?= $resume['full_name'] ?> - <?= $resume['resume_title'] ?>.pdf";
          pdf.save(filename);

          // Restore original styles after capture
          page.style.width = originalStyle.width;
          page.style.height = originalStyle.height;
          page.style.overflow = originalStyle.overflow;
        }).catch((error) => {
          console.error("Error while capturing canvas:", error);
        });
      });
    } else {
      console.error("Download button not found.");
    }
  });




    




        
          
   









 $("#font").change(function(){
    let font=$(this).find(":selected").val();
    $(".page").css('font-family',font);

    $.ajax({
        url:'actions/changefont.action.php',
        method:'post',
        data:{
            resume_id: <?=@$resume['id']?> ,
            font : font
        },
        success:function(res){
            console.log(res);
        },
        error:function(res){
            console.log(res);
            alert('font is not updated!');
        }
    })
    
   })

$("#print").click(function() {
    $(".extra").hide();

    window.print();

    setTimeout(() => {
        $(".extra").show();

    }, 500);
    
})   
</script>
  <!-- Theme Toggle Button -->
   <!-- Theme Change Button -->
<!-- Theme Button -->
<!-- Theme Button -->
<!-- Theme Button -->
<button class="btn btn-light btn-sm" data-bs-toggle="offcanvas" data-bs-target="#theme">
  <!-- <i class="bi bi-backpack4-fill"></i> Resume Templates -->
</button>

<!-- Offcanvas Template Selection -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="theme" aria-labelledby="themeLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="themeLabel">Select Resume Template</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <button class="btn btn-outline-primary w-100 mb-2" id="template-one">Template 1</button>
    <button class="btn btn-outline-success w-100 mb-2" id="template-two">Template 2</button>
    <button class="btn btn-outline-danger w-100 mb-2" id="template-three">Template 3</button>
    <button class="btn btn-outline-warning w-100 mb-2" id="template-four">Template 4</button>
  </div>
</div>

<!-- Resume Layout -->
<!-- <div class="resume-wrapper" id="resumeWrapper">
 
  
  <div class="resume" id="resumeContent">

  <div class="resume-body d-flex" id="resumeBody">
  <div class="resume-left p-3" id="resumeLeft">
    <div class="fw-bold name"><?=$resume['full_name']?></div>
    <div>Mobile: +91-<?=$resume['mobile_no']?></div>
    <div>Email: <?=$resume['email_id']?></div>
    <div>Address: <?=$resume['address']?></div>
    <hr>
    <div class="fw-bold">Skills</div>
    <div class="skills">
      <?php
      if($skills){
        foreach($skills as $skill){
          echo "<div>- {$skill['skill']}</div>";
        }
      } else {
        echo "<div>- No skills added!</div>";
      }
      ?>
    </div>
    <hr>
    <div class="fw-bold">Languages</div>
    <div><?=$resume['languages']?></div>
  </div>

  <div class="resume-right p-3" id="resumeRight">
    <div class="fw-bold fs-4 mb-3 text-center">Resume</div>

    <div class="fw-bold">Objective</div>
    <div><?=$resume['objective']?></div>
    <hr>

    <div class="fw-bold">Experience</div>
    <?php
    if($exps){
      foreach($exps as $exp){
        echo "<div class='mb-2'><strong>- {$exp['position']}</strong> at {$exp['company']} ({$exp['started']} – {$exp['ended']})<br>{$exp['job_desc']}</div>";
      }
    } else {
      echo "<div>I am a Fresher.</div>";
    }
    ?>
    <hr>

    <div class="fw-bold">Education</div>
    <?php
    if($edus){
      foreach($edus as $edu){
        echo "<div class='mb-2'><strong>- {$edu['course']}</strong> at {$edu['institute']} ({$edu['started']} – {$edu['ended']})</div>";
      }
    } else {
      echo "<div>No Education Info.</div>";
    }
    ?>
    <hr>

    <div class="fw-bold">Personal Details</div>
    <table>
      <tr><td>Date of Birth</td><td>: <?=date('d F Y',strtotime($resume['dob']))?></td></tr>
      <tr><td>Gender</td><td>: <?=$resume['gender']?></td></tr>
      <tr><td>Religion</td><td>: <?=$resume['religion']?></td></tr>
      <tr><td>Nationality</td><td>: <?=$resume['nationality']?></td></tr>
      <tr><td>Marital Status</td><td>: <?=$resume['marital_status']?></td></tr>
      <tr><td>Hobbies</td><td>: <?=$resume['hobbies']?></td></tr>
    </table>
    <hr>

    <div class="fw-bold">Declaration</div>
    <div>I hereby declare that the above information is correct to the best of my knowledge.</div>
    <div class="d-flex justify-content-between mt-4">
      <div>Date: <?=date('d F, Y',$resume['updated_at'])?></div>
      <div><?=$resume['full_name']?></div>
    </div>
  </div>
</div>
</div></div> -->

<!-- Styling -->
<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }
  .resume-wrapper {
    width: 100%;
    min-height: 100vh;
    padding: 20px;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #f2f2f2;
  }
  
    .resume {
    width: 80%; /* ya jitna chaaho */
    margin: 0 auto; /* isse div center me aayega */


    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    width: 800px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    transition: all 0.5s ease;
  }
  .resume-header {
    background: #1976d2;
    color: white;
    padding: 20px;
    text-align: center;
    transition: all 0.5s ease;
  }
  .resume-body {
    display: flex;
    transition: all 0.5s ease;
  }
  .resume-left {
    width: 30%;
    background: #f5f5f5;
    padding: 20px;
    transition: all 0.5s ease;
  }
  .resume-right {
    width: 70%;
    padding: 20px;
    transition: all 0.5s ease;
  }
  .resume-left {
  min-width: 250px;
  background: #f5f5f5;
  padding: 20px;
  transition: all 0.5s ease;
}

.resume-right {
  flex: 1;
  background: #ffffff;
  padding: 20px;
  transition: all 0.5s ease;
}

.resume-body {
  display: flex;
  width: 100%;
  transition: all 0.5s ease;
  gap: 20px;
}

</style> 




<script>
  const templates = {
    'template-one': {
      headerBg: '#1976d2',
      leftBg: '#f5f5f5',
      rightBg: '#ffffff',
      flexDirection: 'row'
    },
    'template-two': {
      headerBg: '#388e3c',
      leftBg: '#e8f5e9',
      rightBg: '#ffffff',
      flexDirection: 'row-reverse'
    },
    'template-three': {
      headerBg: '#d32f2f',
      leftBg: '#ffcdd2',
      rightBg: '#ffffff',
      flexDirection: 'row'
    },
    'template-four': {
      headerBg: '#fbc02d',
      leftBg: '#fff9c4',
      rightBg: '#ffffff',
      flexDirection: 'column'
    }
  };

  function applyTemplate(templateKey) {
  const style = templates[templateKey];
  const resumeContent = document.getElementById('resumeContent');
  const resumeBody = document.getElementById('resumeBody');
  const resumeLeft = document.getElementById('resumeLeft');
  const resumeRight = document.getElementById('resumeRight');

  if (!style || !resumeContent || !resumeLeft || !resumeRight || !resumeBody) return;

  // Set backgrounds
  resumeLeft.style.backgroundColor = style.leftBg;
  resumeRight.style.backgroundColor = style.rightBg;
  resumeContent.style.backgroundColor = style.rightBg;

  // Set layout
  resumeBody.style.flexDirection = style.flexDirection;

  localStorage.setItem('selectedTemplate', templateKey);
}



  Object.keys(templates).forEach(key => {
    document.getElementById(key).addEventListener('click', () => {
      applyTemplate(key);
      bootstrap.Offcanvas.getInstance(document.getElementById('theme')).hide();
    });
  });

  // Load selected template on page load
  document.addEventListener('DOMContentLoaded', () => {
    const saved = localStorage.getItem('selectedTemplate') || 'template-one';
    applyTemplate(saved);
  });
</script>
</body>
</html>
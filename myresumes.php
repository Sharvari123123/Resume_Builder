<?php
$title = "My Resumes | Resume Builder";
require './assets/includes/header.php';
require './assets/includes/navbar.php';

$fn->authPage();

// Safely fetch resumes using a prepared statement
$user_id = $fn->Auth()['id'];
$stmt = $db->prepare('SELECT * FROM resumes WHERE user_id = ?');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$resumes = $result->fetch_all(MYSQLI_ASSOC);
?>

<style>
    body {
        background-image: url('./assets/images/back.png');
        background-size: cover;
        background-repeat: no-repeat;
        background-attachment: fixed;
        background-color: yellow;
    }
</style>

<div class="container">
    <div class="bg-white rounded shadow p-2 mt-4" style="min-height:80vh">
        <div class="d-flex justify-content-between border-bottom">
            <h5>Resumes</h5>
            <div>
                <a href="createresume.php" class="text-decoration-none"><i class="bi bi-file-earmark-plus"></i> Add New</a>
            </div>
        </div>

        <div class="row mt-3 justify-content-center">
            <?php if (!empty($resumes)) { ?>
                <?php foreach ($resumes as $resume) { ?>
                    <div class="col-12 col-md-6 p-2">
                        <div class="p-3 border rounded shadow-sm">
                            <h5><?= htmlspecialchars($resume['resume_title']) ?></h5> 
                            <p class="small text-secondary m-0" style="font-size:12px">
                                <i class="bi bi-clock-history"></i> Last Updated <?= date('d F, Y h:i A', $resume['updated_at']) ?>
                            </p>
                            <div class="d-flex gap-2 mt-1">
                                <a href="resume.php?resume=<?= urlencode($resume['slug']) ?>" target="_blank" class="text-decoration-none small"><i class="bi bi-file-text"></i> Open</a>
                                <a href="updateresume.php?resume=<?= urlencode($resume['slug']) ?>" class="text-decoration-none small"><i class="bi bi-pencil-square"></i> Edit</a>
                                <a href="actions/deleteresume.action.php?id=<?= urlencode($resume['id']) ?>" class="text-decoration-none small"><i class="bi bi-trash2"></i> Delete</a>
                                <a href="actions/clonecv.action.php?resume=<?= urlencode($resume['slug']) ?>" class="text-decoration-none small"><i class="bi bi-copy"></i> Clone</a>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <div class="text-center py-3 border rounded mt-3 w-100" style="background-color: rgba(236, 236, 236, 0.56);">
                    <i class="bi bi-file-text"></i> No Resumes Available
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<?php
require './assets/includes/footer.php';
?>

<?php
function genererReference() {
    return 'FF-' . strtoupper(uniqid());
}

function formaterPrix($prix) {
    return number_format($prix, 0, ',', ' ') . ' FCFA';
}

function securiser($valeur) {
    return htmlspecialchars(trim($valeur), ENT_QUOTES, 'UTF-8');
}

function estConnecteAdmin() {
    return isset($_SESSION['admin_id']);
}

function redirigerSiNonConnecte() {
    if (!estConnecteAdmin()) {
        header('Location: /admin/login.php');
        exit;
    }
}

function getImagesFromFolder($folderPath, $webPath) {
    $images = [];
    $validExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    if (is_dir($folderPath)) {
        $files = scandir($folderPath);
        foreach ($files as $file) {
            if ($file !== '.' && $file !== '..') {
                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                if (in_array($ext, $validExtensions)) {
                    $images[] = $webPath . '/' . $file;
                }
            }
        }
    }
    return $images;
}

function getRandomImage($folderPath, $webPath) {
    $images = getImagesFromFolder($folderPath, $webPath);
    if (count($images) > 0) {
        return $images[array_rand($images)];
    }
    return null;
}

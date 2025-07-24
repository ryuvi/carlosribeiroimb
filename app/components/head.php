<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
        if (!empty($metaTags) && is_array($metaTags)) {
            foreach ($metaTags as $meta) {
                if (!empty($meta['name'])) {
                    echo '<meta name="' . htmlspecialchars($meta['name']) . '" content="' . htmlspecialchars($meta['content']) . '">' . "\n";
                } elseif (!empty($meta['property'])) {
                    echo '<meta property="' . htmlspecialchars($meta['property']) . '" content="' . htmlspecialchars($meta['content']) . '">' . "\n";
                } elseif (!empty($meta['http-equiv'])) {
                    echo '<meta http-equiv="' . htmlspecialchars($meta['http-equiv']) . '" content="' . htmlspecialchars($meta['content']) . '">' . "\n";
                }
            }
        }
    ?>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="shortcut icon" href="<?php echo SITE_LOGO; ?>" type="image/x-icon">
    <!-- <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script> -->
    <!-- <link rel="stylesheet" href="/public/assets/css/global.css"> -->
     <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.js"></script>



    <title><?php echo SITE_NAME; ?></title>
</head>

<?php include_once('app/components/styles.php'); ?>

<body style="max-width: 100dvw; overflow-x: hidden; height: 100dvh; display: flex; flex-direction: column; flex: 1">
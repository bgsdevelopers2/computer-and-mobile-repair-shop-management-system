<?php
$aboutContent = $_settings->info('content_about_us');
if ($aboutContent === false || trim((string) $aboutContent) === '') {
    $aboutContent = is_file(base_app . 'about_us.html') ? (string) file_get_contents(base_app . 'about_us.html') : '';
}
$aboutContent = sanitize_rich_html((string) $aboutContent);
?>
<h3 class="text-center">About Us</h3>
<hr>
<div>
    <?= $aboutContent ?>
</div>

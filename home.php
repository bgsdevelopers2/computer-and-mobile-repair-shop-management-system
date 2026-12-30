<?php
$welcomeContent = $_settings->info('content_welcome');
if ($welcomeContent === false || trim((string) $welcomeContent) === '') {
    $welcomeContent = is_file(base_app . 'welcome.html') ? (string) file_get_contents(base_app . 'welcome.html') : '';
}
$welcomeContent = sanitize_rich_html((string) $welcomeContent);
?>
<style>
    .car-cover{
        width:10em;
    }
    .car-item .col-auto{
        max-width: calc(100% - 12em) !important;
    }
    .car-item:hover{
        transform:translate(0, -4px);
        background:#a5a5a521;
    }
    .banner-img-holder{
        height:25vh !important;
        width: calc(100%);
        overflow: hidden;
    }
    .banner-img{
        object-fit:scale-down;
        height: calc(100%);
        width: calc(100%);
        transition:transform .3s ease-in;
    }
    .car-item:hover .banner-img{
        transform:scale(1.3)
    }
    .welcome-content img{
        margin:.5em;
    }
</style>
<div class="col-lg-12 py-5">
    <div class="container-fluid">
        <div class="card card-outline card-lightblue shadow rounded-0">
            <div class="card-body rounded-0">
                <div class="container-fluid">
                    <h3 class="text-center">Welcome</h3>
                    <hr>
                    <div class="welcome-content">
                        <?= $welcomeContent ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="content py-5">
    <h3 class="">Our Services</h3>
    <hr>
    <div class="container-fluid">
        <div class="row row-cols-sm-1 row-cols-md-2 row-cols-lg-3 gx-2 gy-2">
            <?php
            $services = $conn->fetchAll('SELECT * FROM service_list WHERE delete_flag = 0 ORDER BY service ASC');
            if (empty($services)):
            ?>
                <div class="col-12">
                    <div class="alert alert-light border text-center">No services available at the moment.</div>
                </div>
            <?php
            else:
                foreach ($services as $row):
            ?>
                <div class="col mb-3">
                    <div class="callout border-primary rounded-0 shadow h-100">
                        <h3><b><?= e($row['service']) ?></b></h3>
                        <div class="form-group">
                            <span class="float-right"><i class="fa fa-tags text-muted"></i> <?= number_format((float) $row['cost'], 2) ?></span>
                        </div>
                        <p class="text-muted"><small><?= nl2br(e($row['description'])) ?></small></p>
                    </div>
                </div>
            <?php
                endforeach;
            endif;
            ?>
        </div>
    </div>
</div>

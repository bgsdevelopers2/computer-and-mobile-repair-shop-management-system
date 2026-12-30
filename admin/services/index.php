<?php require_admin_role(false); ?>
<style>
    .img-thumb-path{
        width:100px;
        height:80px;
        object-fit:scale-down;
        object-position:center center;
    }
</style>
<div class="card card-outline card-primary rounded-0 shadow">
    <div class="card-header">
        <h3 class="card-title">List of Services</h3>
        <div class="card-tools">
            <a href="javascript:void(0)" id="create_new" class="btn btn-flat btn-sm btn-primary"><span class="fas fa-plus"></span> Add New Service</a>
        </div>
    </div>
    <div class="card-body">
        <div class="container-fluid">
            <table class="table table-hover table-striped">
                <colgroup>
                    <col width="5%">
                    <col width="20%">
                    <col width="20%">
                    <col width="30%">
                    <col width="10%">
                    <col width="15%">
                </colgroup>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date Created</th>
                        <th>Service</th>
                        <th>Description</th>
                        <th>Cost</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    $rows = $conn->fetchAll('SELECT * FROM service_list WHERE delete_flag = 0 ORDER BY service ASC');
                    foreach ($rows as $row):
                    ?>
                        <tr>
                            <td class="text-center"><?= $i++ ?></td>
                            <td><?= e(date('Y-m-d H:i', strtotime((string) $row['date_created']))) ?></td>
                            <td><?= e(ucwords((string) $row['service'])) ?></td>
                            <td class="truncate-1"><?= e($row['description']) ?></td>
                            <td class="text-right"><?= number_format((float) $row['cost'], 2) ?></td>
                            <td align="center">
                                <button type="button" class="btn btn-flat btn-default btn-sm dropdown-toggle dropdown-icon" data-toggle="dropdown">
                                    Action
                                    <span class="sr-only">Toggle Dropdown</span>
                                </button>
                                <div class="dropdown-menu" role="menu">
                                    <a class="dropdown-item view_data" href="javascript:void(0)" data-id="<?= (int) $row['id'] ?>"><span class="fa fa-eye text-dark"></span> View</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item edit_data" href="javascript:void(0)" data-id="<?= (int) $row['id'] ?>"><span class="fa fa-edit text-primary"></span> Edit</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item delete_data" href="javascript:void(0)" data-id="<?= (int) $row['id'] ?>"><span class="fa fa-trash text-danger"></span> Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
    $(document).ready(function(){
        $('#create_new').click(function(){
            uni_modal("Add New Service", "services/manage_service.php");
        });
        $('.edit_data').click(function(){
            uni_modal("Update Service Details", "services/manage_service.php?id=" + encodeURIComponent($(this).attr('data-id')));
        });
        $('.delete_data').click(function(){
            _conf("Are you sure to delete this Service permanently?", "delete_service", [$(this).attr('data-id')]);
        });
        $('.view_data').click(function(){
            uni_modal("Service Details", "services/view_service.php?id=" + encodeURIComponent($(this).attr('data-id')));
        });
        $('.table td, .table th').addClass('py-1 px-2 align-middle');
        $('.table').dataTable({
            columnDefs: [
                { orderable: false, targets: 5 }
            ]
        });
    });
    function delete_service($id){
        start_loader();
        $.ajax({
            url: _base_url_ + "classes/Master.php?f=delete_service",
            method: "POST",
            data: {id: $id},
            dataType: "json",
            error: function(err){
                console.log(err);
                alert_toast("An error occurred.", 'error');
                end_loader();
            },
            success: function(resp){
                if (typeof resp === 'object' && resp.status === 'success') {
                    location.reload();
                } else {
                    alert_toast((resp && resp.msg) ? resp.msg : "An error occurred.", 'error');
                    end_loader();
                }
            }
        });
    }
</script>

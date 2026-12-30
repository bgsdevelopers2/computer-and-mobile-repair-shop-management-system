<?php if ($_settings->chk_flashdata('success')): ?>
<script>
    alert_toast(<?= json_encode((string) $_settings->flashdata('success')) ?>, 'success');
</script>
<?php endif; ?>

<style>
    .img-avatar{
        width:45px;
        height:45px;
        object-fit:cover;
        object-position:center center;
        border-radius:100%;
    }
</style>
<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title">List of Clients</h3>
        <div class="card-tools">
            <a href="javascript:void(0)" id="create_new" class="btn btn-flat btn-sm btn-primary"><span class="fas fa-plus"></span> Add New Client</a>
        </div>
    </div>
    <div class="card-body">
        <div class="container-fluid">
            <table class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date Added</th>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Email</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    $rows = $conn->fetchAll(
                        "SELECT *, (firstname || CASE WHEN COALESCE(middlename, '') != '' THEN ' ' || middlename ELSE '' END || ' ' || lastname) AS name "
                        . 'FROM client_list WHERE delete_flag = 0 ORDER BY firstname ASC, lastname ASC'
                    );
                    foreach ($rows as $row):
                    ?>
                        <tr>
                            <td class="text-center"><?= $i++ ?></td>
                            <td><?= e(date('Y-m-d H:i', strtotime((string) $row['date_created']))) ?></td>
                            <td><?= e(ucwords((string) $row['name'])) ?></td>
                            <td><p class="m-0 truncate-1"><?= e($row['contact']) ?></p></td>
                            <td><p class="m-0 truncate-1"><?= e($row['email']) ?></p></td>
                            <td align="center">
                                <button type="button" class="btn btn-flat btn-default btn-sm dropdown-toggle dropdown-icon" data-toggle="dropdown">
                                    Action
                                    <span class="sr-only">Toggle Dropdown</span>
                                </button>
                                <div class="dropdown-menu" role="menu">
                                    <a class="dropdown-item edit_data" href="javascript:void(0)" data-id="<?= (int) $row['id'] ?>"><span class="fa fa-edit text-dark"></span> Edit</a>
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
        $('.delete_data').click(function(){
            _conf("Are you sure to delete this client permanently?", "delete_client", [$(this).attr('data-id')]);
        });
        $('#create_new').click(function(){
            uni_modal("Add New Client Details", "clients/manage_client.php", 'mid-large');
        });
        $('.edit_data').click(function(){
            uni_modal("Update Client Details", "clients/manage_client.php?id=" + encodeURIComponent($(this).attr('data-id')), 'mid-large');
        });
        $('.table td,.table th').addClass('py-1 px-2 align-middle');
        $('.table').dataTable();
    });
    function delete_client($id){
        start_loader();
        $.ajax({
            url: _base_url_ + "classes/Master.php?f=delete_client",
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

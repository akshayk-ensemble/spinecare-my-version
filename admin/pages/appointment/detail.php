<?php 
## posting
$id = isset($_GET['v2'])?$_GET['v2']:'';
$appointment = $db->get('appointments', array('id'=>$id));

if($appointment==false){
    $site->redirect($site->adminurl.'appointment/');
}
$countryCode = $account->getCountryDetails($appointment->cntry_code, $account->getCountryCode());
?>
<div class="text-end mb-5 d-print-none">
    <a href="appointment/" class="text-right btn btn-sm btn-success font-weight-bold"> <i class="fas fa-backward"></i> Back</a>
</div>

<div class="d-flex flex-column flex-xl-row gap-6 gap-lg-6 mb-5">
    <div class="card card-flush py-4 flex-row-fluid" style="width: 100%">
        <!--begin::Card header-->
        <div class="card-header">
            <div class="card-title">
                <h2>Appointment Details</h2>
            </div>
        </div>
        <!--end::Card header-->
        <!--begin::Card body-->
        <div class="card-body pt-0">
            <div class="table-responsive">
                <!--begin::Table-->
                <table class="table align-middle table-row-bordered mb-0 fs-6 gy-5 min-w-300px">
                    <tbody class="fw-semibold text-gray-600">
                        <tr>
                            <td class="text-muted">
                                <div class="d-flex align-items-center">Date Added</div>
                            </td>
                            <td class="fw-bold text-end"><?php echo date('d-m-Y h:i A', strtotime($appointment->created_at))?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">
                                <div class="d-flex align-items-center">Name</div>
                            </td>
                            <td class="fw-bold text-end"><?php echo $appointment->fname.' '.$appointment->lname?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">
                                <div class="d-flex align-items-center">Email</div>
                            </td>
                            <td class="fw-bold text-end"><?php echo $appointment->email?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">
                                <div class="d-flex align-items-center">Phone</div>
                            </td>
                            <td class="fw-bold text-end"><?php echo !empty($countryCode)?$countryCode['code'].' '.$appointment->phone:$appointment->phone?></td>
                        </tr>
                        <?php
                        if($appointment->inq_type!=''){
                            ?>
                            <tr>
                                <td class="text-muted">
                                    <div class="d-flex align-items-center">Inquiry Type</div>
                                </td>
                                <td class="fw-bold text-end"><?php echo $appointment->inq_type?></td>
                            </tr>
                            <?php
                        }
                        if($appointment->inq_type == 'Appointment Scheduling'){
                            if($appointment->appointment_details!=''){
                                ?>
                                <tr>
                                    <td class="text-muted">
                                        <div class="d-flex align-items-center">Appointment Details</div>
                                    </td>
                                    <td class="fw-bold text-end"><?php echo $appointment->appointment_details?></td>
                                </tr>
                                <?php
                            }
                            ?>
                            <tr>
                                <td class="text-muted">
                                    <div class="d-flex align-items-center">Preferred Date & Time</div>
                                </td>
                                <td class="fw-bold text-end">
                                    <?php echo date('d-m-Y', strtotime($appointment->pref_date))?><br>
                                    <span class="text-muted"><?php echo date('H:i A', strtotime($appointment->pref_time))?></span>
                                </td>
                            </tr>
                            <?php
                        }
                        if($appointment->message!=''){
                            ?>
                            <tr>
                                <td class="text-muted">
                                    <div class="d-flex align-items-center">Message or Inquiry</div>
                                </td>
                                <td class="fw-bold text-end"><?php echo $appointment->message?></td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
                <!--end::Table-->
            </div>
        </div>
        <!--end::Card body-->
    </div>
</div>
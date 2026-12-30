<?php $db = new DBHelper(); ?>
<div class="container">
    <div class="content">
        <?php
        if (!empty($_REQUEST['msg'])) {
            if ($_REQUEST['msg'] == "succ") {
                echo "<div class='alert alert-success fade in'><a href='#' class='close' data-dismiss='alert'>&times;</a>
    <strong>Admission letter content has been updated successfully</strong>.
</div>";
            } else if ($_REQUEST['msg'] == "fail") {
                echo "<div class='alert alert-danger fade in'><a href='#' class='close' data-dismiss='alert'>&times;</a>
    <strong>Error - admission letter content was not updated</strong>.
</div>";
            }
        }
        ?>
        <h3>Admission Letter Content</h3>
        <p class="text-muted">These values are printed on the admission letters applicants download. Update them before each intake.</p>

        <?php foreach (array('certified', 'vakil') as $letterType) {
            $tpl = $db->getLetterTemplate($letterType);
            $feeRows = $db->parseLetterFees($tpl['fees']);
            $total = 0;
            foreach ($feeRows as $fr) {
                $total += (float)str_replace(',', '', $fr[1]);
            }
        ?>
            <div class="panel panel-default">
                <div class="panel-heading"><strong><?php echo htmlspecialchars($tpl['letterName']); ?> Letter</strong></div>
                <div class="panel-body">
                    <form method="post" action="action_letter_template_setting.php">
                        <div class="row">
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label>Intake Month</label>
                                    <input type="text" name="intakeMonth" value="<?php echo htmlspecialchars($tpl['intakeMonth']); ?>" class="form-control" placeholder="e.g. January" required>
                                    <span class="help-block">Prints as "ADMISSION FOR THE JANUARY INTAKE ..."</span>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label>Programme Year</label>
                                    <input type="text" name="programYear" value="<?php echo htmlspecialchars($tpl['programYear']); ?>" class="form-control" placeholder="e.g. 2027/2028" required>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label>School Opening Date</label>
                                    <input type="date" name="openingDate" value="<?php echo htmlspecialchars($tpl['openingDate']); ?>" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label>Letterhead Phone</label>
                                    <input type="text" name="phone" value="<?php echo htmlspecialchars($tpl['phone']); ?>" class="form-control" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label>Fee Page Heading</label>
                                    <textarea name="feeHeading" rows="3" class="form-control"><?php echo htmlspecialchars($tpl['feeHeading']); ?></textarea>
                                    <span class="help-block">One heading line per row (printed under the school name).</span>
                                </div>
                            </div>
                            <div class="col-lg-8">
                                <div class="form-group">
                                    <label>Fee Structure</label>
                                    <textarea name="fees" rows="11" class="form-control" style="font-family:monospace;"><?php echo htmlspecialchars($tpl['fees']); ?></textarea>
                                    <span class="help-block">One fee per line as <code>Fee name | Amount</code>. Letters (a), (b), ... and the total are added automatically. Current total: <strong><?php echo number_format($total, 2); ?></strong></span>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="letterType" value="<?php echo $letterType; ?>">
                        <input type="hidden" name="action_type" value="edit">
                        <input type="submit" name="doSave" value="Save <?php echo htmlspecialchars($tpl['letterName']); ?> Letter" class="btn btn-primary">
                    </form>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

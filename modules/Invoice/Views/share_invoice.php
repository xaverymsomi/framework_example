<div id="page-content">
    <div id="data_content"
         data-form="<?php echo htmlspecialchars(json_encode($this->data, JSON_NUMERIC_CHECK), ENT_COMPAT, 'UTF-8') ?>"
         data-dropdowns="<?php echo htmlspecialchars(json_encode($this->dropdowns, JSON_NUMERIC_CHECK), ENT_COMPAT, 'UTF-8') ?>"></div>
    <div id="display_content">
        <form name="invoice" ng-submit="saveProfileOperation('<?php echo $this->controller?>', '<?php echo $this->action?>')" novalidate>
            <div class="modal-header" style="background-color:#00263A; color: white;">
                <button type="button" ng-click="cancel()" class="close" data-dismiss="modal" style="color: white; font-size: 35px;">&times;</button>
                <h4 class="modal-title ocean"><i class="pe pe-7s-share pe-fw pe-va pe-2x"></i><?php echo $this->title ?></h4>
            </div>
            <div class="modal-body">
                <div class="notification-area"></div>
                <div class="form-horizontal">
                    <div class="row">
                        <div class="col-md-12 col-lg-12">
                            <div class="panel panel-default">
                                <div class="panel-body">
                                    <h5 style="text-align: center; font-size: 1.3em; opacity: 0.6; text-transform: uppercase"><?php echo $this->form_title; ?></h5>
                                    <hr/>
                                    <div class="row">
                                        <div class="col-md-12 col-lg-12">
                                            <?php
                                            include 'forms/share_invoice.html';
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <span ng-if="ProcessingData === true"><i class="fa fa-spinner fa-pulse fa-2x fa-fw"></i> Processing your request, please wait... &nbsp; &nbsp;</span>
                <button type="submit" ng-disabled="invoice.$invalid || ProcessingData === true" class="btn btn-info" name="submit">Send</button>
                <button type="button" ng-disabled="ProcessingData === true" ng-click="cancel()" class="btn btn-danger" data-dismiss="modal" ng-disabled="ProcessingRequest === true">Close</button>
            </div>
        </form>
    </div>
</div>

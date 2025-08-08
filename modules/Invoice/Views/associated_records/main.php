<div id="page-content">
    <div id="data_content"
         data-associated="<?php echo htmlspecialchars(json_encode($this->data), ENT_COMPAT, 'UTF-8')?>"
         data-headings="<?php echo htmlspecialchars(json_encode($this->table_headers,JSON_NUMERIC_CHECK), ENT_COMPAT, 'UTF-8')?>"
         data-labels="<?php echo htmlspecialchars(json_encode($this->labels ?? [],JSON_NUMERIC_CHECK), ENT_COMPAT, 'UTF-8')?>"
         data-hiddens="<?php echo htmlspecialchars(json_encode($this->hiddens ?? [],JSON_NUMERIC_CHECK), ENT_COMPAT, 'UTF-8')?>"
         data-formatters="<?php echo htmlspecialchars(json_encode($this->formatters ?? [],JSON_NUMERIC_CHECK), ENT_COMPAT, 'UTF-8')?>"
         data-actions="<?php echo htmlspecialchars(json_encode($this->actions, JSON_NUMERIC_CHECK), ENT_COMPAT, 'UTF-8')?>"
    ></div>
    <div id="display_content">
        <div class="row">
            <div class="col-md-12">
                <div  style="max-height: 50vh;" class="scrolled-div" ng-if="associated_records.length > 0">
                    <div ng-switch="'<?php echo $this->caller ?>'">
                        <div ng-switch-default>
                            <?php include 'default.php' ?>
                        </div>
                    </div>
                </div>
                <div class="row" style="margin-top: 10px;" ng-if="associated_records.length === 0">
                    <div class="col-md-12 text-center">
                        <div class="panel panel-default">
                            <div class="panel-body">
                                <h5 class="text-info" style="font-size: 1.5em; opacity: 60%" ng-if="associated_records.length === 0">No <?php echo strtolower($this->caller) ?> data available</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

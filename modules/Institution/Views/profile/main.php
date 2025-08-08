<div class="panel panel-default" style="background-color: whitesmoke">
    <div class="panel-body">
        <h5 class="text-center"
            style="font-size: 2.0em; color: white; font-weight: 600; margin-top: 10px; padding: 10px; border-radius: 4px; background-color: {{ initial_tab_data['color']}}">
            {{ initial_tab_data['State']}}</h5>
        <div class="row" style="margin-top: 20px;">
            <div class="col-md-12 col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-body">
                        <h5 class="text-center" style="font-size: 1.3em; text-transform: uppercase; opacity: 0.6;">
                            Institution Details</h5>
                        <hr/>
                        <div class="row">
                            <div class="col-md-12 col-lg-12">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="panel panel-default">
                                            <div class="panel-body">

                                                <hr/>

                                                <div class="row">
                                                    <div class="col-md-6 col-lg-6">
                                                        <h5 style="font-size: 1.35em; float: left; opacity: 0.6;">
                                                            Institution Name</h5>
                                                    </div>
                                                    <div class="col-md-6 col-lg-6">
                                                        <h5 style="font-size: 1.4em; font-weight: 600; float: right;">
                                                            {{ initial_tab_data['Name'] }}</h5>
                                                    </div>
                                                </div>
                                                <hr style="margin: 0; opacity: 0.6;"/>

                                                <div class="row">
                                                    <div class="col-md-6 col-lg-6">
                                                        <h5 style="font-size: 1.35em; float: left; opacity: 0.6;">
                                                            Institution Type</h5>
                                                    </div>
                                                    <div class="col-md-6 col-lg-6">
                                                        <h5 style="font-size: 1.4em; color: orangered; font-weight: 600; float: right;">
                                                            {{ initial_tab_data['Institution Type'] }}</h5>
                                                    </div>
                                                </div>
                                                <hr style="margin: 0; opacity: 0.6;"/>

                                                <div class="row">
                                                    <div class="col-md-6 col-lg-6">
                                                        <h5 style="font-size: 1.35em; float: left; opacity: 0.6;">
                                                            Contact Person Name</h5>
                                                    </div>
                                                    <div class="col-md-6 col-lg-6">
                                                        <h5 style="font-size: 1.4em; color: {{ initial_tab_data['inspection_type_color'] }}; font-weight: 600; float: right;">
                                                            {{ initial_tab_data['Contact Person Name'] }}</h5>
                                                    </div>
                                                </div>
                                                <hr style="margin: 0; opacity: 0.6;"/>

                                                <div class="row">
                                                    <div class="col-md-6 col-lg-6">
                                                        <h5 style="font-size: 1.35em; float: left; opacity: 0.6;">Contact Person Email</h5>
                                                    </div>
                                                    <div class="col-md-6 col-lg-6">
                                                        <h5 style="font-size: 1.4em; font-weight: 600; float: right;">
                                                            {{ initial_tab_data['Contact Person Email'] }}</h5>
                                                    </div>
                                                </div>
                                                <hr style="margin: 0; opacity: 0.6;"/>
                                                <div class="row">
                                                    <div class="col-md-6 col-lg-6">
                                                        <h5 style="font-size: 1.35em; float: left; opacity: 0.6;">
                                                            Contact Person Phone</h5>
                                                    </div>
                                                    <div class="col-md-6 col-lg-6">
                                                        <h5 style="font-size: 1.4em; color: #292929; font-weight: 600; float: right;">
                                                            {{ initial_tab_data['Contact Person Phone'] }}</h5>
                                                    </div>
                                                </div>
                                                <hr style="margin: 0; opacity: 0.6;"/>
                                                <div class="row">
                                                    <div class="col-md-6 col-lg-6">
                                                        <h5 style="font-size: 1.35em; float: left; opacity: 0.6;">Added By</h5>
                                                    </div>
                                                    <div class="col-md-6 col-lg-6">
                                                        <h5 style="font-size: 1.4em; font-weight: 600; float: right;">
                                                            {{ initial_tab_data['Added By'] }}</h5>
                                                    </div>
                                                </div>
                                                <hr style="margin: 0; opacity: 0.6;"/>

                                                <div class="row">
                                                    <div class="col-md-6 col-lg-6">
                                                        <h5 style="font-size: 1.35em; float: left; opacity: 0.6;">
                                                            Added Date</h5>
                                                    </div>
                                                    <div class="col-md-6 col-lg-6">
                                                        <h5 style="font-size: 1.4em; color: #292929; font-weight: 600; float: right;">
                                                            {{ initial_tab_data['Added Date'] }}</h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
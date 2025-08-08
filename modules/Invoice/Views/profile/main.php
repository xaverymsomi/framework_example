<div class="panel panel-default" style="background-color: whitesmoke">
    <div class="panel-body">
        <h5 class="text-center" style="font-size: 2.0em; color: white; font-weight: 600; margin-top: 10px; padding: 10px; border-radius: 4px; background-color: {{ initial_tab_data.color}}">
            {{ initial_tab_data['Status']}}</h5>
        <div class="row" style="margin-top: 20px;">
            <div class="col-md-12 col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-body">
                        <h5 class="text-center" style="font-size: 1.3em; text-transform: uppercase">Invoice Details</h5>
                        <hr/>
                        <div class="row">
                            <div class="col-md-12 col-lg-12">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="panel panel-default">
                                            <div class="panel-body">
                                                <div class="row">
                                                    <div class="col-md-6 col-lg-6">
                                                        <h5 style="font-size: 1.35em; float: left;">Invoice Number</h5>
                                                    </div>
                                                    <div class="col-md-6 col-lg-6">
                                                        <h5 style="font-size: 1.4em; color: green; font-weight: 600; float: right;">{{ initial_tab_data['Invoice Number'] }}</h5>
                                                    </div>
                                                </div>
                                                <hr style="margin: 0; opacity: 0.6;"/>
                                                <div class="row">
                                                    <div class="col-md-6 col-lg-6">
                                                        <h5 style="font-size: 1.35em; float: left;">Control Number</h5>
                                                    </div>
                                                    <div class="col-md-6 col-lg-6">
                                                        <h5 style="font-size: 1.4em; color: orange; font-weight: 600; float: right;">{{ initial_tab_data['Control Number'] }}</h5>
                                                    </div>
                                                </div>
                                                <hr style="margin: 0; opacity: 0.6;"/>
                                                <div class="row">
                                                    <div class="col-md-6 col-lg-6">
                                                        <h5 style="font-size: 1.35em; float: left;">Application Reference</h5>
                                                    </div>
                                                    <div class="col-md-6 col-lg-6">
                                                        <h5 style="font-size: 1.4em; color: purple; font-weight: 600; float: right;">{{ initial_tab_data['Application Reference'] }}</h5>
                                                    </div>
                                                </div>
                                                <hr style="margin: 0; opacity: 0.6;"/>
                                                <div class="row">
                                                    <div class="col-md-6 col-lg-6">
                                                        <h5 style="font-size: 1.35em; float: left;">Invoice Type</h5>
                                                    </div>
                                                    <div class="col-md-6 col-lg-6">
                                                        <h5 style="font-size: 1.4em; color: orangered; font-weight: 600; float: right;">{{ initial_tab_data['Invoice Type'] }}</h5>
                                                    </div>
                                                </div>
                                                <hr style="margin: 0; opacity: 0.6;"/>
                                                <div class="row">
                                                    <div class="col-md-6 col-lg-6">
                                                        <h5 style="font-size: 1.35em; float: left;">Amount</h5>
                                                    </div>
                                                    <div class="col-md-6 col-lg-6">
                                                        <h5 style="font-size: 1.4em; font-weight: 600; float: right;">{{ initial_tab_data['Amount'] }} {{ initial_tab_data['Currency'] }}</h5>
                                                    </div>
                                                </div>
                                                <hr style="margin: 0; opacity: 0.6;"/>
                                                <div class="row">
                                                    <div class="col-md-6 col-lg-6">
                                                        <h5 style="font-size: 1.35em; float: left;">Added Date</h5>
                                                    </div>
                                                    <div class="col-md-6 col-lg-6">
                                                        <h5 style="font-size: 1.4em; font-weight: 600; float: right;">{{ initial_tab_data['added_date'] }}</h5>
                                                    </div>
                                                </div>
                                                <hr style="margin: 0; opacity: 0.6;"/>
                                                <div class="row">
                                                    <div class="col-md-6 col-lg-6">
                                                        <h5 style="font-size: 1.35em; float: left;">Added Time</h5>
                                                    </div>
                                                    <div class="col-md-6 col-lg-6">
                                                        <h5 style="font-size: 1.4em; font-weight: 600; float: right;">
                                                            {{ initial_tab_data['added_time'] }}</h5>
                                                    </div>
                                                </div>
                                                <hr style="margin: 0; opacity: 0.6;"/>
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
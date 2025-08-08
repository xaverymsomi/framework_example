<?php
date_default_timezone_set('Africa/Dar_es_Salaam');
?>

<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>



<div ng-controller="NexusDashboardController">
	<div class="row splice" id="button-row">
        <span id="progress" style="visibility:hidden;">
            <div class="lds-ripple">
                <div></div>
                <div></div>
            </div>
        </span>
		<div class="tab-content">
			<div class="tab-pane fade in active">

				<div class="row" style="">

					<div class="col-sm-12 col-md-6 col-lg-8">
						<h5 style="font-size: 2.0em;">Dashboard: Inbound</h5>
					</div>
					<!---->
					<!--					<div class="col-sm-12 col-md-3 col-lg-2">-->
					<!--						<h5 style="text-transform: uppercase; margin: 0; margin-bottom: -5px;">Income (Today)</h5>-->
					<!--						<span style="font-size: 2.0em; color: rgb(10,40,64);">-->
					<!--                            $ {{ (payment_summary_by_today[0].today_amount || 0) | number }}-->
					<!--                        </span>-->
					<!--					</div>-->
					<!---->
					<!--					<div class="col-sm-12 col-md-3 col-lg-2">-->
					<!--						<h5 style="text-transform: uppercase; margin: 0; margin-bottom: -5px;">Income-->
					<!--							(--><?php //echo date('M') . ' ' . date('Y'); ?><!--)</h5>-->
					<!--						<span style="font-size: 2.0em; color: rgb(83,33,33);">-->
					<!--                            $ {{ (payment_summary_by_monthly[0].monthly_insurance || 0) | number }}-->
					<!--                        </span>-->
					<!--					</div>-->

				</div>

				<div class="row" style="margin-top: 10px; padding-top: 5px;">

					<div class="col-sm-12 col-md-6 col-lg-6">
						<div class="row">

							<div class="col-sm-12 col-md-6 col-lg-6">

								<div class="panel panel-default"
								     style="background: linear-gradient(90deg, rgba(10,40,64,1) 0%, rgba(82,148,207,1) 100%); border-radius: 6px;">
									<div class="panel-body" style="padding: 10px;">
										<h5 style="color: white; text-transform: uppercase;">Total Applications
											(Today)</h5>
										<h5>
                                            <span style="font-size: 2.0em; color: white;">
                                                {{ (getTotalApplicationsToday[0].TotalApplicationsToday || 0) | number }}
                                            </span>
										</h5>
									</div>
								</div>
							</div>

							<div class="col-sm-12 col-md-6 col-lg-6">
								<div class="panel panel-default"
								     style="background: linear-gradient(90deg, rgba(83,33,33,1) 0%, rgba(203,64,64,1) 67%); border-radius: 6px;">
									<div class="panel-body" style="padding: 10px;">
										<h5 style="color: white; text-transform: uppercase;">
											Total Applications (<?php echo date('M') . ' ' . date('Y'); ?>)
										</h5>
										<h5>
                                            <span style="font-size: 2.0em; color: white;">
                                                {{ (getTotalApplications[0].TotalApplications || 0) | number }}
                                            </span>
										</h5>
									</div>
								</div>
							</div>

							<div class="col-sm-12 col-md-6 col-lg-6">
								<div class="panel panel-default"
								     style="background: linear-gradient(90deg, rgba(46,67,146,1) 0%, rgba(1,195,181,1) 100%); border-radius: 6px;">
									<div class="panel-body" style="padding: 10px;">
										<h5 style="color: white; text-transform: uppercase;">Paid Applications
											(Today)</h5>
										<h5>
                                            <span style="font-size: 2.0em; color: white;">
                                                {{ (allApplicationToday[0].TotalPaidApplicationsToday || 0) | number }}
                                            </span>
										</h5>
									</div>
								</div>
							</div>

							<div class="col-sm-12 col-md-6 col-lg-6">
								<div class="panel panel-default"
								     style="background: linear-gradient(90deg, rgba(0,186,129,1) 0%, rgba(97,240,191,1) 100%); border-radius: 6px;">
									<div class="panel-body" style="padding: 10px;">
										<h5 style="color: white; text-transform: uppercase;">
											Paid Applications (<?php echo date('M') . ' ' . date('Y'); ?>)
										</h5>
										<h5>
                                            <span style="font-size: 2.0em; color: white;">
                                                {{ (getTotalPaidApplications[0].TotalPaidApplications || 0) | number }}
                                            </span>
										</h5>
									</div>
								</div>
							</div>

						</div>
					</div>

					<div class="col-sm-12 col-md-6 col-lg-6">
						<div class="panel panel-default" style="border-radius: 6px;">
							<div class="panel-body" style="padding: 10px;">
                                <span style="text-transform: uppercase; display: block; text-align: center; font-weight: bold;">
                                    Insurance Application Status Summary
                                </span>
								<div class="seafarer_monthly_summary_container" style="margin-top: 15px; height: 20vh;">
									<canvas id="insurance_monthly_summary_doughnut_chart"></canvas>
								</div>
							</div>
						</div>
					</div>

				</div>

				<div class="row" style="margin-top: 10px; padding-top: 5px;">

					<div class="col-sm-12 col-md-6 col-lg-6">
						<div class="row">
							<!--							<div class="col-sm-12 col-md-12 col-lg-12">-->
							<!--								<h5 style="text-transform: uppercase;">Visitor Statistics-->
							<!--									(--><?php //echo date('M') . ' ' . date('Y'); ?><!--)</h5>-->
							<!--								<div class="panel panel-default"-->
							<!--								     style="background: linear-gradient(90deg, rgba(66,150,214,1) 0%, rgba(101,164,221,1) 100%); border-radius: 6px;">-->
							<!--									<div class="panel-body" style="padding: 10px;">-->
							<!--										<div class="row">-->
							<!--											<div class="col-sm-12 col-md-3 col-md-3">-->
							<!--												<h5 style="color: white; text-transform: uppercase; margin: 0; margin-bottom: -12px;">Expected Visitors</h5>-->
							<!--												<h5>-->
							<!--													<div class='row'>-->
							<!--														<div class='col-md-6' style='color: white; font-size: 2.0em;'>-->
							<!--															{{ (getExpectedVisitors[0].ExpectedVisitors || 0) | number}}-->
							<!--														</div>-->
							<!--														<div class='col-md-6'>-->
							<!--															<div class='icon' style='color: white;font-size: 1.5em; font-weight: bolder;'>-->
							<!--																<i class='fa fa-user-circle' aria-hidden='true'></i>                                                        </div>-->
							<!--														</div>-->
							<!--												</h5>-->
							<!--											</div>-->
							<!--											<div class="col-sm-12 col-md-3 col-md-3"-->
							<!--											     style="border-left: 3px solid white;">-->
							<!--												<h5 style="color: white; text-transform: uppercase; margin: 0; margin-bottom: -12px;">Arrived-->
							<!--													Visitors</h5>-->
							<!--												<h5>-->
							<!--													<div class='row'>-->
							<!--														<div class='col-md-6' style='color: white; font-size: 2.0em;'>-->
							<!--															{{ (getArrivedVisitors[0].ArrivedVisitors || 0) | number }}-->
							<!--														</div>-->
							<!--														<div class='col-md-6'>-->
							<!--															<div class='icon' style='color: white;font-size: 1.5em; font-weight: bolder;'>-->
							<!--																<i class='fa fa-users'></i>-->
							<!--															</div>-->
							<!--														</div>-->
							<!--													</div>-->
							<!--												</h5>-->
							<!--											</div>-->
							<!--											<div class="col-sm-12 col-md-3 col-md-3"-->
							<!--											     style="border-left: 3px solid white;">-->
							<!--												<h5 style="color: white; text-transform: uppercase; margin: 0; margin-bottom: -12px;">Departed-->
							<!--													Visitors</h5>-->
							<!--												<h5>-->
							<!--													<div class='row'>-->
							<!--														<div class='col-md-6' style='color: white; font-size: 2.0em;'>-->
							<!--															{{ (getDepartedVisitors[0].DepartedVisitors || 0) | number }}-->
							<!--														</div>-->
							<!--														<div class='col-md-6'>-->
							<!--															<div class='icon' style='color: white;font-size: 1.5em; font-weight: bolder;'>-->
							<!--																<i class='fa fa-users'></i>-->
							<!--															</div>-->
							<!--														</div>-->
							<!--													</div>-->
							<!--												</h5>-->
							<!--											</div>-->
							<!--											<div class="col-sm-12 col-md-3 col-md-3"-->
							<!--											     style="border-left: 3px solid white;">-->
							<!--												<h5 style="color: white; text-transform: uppercase; margin: 0; margin-bottom: -12px;">Expected-->
							<!--													Visitors <small style="color: white; text-transform: uppercase;">(--><?php //echo date("M", strtotime('+1 month')); ?><!--)</small></h5>-->
							<!--												<h5>-->
							<!---->
							<!--													<div class='row'>-->
							<!--														<div class='col-md-6' style='color: white; font-size: 2.0em;'>-->
							<!--															{{ (getExpectedVisitorsNextMonth[0].ExpectedVisitorsNextMonth || 0) | number }}-->
							<!--														</div>-->
							<!--														<div class='col-md-6'>-->
							<!--															<div class='icon' style='color: white;font-size: 1.5em; font-weight: bolder;'>-->
							<!--																<i class='fa fa-users'></i>-->
							<!--															</div>-->
							<!--														</div>-->
							<!--													</div>-->
							<!--												</h5>-->
							<!--											</div>-->
							<!--										</div>-->
							<!--									</div>-->
							<!--								</div>-->
							<!--							</div>-->

							<div class="col-sm-12 col-md-12 col-lg-12">
								<h5 style="text-transform: uppercase;">Visitor Statistics
									(<?php echo date('d') . ' ' . date('M') . ' ' . date('Y'); ?>)</h5>
								<div class="panel panel-default"
								     style=" background: linear-gradient(90deg, rgba(40,84,126,1) 9%, rgba(78,123,148,1) 52%, rgba(39,95,143,1) 94%);
">
									<div class="panel-body" style="padding: 10px;">
										<div class="row">
											<div class="col-sm-12 col-md-6 col-md-6">
												<h5 style="color: white; text-transform: uppercase; margin: 0; margin-bottom: -12px;">Today Arrived Visitors</h5>
												<h5>
													<div class='row'>
														<div class='col-md-6' style='color: white; font-size: 2.0em;'>
															{{ (getTodayArrivedVisitors[0].TodayArrivedVisitors || 0) | number}}
														</div>
												</h5>
											</div>
											<div class="col-sm-12 col-md-6 col-md-6"
											     style="border-left: 3px solid white;">
												<h5 style="color: white; text-transform: uppercase; margin: 0; margin-bottom: -12px;">Today Departed
													Visitors</h5>
												<h5>
													<div class='row'>
														<div class='col-md-6' style='color: white; font-size: 2.0em;'>
															{{ (getTodayDepartedVisitors[0].TodayDepartedVisitors || 0) | number }}
														</div>
													</div>
												</h5>
											</div>
										</div>
									</div>
								</div>
							</div>

							<div class='col-sm-12 col-md-12 col-lg-12'>
								<h5 style='text-transform: uppercase;'>Types of Applications</h5>
								<div class='panel panel-default'
								     style='background: linear-gradient(90deg, rgba(25,125,105,1) 9%, rgba(13,142,98,1) 52%, rgba(13,142,98,1) 94%); border-radius: 6px;'>
									<div class='panel-body' style='padding: 10px;'>
										<div class='row'>
											<div class='col-sm-12 col-md-4 col-md-4'>
												<h5>
													<div class='row'>
														<div class='col-md-4' style='color: white; font-size: 0.9em; font-weight: bold; text-align: left;'>
															Infants
														</div>
														<div class='col-md-4' style='color: white; font-size: 0.9em; font-weight: bold; text-align: left;'>
															Children
														</div>
														<div class='col-md-4' style='color: white; font-size: 0.9em; font-weight: bold; text-align: left;'>
															Adults
														</div>
													</div>
													<div class='row'>
														<div class='col-md-4' style='color: white; font-size: 2.0em; border-right: 2px solid white; text-align: center;'>
															{{ (getIndividualApplicationDetails[0].Id_Infants || '0')   }}
														</div>
														<div class='col-md-4' style='color: white; font-size: 2.0em; border-right: 2px solid white; text-align: center;'>
															{{ (getIndividualApplicationDetails[0].Id_Children || '0')   }}
														</div>
														<div class='col-md-4' style='color: white; font-size: 2.0em; text-align: center;'>
															{{ (getIndividualApplicationDetails[0].Id_Adults || '0')   }}
														</div>
													</div>

												</h5>
												<h5 style='color: white; text-transform: uppercase; font-weight:bold;'>Individuals : {{ (getApplication_Types[0].Individual || 0) | number }}</h5>
											</div>
											<div class='col-sm-12 col-md-4 col-md-4'
											     style='border-left: 3px solid white;'>
												<h5>
													<div class='row'>
														<div class='col-md-4' style='color: white; font-size: 0.9em; font-weight: bold; text-align: left;'>
															Infants
														</div>
														<div class='col-md-4' style='color: white; font-size: 0.9em; font-weight: bold; text-align: left;'>
															Children
														</div>
														<div class='col-md-4' style='color: white; font-size: 0.9em; font-weight: bold; text-align: left;'>
															Adults
														</div>
													</div>
													<div class='row'>
														<div class='col-md-4' style='color: white; font-size: 2.0em; border-right: 2px solid white; text-align: center;'>
															{{ (getFamilyApplicationDetails[0].Fa_Infants || '0') }}
														</div>
														<div class='col-md-4' style='color: white; font-size: 2.0em; border-right: 2px solid white; text-align: center;'>
															{{ (getFamilyApplicationDetails[0].Fa_Children || '0')}}
														</div>
														<div class='col-md-4' style='color: white; font-size: 2.0em; text-align: center;'>
															{{ (getFamilyApplicationDetails[0].Fa_Adults || '0')  }}
														</div>
													</div>
												</h5>
												<h5 style='color: white; text-transform: uppercase; font-weight:bold;'>Families : {{ (getApplication_Types[0].Family || 0) | number }}</h5>
											</div>
											<div class='col-sm-12 col-md-4 col-md-4'
											     style='border-left: 3px solid white;'>
												<h5>
													<div class='row'>
														<div class='col-md-4' style='color: white; font-size: 0.9em; font-weight: bold; text-align: left;'>
															Infants
														</div>
														<div class='col-md-4' style='color: white; font-size: 0.9em; font-weight: bold; text-align: left;'>
															Children
														</div>
														<div class='col-md-4' style='color: white; font-size: 0.9em; font-weight: bold; text-align: left;'>
															Adults
														</div>
													</div>
													<div class='row'>
														<div class='col-md-4' style='color: white; font-size: 2.0em;  border-right: 2px solid white; text-align: center;'>
															{{ (getGroupApplicationDetails[0].Gr_Infants || '0')   }}
														</div>
														<div class='col-md-4' style='color: white; font-size: 2.0em; border-right: 2px solid white; text-align: center;'>
															{{ (getGroupApplicationDetails[0].Gr_Children || '0')   }}
														</div>
														<div class='col-md-4' style='color: white; font-size: 2.0em;  text-align: center;'>
															{{ (getGroupApplicationDetails[0].Gr_Adults || '0')   }}
														</div>
													</div>
												</h5>
												<h5 style='color: white; text-transform: uppercase; font-weight:bold;'>Groups : {{ (getApplication_Types[0].Groups || 0) | number }}</h5>
											</div>
										</div>
									</div>
								</div>

							</div>

						</div>
					</div>

					<div class="col-sm-12 col-md-6 col-lg-6">
						<h5 style="text-transform: uppercase;">Top 5 Visiting Countries</h5>
						<div class="panel panel-default" style="border-radius: 6px;">
							<div class="panel-body" style="padding: 10px;">

								<table class="table">
									<thead class="thead-light">
									<tr>
										<th scope="col">#</th>
										<th scope="col">Flag</th>
										<th scope="col">Country</th>
										<th scope="col">Number of Visitors</th>
									</tr>
									</thead>
									<tbody>
									<tr ng-repeat="value in getTop5Applications">
										<td>
											<span>{{$index + 1}}</span>
										</td>
										<td>
                                            <span ng-if="value.Flag">
                                                <img ng-src="/assets/images/country_flags/{{ value.Flag }}"
                                                     class="img img-responsive flag-img" style="height: auto;
                                                                        max-width: 16px;
                                                                        display: block;" alt="Country Flag">
                                            </span>

										</td>
										<td>
											<span ng-if="value.Nation">{{ value.Nation }}</span>
										</td>

										<td>
											<span ng-if="value.applications">{{ (value.applications || 0) | number }}</span>
										</td>
									</tr>
									</tbody>
								</table>

							</div>
						</div>
					</div>

				</div>

				<div class="row" style="margin-top: 10px; padding-top: 5px;">

					<div class="col-sm-12 col-md-6 col-lg-6">
						<h5 style="text-transform: uppercase;">Insurance Application Trend</h5>
						<div class="panel panel-default" style="background-color: #e5e5e5; border-radius: 6px;">
							<div class="panel-body" style="padding: 10px;">
								<canvas id="line_graph" style="height: 370px; width: 100%;"></canvas>
							</div>
						</div>
					</div>

					<!--					<div class="col-sm-12 col-md-6 col-lg-6">-->
					<!--						<h5 style="text-transform: uppercase;">AXA and ZIC Push Statistics</h5>-->
					<!--						<div class="panel panel-default" style="background-color: #e2e2e2; border-radius: 6px;">-->
					<!--							<div class="panel-body" style=" padding: 10px;">-->
					<!--								<div class="row">-->
					<!---->
					<!--									<div class="col-sm-12 col-md-6 col-lg-6">-->
					<!--										<div class="row">-->
					<!--											<div class="col-sm-12 col-md-12 col-lg-12">-->
					<!--												<h4>AXA</h4>-->
					<!--											</div>-->
					<!--											<div class="col-sm-12 col-md-12 col-lg-12">-->
					<!--												<canvas id="AXAdonutChart"></canvas>-->
					<!--											</div>-->
					<!--										</div>-->
					<!--									</div>-->
					<!---->
					<!--									<div class="col-sm-12 col-md-6 col-lg-6" style="border-left: 3px solid #888;">-->
					<!--										<div class="row">-->
					<!--											<div class="col-sm-12 col-md-12 col-lg-12">-->
					<!--												<h4>ZIC</h4>-->
					<!--											</div>-->
					<!--											<div class="col-sm-12 col-md-12 col-lg-12">-->
					<!--												<canvas id="ZicdonutChart"></canvas>-->
					<!--											</div>-->
					<!--										</div>-->
					<!--									</div>-->
					<!---->
					<!--								</div>-->
					<!---->
					<!--							</div>-->
					<!--						</div>-->
					<!---->
					<!--					</div>-->

				</div>

				<!--				<div class="row" style="margin-top: 10px; padding-top: 5px;">-->
				<!---->
				<!--					<div class="col-sm-12 col-md-12 col-lg-12">-->
				<!--						<h5 style="text-transform: uppercase;">Annual Income (--><?php //echo date('Y'); ?><!--)</h5>-->
				<!--						<div class="panel panel-default" style="background-color: #e5e5e5; border-radius: 6px;">-->
				<!--							<div class="panel-body" style="padding: 10px;">-->
				<!--								<div class="medical_application_yearly_chart_container">-->
				<!--									<canvas id="yearly_income_summary_chart"></canvas>-->
				<!--								</div>-->
				<!--							</div>-->
				<!--						</div>-->
				<!--					</div>-->
				<!---->
				<!--				</div>-->

			</div>
		</div>
	</div>
</div>
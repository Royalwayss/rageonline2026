@extends('layouts.adminLayout.backendLayout')
@section('content')
<link rel="stylesheet" href="{{ asset('css/backend_css/dashboard.css') }}?v=2.5" />
<style>
/* ---------- layout: 2 equal columns, cards in the same row have the same height ---------- */
#dashboard-analytics { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; margin: 0 !important; }
#dashboard-analytics:before, #dashboard-analytics:after { display: none !important; }
#dashboard-analytics > [class*="col-"] { width: auto !important; float: none !important; padding: 0 !important; max-width: none !important; }
@media (max-width: 991px) { #dashboard-analytics { grid-template-columns: minmax(0, 1fr); } }

/* ---------- report card ---------- */
.report-box { height: 100%; background: #fff; border: 1px solid #e3e8f0 !important; border-radius: 10px !important; box-shadow: 0 1px 4px rgba(30, 42, 74, .07); padding: 14px 16px !important; margin: 0 !important; overflow: hidden; }
.report-box .dashboard-analytics > .row { margin: 0 !important; }

/* ---------- filter bar (always one row) ---------- */
.report-box .filter-form, .report-box .filter-form .row { display: flex; flex-wrap: nowrap; align-items: center; gap: 6px; width: 100%; margin: 0 0 10px !important; padding: 0 !important; }
.report-box .filter-form:before, .report-box .filter-form:after, .report-box .filter-form .row:before, .report-box .filter-form .row:after { display: none !important; }
.report-box .filter-form .row { margin: 0 !important; }
.report-box .filter-form [class*="col-"] { float: none !important; width: auto !important; flex: 1 1 0; min-width: 0; padding: 0 !important; margin: 0 !important; }
.report-box .filter-form [class*="col-"]:has(input[type="submit"]) { flex: 0 0 auto; }
.report-box .filter-form select, .report-box .filter-form input[type="date"] { width: 100%; height: 28px; padding: 0 5px; border: 1px solid #d5dbe6; border-radius: 5px; background: #f8fafd; font-size: 12px; color: #3b4559; outline: none; }
.report-box .filter-form select:focus, .report-box .filter-form input[type="date"]:focus { border-color: #5b8ad0; background: #fff; }
.report-box .filter-form input[type="submit"] { width: auto; height: 28px; padding: 0 14px; border: 0; border-radius: 5px; background: #3b6fb6; color: #fff; font-size: 12px; font-weight: 600; cursor: pointer; transition: background .15s; }
.report-box .filter-form input[type="submit"]:hover { background: #2d5a98; }

/* ---------- analytics number tiles (Sales, Users, Prepaid, COD...) ---------- */
#analytics-report > .row { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; margin: 0 !important; }
#analytics-report > .row:before, #analytics-report > .row:after { display: none !important; }
#analytics-report .analytics-box { width: auto !important; float: none !important; margin: 0 !important; height: auto !important; min-height: 78px !important; background: #f8fafd; border: 1px solid #e3e8f0 !important; border-radius: 8px !important; box-shadow: none !important; }

/* ---------- module count tiles ---------- */
.portlet-body .dashboard-stat2:not(.analytics-box) { border-radius: 10px !important; border: 1px solid #e3e8f0; box-shadow: 0 1px 4px rgba(30, 42, 74, .07); transition: transform .15s, box-shadow .15s; }
.portlet-body .dashboard-stat2:not(.analytics-box):hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(30, 42, 74, .12); }

/* ---------- charts ---------- */
.report-box canvas { max-width: 100%; }

/* ---------- UI polish ---------- */
.page-content .portlet.box { border: 0 !important; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 10px rgba(30, 42, 74, .08); }
.page-content .portlet.box > .portlet-title { border-radius: 0; padding: 0 18px; }
.page-content .portlet.box > .portlet-title > .caption { font-size: 16px; font-weight: 600; letter-spacing: .2px; }
.page-content .portlet.box > .portlet-body { padding: 18px !important; background: #f1f4f9 !important; }

/* card heading */
.report-box { position: relative; transition: box-shadow .2s; }
.report-box:hover { box-shadow: 0 6px 18px rgba(30, 42, 74, .12); }
.report-head { display: flex; align-items: center; gap: 8px; margin: 0 0 12px; font-size: 13px; font-weight: 700; color: #1e2a4a; text-transform: uppercase; letter-spacing: .6px; }
.report-head:before { content: ""; width: 4px; height: 16px; border-radius: 2px; background: var(--accent, #3b6fb6); }
.report-box.c-blue   { --accent: #3b6fb6; }
.report-box.c-orange { --accent: #f28e2b; }
.report-box.c-red    { --accent: #e15759; }
.report-box.c-teal   { --accent: #76b7b2; }
.report-box.c-purple { --accent: #8e6bbf; }
.report-box.c-green  { --accent: #3aa76d; }

/* filter bar */
.report-box .filter-form { padding: 8px !important; background: #f4f7fb; border: 1px solid #e8edf5; border-radius: 8px; }
.report-box .filter-form select, .report-box .filter-form input[type="date"] { height: 30px; background: #fff; }
.report-box .filter-form input[type="submit"] { height: 30px; background: var(--accent, #3b6fb6); }
.report-box .filter-form input[type="submit"]:hover { filter: brightness(.9); background: var(--accent, #3b6fb6); }

/* analytics number tiles: coloured left accent */
#analytics-report .analytics-box { background: #fff; border-left: 4px solid #3b6fb6 !important; transition: transform .15s, box-shadow .15s; }
#analytics-report .analytics-box:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(30, 42, 74, .10) !important; }
#analytics-report > .row > *:nth-child(2) .analytics-box, #analytics-report .analytics-box:nth-of-type(2) { border-left-color: #3aa76d !important; }
#analytics-report > .row > *:nth-child(3) .analytics-box, #analytics-report .analytics-box:nth-of-type(3) { border-left-color: #f28e2b !important; }
#analytics-report > .row > *:nth-child(4) .analytics-box, #analytics-report .analytics-box:nth-of-type(4) { border-left-color: #8e6bbf !important; }
#analytics-report > .row > *:nth-child(5) .analytics-box, #analytics-report .analytics-box:nth-of-type(5) { border-left-color: #e15759 !important; }
#analytics-report > .row > *:nth-child(6) .analytics-box, #analytics-report .analytics-box:nth-of-type(6) { border-left-color: #76b7b2 !important; }

/* module count tiles */
.portlet-body .dashboard-stat2:not(.analytics-box) { background: #fff; padding: 16px 18px 12px !important; margin-bottom: 16px !important; border-left: 4px solid #8e6bbf; }
.portlet-body .dashboard-stat2:not(.analytics-box) .display .number h3 { font-size: 30px; font-weight: 600; }
.portlet-body .dashboard-stat2:not(.analytics-box) .display .number small { font-size: 12px; font-weight: 600; letter-spacing: .6px; }
.portlet-body .dashboard-stat2:not(.analytics-box) .progress-info .status-title a { font-size: 11px; font-weight: 700; letter-spacing: .5px; text-decoration: none; }
.portlet-body .dashboard-stat2:not(.analytics-box) .progress-info .status-title a:after { content: " \2192"; }

/* top sale lists: tidy rows */
.report-box .top-sale-row, .report-box table { width: 100%; }
.report-box table tr + tr td { border-top: 1px solid #eef1f6; }

/* chart container */
.report-box canvas { margin-top: 4px; }

/* ---------- spacing / equal height fixes ---------- */
.report-box .dashboard-analytics { display: flex; flex-direction: column; height: calc(100% - 28px); }
.report-box .dashboard-analytics > [id$="-report"] { flex: 1 1 auto; display: flex; flex-direction: column; justify-content: center; }
.report-box .dashboard-analytics > .row { flex: 0 0 auto; }
.report-box .filter-form { margin-bottom: 4px !important; }
#analytics-report { height: 100%; }
#analytics-report > .row { height: 100%; grid-auto-rows: 1fr; }
.portlet-body .dashboard-stat2:not(.analytics-box) .progress-info { padding: 8px 0 6px !important; margin-top: 6px; border-top: 1px solid #eef1f6; }
.portlet-body .dashboard-stat2:not(.analytics-box) .display { padding-bottom: 4px; }
</style>
<?php
	$months = months();
	$years = years();
	
	if(Session::has('top_sale')){
		$filter['analytics']['from_date'] = @Session::get('analytics')['from_date'];
		$filter['analytics']['to_date'] =  @Session::get('analytics')['to_date'];
	}else{
		$filter['analytics']['from_date'] =date('Y-m-d');
		$filter['analytics']['to_date'] = date('Y-m-d');
	}
	
	if(Session::has('day_wise_sale')){
		$filter['day_wise_sale']['month'] = Session::get('day_wise_sale')['month'];
		$filter['day_wise_sale']['year'] = Session::get('day_wise_sale')['year'];
		$filter['day_wise_sale']['payment_method'] = Session::get('day_wise_sale')['payment_method'];
		$filter['day_wise_sale']['chart_type'] = Session::get('day_wise_sale')['chart_type'];
	}else{
		$filter['day_wise_sale']['month'] = date('m');
		$filter['day_wise_sale']['year'] = date('Y');
		$filter['day_wise_sale']['payment_method'] = '';
		$filter['day_wise_sale']['chart_type'] = 'bar';
	}

	if(Session::has('month_wise_sale')){
		$filter['month_wise_sale']['year'] = Session::get('month_wise_sale')['year'];
		$filter['month_wise_sale']['payment_method'] = Session::get('month_wise_sale')['payment_method'];
		$filter['month_wise_sale']['chart_type'] = Session::get('month_wise_sale')['chart_type'];
	}else{
		$filter['month_wise_sale']['year'] = date('Y');
		$filter['month_wise_sale']['payment_method'] = '';
		$filter['month_wise_sale']['chart_type'] = 'bar';
	}

	if(Session::has('year_wise_sale')){
		$filter['year_wise_sale']['payment_method'] = Session::get('year_wise_sale')['payment_method'];
		$filter['year_wise_sale']['chart_type'] = Session::get('year_wise_sale')['chart_type'];
	}else{
		$filter['year_wise_sale']['payment_method'] = date('Y');
		$filter['year_wise_sale']['chart_type'] = 'bar';
	}

	if(Session::has('top_sale')){
		$filter['top_sale']['from_date'] = Session::get('top_sale')['from_date'];
		$filter['top_sale']['to_date'] = Session::get('top_sale')['to_date'];
	}else{
		$filter['top_sale']['from_date'] = date('Y').'-01-01';
		$filter['top_sale']['to_date'] = date('Y-m-d');
	}

	if(Session::has('top_sale_category_wise')){
		$filter['top_sale_category_wise']['from_date'] = Session::get('top_sale_category_wise')['from_date'];
		$filter['top_sale_category_wise']['to_date'] = Session::get('top_sale_category_wise')['to_date'];
	}else{
		$filter['top_sale_category_wise']['from_date'] = date('Y').'-01-01';
		$filter['top_sale_category_wise']['to_date'] = date('Y-m-d');
	}
	
	$chart_types = chart_types();
	$payment_methods = ['all'=>'All','cod'=>'COD','online'=>'Online'];
?>
<div class="page-content-wrapper">
   <div class="page-content">
      <div class="page-head">
         <div class="page-title">
            <h1>Dashboard</h1>
         </div>
      </div>
      @if(Session::has('flash_message_error'))
      <div role="alert" class="alert alert-danger alert-dismissible fade in"> <button aria-label="Close" data-dismiss="alert" style="text-indent: 0;" class="close" type="button"><span aria-hidden="true"></span></button> <strong>Error!</strong> {!! session('flash_message_error') !!} </div>
      @endif
      <div class="">
         <div class="col-md-12">
            <div class="portlet blue-hoki box">
               <div class="portlet-title">
                  <div class="caption">
                     <i class="fa fa-bar-chart	"></i>Sales Analytics
                  </div>
               </div>
               <div class="portlet-body" style="background:#e9ecf3">
                  <div class="row margin-top-12" id="dashboard-analytics">
                     <div class="col-lg-6">
                        <div class="report-box c-blue">
                           <?php $section = 'analytics'; ;?>
                           <div class="report-head">Sales Overview</div>
                           <div class="dashboard-analytics {{ $section }} loading-icon-padding ">
                              <div class="row">
                                 <form action="javascript:;" id="{{ $section }}-form" data-form="{{ $section }}" class="filter-form">
                                    @csrf
                                    <input type="hidden" name="section" value="{{ $section }}">
                                    <div class="col-lg-4" >
                                       <input type="date" id="from_date" name="from_date" value="{{ $filter[$section]['from_date'] }}" required title="Select From Date">
                                    </div>
                                    <div class="col-lg-4">
                                       <input type="date"  id="to_date" name="to_date" value="{{ $filter[$section]['to_date'] }}" required title="Select To Date"> 
                                    </div>
                                    <div class="col-lg-3 mt-2">
                                       <input type="submit" >
                                    </div>
                                 </form>
                              </div>
                              <div  id="{{ $section }}-report">
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-6">
                        <div class="report-box c-orange">
                           <?php $section = 'day_wise_sale'; ;?>
                           <div class="report-head">Day Wise Sales</div>
                           <div class="dashboard-analytics {{ $section }} loading-icon-padding ">
                              <div class="row">
                                 <form action="javascript:;" id="{{ $section }}-form" data-form="{{ $section }}" class="filter-form">
                                    @csrf
                                    <input type="hidden" name="section" value="{{ $section }}">
                                    <div class="row" style="margin:5px">
                                       <div class="col-lg-2">
                                          <select  name="month" required title="Select Month">
                                             <option value="" disabled >Month</option>
                                             @foreach($months as $month_no=>$month)
                                             <option value="{{ $month_no }}" @if($filter[$section]['month'] == $month_no) selected @endif >{{ $month }}</option>
                                             @endforeach
                                          </select>
                                       </div>
                                       <div class="col-lg-2">
                                          <select  name="year" required title="Select Year" >
                                             <option value="" >Year</option>
                                             @foreach($years as $year)
                                             <option value="{{ $year }}" @if($filter[$section]['year'] == $year) selected @endif>{{ $year }}</option>
                                             @endforeach
                                          </select>
                                       </div>
                                       <div class="col-lg-2">
                                          <select  name="payment_method" title="Select Payment" >
                                             <option value="" >Payment</option>
                                             @foreach($payment_methods as $payment_key => $payment_method)
                                             <option value="{{ $payment_key }}" @if($filter[$section]['payment_method'] ==$payment_key) selected @endif >{{ $payment_method }}</option>
                                             @endforeach
                                          </select>
                                       </div>
                                       <div class="col-lg-2">
                                          <select  name="chart_type" required title="Select Chart Type" >
                                             <option value="" >Chart</option>
                                             @foreach($chart_types as $chart_key => $chart_type)
                                             <option value="{{ $chart_key }}" @if($filter[$section]['chart_type'] == $chart_key) selected @endif>{{ $chart_type }}</option>
                                             @endforeach
                                          </select>
                                       </div>
                                       <div class="col-lg-2 ">
                                          <input type="submit" class="" >
                                       </div>
                                    </div>
                                 </form>
                              </div>
                              <div  id="{{ $section }}-report">
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-6">
                        <div class="report-box c-red">
                           <?php $section = 'month_wise_sale'; ;?>
                           <div class="report-head">Month Wise Sales</div>
                           <div class="dashboard-analytics {{ $section }} loading-icon-padding ">
                              <div class="row">
                                 <form action="javascript:;" id="{{ $section }}-form" data-form="{{ $section }}" class="filter-form">
                                    @csrf
                                    <input type="hidden" name="section" value="{{ $section }}">
                                    <div class="col-lg-3">
                                       <select name="year" required title="Select Year">
                                          <option value="" >Year</option>
                                          @foreach($years as $year)
                                          <option value="{{ $year }}" @if($filter[$section]['year'] == $year) selected @endif>{{ $year }}</option>
                                          @endforeach
                                       </select>
                                    </div>
                                    <div class="col-lg-3">
                                       <select  name="payment_method" title="Select Payment" >
                                          <option value="" >Payment</option>
                                          @foreach($payment_methods as $payment_key => $payment_method)
                                          <option value="{{ $payment_key }}" @if($filter[$section]['payment_method'] ==$payment_key) selected @endif >{{ $payment_method }}</option>
                                          @endforeach
                                       </select>
                                    </div>
                                    <div class="col-lg-3">
                                       <select  name="chart_type" required title="Select Chart Type">
                                          <option value="" >Chart</option>
                                          @foreach($chart_types as $chart_key => $chart_type)
                                          <option value="{{ $chart_key }}" @if($filter[$section]['chart_type'] == $chart_key) selected @endif>{{ $chart_type }}</option>
                                          @endforeach
                                       </select>
                                    </div>
                                    <div class="col-lg-3">
                                       <input type="submit" class="" >
                                    </div>
                                 </form>
                              </div>
                              <div  id="{{ $section }}-report">
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-6">
                        <div class="report-box c-teal">
                           <?php 
                              $section = 'year_wise_sale';
                              
                              ?>
                           <div class="report-head">Year Wise Sales</div>
                           <div class="dashboard-analytics {{ $section }} loading-icon-padding ">
                              <div class="row">
                                 <form action="javascript:;" id="{{ $section }}-form" data-form="{{ $section }}" class="filter-form">
                                    @csrf
                                    <input type="hidden" name="section" value="{{ $section }}">
                                    <div class="col-lg-3">
                                       <select name="payment_method" title="Select Payment" >
                                          <option value="" >Payment Method</option>
                                          @foreach($payment_methods as $payment_key => $payment_method)
                                          <option value="{{ $payment_key }}" @if($filter[$section]['payment_method'] ==$payment_key) selected @endif >{{ $payment_method }}</option>
                                          @endforeach
                                       </select>
                                    </div>
                                    <div class="col-lg-3">
                                       <select  name="chart_type" required title="Select Chart Type">
                                          <option value="" >Chart</option>
                                          @foreach($chart_types as $chart_key => $chart_type)
                                          <option value="{{ $chart_key }}" @if($filter[$section]['chart_type'] == $chart_key) selected @endif>{{ $chart_type }}</option>
                                          @endforeach
                                       </select>
                                    </div>
                                    <div class="col-lg-3">
                                       <input type="submit" >
                                    </div>
                                 </form>
                              </div>
                              <div  id="{{ $section }}-report">
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-6">
                        <div class="report-box c-purple">
                           <?php $section = 'top_sale'; ;?>
                           <div class="report-head">Top Sale Products</div>
                           <div class="dashboard-analytics {{ $section }} loading-icon-padding ">
                              <div class="row">
                                 <form action="javascript:;" id="{{ $section }}-form" data-form="{{ $section }}" class="filter-form">
                                    @csrf
                                    <input type="hidden" name="section" value="{{ $section }}">
                                    <div class="col-lg-4" >
                                       <input type="date" id="from_date" name="from_date" value="{{ $filter[$section]['from_date'] }}" required title="Select From Date">
                                    </div>
                                    <div class="col-lg-4">
                                       <input type="date"  id="to_date" name="to_date" value="{{ $filter[$section]['to_date'] }}" required title="Select To Date"> 
                                    </div>
                                    <div class="col-lg-4 mt-2">
                                       <input type="submit" >
                                    </div>
                                 </form>
                              </div>
                              <div  id="{{ $section }}-report">
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-6">
                        <div class="report-box c-green">
                           <?php $section = 'top_sale_category_wise'; ;?>
                           <div class="report-head">Top Sale Categories</div>
                           <div class="dashboard-analytics {{ $section }} loading-icon-padding ">
                              <div class="row">
                                 <form action="javascript:;" id="{{ $section }}-form" data-form="{{ $section }}" class="filter-form">
                                    @csrf
                                    <input type="hidden" name="section" value="{{ $section }}">
                                    <div class="col-lg-4" >
                                       <input type="date" id="from_date" name="from_date" value="{{ $filter[$section]['from_date'] }}" required title="Select From Date">
                                    </div>
                                    <div class="col-lg-4">
                                       <input type="date"  id="to_date" name="to_date" value="{{ $filter[$section]['to_date'] }}" required title="Select To Date"> 
                                    </div>
                                    <div class="col-lg-4 mt-2">
                                       <input type="submit" >
                                    </div>
                                 </form>
                              </div>
                              <div  id="{{ $section }}-report">
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
	  <div class="">
         <div class="col-md-12">
            <div class="portlet blue-hoki box">
               <div class="portlet-title">
                  <div class="caption">
                     <i class="fa fa-bar-chart	"></i>Dashboard Analytics
                  </div>
               </div>
               <div class="portlet-body" style="background:#e9ecf3">
                   <div class="row margin-top-10">
					 @foreach($getModules as $key => $module)
					 <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
						<div class="dashboard-stat2">
						   <div class="display">
							  <div class="number">
								 <h3 class="font-purple-soft">{!!$module['table_count']!!}</h3>
								 <small>{{$module['name']}}</small>
							  </div>
							  <div class="icon">
								 <i class="{{$module['icon']}}"></i>
							  </div>
						   </div>
						   <div class="progress-info">
							  <div class="status">
								 <div class="status-title">
									<a href="{{url($module['view_route'])}}">View More Details</a>
								 </div>
							  </div>
						   </div>
						</div>
					 </div>
					 @endforeach
                   </div>
			   </div>
            </div>
         </div>
      </div>
     
   </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.0"></script>
<script>
   $( document ).ready(function() {
        load_dashboard_report('analytics');
        load_dashboard_report('day_wise_sale');
        load_dashboard_report('month_wise_sale');
        load_dashboard_report('year_wise_sale');
        load_dashboard_report('top_sale');
        load_dashboard_report('top_sale_category_wise');
     
     
      $(document).on("submit", ".filter-form", function(e){ 
           var section =  $(this).attr('data-form');
   		load_dashboard_report(section);
      });
     
      });
   
   
   function load_dashboard_report(section){ 
   	
   	var loading_icon = '<span class="loading-box-icon" role="status" aria-hidden="true"><span class="center spinner-border spinner-border-sm"></span></span>';
   	$('#'+section+'-report').html(loading_icon);
   	
   	$.ajax({
   			type: "post",
   			url: "{{ url('admin/dashboard-reports') }}",  
   			dataType: 'JSON',
   			data:$('#'+section+'-form').serialize(),
   			success: function(response) {
   				if(response.status){ 
   					var report = response.report;
   					var section = response.section;
   					$('#'+section+'-report').html(response.html);
   					
   					if(section == 'day_wise_sale'){ 
   						   DayWiseSale(response.section_data);
   					}
   					if(section == 'month_wise_sale'){ 
   						   MonthWiseSale(response.section_data);
   					}
   					if(section == 'year_wise_sale'){ 
   						   YearWiseSale(response.section_data);
   					}
   					
   					if(section == 'top_sale'){ 
   						   
   					}
   					
   					if(section == 'analytics'){ 
   						   
   					}
   				}	
   			},
   			error: function (xhr, ajaxOptions, thrownError) {
   				$('#'+section+'-report').html('');
   			}					
   						
   	});
   	
   	
   }
   
   
   
   function DayWiseSale(report_data){ 
   	const xValues = report_data.sale_dates;
   	const yValues = report_data.sale_amount;
   	let barColors = "#f28e2b";
   	const ctx = document.getElementById('DayWiseSale');
   	new Chart(ctx, {
   		type: report_data.chart_type,
   			data: {
   			labels: xValues,
   			datasets: [{
   				backgroundColor: barColors,
   				borderRadius: 4,
   				data: yValues
   			}]
   		},
   		options: {
   			plugins: {
   				legend: { display: false },
   				title: {
   					display: false,
   				/* text: report_data.title, */
   					font: { size: 16 }
   				}
   			},
   			scales: {
   				y: { beginAtZero: true, grid: { color: '#eef1f6' }, ticks: { callback: function(v){ return Number(v).toLocaleString('en-IN'); } } },
   				x: { grid: { display: false } }
   			},
   			maintainAspectRatio: true,
   		}
   	});
   }
   
   
   function MonthWiseSale(report_data){
   	const xValues = report_data.sale_dates;
   	const yValues = report_data.sale_amount;
   	let barColors = "#e15759";
   	const ctx = document.getElementById('MonthWiseSale');
   	new Chart(ctx, {
   		type: report_data.chart_type,
   			data: {
   			labels: xValues,
   			datasets: [{
   				backgroundColor: barColors,
   				borderRadius: 4,
   				data: yValues
   			}]
   		},
   		options: {
   			plugins: {
   				legend: { display: false },
   				title: {
   					display: false,
   					/* text: report_data.title, */
   					font: { size: 16 }
   				}
   			},
   			scales: {
   				y: { beginAtZero: true, grid: { color: '#eef1f6' }, ticks: { callback: function(v){ return Number(v).toLocaleString('en-IN'); } } },
   				x: { grid: { display: false } }
   			},
   			maintainAspectRatio: true,
   		}
   	});
   }
   
      function YearWiseSale(report_data){
   	const xValues = report_data.sale_dates;
   	const yValues = report_data.sale_amount;
   	let barColors = "#76b7b2";
	
   	const ctx = document.getElementById('YearWiseSale');
   	new Chart(ctx, {
   		type: report_data.chart_type,
   			data: {
   			labels: xValues,
   			datasets: [{
   				backgroundColor: barColors,
   				borderRadius: 4,
   				data: yValues
   			}]
   		},
   		options: {
			
   			plugins: {
   				legend: { display: false },
   				title: {
   					display: false,
   					/* text: report_data.title, */
   					font: { size: 16 }
   				}
   			},
   			scales: {
   				y: { beginAtZero: true, grid: { color: '#eef1f6' }, ticks: { callback: function(v){ return Number(v).toLocaleString('en-IN'); } } },
   				x: { grid: { display: false } }
   			},
   			maintainAspectRatio: true,
   		}
   	});
   }
   
</script>
<script>
   const  today = new Date();
   const year = today.getFullYear();
   const month = String(today.getMonth() + 1).padStart(2, '0'); // Month is 0-indexed
   const day = String(today.getDate()).padStart(2, '0');
   
   const maxDate = `${year}-${month}-${day}`; // Format: YYYY-MM-DD
   
   $('input[type="date"]').attr('max', maxDate);
   
</script>
@endsection
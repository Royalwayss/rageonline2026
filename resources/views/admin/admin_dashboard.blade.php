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
.dash-headrow { display:flex; align-items:flex-end; gap:30px; flex-wrap:wrap; }
.dash-tabs { display:flex; gap:6px; margin:0 0 0 auto; border-bottom:2px solid #dfe5ee; flex:1; }
.dash-tabs a { padding:10px 20px; font-weight:600; color:#5b6b86; text-decoration:none; border-radius:8px 8px 0 0; cursor:pointer; margin-bottom:-2px; border-bottom:2px solid transparent; }
.dash-tabs a { color:#5b6b86; }
.dash-tabs a.active { color:#2a4a9e; border-bottom-color:#2a4a9e; background:#fff; box-shadow:0 -1px 6px rgba(30,42,74,.06); }
.dash-pane { display:none; } .dash-pane.active { display:block; margin:16px 15px 0 15px; }
.dash-pane .col-md-12 { padding-left:0; padding-right:0; }
.dash-headrow { margin-bottom:0 !important; padding-bottom:0 !important; }
.dash-tabs a { border-radius:10px 10px 0 0; }
.ins-filter { margin:0 0 16px; padding:12px 14px; background:#fff; border-radius:10px; box-shadow:0 1px 4px rgba(30,42,74,.07); display:flex; flex-wrap:wrap; gap:8px; align-items:center; }
.ins-filter .btn-preset { border:1px solid #d1d5db; background:#fff; border-radius:16px; padding:4px 12px; font-size:12px; cursor:pointer; }
.ins-filter .btn-preset.active { background:#1e2a4a; color:#fff; border-color:#1e2a4a; }
.ins-filter input[type=date] { border:1px solid #d1d5db; border-radius:6px; padding:4px 8px; }
#insights-body { padding:0; width:100%; }
.ins-card { background:#fff; border-radius:12px; padding:16px 18px; margin-bottom:16px; box-shadow:0 1px 4px rgba(30,42,74,.07); border-top:3px solid #3b82f6; }
.ic-blue{border-top-color:#3b82f6}.ic-orange{border-top-color:#f59e0b}.ic-orange2{border-top-color:#f97316}.ic-pink{border-top-color:#ec4899}.ic-green{border-top-color:#16a34a}
.ic-head { display:flex; align-items:flex-start; gap:12px; margin-bottom:14px; }
.ic-icon { width:38px; height:38px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:15px; flex:0 0 38px; }
.bg-blue{background:#e0ebff;color:#2f5fb3}.bg-yellow{background:#fef3c7;color:#d97706}.bg-orange{background:#ffe8d6;color:#ea580c}.bg-pink{background:#fce7f3;color:#db2777}.bg-green{background:#dcfce7;color:#16a34a}
.ic-title { flex:1; font-size:16px; color:#1e2a4a; } .ic-title b { font-size:16px; }
.ic-chip { display:inline-block; background:#e0ebff; color:#2f5fb3; font-size:11px; font-weight:600; padding:1px 8px; border-radius:10px; margin-left:6px; }
.ic-sub { font-size:12px; color:#6b7a99; margin-top:2px; }
.ic-link { background:#e8f0ff; color:#2f5fb3; font-weight:600; font-size:12px; padding:5px 12px; border-radius:16px; text-decoration:none; white-space:nowrap; }
.ins-ship { display:grid; grid-template-columns:minmax(0,3fr) minmax(0,2fr); gap:16px; }
.ins-grid3 { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:10px; }
.ins-grid2 { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; margin-bottom:12px; }
.ins-tile { background:#f7f9fc; border:1px solid #e3e8f0; border-left:3px solid #94a3b8; border-radius:8px; padding:10px 14px; }
.ins-tile small { display:block; color:#4b5a78; font-size:12px; font-weight:600; } .ins-tile h3 { margin:6px 0 0; font-size:22px; font-weight:700; color:#1e2a4a; white-space:nowrap; }
.t-purple{border-left-color:#7c3aed}.t-red{border-left-color:#ef4444}.t-red h3{color:#dc2626}.t-blue{border-left-color:#3b82f6}.t-teal{border-left-color:#14b8a6}.t-green{border-left-color:#16a34a}.t-orange{border-left-color:#f97316}
.ins-status { background:#f7f9fc; border:1px solid #e3e8f0; border-radius:8px; padding:12px 16px; }
.ins-status-title { font-size:11px; font-weight:700; letter-spacing:.8px; color:#4b5a78; margin-bottom:6px; }
.ins-bar-row { display:flex; align-items:center; gap:10px; margin:9px 0; font-size:12px; }
.pill { width:110px; flex:0 0 110px; border-radius:12px; padding:2px 8px; font-weight:600; font-size:11px; white-space:nowrap; } .pill i { display:inline-block; width:6px; height:6px; border-radius:50%; margin-right:5px; background:currentColor; }
.pill-green{background:#dcfce7;color:#15803d}.pill-blue{background:#e0ebff;color:#2563eb}.pill-purple{background:#ede9fe;color:#7c3aed}.pill-red{background:#fee2e2;color:#dc2626}
.ins-bar-track { flex:1; display:block; background:#eef1f6; border-radius:4px; height:6px; overflow:hidden; } .ins-bar-fill { display:block; height:100%; border-radius:4px; }
.f-green{background:#16a34a}.f-blue{background:#3b82f6}.f-purple{background:#7c3aed}.f-red{background:#ef4444}.f-pink{background:#ec4899}
.ins-bar-val { width:62px; text-align:right; font-weight:700; color:#1e2a4a; } .ins-bar-val em { font-style:normal; font-weight:400; color:#94a3b8; font-size:11px; }
.ins-table { margin-bottom:0; font-size:13px; } .ins-table th { color:#5b6b86; font-weight:700; font-size:11px; letter-spacing:.8px; border-top:0 !important; } .ins-table td { vertical-align:middle !important; }
.avatar { display:inline-flex; width:38px; height:38px; border-radius:50%; color:#fff; font-weight:700; font-size:13px; align-items:center; justify-content:center; vertical-align:middle; margin-right:10px; background:#5b5bd6; }
.av-1{background:#3b82f6}.av-2{background:#7c3aed}.av-3{background:#0ea5a4}.av-4{background:#ea580c}
.cust-info { display:inline-block; vertical-align:middle; line-height:1.35; } .cust-info small { color:#6b7a99; }
.mini-track { display:block; background:#e0ebff; height:4px; border-radius:2px; margin-top:4px; margin-left:auto; width:130px; } .mini-track span { display:block; height:100%; background:#3b82f6; border-radius:2px; }
.ins-g { display:grid; gap:16px; margin-bottom:16px; align-items:stretch; } .ins-g3 { grid-template-columns:repeat(3,minmax(0,1fr)); } .ins-g3 > .ins-card { margin-bottom:0; }
.split-bar { display:flex; height:8px; border-radius:4px; overflow:hidden; background:#eef1f6; margin:4px 0 6px; } .sb-reg{background:#3b82f6}.sb-guest{background:#f97316}
.split-legend { display:flex; gap:18px; font-size:12px; color:#374151; margin-bottom:10px; } .split-legend i { display:inline-block; width:9px; height:9px; border-radius:2px; margin-right:4px; }
.ins-sub { font-weight:700; color:#1e2a4a; margin:8px 0 4px; font-size:13px; }
.plist-row { display:flex; justify-content:space-between; gap:10px; padding:8px 0; border-bottom:1px solid #f1f4f9; font-size:12px; cursor:default; }
.plist-row .pn, .rank-row .pn { flex:1; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; min-width:0; } .plist-row .pv { color:#6b7a99; white-space:nowrap; } .plist-row .pv b { color:#1e2a4a; }
.rank-row { padding:7px 0; font-size:13px; border-bottom:1px solid #f1f4f9; } .rr-top { display:flex; align-items:center; gap:10px; margin-bottom:5px; } .rr-top b { color:#1e2a4a; } .rr-top em { font-style:normal; font-size:11px; color:#94a3b8; }
.rank { width:22px; height:22px; flex:0 0 22px; border-radius:6px; background:#eef1f6; color:#4b5a78; font-size:11px; font-weight:700; display:flex; align-items:center; justify-content:center; } .rank.r1 { background:#f59e0b; color:#fff; }
.pp:hover { background:#f8fafd; }
.geo-tabs { display:flex; gap:6px; margin-bottom:8px; border-bottom:1px solid #eef1f6; padding-bottom:8px; } .geo-tabs a { padding:4px 14px; border-radius:6px; font-weight:600; font-size:13px; color:#5b6b86; cursor:pointer; } .geo-tabs a.active { background:#e0ebff; color:#2f5fb3; }
#pp-tip { position:fixed; z-index:99999; background:#1e2a3a; color:#fff; border-radius:10px; padding:14px 16px; width:300px; box-shadow:0 8px 24px rgba(0,0,0,.3); display:none; font-size:13px; }
#pp-tip .tt { font-weight:700; font-size:14px; margin-bottom:8px; } #pp-tip .tr { display:flex; justify-content:space-between; border-top:1px solid rgba(255,255,255,.12); padding:7px 0; } #pp-tip .tr span { color:#a8b3c7; }
#pp-tip .ta { border-top:1px solid rgba(255,255,255,.12); padding-top:9px; } #pp-tip .ta a { color:#7fb2ff; font-weight:600; margin-right:14px; text-decoration:none; }
@media (max-width:991px){ .ins-g3,.ins-ship { grid-template-columns:minmax(0,1fr); } }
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
      <div class="page-head dash-headrow">
         <div class="page-title">
            <h1>Dashboard</h1>
         </div>
         <div class="dash-tabs">
            <a class="active" data-pane="pane-sales"><i class="fa fa-bar-chart"></i> Sales Analytics</a>
            <a data-pane="pane-insights"><i class="fa fa-lightbulb-o"></i> Business Insights</a>
            <a data-pane="pane-modules"><i class="fa fa-th-large"></i> Modules</a>
         </div>
      </div>
      @if(Session::has('flash_message_error'))
      <div role="alert" class="alert alert-danger alert-dismissible fade in"> <button aria-label="Close" data-dismiss="alert" style="text-indent: 0;" class="close" type="button"><span aria-hidden="true"></span></button> <strong>Error!</strong> {!! session('flash_message_error') !!} </div>
      @endif
      <div class="dash-pane active" id="pane-sales">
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
      </div>
      <div class="dash-pane" id="pane-insights">
      <div class="">
         <div class="col-md-12">
            <div class="portlet blue-hoki box">
               <div class="portlet-title">
                  <div class="caption">
                     <i class="fa fa-lightbulb-o"></i>Business Insights
                  </div>
               </div>
               <div class="portlet-body" style="background:#e9ecf3">
         <div class="ins-filter" id="ins-filter">
            <button type="button" class="btn-preset" data-p="today">Today</button>
            <button type="button" class="btn-preset" data-p="7">Last 7 days</button>
            <button type="button" class="btn-preset active" data-p="30">Last 30 days</button>
            <button type="button" class="btn-preset" data-p="month">This month</button>
            <button type="button" class="btn-preset" data-p="lastmonth">Last month</button>
            <button type="button" class="btn-preset" data-p="year">This year</button>
            <button type="button" class="btn-preset" data-p="all">All time</button>
            <span style="margin-left:auto"></span>
            <input type="date" id="ins_from"> <input type="date" id="ins_to">
            <button type="button" class="btn btn-sm btn-success" id="ins_apply" style="background:#10b981;border-color:#10b981">Apply</button>
         </div>
         <div id="insights-body" class="loading-icon-padding"><span class="loading-box-icon" role="status" aria-hidden="true"><span class="center spinner-border spinner-border-sm"></span></span></div>
               </div>
            </div>
         </div>
      </div>
         <div style="clear:both"></div>
      </div>
      <div class="dash-pane" id="pane-modules">
	  <div class="">
         <div class="col-md-12">
            <div class="portlet blue-hoki box">
               <div class="portlet-title">
                  <div class="caption">
                     <i class="fa fa-th-large"></i>Modules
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
<script>
$(function(){
   var insLoaded = false;
   function fmt(d){ return d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0')+'-'+String(d.getDate()).padStart(2,'0'); }
   function loadInsights(from,to){
      $('#insights-body').addClass('loading-icon-padding').html('<span class="loading-box-icon" role="status" aria-hidden="true"><span class="center spinner-border spinner-border-sm"></span></span>');
      $.get("{{ url('admin/dashboard-insights') }}",{from_date:from,to_date:to},function(html){
         $('#insights-body').removeClass('loading-icon-padding').html(html);
      }).fail(function(){ $('#insights-body').removeClass('loading-icon-padding').html('<p class="text-center text-danger" style="padding:30px">Could not load insights.</p>'); });
   }
   function preset(p){
      var n=new Date(), f='', t=fmt(n);
      if(p=='today'){ f=t; }
      else if(p=='7'){ var d=new Date(n); d.setDate(d.getDate()-6); f=fmt(d); }
      else if(p=='30'){ var d=new Date(n); d.setDate(d.getDate()-29); f=fmt(d); }
      else if(p=='month'){ f=fmt(new Date(n.getFullYear(),n.getMonth(),1)); }
      else if(p=='lastmonth'){ f=fmt(new Date(n.getFullYear(),n.getMonth()-1,1)); t=fmt(new Date(n.getFullYear(),n.getMonth(),0)); }
      else if(p=='year'){ f=fmt(new Date(n.getFullYear(),0,1)); }
      else { f=''; t=''; }
      $('#ins_from').val(f); $('#ins_to').val(t);
      loadInsights(f,t);
   }
   $('.dash-tabs a').on('click',function(){
      $('.dash-tabs a').removeClass('active'); $(this).addClass('active');
      $('.dash-pane').removeClass('active'); $('#'+$(this).data('pane')).addClass('active');
      if($(this).data('pane')=='pane-insights' && !insLoaded){ insLoaded=true; preset('30'); }
   });
   $('#ins-filter .btn-preset').on('click',function(){
      $('#ins-filter .btn-preset').removeClass('active'); $(this).addClass('active'); preset($(this).data('p'));
   });
   $(document).on('click','.geo-tabs a',function(){
      $('.geo-tabs a').removeClass('active'); $(this).addClass('active');
      $('.geo-list').hide(); $('#'+$(this).data('geo')).show();
   });
   var ppTimer, $tip = $('<div id="pp-tip"></div>').appendTo('body');
   function esc(t){ return $('<div>').text(t).html(); }
   function hideTip(){ ppTimer = setTimeout(function(){ $tip.hide(); },150); }
   $tip.on('mouseenter',function(){ clearTimeout(ppTimer); }).on('mouseleave',hideTip);
   $(document).on('mouseenter','.pp',function(){
      clearTimeout(ppTimer); var $e=$(this), r=this.getBoundingClientRect();
      $tip.html('<div class="tt">'+esc($e.data('name'))+'</div>'
         +'<div class="tr"><span>Product code</span><b>'+esc($e.data('code'))+'</b></div>'
         +'<div class="tr"><span>'+esc($e.data('label'))+'</span><b>'+esc($e.data('val'))+'</b></div>'
         +'<div class="ta"><a href="'+$e.data('view')+'" target="_blank">View product &#8599;</a><a href="'+$e.data('edit')+'" target="_blank">Edit product &#8599;</a></div>').show();
      var top = r.top - $tip.outerHeight() - 6; if(top < 8){ top = r.bottom + 6; }
      var left = Math.min(r.left + 20, $(window).width() - 320);
      $tip.css({top:top,left:Math.max(8,left)});
   }).on('mouseleave','.pp',hideTip);
   $('#ins_apply').on('click',function(){
      $('#ins-filter .btn-preset').removeClass('active'); loadInsights($('#ins_from').val(),$('#ins_to').val());
   });
});
</script>
@endsection
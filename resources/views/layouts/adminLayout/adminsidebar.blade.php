<!-- 1,2,3,4 -->
<?php use App\Module;
$getallModules =  Module::getModules(); ?>
<style>
.page-sidebar .side-brand, .page-sidebar .side-user{display:none;}
@media (min-width: 992px){
	.page-sidebar .side-brand, .page-sidebar .side-user{display:block !important;}
}
.side-brand{padding:18px 20px 12px; background:linear-gradient(180deg,#fff,#f7f9fd); border-bottom:1px solid #eef1f6; border-radius:12px 12px 0 0;}
.side-brand img{max-width:150px; max-height:60px; display:block;}
.side-user{border-bottom:1px solid #eef1f6; padding:10px 14px;}
.side-user-toggle{display:flex; align-items:center; gap:10px; cursor:pointer; color:#1e2a4a; text-decoration:none !important; padding:4px 2px;}
.side-user-avatar{width:30px; height:30px; border-radius:50%; background:#2f5fb3; color:#fff; font-weight:700; font-size:13px; display:flex; align-items:center; justify-content:center; flex:0 0 30px;}
.side-user-name{font-weight:600; font-size:13px; flex:1; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;}
.side-user-links{display:none; padding:6px 0 2px;}
.side-user-links a{display:block; padding:7px 8px; color:#374151; font-size:13px; text-decoration:none; border-radius:6px;}
.side-user-links a:hover{background:#f1f4f9;}
.side-user-links a i{width:18px; color:#6b7a99;}
.page-sidebar-menu{margin-top:8px !important;}
.page-sidebar-menu > li > a{border-radius:10px; margin:2px 10px; transition:background .15s;}
.page-sidebar-menu > li.active > a, .page-sidebar-menu > li.start.active > a{background:linear-gradient(135deg,#3a78c9,#27529e) !important; color:#fff !important; box-shadow:0 3px 8px rgba(39,82,158,.3);}
.page-sidebar-menu > li.active > a > i, .page-sidebar-menu > li.active > a > .title{color:#fff !important;}
.page-sidebar-menu > li:not(.active) > a:hover{background:#f1f4f9 !important;}
</style>
<div class="page-sidebar-wrapper">
	<div class="page-sidebar navbar-collapse collapse">
		<div class="side-brand">
			<a href="{{ url('admin/dashboard') }}"><img src="{{ config('constants.site_logo') }}" alt=""></a>
		</div>
		<div class="side-user">
			<a class="side-user-toggle" onclick="var l=document.getElementById('sideUserLinks');l.style.display=(l.style.display=='block')?'none':'block';">
				<span class="side-user-avatar">{{ strtoupper(substr(Auth::guard('admin')->user()->name,0,1)) }}</span>
				<span class="side-user-name">{{ Auth::guard('admin')->user()->name }}</span>
				<i class="fa fa-angle-down"></i>
			</a>
			<div class="side-user-links" id="sideUserLinks">
				<a href="{{ action('App\Http\Controllers\Admin\AdminController@profile') }}"><i class="icon-user"></i> My Profile</a>
				<a href="{{ url('admin/logout') }}"><i class="icon-key"></i> Log Out</a>
			</div>
		</div>
		<ul class="page-sidebar-menu " data-keep-expanded="false" data-auto-scroll="true" data-slide-speed="200">
			<?php if(Session::get('active')==1){?>
	            <li class="start active ">
	            <?php }else{ ?> 
	            <li>
	            <?php } ?>
					<a href="{{ url('admin/dashboard') }}">
					<i class="icon-home"></i>
					<span class="title">Dashboard</span>
					</a>
				</li>
		<?php foreach($getallModules as $module) { ?>
			<li <?php if(Session::get('active')== $module['session_value'] ) { ?> class="start active"<?php } ?> >
				<a href="{{ url($module['view_route'])}}">
					<i class="{{ $module['icon']}}"></i>
					<span class="title">{{ $module['name'] }}</span>
				</a>
			</li>
		<?php } ?>
		</ul>
	</div>
</div>
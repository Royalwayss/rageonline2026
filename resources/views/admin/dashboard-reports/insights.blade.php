<?php
$bars = [
    ['Delivered',     $sh['delivered'],  'green'],
    ['In Transit',    $sh['in_transit'], 'blue'],
    ['Ready to Ship', $sh['ready'],      'purple'],
    ['Cancelled',     $sh['cancelled'], 'red'],
];
$barTotal = max(1, array_sum(array_column($bars, 1)));
$fmtHours = function($h){
    if($h === null) return '-';
    return $h >= 48 ? round($h/24,1).' days' : $h.' hrs';
};
$initials = function($name){
    $parts = preg_split('/\s+/', trim($name));
    $i = strtoupper(mb_substr($parts[0] ?? '',0,1).mb_substr($parts[1] ?? '',0,1));
    return $i !== '' ? $i : 'U';
};
$maxSpent = max(1, (float)($customers->max('spent') ?? 1));
$maxCart  = max(1, (int)($cart['top']->max('adds') ?? 1));
$maxWish  = max(1, (int)($wish->max('total') ?? 1));
$maxState = max(1, (float)($states->max('revenue') ?? 1));
$maxCity  = max(1, (float)($cities->max('revenue') ?? 1));
$total_reg_guest = max(1, $cart['registered'] + $cart['guests']);
?>

{{-- ================= Shipments ================= --}}
<div class="ins-card ic-blue">
   <div class="ic-head">
      <span class="ic-icon bg-blue"><i class="fa fa-truck"></i></span>
      <div class="ic-title"><b>Shipments</b> <span class="ic-chip">{{ $period }}</span>
         <div class="ic-sub">{{ $sh['total_orders'] }} shipments created in this period</div></div>
      <a class="ic-link" href="{{ url('admin/orders') }}">Orders &rarr;</a>
   </div>
   <div class="ins-ship">
      <div class="ins-grid3">
         <div class="ins-tile t-purple"><small>Ready to ship now</small><h3>{{ $sh['ready'] }}</h3></div>
         <div class="ins-tile t-red"><small>Waiting over 2 days</small><h3>{{ $sh['waiting'] }}</h3></div>
         <div class="ins-tile t-blue"><small>Avg. time to ship</small><h3>{{ $fmtHours($sh['avg_ship_hours']) }}</h3></div>
         <div class="ins-tile t-teal"><small>Avg. delivery time</small><h3>{{ $sh['avg_delivery_days'] !== null ? $sh['avg_delivery_days'].' days' : '-' }}</h3></div>
         <div class="ins-tile t-green"><small>Delivered</small><h3>{{ $sh['delivered'] }}</h3></div>
         <div class="ins-tile t-orange"><small>On-time delivery</small><h3>{{ $sh['on_time'] !== null ? $sh['on_time'].'%' : '-' }}</h3></div>
      </div>
      <div class="ins-status">
         <div class="ins-status-title">SHIPMENT STATUS</div>
         @foreach($bars as $b)
         <div class="ins-bar-row">
            <span class="pill pill-{{ $b[2] }}"><i></i>{{ $b[0] }}</span>
            <span class="ins-bar-track"><span class="ins-bar-fill f-{{ $b[2] }}" style="width:{{ round($b[1]*100/$barTotal) }}%"></span></span>
            <span class="ins-bar-val">{{ $b[1] }} <em>{{ round($b[1]*100/$barTotal) }}%</em></span>
         </div>
         @endforeach
      </div>
   </div>
</div>

{{-- ================= Top customers ================= --}}
<div class="ins-card ic-orange">
   <div class="ic-head">
      <span class="ic-icon bg-yellow"><i class="fa fa-star"></i></span>
      <div class="ic-title"><b>Top customers</b> <span class="ic-chip">{{ $period }}</span>
         <div class="ic-sub">Highest spend in this period</div></div>
      <a class="ic-link" href="{{ url('admin/users') }}">All customers &rarr;</a>
   </div>
   <table class="table ins-table ins-cust">
      <thead><tr><th>CUSTOMER</th><th class="text-center">ORDERS</th><th class="text-right" style="width:190px">SPENT</th><th class="text-right">LAST ORDER</th></tr></thead>
      <tbody>
      @forelse($customers as $i => $c)
         <tr>
            <td>
               <span class="avatar av-{{ $c->id % 5 }}">{{ $initials($c->name) }}</span>
               <span class="cust-info"><b>{{ $c->name }}</b> @if($i==0)<i class="fa fa-star" style="color:#f59e0b"></i>@endif<br><small>{{ $c->email }}</small></span>
            </td>
            <td class="text-center">{{ $c->orders_count }}</td>
            <td class="text-right"><b>&#8377;{{ number_format($c->spent) }}</b><span class="mini-track"><span style="width:{{ round($c->spent*100/$maxSpent) }}%"></span></span></td>
            <td class="text-right">{{ \Carbon\Carbon::parse($c->last_order)->format('d M Y') }}</td>
         </tr>
      @empty
         <tr><td colspan="4" class="text-center text-muted">No orders in this period</td></tr>
      @endforelse
      </tbody>
   </table>
</div>

<div class="ins-g ins-g3">
{{-- ================= Shopping carts ================= --}}
<div class="ins-card ic-orange2">
   <div class="ic-head">
      <span class="ic-icon bg-orange"><i class="fa fa-shopping-cart"></i></span>
      <div class="ic-title"><b>Shopping carts</b>
         <div class="ic-sub">Live &middot; {{ $cart['live'] }} active in last 24h</div></div>
   </div>
   <div class="ins-grid2">
      <div class="ins-tile t-orange"><small>Abandoned carts</small><h3>{{ $cart['abandoned'] }}</h3></div>
      <div class="ins-tile t-red"><small>Value left behind</small><h3 style="color:#dc2626">&#8377;{{ number_format($cart['value']) }}</h3></div>
      <div class="ins-tile t-blue"><small>Avg. cart</small><h3>&#8377;{{ number_format($cart['avg']) }}</h3></div>
      <div class="ins-tile t-green"><small>Active last 24h</small><h3>{{ $cart['live'] }}</h3></div>
   </div>
   <div class="split-bar"><span class="sb-reg" style="width:{{ round($cart['registered']*100/$total_reg_guest) }}%"></span><span class="sb-guest" style="width:{{ 100-round($cart['registered']*100/$total_reg_guest) }}%"></span></div>
   <div class="split-legend"><span><i class="sb-reg"></i> Registered {{ $cart['registered'] }}</span><span><i class="sb-guest"></i> Guests {{ $cart['guests'] }}</span></div>
   <div class="ins-sub">Most added to cart</div>
   <div class="plist">
   @forelse($cart['top'] as $t)
      <div class="plist-row pp" data-name="{{ $t->product_name }}" data-code="{{ $t->product_code }}" data-label="In carts" data-val="{{ $t->adds }}" data-view="{{ url('product/'.$t->seo_url) }}" data-edit="{{ url('admin/add-edit-product/'.$t->pid) }}">
         <span class="pn">{{ $t->product_name }}</span><span class="pv"><b>{{ $t->adds }}</b> carts</span>
      </div>
   @empty
      <p class="text-muted text-center">No carts in this period</p>
   @endforelse
   </div>
</div>

{{-- ================= Most wishlisted ================= --}}
<div class="ins-card ic-pink">
   <div class="ic-head">
      <span class="ic-icon bg-pink"><i class="fa fa-heart-o"></i></span>
      <div class="ic-title"><b>Most wishlisted</b> <span class="ic-chip">All time</span>
         <div class="ic-sub">{{ $wish_saved }} saved items &middot; {{ $wish_new }} new in period</div></div>
   </div>
   <div class="plist ranked">
   @forelse($wish as $i => $w)
      <div class="rank-row pp" data-name="{{ $w->product_name }}" data-code="{{ $w->product_code }}" data-label="Wishlisted" data-val="{{ $w->total }}" data-view="{{ url('product/'.$w->seo_url) }}" data-edit="{{ url('admin/add-edit-product/'.$w->pid) }}">
         <div class="rr-top"><span class="rank {{ $i==0 ? 'r1' : '' }}">{{ $i+1 }}</span><span class="pn">{{ $w->product_name }}</span><b>{{ $w->total }}</b></div>
         <span class="ins-bar-track"><span class="ins-bar-fill f-pink" style="width:{{ round($w->total*100/$maxWish) }}%"></span></span>
      </div>
   @empty
      <p class="text-muted text-center" style="padding:20px">No wishlisted products</p>
   @endforelse
   </div>
</div>

{{-- ================= Where orders go ================= --}}
<div class="ins-card ic-green">
   <div class="ic-head">
      <span class="ic-icon bg-green"><i class="fa fa-map-marker"></i></span>
      <div class="ic-title"><b>Where orders go</b>
         <div><span class="ic-chip">{{ $period }}</span></div>
         <div class="ic-sub">{{ $geo_counts->s ?? 0 }} states &middot; {{ $geo_counts->c ?? 0 }} cities &middot; {{ $geo_counts->p ?? 0 }} pincodes</div></div>
   </div>
   <div class="geo-tabs"><a class="active" data-geo="geo-states">States</a><a data-geo="geo-cities">Cities</a></div>
   @foreach([['geo-states',$states,$maxState],['geo-cities',$cities,$maxCity]] as $g)
   <div class="geo-list" id="{{ $g[0] }}" style="{{ $g[0]=='geo-cities' ? 'display:none' : '' }}">
      @forelse($g[1] as $i => $s)
      <div class="rank-row">
         <div class="rr-top"><span class="rank {{ $i==0 ? 'r1' : '' }}">{{ $i+1 }}</span><span class="pn">{{ $s->name }}</span><b>&#8377;{{ number_format($s->revenue) }}</b><em>{{ $s->total }} ord.</em></div>
         <span class="ins-bar-track"><span class="ins-bar-fill f-green" style="width:{{ round($s->revenue*100/$g[2]) }}%"></span></span>
      </div>
      @empty
      <p class="text-muted text-center">No data</p>
      @endforelse
   </div>
   @endforeach
</div>
</div>
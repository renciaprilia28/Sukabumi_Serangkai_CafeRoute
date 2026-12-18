<?php
function h($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function cafes(PDO $pdo, $search='', $wfc=false) {
 $sql="SELECT * FROM cafes WHERE is_active=1"; $args=[];
 if($search!==''){ $sql.=" AND (name LIKE ? OR address LIKE ?)"; $args[]="%$search%"; $args[]="%$search%"; }
 if($wfc){$sql.=" AND wifi=1 AND power_outlet=1";}
 $sql.=" ORDER BY name"; $st=$pdo->prepare($sql);$st->execute($args);return $st->fetchAll();
}
function distance_km($a,$b){
 $r=6371;$dLat=deg2rad($b['lat']-$a['lat']);$dLon=deg2rad($b['lng']-$a['lng']);
 $x=sin($dLat/2)**2+cos(deg2rad($a['lat']))*cos(deg2rad($b['lat']))*sin($dLon/2)**2;
 return 2*$r*atan2(sqrt($x),sqrt(1-$x));
}
/* A* pada graf lengkap: bobot sisi memakai jarak haversine; heuristic juga jarak garis lurus. */
function astar_leg($start,$goal,$nodes){
 $open=[$start['id']];$came=[];$g=[$start['id']=>0.0];$f=[$start['id']=>distance_km($start,$goal)];
 while($open){
  usort($open,fn($x,$y)=>($f[$x]??INF)<=>($f[$y]??INF));$current=array_shift($open);
  if($current===$goal['id']) return ['distance'=>$g[$current],'path'=>[$start['id'],$goal['id']]];
  foreach($nodes as $neighbor){
   if($neighbor['id']===$current)continue;
   $cur=$nodes[$current];$tent=$g[$current]+distance_km($cur,$neighbor);
   if($tent<($g[$neighbor['id']]??INF)){
    $came[$neighbor['id']]=$current;$g[$neighbor['id']]=$tent;$f[$neighbor['id']]=$tent+distance_km($neighbor,$goal);
    if(!in_array($neighbor['id'],$open,true))$open[]=$neighbor['id'];
   }
  }
 }
 return ['distance'=>0,'path'=>[]];
}
function plan_multi_route($start,$selected,$all){
 $nodes=[];foreach($all as $c)$nodes[(int)$c['id']]=$c;$nodes[(int)$start['id']]=$start;
 $remaining=[];foreach($selected as $id){if(isset($nodes[(int)$id]) && (int)$id!==(int)$start['id'])$remaining[]=$nodes[(int)$id];}
 $ordered=[];$legs=[];$current=$start;$total=0;
 while($remaining){
  // Pilih destinasi terdekat sebagai urutan kunjungan, lalu hitung leg dengan A*.
  usort($remaining,fn($a,$b)=>distance_km($current,$a)<=>distance_km($current,$b));
  $next=array_shift($remaining);$leg=astar_leg($current,$next,$nodes);$legs[]=['from'=>$current,'to'=>$next,'distance'=>$leg['distance']];$total+=$leg['distance'];$ordered[]=$next;$current=$next;
 }
 return ['ordered'=>$ordered,'legs'=>$legs,'total'=>$total];
}

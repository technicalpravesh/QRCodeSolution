<?php
require_once __DIR__ . "/config.php"; require_once __DIR__ . "/auth.php"; require_login(); require_once __DIR__ . "/utils.php";
$user=current_user();
$org=$pdo->prepare("SELECT * FROM orgs WHERE user_id=? LIMIT 1"); $org->execute([$user['id']]); $org=$org->fetch(PDO::FETCH_ASSOC);
if($_SERVER['REQUEST_METHOD']==='POST'){
  $type=$_POST['type'] ?? 'url'; $project_id=!empty($_POST['project_id'])?(int)$_POST['project_id']:null; $custom=trim($_POST['custom'] ?? ''); $short=$custom ?: short_id(6);
  $dest=null; $meta=[];
  if($type==='url'){ $dest=trim($_POST['destination_url'] ?? ''); }
  elseif($type==='email'){ $meta=['email_to'=>$_POST['email_to']??'','email_subject'=>$_POST['email_subject']??'','email_body'=>$_POST['email_body']??'']; }
  elseif($type==='phone'){ $meta=['phone_number'=>$_POST['phone_number']??'']; }
  elseif($type==='sms'){ $meta=['sms_to'=>$_POST['sms_to']??'','sms_body'=>$_POST['sms_body']??'']; }
  elseif($type==='vcard'){ $meta=['vc_name'=>$_POST['vc_name']??'','vc_phone'=>$_POST['vc_phone']??'','vc_email'=>$_POST['vc_email']??'','vc_company'=>$_POST['vc_company']??'','vc_title'=>$_POST['vc_title']??'','vc_url'=>$_POST['vc_url']??'']; }
  elseif($type==='wifi'){ $meta=['wifi_ssid'=>$_POST['wifi_ssid']??'','wifi_type'=>$_POST['wifi_type']??'WPA','wifi_pass'=>$_POST['wifi_pass']??'']; }
  elseif($type==='location'){ $meta=['lat'=>$_POST['lat']??'','lng'=>$_POST['lng']??'']; }
  elseif($type==='text'){ $meta=['plain_text'=>$_POST['plain_text']??'']; }
  $ps=$pdo->prepare("INSERT INTO qr_codes (org_id, project_id, type, destination_url, meta_json, short_id, custom_short, created_by, status, created_at) VALUES (?,?,?,?,?,?,?,?,1,NOW())");
  $ps->execute([$org['id'], $project_id, $type, $dest, json_encode($meta), $short, $custom or None, $user['id']]);
  header("Location: dashboard.php"); exit;
}
http_response_code(405); echo "Method not allowed";

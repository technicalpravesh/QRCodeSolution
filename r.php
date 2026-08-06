<?php
require_once __DIR__ . "/config.php";
function render_error($msg,$code=404){ http_response_code($code); echo "<!doctype html><html><head><meta charset='utf-8'><title>QR Error</title><link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet'></head><body class='bg-light'><div class='container py-5'><div class='card p-4 shadow-sm'><h3 class='text-danger mb-2'>QR Code Error</h3><p>".htmlspecialchars($msg)."</p><a class='btn btn-primary' href='/'>Go Home</a></div></div></body></html>"; exit; }
$short=$_GET['id'] ?? ''; if(!$short) render_error("Missing QR code ID",400);
$ps=$pdo->prepare("SELECT * FROM qr_codes WHERE short_id=? LIMIT 1"); $ps->execute([$short]); $qr=$ps->fetch(PDO::FETCH_ASSOC); if(!$qr) render_error("QR not found or expired.");
if(!empty($qr['expires_at']) && strtotime($qr['expires_at']) < time()){ render_error("This QR code has expired."); }
try{ $ps=$pdo->prepare("INSERT INTO visits (qr_id, ip, user_agent, created_at) VALUES (?,?,?,NOW())"); $ps->execute([$qr['id'], $_SERVER['REMOTE_ADDR'] ?? '', $_SERVER['HTTP_USER_AGENT'] ?? '']); }catch(Exception $e){}
$type=$qr['type']; $meta=json_decode($qr['meta_json'] ?? "{}", true) ?: [];
switch($type){
  case 'url': header("Location: ".$qr['destination_url']); break;
  case 'email': $mailto="mailto:".$meta['email_to']; $qs=[]; if(!empty($meta['email_subject'])) $qs[]="subject=".urlencode($meta['email_subject']); if(!empty($meta['email_body'])) $qs[]="body=".urlencode($meta['email_body']); if($qs) $mailto .= "?".implode("&",$qs); header("Location: ".$mailto); break;
  case 'phone': header("Location: tel:".$meta['phone_number']); break;
  case 'sms': header("Location: sms:".$meta['sms_to']."?body=".urlencode($meta['sms_body'] ?? '')); break;
  case 'vcard': header("Content-Type: text/vcard"); echo $qr['meta_json']; break;
  case 'wifi': header("Content-Type: text/plain"); echo $qr['meta_json']; break;
  case 'location': header("Location: https://maps.google.com/?q=".$meta['lat'].",".$meta['lng']); break;
  case 'text': header("Content-Type: text/plain"); echo $meta['plain_text'] ?? ""; break;
  default: render_error("Unsupported QR type.");
}
exit;

<?php
function e($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
function short_id($len=6){ $c='abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'; $o=''; for($i=0;$i<$len;$i++){ $o.=$c[random_int(0, strlen($c)-1)]; } return $o; }

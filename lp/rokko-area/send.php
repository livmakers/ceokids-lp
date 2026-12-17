<?php
/* CEOキッズアカデミー LP 申込フォーム送信（説明会） */
mb_language('Japanese'); mb_internal_encoding('UTF-8');
$TO   = 'info@ceokidsacademy.com';          // 申込の通知先
$FROM = 'no-reply@livmakers.co.jp';         // 送信元（このサーバーのドメイン）
$BACK = './';                               // エラー時の戻り先

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: '.$BACK); exit; }
if (!empty($_POST['website'])) { header('Location: thanks.html'); exit; } // ボット対策

function v($k,$max=500){ $s = isset($_POST[$k]) ? trim((string)$_POST[$k]) : ''; $s = str_replace(["\r","\n"], ' ', $s); return mb_substr($s,0,$max); }
$name=v('name',80); $email=v('email',200); $tel=v('tel',40); $grade=v('grade',40);
$date=v('date',100); $school=v('school',80);
$note = isset($_POST['note']) ? mb_substr(trim((string)$_POST['note']),0,2000) : '';

$err = [];
if ($date==='') $err[]='説明会の日程';
if ($name==='') $err[]='お名前';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $err[]='メールアドレス';
if (strlen(preg_replace('/[^0-9]/','',$tel)) < 10) $err[]='電話番号';
if ($err) {
  http_response_code(400);
  echo '<!DOCTYPE html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>入力内容をご確認ください</title>';
  echo '<body style="font-family:sans-serif;max-width:560px;margin:60px auto;padding:0 20px;line-height:1.8"><h1 style="font-size:22px">入力内容をご確認ください</h1><p>'.htmlspecialchars(implode('、',$err)).' をご確認のうえ、もう一度お送りください。</p><p><a href="javascript:history.back()">入力画面に戻る</a></p></body>';
  exit;
}

$when = date('Y-m-d H:i');
$body = "LPから保護者説明会の申込がありました。\n\n"
      . "【教室】$school\n【希望日程】$date\n【お名前】$name\n【メール】$email\n【電話】$tel\n【お子さんの学年】$grade\n【ご質問など】\n$note\n\n"
      . "受付日時：$when\n申込ページ：https://livmakers.co.jp/lp/rokko/\n";
$headers = "From: ".mb_encode_mimeheader('CEOキッズアカデミー LP')." <$FROM>\r\nReply-To: $email";
$ok = mb_send_mail($TO, "【LP申込】説明会 $date／$name 様", $body, $headers, "-f$FROM");

// 申込者への受付確認
$body2 = "$name 様\n\nCEOキッズアカデミーの保護者説明会にお申し込みいただき、ありがとうございます。\n以下の内容で受け付けました。\n\n【希望日程】$date（オンライン・Zoom）\n\n"
       . "説明会の詳細（オンラインはZoomのURL、教室は場所のご案内）は、事務局からあらためてメールでお送りします。\n※時間は1時間を目安としておりますが、多少前後することがあるため余裕を持ってご参加ください。\n\n"
       . "ご不明な点は info@ceokidsacademy.com までお問い合わせください。\n\nCEOキッズアカデミー\nhttps://ceokidsacademy.com/\n";
$headers2 = "From: ".mb_encode_mimeheader('CEOキッズアカデミー')." <$FROM>\r\nReply-To: $TO";
@mb_send_mail($email, '【CEOキッズアカデミー】説明会のお申し込みを受け付けました', $body2, $headers2, "-f$FROM");

header('Location: thanks.html'.($ok?'':'?m=0')); exit;

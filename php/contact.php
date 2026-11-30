<?php
$msg="";
if($_SERVER["REQUEST_METHOD"]==="POST"){
$name=trim(strip_tags($_POST["name"]??"")); $email=filter_var(trim($_POST["email"]??""),FILTER_VALIDATE_EMAIL); $body=trim(strip_tags($_POST["message"]??""));
if($name===""||!$email||$body==="") $msg="يرجى تعبئة الحقول بشكل صحيح.";
else $msg="شكراً يا ".htmlspecialchars($name,ENT_QUOTES,"UTF-8")."، تم استلام الرسالة تجريبياً.";
}
?><!doctype html><html lang="ar" dir="rtl"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>تواصل معنا</title><link rel="stylesheet" href="../css/style.css"><main class="section"><div class="container content"><h1>تواصل معنا</h1><p>نموذج PHP تجريبي، لا يرسل بريداً إلكترونياً.</p><?php if($msg!==""): ?><p class="note"><?= $msg ?></p><?php endif; ?><form method="post"><label>الاسم</label><input name="name" required><label>البريد الإلكتروني</label><input type="email" name="email" required><label>الرسالة</label><textarea name="message" required></textarea><button class="btn">إرسال</button></form><a href="../index.html">العودة للرئيسية</a></div></main></html>
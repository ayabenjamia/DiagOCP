<?php
session_start();

// مسح جميع متغيرات الجلسة
session_unset();

// إنهاء الجلسة
session_destroy();

// تحويل المستخدم مباشرة لصفحة Accueil
header("Location: accueilll.html");
exit;
?>
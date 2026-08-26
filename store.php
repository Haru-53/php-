<?php
require_once('functions.php');
savePostedData($_POST);
header('Location: ./index.php');
// リダイレクト処理を行うことで、store.phpにアクセスした後にindex.phpに戻るようにする


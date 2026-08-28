  <?php
  require_once('connection.php');
//   下記の記述でsessionを開始することができる
  session_start();

//   16文字の文字列を生成した後に16進数に変換して、SESSIONに格納する。session_start()をすることで、$_SESSIONが有効化される（セッションの中身が入る）
function setToken()
{
    $_SESSION['token'] = bin2hex(openssl_random_pseudo_bytes(16));
}

// サーバー側とクライアント側のトークンの整合性を確認する。新規作成時と更新時に呼び出される
function checkToken($token)
{
    if (empty($_SESSION['token']) || ($_SESSION['token'] !== $token)) {
        $_SESSION['err'] = '不正な操作です';
        redirectToPostedPage();
    }
}

// セッションキーerrに格納したメッセージをから文字にしてブラウザ上で表示させないようにする
function unsetError()
{
    $_SESSION['err'] = '';
}

function redirectToPostedPage()
{
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();
}

function e($text)
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
  function getTodoList()
  {
      return getAllRecords();
  }
  function getSelectedTodo($id)
{
    return getTodoTextById($id); 
}

function savePostedData($post)
{validate($post); 
checkToken($post['token']);
    $path = getRefererPath();
    switch ($path) {
        case '/new.php':
            createTodoData($post['content']);
            break;
        case '/edit.php':
            updateTodoData($post);
            break;
        case '/index.php': 
            deleteTodoData($post['id']); 
            break; 
        default:
            break;
    }
}
function getRefererPath()
{
    $urlArray = parse_url($_SERVER['HTTP_REFERER']);
    return $urlArray['path'];
}
function validate($post)
{
    if (isset($post['content']) && $post['content'] === '') {
        $_SESSION['err'] = '入力がありません';
        redirectToPostedPage();
    }
}

  <?php
  require_once('connection.php');

  function getTodoList()
  {
      return getAllRecords();
  }
  function getSelectedTodo($id)
{
    return getTodoTextById($id); 
}



// 下記の部分が腑に落ちないので解説してもらう　篩い分けしている。
function savePostedData($post)
{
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

